<?php
/**
 * EduNova — Student Login Page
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
$notice = $_SESSION['auth_notice'] ?? '';
unset($_SESSION['auth_notice']);

$error = '';
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    if ($csrf === '' || !hash_equals($_SESSION['csrf_token'], $csrf)) {
        $error = 'Security session expired. Please try again.';
    } else {
        $emailValue = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if (!filter_var($emailValue, FILTER_VALIDATE_EMAIL) || $password === '') {
            $error = 'Please enter a valid email address and password.';
        } else {
            $res = supabaseSelect('students', [
                'email' => 'eq.' . $emailValue,
                'limit' => '1',
            ]);

            if (!$res['success']) {
                $error = 'Unable to sign in right now: ' . $res['error'];
            } elseif (empty($res['data'])) {
                $error = 'No account found with that email address.';
            } else {
                $student = $res['data'][0];
                if (!password_verify($password, (string) ($student['password_hash'] ?? ''))) {
                    $error = 'Incorrect password. Please try again.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['student'] = [
                        'id' => $student['id'],
                        'full_name' => (string) $student['full_name'],
                        'email' => (string) $student['email'],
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
  <title>Log In — EduNova</title>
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
        <li><a href="register.php?redirect=<?= rawurlencode($redirectTarget) ?>" class="btn btn-primary btn-sm">Join for Free</a></li>
      </ul>
    </div>
  </header>

  <main class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-header">
        <h1>Welcome back</h1>
        <p>Log in to access your personal dashboard and enroll in courses.</p>
      </div>

      <?php if ($notice !== ''): ?>
        <div class="alert alert-info" role="status">
          <?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <?php if ($error !== ''): ?>
        <div class="alert alert-error" role="alert">
          <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="login.php" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirectTarget, ENT_QUOTES, 'UTF-8') ?>">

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
          <input
            type="password"
            id="password"
            name="password"
            required
            autocomplete="current-password"
            placeholder="Enter your password"
          >
        </div>

        <button type="submit" class="btn btn-primary btn-block">Log In</button>
      </form>

      <p class="auth-footer-text">
        New to EduNova?
        <a href="register.php?redirect=<?= rawurlencode($redirectTarget) ?>" class="text-link">Create a free student account</a>
      </p>
    </div>
  </main>
</body>
</html>
