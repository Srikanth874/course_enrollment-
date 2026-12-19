<?php
/**
 * Supabase Database Connection Helper
 *
 * Loads environment variables from .env and provides helper functions
 * to communicate with the Supabase REST API using PHP cURL.
 */

/**
 * Load key-value pairs from a .env file into an associative array and $_ENV.
 *
 * @param string $path Path to the .env file.
 * @return array<string, string>
 */
function loadEnv(string $path): array
{
    $vars = [];
    if (!file_exists($path)) {
        return $vars;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return $vars;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }

        $parts = explode('=', $trimmed, 2);
        if (count($parts) !== 2) {
            continue;
        }

        $key = trim($parts[0]);
        $value = trim($parts[1]);

        // Strip surrounding quotes if present
        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
            (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        $vars[$key] = $value;
        $_ENV[$key] = $value;
    }

    return $vars;
}

$envVars = loadEnv(__DIR__ . '/.env');

define('SUPABASE_URL', rtrim($envVars['SUPABASE_URL'] ?? '', '/'));
define('SUPABASE_KEY', $envVars['SUPABASE_KEY'] ?? ($envVars['SUPABASE_SECRET_KEY'] ?? ''));

/**
 * Validate that Supabase credentials are configured.
 *
 * @return array{ok: bool, error: string}
 */
function checkSupabaseConfig(): array
{
    if (
        SUPABASE_URL === '' ||
        SUPABASE_KEY === '' ||
        str_contains(SUPABASE_URL, 'your-project-ref') ||
        str_contains(SUPABASE_KEY, 'your-supabase-')
    ) {
        return [
            'ok' => false,
            'error' => 'Supabase credentials are not configured. Please update the .env file with your Project URL and API Key.'
        ];
    }

    if (!function_exists('curl_init')) {
        return [
            'ok' => false,
            'error' => 'PHP cURL extension is not enabled. Enable extension=curl in php.ini.'
        ];
    }

    return ['ok' => true, 'error' => ''];
}

/**
 * Insert a record into a Supabase table via the PostgREST API.
 *
 * @param string $table Table name.
 * @param array<string, mixed> $data Associative array of column => value.
 * @return array{success: bool, status: int, data: mixed, error: string}
 */
function supabaseInsert(string $table, array $data): array
{
    $configCheck = checkSupabaseConfig();
    if (!$configCheck['ok']) {
        return [
            'success' => false,
            'status' => 500,
            'data' => null,
            'error' => $configCheck['error']
        ];
    }

    $endpoint = SUPABASE_URL . '/rest/v1/' . rawurlencode($table);
    $payload = json_encode($data, JSON_UNESCAPED_UNICODE);

    if ($payload === false) {
        return [
            'success' => false,
            'status' => 400,
            'data' => null,
            'error' => 'Failed to encode enrollment data as JSON.'
        ];
    }

    $headers = [
        'apikey: ' . SUPABASE_KEY,
        'Content-Type: application/json',
        'Prefer: return=representation'
    ];
    // Legacy JWT keys (eyJ...) require Authorization: Bearer; newer sb_secret_... keys use apikey only.
    if (str_starts_with(SUPABASE_KEY, 'eyJ')) {
        $headers[] = 'Authorization: Bearer ' . SUPABASE_KEY;
    }

    $ch = curl_init($endpoint);
    $curlOpts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => $headers
    ];
    $caBundle = __DIR__ . '/cacert.pem';
    if (file_exists($caBundle)) {
        $curlOpts[CURLOPT_CAINFO] = $caBundle;
    }
    curl_setopt_array($ch, $curlOpts);

    $responseBody = curl_exec($ch);
    $curlError = curl_error($ch);
    $httpStatus = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($responseBody === false || $curlError !== '') {
        return [
            'success' => false,
            'status' => 502,
            'data' => null,
            'error' => 'Unable to reach Supabase service: ' . $curlError
        ];
    }

    $decoded = json_decode($responseBody, true);

    if ($httpStatus >= 200 && $httpStatus < 300) {
        return [
            'success' => true,
            'status' => $httpStatus,
            'data' => $decoded,
            'error' => ''
        ];
    }

    $apiMessage = 'Database rejected the enrollment request.';
    if (is_array($decoded) && isset($decoded['message'])) {
        $apiMessage = (string) $decoded['message'];
    }

    return [
        'success' => false,
        'status' => $httpStatus,
        'data' => $decoded,
        'error' => $apiMessage
    ];
}

/**
 * Query records from a Supabase table via the PostgREST API.
 *
 * @param string $table Table name.
 * @param array<string, string> $queryParams PostgREST query parameters (e.g. ['email' => 'eq.a@b.com']).
 * @return array{success: bool, status: int, data: array<int, array<string, mixed>>, error: string}
 */
function supabaseSelect(string $table, array $queryParams = []): array
{
    $configCheck = checkSupabaseConfig();
    if (!$configCheck['ok']) {
        return [
            'success' => false,
            'status' => 500,
            'data' => [],
            'error' => $configCheck['error']
        ];
    }

    $endpoint = SUPABASE_URL . '/rest/v1/' . rawurlencode($table);
    if (!empty($queryParams)) {
        $endpoint .= '?' . http_build_query($queryParams);
    }

    $headers = [
        'apikey: ' . SUPABASE_KEY,
        'Accept: application/json'
    ];
    if (str_starts_with(SUPABASE_KEY, 'eyJ')) {
        $headers[] = 'Authorization: Bearer ' . SUPABASE_KEY;
    }

    $ch = curl_init($endpoint);
    $curlOpts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => $headers
    ];
    $caBundle = __DIR__ . '/cacert.pem';
    if (file_exists($caBundle)) {
        $curlOpts[CURLOPT_CAINFO] = $caBundle;
    }
    curl_setopt_array($ch, $curlOpts);

    $responseBody = curl_exec($ch);
    $curlError = curl_error($ch);
    $httpStatus = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($responseBody === false || $curlError !== '') {
        return [
            'success' => false,
            'status' => 502,
            'data' => [],
            'error' => 'Unable to reach Supabase service: ' . $curlError
        ];
    }

    $decoded = json_decode($responseBody, true);
    if ($httpStatus >= 200 && $httpStatus < 300 && is_array($decoded)) {
        return [
            'success' => true,
            'status' => $httpStatus,
            'data' => $decoded,
            'error' => ''
        ];
    }

    $apiMessage = 'Database query failed.';
    if (is_array($decoded) && isset($decoded['message'])) {
        $apiMessage = (string) $decoded['message'];
    }

    return [
        'success' => false,
        'status' => $httpStatus,
        'data' => [],
        'error' => $apiMessage
    ];
}
