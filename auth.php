<?php
/**
 * EduNova — Authentication & Session Helpers
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Return the currently logged-in student or null.
 *
 * @return array{id: mixed, full_name: string, email: string}|null
 */
function currentUser(): ?array
{
    if (!empty($_SESSION['student']) && is_array($_SESSION['student'])) {
        return $_SESSION['student'];
    }
    return null;
}

/**
 * Require an authenticated student; otherwise redirect to login.php
 * preserving the intended destination URL.
 */
function requireLogin(): array
{
    $user = currentUser();
    if ($user !== null) {
        return $user;
    }

    $currentUri = $_SERVER['REQUEST_URI'] ?? 'enrollment.php';
    // Keep only relative path + query string to prevent open redirects
    $parsed = parse_url($currentUri);
    $safePath = basename($parsed['path'] ?? 'enrollment.php');
    if (!empty($parsed['query'])) {
        $safePath .= '?' . $parsed['query'];
    }

    $_SESSION['auth_notice'] = 'Please log in or create a free account to continue with your course enrollment.';
    header('Location: login.php?redirect=' . rawurlencode($safePath));
    exit;
}

/**
 * Validate a relative redirect target to prevent open-redirect vulnerabilities.
 */
function sanitizeRedirectTarget(string $target, string $fallback = 'dashboard.php'): string
{
    $trimmed = trim($target);
    if ($trimmed === '' || str_contains($trimmed, '://') || str_starts_with($trimmed, '//')) {
        return $fallback;
    }
    return ltrim($trimmed, '/');
}
