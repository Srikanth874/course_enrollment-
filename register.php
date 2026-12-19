<?php
/**
 * EduNova — Student Registration Page
 */
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db_connect.php';

if (currentUser() !== null) {
    $redirect = sanitizeRedirectTarget((string) ($_GET['redirect'] ?? 'dashboard.php'));
    header('Location: ' . $redirect);
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$redirectTarget = sanitizeRedirectTarget((string) ($_GET['redirect'] ?? $_POST['redirect'] ?? 'dashboard.php'));
$error = '';
$fullNameValue = '';
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    if ($csrf === '' || !hash_equals($_SESSION['csrf_token'], $csrf)) {
        $error = 'Security session expired. Please try again.';
    } else {
        $fullNameValue = trim((string) ($_POST['full_name'] ?? ''));
        $emailValue = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        if (strlen($fullNameValue) < 2 || strlen($fullNameValue) > 100) {
            $error = 'Please enter your full name (2–100 characters).';
        } elseif (!filter_var($emailValue, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } else {
            // Check if email already exists
            $existing = supabaseSelect('students', [
                'email' => 'eq.' . $emailValue,
                'select' => 'id',
                'limit' => '1',
            ]);

            if (!$existing['success']) {
                $error = 'Unable to create account right now: ' . $existing['error'];
            } elseif (!empty($existing['data'])) {
                $error = 'An account with this email already exists. Please log in instead.';
            } else {
                $insert = supabaseInsert('students', [
                    'full_name' => $fullNameValue,
                    'email' => $emailValue,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ]);

                if (!$insert['success'] || empty($insert['data'][0])) {
                    $error = 'Registration failed: ' . $insert['error'];
                } else {
                    $created = $insert['data'][0];
                    session_regenerate_id(true);
                    $_SESSION['student'] = [
                        'id' => $created['id'],
                        'full_name' => (string) $created['full_name'],
                        'email' => (string) $created['email'],
                    ];
                    header('Location: ' . $redirectTarget);
                    exit;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account — EduNova</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
  <header class="site-header">
    <div class="container navbar">
      <a href="index.php" class="brand-logo">
        <span class="brand-icon" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
          </svg>
        </span>
        <span class="brand-text">Edu<span>Nova</span></span>
      </a>
      <ul class="nav-links">
        <li><a href="index.php">Explore Courses</a></li>
        <li><a href="login.php?redirect=<?= rawurlencode($redirectTarget) ?>" class="btn btn-secondary btn-sm">Log In</a></li>
      </ul>
    </div>
  </header>

  <main class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-header">
        <h1>Create your account</h1>
        <p>Start learning with EduNova and track all your enrolled courses in one dashboard.</p>
      </div>

      <?php if ($error !== ''): ?>
        <div class="alert alert-error" role="alert">
          <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="register.php" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirectTarget, ENT_QUOTES, 'UTF-8') ?>">

        <div class="field">
          <label for="full_name">Full Name</label>
          <input
            type="text"
            id="full_name"
            name="full_name"
            required
            minlength="2"
            maxlength="100"
            autocomplete="name"
            placeholder="e.g., Aarav Sharma"
            value="<?= htmlspecialchars($fullNameValue, ENT_QUOTES, 'UTF-8') ?>"
          >
        </div>

        <div class="field">
          <label for="email">Email Address</label>
          <input
            type="email"
            id="email"
            name="email"
            required
            autocomplete="email"
            placeholder="you@example.com"
            value="<?= htmlspecialchars($emailValue, ENT_QUOTES, 'UTF-8') ?>"
          >
        </div>

        <div class="field">
          <label for="password">Password</label>
          <span class="hint">Minimum 6 characters.</span>
          <input
            type="password"
            id="password"
            name="password"
            required
            minlength="6"
            autocomplete="new-password"
            placeholder="Create a password"
          >
        </div>

        <div class="field">
          <label for="confirm_password">Confirm Password</label>
          <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            required
            minlength="6"
            autocomplete="new-password"
            placeholder="Re-enter your password"
          >
        </div>

        <button type="submit" class="btn btn-primary btn-block">Join for Free</button>
      </form>

      <p class="auth-footer-text">
        Already have an account?
        <a href="login.php?redirect=<?= rawurlencode($redirectTarget) ?>" class="text-link">Log in</a>
      </p>
    </div>
  </main>
</body>
</html>
