<?php
/**
 * EduNova — Online Course Enrollment System
 * Coursera-Inspired Home & Course Catalog Page
 */
require_once __DIR__ . '/auth.php';
$student = currentUser();

$allCourses = [
    // Programming
    [
        'category' => 'Programming',
        'name' => 'Python Programming Mastery',
        'description' => 'Master Python syntax, data structures, OOP, and real-world automation scripts.',
        'duration' => '8 Weeks',
        'fee' => '₹4,999',
        'level' => 'Beginner',
        'rating' => '4.9',
        'learners' => '14.2k learners',
        'theme' => 'cover-blue',
    ],
    [
        'category' => 'Programming',
        'name' => 'Java & OOP Fundamentals',
        'description' => 'Build strong object-oriented foundations with Java collections, exceptions, and JDBC.',
        'duration' => '10 Weeks',
        'fee' => '₹5,999',
        'level' => 'Beginner',
        'rating' => '4.8',
        'learners' => '11.4k learners',
        'theme' => 'cover-indigo',
    ],
    [
        'category' => 'Programming',
        'name' => 'C++ Data Structures & Algorithms',
        'description' => 'Strengthen problem-solving with trees, graphs, dynamic programming, and complexity.',
        'duration' => '12 Weeks',
        'fee' => '₹6,999',
        'level' => 'Intermediate',
        'rating' => '4.9',
        'learners' => '9.8k learners',
        'theme' => 'cover-purple',
    ],
    // Web Development
    [
        'category' => 'Web Development',
        'name' => 'Full Stack Web Development',
        'description' => 'Build responsive websites and cloud-connected backends using HTML5, CSS3, JS, and PHP.',
        'duration' => '16 Weeks',
        'fee' => '₹9,999',
        'level' => 'Comprehensive',
        'rating' => '4.9',
        'learners' => '18.6k learners',
        'theme' => 'cover-purple',
    ],
    [
        'category' => 'Web Development',
        'name' => 'Modern Frontend Engineering',
        'description' => 'Design responsive interfaces, accessible forms, CSS Grid/Flexbox, and interactive JS.',
        'duration' => '8 Weeks',
        'fee' => '₹5,499',
        'level' => 'Beginner',
        'rating' => '4.7',
        'learners' => '10.1k learners',
        'theme' => 'cover-blue',
    ],
    [
        'category' => 'Web Development',
        'name' => 'PHP & Cloud Backend Systems',
        'description' => 'Build secure REST APIs, form processors, and Supabase-backed web apps in PHP.',
        'duration' => '10 Weeks',
        'fee' => '₹6,499',
        'level' => 'Intermediate',
        'rating' => '4.8',
        'learners' => '7.9k learners',
        'theme' => 'cover-indigo',
    ],
    // Data Science
    [
        'category' => 'Data Science',
        'name' => 'Data Science & Analytics',
        'description' => 'Clean, analyze, and visualize datasets using Python, Pandas, NumPy, and dashboards.',
        'duration' => '14 Weeks',
        'fee' => '₹8,999',
        'level' => 'Intermediate',
        'rating' => '4.8',
        'learners' => '15.3k learners',
        'theme' => 'cover-teal',
    ],
    [
        'category' => 'Data Science',
        'name' => 'SQL & Business Intelligence',
        'description' => 'Write complex SQL queries, joins, window functions, and build actionable KPI reports.',
        'duration' => '6 Weeks',
        'fee' => '₹4,499',
        'level' => 'Beginner',
        'rating' => '4.7',
        'learners' => '12.5k learners',
        'theme' => 'cover-blue',
    ],
    [
        'category' => 'Data Science',
        'name' => 'Applied Statistics with Python',
        'description' => 'Understand probability, hypothesis testing, regression models, and experimental design.',
        'duration' => '10 Weeks',
        'fee' => '₹6,999',
        'level' => 'Intermediate',
        'rating' => '4.8',
        'learners' => '6.4k learners',
        'theme' => 'cover-indigo',
    ],
    // Artificial Intelligence
    [
        'category' => 'Artificial Intelligence',
        'name' => 'Machine Learning Foundations',
        'description' => 'Train supervised and unsupervised models, evaluate metrics, and deploy ML pipelines.',
        'duration' => '12 Weeks',
        'fee' => '₹9,499',
        'level' => 'Intermediate',
        'rating' => '4.9',
        'learners' => '16.9k learners',
        'theme' => 'cover-purple',
    ],
    [
        'category' => 'Artificial Intelligence',
        'name' => 'Deep Learning & Neural Networks',
        'description' => 'Explore CNNs, RNNs, transformers, and modern neural architectures for vision and NLP.',
        'duration' => '14 Weeks',
        'fee' => '₹11,999',
        'level' => 'Advanced',
        'rating' => '4.9',
        'learners' => '8.7k learners',
        'theme' => 'cover-indigo',
    ],
    [
        'category' => 'Artificial Intelligence',
        'name' => 'Generative AI & Prompt Engineering',
        'description' => 'Design effective prompts, retrieval-augmented workflows, and responsible AI apps.',
        'duration' => '8 Weeks',
        'fee' => '₹7,999',
        'level' => 'Beginner',
        'rating' => '4.8',
        'learners' => '19.1k learners',
        'theme' => 'cover-blue',
    ],
    // Cloud Computing
    [
        'category' => 'Cloud Computing',
        'name' => 'AWS Cloud Practitioner & Solutions',
        'description' => 'Architect scalable cloud infrastructure with EC2, S3, IAM, RDS, and serverless.',
        'duration' => '10 Weeks',
        'fee' => '₹8,499',
        'level' => 'Intermediate',
        'rating' => '4.8',
        'learners' => '13.2k learners',
        'theme' => 'cover-teal',
    ],
    [
        'category' => 'Cloud Computing',
        'name' => 'Microsoft Azure Fundamentals',
        'description' => 'Learn cloud concepts, Azure compute, storage, networking, and cloud governance.',
        'duration' => '8 Weeks',
        'fee' => '₹7,499',
        'level' => 'Beginner',
        'rating' => '4.7',
        'learners' => '8.3k learners',
        'theme' => 'cover-blue',
    ],
    [
        'category' => 'Cloud Computing',
        'name' => 'DevOps, Docker & Kubernetes',
        'description' => 'Automate CI/CD pipelines, containerize applications, and orchestrate clusters.',
        'duration' => '12 Weeks',
        'fee' => '₹9,999',
        'level' => 'Advanced',
        'rating' => '4.9',
        'learners' => '10.6k learners',
        'theme' => 'cover-purple',
    ],
    // Cybersecurity
    [
        'category' => 'Cybersecurity',
        'name' => 'Ethical Hacking & Penetration Testing',
        'description' => 'Identify vulnerabilities, perform authorized security assessments, and secure systems.',
        'duration' => '12 Weeks',
        'fee' => '₹9,999',
        'level' => 'Intermediate',
        'rating' => '4.9',
        'learners' => '12.1k learners',
        'theme' => 'cover-indigo',
    ],
    [
        'category' => 'Cybersecurity',
        'name' => 'Network Security & Defense',
        'description' => 'Configure firewalls, IDS/IPS, VPNs, and monitor network traffic for active threats.',
        'duration' => '8 Weeks',
        'fee' => '₹6,999',
        'level' => 'Beginner',
        'rating' => '4.7',
        'learners' => '7.5k learners',
        'theme' => 'cover-teal',
    ],
    [
        'category' => 'Cybersecurity',
        'name' => 'Web Application Security',
        'description' => 'Defend against OWASP Top 10 risks including XSS, CSRF, SQLi, and broken auth.',
        'duration' => '10 Weeks',
        'fee' => '₹7,999',
        'level' => 'Intermediate',
        'rating' => '4.8',
        'learners' => '9.2k learners',
        'theme' => 'cover-purple',
    ],
];

