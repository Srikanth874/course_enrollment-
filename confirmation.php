<?php
/**
 * EduNova — Online Course Enrollment System
 * Enrollment Confirmation Page
 */
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db_connect.php';

$student = currentUser();
$confirmation = null;

// Allow viewing a specific enrollment receipt from the Personal Dashboard
if (!empty($_GET['id']) && $student !== null) {
    $requestedId = trim((string) $_GET['id']);
    $res = supabaseSelect('enrollments', [
        'enrollment_id' => 'eq.' . $requestedId,
        'email' => 'eq.' . strtolower($student['email']),
        'limit' => '1',
    ]);

    if ($res['success'] && !empty($res['data'][0])) {
        $row = $res['data'][0];
        $confirmation = [
            'enrollment_id' => (string) $row['enrollment_id'],
            'full_name' => (string) $row['full_name'],
            'email' => (string) $row['email'],
            'mobile' => (string) $row['mobile'],
            'course_category' => (string) $row['course_category'],
            'course_name' => (string) $row['course_name'],
            'course_duration' => (string) $row['course_duration'],
            'course_fee' => '₹' . number_format((float) $row['course_fee'], 2),
            'enrollment_date' => !empty($row['enrollment_date'])
                ? date('d M Y, h:i A', strtotime((string) $row['enrollment_date']))
                : '—',
        ];
    }
}

if ($confirmation === null && !empty($_SESSION['confirmation']) && is_array($_SESSION['confirmation'])) {
    $confirmation = $_SESSION['confirmation'];
}

if ($confirmation === null) {
    header('Location: ' . ($student !== null ? 'dashboard.php' : 'enrollment.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Enrollment Confirmed — EduNova</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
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
        <li><a href="index.php">Home</a></li>
        <?php if ($student !== null): ?>
          <li><a href="dashboard.php">My Dashboard</a></li>
        <?php endif; ?>
        <li><a href="enrollment.php">New Enrollment</a></li>
      </ul>
    </div>
  </header>

  <main class="container confirmation-wrapper">
    <article class="confirmation-card">
      <div class="confirmation-header">
        <div class="success-badge" aria-hidden="true">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"></polyline>
          </svg>
        </div>
        <h1>Enrollment Confirmed!</h1>
        <p>Your course registration has been verified and saved in our cloud database.</p>
      </div>

      <div class="enrollment-id-banner">
        <span class="enrollment-id-label">Official Enrollment ID</span>
        <span class="enrollment-id-value"><?= htmlspecialchars((string) $confirmation['enrollment_id'], ENT_QUOTES, 'UTF-8') ?></span>
      </div>

      <div class="confirmation-body">
        <div class="details-grid">
          <div class="detail-item">
            <span class="detail-label">Student Name</span>
            <span class="detail-value"><?= htmlspecialchars((string) $confirmation['full_name'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>

          <div class="detail-item">
            <span class="detail-label">Enrollment Date</span>
            <span class="detail-value"><?= htmlspecialchars((string) $confirmation['enrollment_date'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>

          <div class="detail-item">
            <span class="detail-label">Email Address</span>
            <span class="detail-value"><?= htmlspecialchars((string) $confirmation['email'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>

          <div class="detail-item">
            <span class="detail-label">Mobile Number</span>
            <span class="detail-value"><?= htmlspecialchars((string) $confirmation['mobile'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>

          <div class="detail-item">
            <span class="detail-label">Selected Course</span>
            <span class="detail-value">
              <?= htmlspecialchars((string) $confirmation['course_name'], ENT_QUOTES, 'UTF-8') ?>
              (<?= htmlspecialchars((string) $confirmation['course_category'], ENT_QUOTES, 'UTF-8') ?>)
            </span>
          </div>

          <div class="detail-item">
            <span class="detail-label">Course Duration</span>
            <span class="detail-value"><?= htmlspecialchars((string) $confirmation['course_duration'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>

          <div class="detail-item">
            <span class="detail-label">Course Fee</span>
            <span class="detail-value"><?= htmlspecialchars((string) $confirmation['course_fee'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        </div>
      </div>

      <div class="confirmation-actions">
        <button type="button" id="printConfirmationBtn" class="btn btn-primary">Print Confirmation</button>
        <?php if ($student !== null): ?>
          <a href="dashboard.php" class="btn btn-secondary">Go to My Dashboard</a>
        <?php endif; ?>
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
      </div>
    </article>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-bottom">
        &copy; <?= date('Y') ?> EduNova Online Course Enrollment System. Keep your Enrollment ID for future reference.
      </div>
    </div>
  </footer>

  <script src="js/script.js"></script>
</body>
</html>
