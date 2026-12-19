<?php
/**
 * EduNova — Personal Student Dashboard
 */
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db_connect.php';

$student = requireLogin();

$enrollmentsRes = supabaseSelect('enrollments', [
    'email' => 'eq.' . strtolower($student['email']),
    'order' => 'enrollment_date.desc',
]);

$enrollments = $enrollmentsRes['success'] ? $enrollmentsRes['data'] : [];
$fetchError = $enrollmentsRes['success'] ? '' : $enrollmentsRes['error'];

$totalCourses = count($enrollments);
$uniqueCategories = [];
$totalInvested = 0.0;
foreach ($enrollments as $row) {
    $uniqueCategories[(string) ($row['course_category'] ?? '')] = true;
    $totalInvested += (float) ($row['course_fee'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Learning Dashboard — EduNova</title>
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

      <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="navLinks">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>

      <ul class="nav-links" id="navLinks">
        <li><a href="index.php">Explore Courses</a></li>
        <li><a href="dashboard.php" class="active">My Dashboard</a></li>
        <li><a href="enrollment.php" class="btn btn-primary btn-sm">+ Enroll in Course</a></li>
        <li><a href="logout.php" class="btn btn-secondary btn-sm">Log Out</a></li>
      </ul>
    </div>
  </header>

  <section class="dashboard-hero">
    <div class="container dashboard-hero-inner">
      <div>
        <span class="hero-badge">Student Learning Portal</span>
        <h1>Welcome back, <?= htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?> &middot; Track your enrolled programs, receipts, and learning progress.</p>
      </div>
      <a href="enrollment.php" class="btn btn-primary">Browse &amp; Enroll in New Course</a>
    </div>
  </section>

  <main class="container dashboard-main">
    <!-- Summary KPI Cards -->
    <section class="kpi-grid" aria-label="Enrollment statistics">
      <div class="kpi-card">
        <span class="kpi-label">Enrolled Courses</span>
        <strong class="kpi-value"><?= $totalCourses ?></strong>
      </div>
      <div class="kpi-card">
        <span class="kpi-label">Skill Domains</span>
        <strong class="kpi-value"><?= count($uniqueCategories) ?></strong>
      </div>
      <div class="kpi-card">
        <span class="kpi-label">Total Tuition Value</span>
        <strong class="kpi-value">₹<?= number_format($totalInvested, 0) ?></strong>
      </div>
      <div class="kpi-card">
        <span class="kpi-label">Account Status</span>
        <strong class="kpi-value kpi-status">Active Learner</strong>
      </div>
    </section>

    <?php if ($fetchError !== ''): ?>
      <div class="alert alert-error" role="alert">
        Could not load your enrollments: <?= htmlspecialchars($fetchError, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <!-- Enrolled Courses List -->
    <section class="dashboard-section">
      <div class="dashboard-section-head">
        <h2>My Enrolled Courses</h2>
        <a href="index.php#courses" class="text-link">Explore catalog &rarr;</a>
      </div>

      <?php if (empty($enrollments)): ?>
        <div class="empty-state">
          <div class="empty-icon" aria-hidden="true">🎓</div>
          <h3>You haven't enrolled in any courses yet</h3>
          <p>Browse our 18+ industry-aligned courses in AI, Web Development, Cloud, and more to start learning.</p>
          <a href="enrollment.php" class="btn btn-primary">Enroll in Your First Course</a>
        </div>
      <?php else: ?>
        <div class="enrolled-grid">
          <?php foreach ($enrollments as $item): ?>
            <?php
              $enrDate = !empty($item['enrollment_date'])
                  ? date('d M Y', strtotime((string) $item['enrollment_date']))
                  : '—';
            ?>
            <article class="enrolled-card">
              <div class="enrolled-card-top">
                <span class="course-category-pill"><?= htmlspecialchars((string) $item['course_category'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="status-pill">Enrolled</span>
              </div>
              <h3><?= htmlspecialchars((string) $item['course_name'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="enrolled-id">ID: <code><?= htmlspecialchars((string) $item['enrollment_id'], ENT_QUOTES, 'UTF-8') ?></code></p>

              <div class="enrolled-meta">
                <div>
                  <span class="meta-k">Duration</span>
                  <span class="meta-v"><?= htmlspecialchars((string) $item['course_duration'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div>
                  <span class="meta-k">Fee Paid</span>
                  <span class="meta-v">₹<?= number_format((float) $item['course_fee'], 0) ?></span>
                </div>
                <div>
                  <span class="meta-k">Enrolled On</span>
                  <span class="meta-v"><?= htmlspecialchars($enrDate, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
              </div>

              <div class="enrolled-actions">
                <a href="confirmation.php?id=<?= rawurlencode((string) $item['enrollment_id']) ?>" class="btn btn-secondary btn-sm" style="width: 100%;">
                  View Receipt &amp; Print
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-bottom">
        &copy; <?= date('Y') ?> EduNova Online Course Enrollment System. Logged in as <?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?>.
      </div>
    </div>
  </footer>

  <script src="js/script.js"></script>
</body>
</html>