$categories = [
    'All',
    'Programming',
    'Web Development',
    'Data Science',
    'Artificial Intelligence',
    'Cloud Computing',
    'Cybersecurity',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduNova — Start Your Learning Journey</title>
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

      <button
        type="button"
        class="nav-toggle"
        id="navToggle"
        aria-label="Toggle navigation menu"
        aria-expanded="false"
        aria-controls="navLinks"
      >
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>

      <ul class="nav-links" id="navLinks">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="#courses">Explore Courses</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
        <?php if ($student !== null): ?>
          <li><a href="dashboard.php" class="btn btn-secondary btn-sm">My Dashboard</a></li>
          <li><a href="logout.php" class="nav-muted-link">Log Out</a></li>
        <?php else: ?>
          <li><a href="login.php" class="nav-login-link">Log In</a></li>
          <li><a href="register.php" class="btn btn-primary btn-sm">Join for Free</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </header>

  <main>
    <!-- Coursera-Style Split Hero -->
    <section class="hero-coursera">
      <div class="container hero-coursera-grid">
        <div class="hero-copy">
          <span class="hero-eyebrow">18+ Job-Ready Programs &middot; Verified Enrollment</span>
          <h1>Start Your Learning Journey</h1>
          <p>
            Build in-demand skills with structured courses in Programming, Web Development,
            Data Science, AI, Cloud Computing, and Cybersecurity. Create your student account,
            enroll online, and manage all your courses from your personal dashboard.
          </p>
          <div class="hero-actions">
            <a href="enrollment.php" class="btn btn-primary">Enroll Now</a>
            <?php if ($student !== null): ?>
              <a href="dashboard.php" class="btn btn-secondary">Go to My Dashboard</a>
            <?php else: ?>
              <a href="#courses" class="btn btn-secondary">Browse 18 Courses</a>
            <?php endif; ?>
          </div>
          <div class="hero-trust-row">
            <span><strong>4.8/5</strong> Average Rating</span>
            <span><strong>6</strong> Career Tracks</span>
            <span><strong>Instant</strong> Digital Receipt</span>
          </div>
        </div>

        <div class="hero-showcase" aria-label="Featured learning tracks">
          <div class="showcase-card">
            <div class="showcase-top">
              <span class="showcase-pill">Most Popular Track</span>
              <span class="showcase-rating">★ 4.9</span>
            </div>
            <h2>Full Stack &amp; Cloud Career Path</h2>
            <p>From HTML5, CSS3 &amp; JavaScript to PHP REST APIs and cloud databases.</p>
            <div class="showcase-chips">
              <span>HTML5 &amp; CSS3</span>
              <span>JavaScript</span>
              <span>PHP &amp; Supabase</span>
              <span>Cloud Security</span>
            </div>
            <div class="showcase-footer">
              <div>
                <small>Starting from</small>
                <strong>₹4,499</strong>
              </div>
              <a href="enrollment.php?category=Web%20Development&course=Full%20Stack%20Web%20Development" class="btn btn-primary btn-sm">
                Enroll Track
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Domain Strip -->
    <section class="domain-strip" aria-label="Career domains">
      <div class="container domain-strip-inner">
        <span>Learn skills from top domains:</span>
        <div class="domain-names">
          <strong>Programming</strong>
          <strong>Web Development</strong>
          <strong>Data Science</strong>
          <strong>Artificial Intelligence</strong>
          <strong>Cloud Computing</strong>
          <strong>Cybersecurity</strong>
        </div>
      </div>
    </section>

    <!-- Interactive Course Catalog -->
    <section class="section" id="courses">
      <div class="container">
        <div class="catalog-header">
          <div>
            <span class="section-tag">Course Catalog</span>
            <h2>Explore Our Popular Courses</h2>
            <p>Filter by domain and click Enroll Now to register with your student account.</p>
          </div>
        </div>

        <div class="category-tabs" role="tablist" aria-label="Filter courses by category" id="categoryTabs">
          <?php foreach ($categories as $idx => $cat): ?>
            <button
              type="button"
              role="tab"
              class="category-tab<?= $idx === 0 ? ' active' : '' ?>"
              aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
              data-category="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"
            >
              <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="courses-grid" id="coursesGrid">
          <?php foreach ($allCourses as $course): ?>
            <?php
              $enrollUrl = 'enrollment.php?category=' . rawurlencode($course['category'])
                . '&course=' . rawurlencode($course['name']);
            ?>
            <article class="course-card-pro" data-category="<?= htmlspecialchars($course['category'], ENT_QUOTES, 'UTF-8') ?>">
              <div class="course-cover <?= htmlspecialchars($course['theme'], ENT_QUOTES, 'UTF-8') ?>">
                <span class="cover-category"><?= htmlspecialchars($course['category'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="cover-level"><?= htmlspecialchars($course['level'], ENT_QUOTES, 'UTF-8') ?></span>
              </div>

              <div class="course-card-body">
                <div class="course-rating-row">
                  <span class="rating-star">★ <?= htmlspecialchars($course['rating'], ENT_QUOTES, 'UTF-8') ?></span>
                  <span class="learner-count"><?= htmlspecialchars($course['learners'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <h3><?= htmlspecialchars($course['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($course['description'], ENT_QUOTES, 'UTF-8') ?></p>
              </div>

              <div class="course-card-foot">
                <div class="course-meta-pro">
                  <span class="meta-duration"><?= htmlspecialchars($course['duration'], ENT_QUOTES, 'UTF-8') ?></span>
                  <span class="course-fee"><?= htmlspecialchars($course['fee'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <a href="<?= htmlspecialchars($enrollUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary btn-sm" style="width: 100%;">
                  Enroll Now
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Benefits Section -->
    <section class="section section-alt">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Why EduNova</span>
          <h2>Everything You Need to Succeed</h2>
          <p>Designed like the world's leading online learning platforms—simple, transparent, and student-first.</p>
        </div>

        <div class="benefits-grid">
          <div class="benefit-card">
            <div class="benefit-icon" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="16 18 22 12 16 6"></polyline>
                <polyline points="8 6 2 12 8 18"></polyline>
              </svg>
            </div>
            <h3>Hands-On Curriculum</h3>
            <p>Learn by building real projects aligned with current software and cloud industry standards.</p>
          </div>

          <div class="benefit-card">
            <div class="benefit-icon" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                <path d="M7 8h10M7 12h6"></path>
              </svg>
            </div>
            <h3>Personal Dashboard</h3>
            <p>Log in anytime to view all your enrolled courses, Enrollment IDs, and printable receipts.</p>
          </div>

          <div class="benefit-card">
            <div class="benefit-icon" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              </svg>
            </div>
            <h3>Verified Cloud Records</h3>
            <p>Your registration is safely stored in Supabase with an instant unique Enrollment ID.</p>
          </div>

          <div class="benefit-card">
            <div class="benefit-icon" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
              </svg>
            </div>
            <h3>Printable Confirmation</h3>
            <p>Download or print your official course enrollment receipt immediately after submission.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section -->
    <section class="section" id="about">
      <div class="container two-col-grid">
        <div>
          <span class="section-tag">About EduNova</span>
          <h2>Simple, Transparent Course Registration</h2>
          <p>
            EduNova connects ambitious students with structured technical training across six core
            technology tracks. Create a free account, choose your course, and manage your learning
            journey from your personal dashboard.
          </p>
          <ul class="about-list">
            <li><span class="check-dot" aria-hidden="true">✓</span> Clear fee and duration breakdown</li>
            <li><span class="check-dot" aria-hidden="true">✓</span> Open to 10th, 12th, Diploma, UG &amp; PG learners</li>
            <li><span class="check-dot" aria-hidden="true">✓</span> Personal dashboard with instant confirmation receipts</li>
          </ul>
        </div>

        <div class="info-panel">
          <h3>Ready to Reserve Your Seat?</h3>
          <p>
            Log in or create your student account in seconds, then complete your course enrollment form.
          </p>
          <a href="enrollment.php" class="btn btn-secondary">Enroll Now</a>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section class="section section-alt" id="contact">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Get In Touch</span>
          <h2>Admissions &amp; Student Support</h2>
          <p>Have questions about course prerequisites, schedules, or your enrollment status? Reach out to our team.</p>
        </div>

        <div class="contact-cards">
          <div class="contact-card">
            <h3>Email Support</h3>
            <p>admissions@edunova.edu</p>
          </div>
          <div class="contact-card">
            <h3>Helpline Number</h3>
            <p>+91 98765 43210</p>
          </div>
          <div class="contact-card">
            <h3>Campus Address</h3>
            <p>42 Knowledge Park, Bengaluru, Karnataka 560001</p>
          </div>
          <div class="contact-card">
            <h3>Office Hours</h3>
            <p>Monday – Saturday, 9:00 AM – 6:00 PM IST</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand">EduNova Academy</div>
          <p>Empowering students with practical technology education and seamless online course enrollment.</p>
        </div>
        <div>
          <h4>Quick Links</h4>
          <ul class="footer-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="dashboard.php">My Dashboard</a></li>
            <li><a href="enrollment.php">Enroll Now</a></li>
          </ul>
        </div>
        <div>
          <h4>Contact</h4>
          <ul class="footer-links">
            <li>admissions@edunova.edu</li>
            <li>+91 98765 43210</li>
            <li>Bengaluru, India</li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        &copy; <?= date('Y') ?> EduNova Online Course Enrollment System. All rights reserved.
      </div>
    </div>
  </footer>

  <script src="js/script.js"></script>
</body>
</html>
