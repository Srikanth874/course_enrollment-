<?php
/**
 * EduNova — Online Course Enrollment System
 * Student Enrollment Form Page (Requires Login)
 */
require_once __DIR__ . '/auth.php';
$student = requireLogin();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if (empty($_SESSION['form_nonce'])) {
    $_SESSION['form_nonce'] = bin2hex(random_bytes(16));
}

$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);

function oldValue(array $old, string $key, string $default = ''): string
{
    return htmlspecialchars((string) ($old[$key] ?? $default), ENT_QUOTES, 'UTF-8');
}

$selectedCategory = oldValue($old, 'course_category', (string) ($_GET['category'] ?? ''));
$selectedCourse = oldValue($old, 'course_name', (string) ($_GET['course'] ?? ''));
$selectedGender = (string) ($old['gender'] ?? '');
$selectedQualification = (string) ($old['qualification'] ?? '');
$defaultFullName = $student['full_name'] ?? '';
$defaultEmail = $student['email'] ?? '';

$categories = [
    'Programming',
    'Web Development',
    'Data Science',
    'Artificial Intelligence',
    'Cloud Computing',
    'Cybersecurity',
];

$qualifications = [
    '10th',
    '12th',
    'Diploma',
    'Undergraduate',
    'Postgraduate',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Enrollment Form — EduNova</title>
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
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="dashboard.php">My Dashboard</a></li>
        <li><a href="logout.php" class="btn btn-secondary btn-sm">Log Out</a></li>
      </ul>
    </div>
  </header>

  <section class="page-banner">
    <div class="container">
      <h1>Student Course Enrollment</h1>
      <p>Complete all four sections below to register for your chosen program.</p>
    </div>
  </section>

  <main class="container form-wrapper">
    <?php if (!empty($errors)): ?>
      <div class="alert alert-error" role="alert" aria-live="assertive">
        <strong>Please fix the following before submitting:</strong>
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form
      id="enrollmentForm"
      class="enrollment-form"
      action="process.php"
      method="POST"
      novalidate
    >
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="form_nonce" value="<?= htmlspecialchars($_SESSION['form_nonce'], ENT_QUOTES, 'UTF-8') ?>">

      <!-- Section A: Personal Details -->
      <fieldset class="form-section">
        <legend>
          <span class="section-badge" aria-hidden="true">A</span>
          Personal Details
        </legend>

        <div class="form-grid">
          <div class="field field-full">
            <label for="full_name">Full Name <span class="required-star" aria-hidden="true">*</span></label>
            <input
              type="text"
              id="full_name"
              name="full_name"
              required
              minlength="2"
              maxlength="100"
              autocomplete="name"
              placeholder="e.g., Aarav Sharma"
              value="<?= oldValue($old, 'full_name', $defaultFullName) ?>"
            >
            <span id="full_name_error" class="error-msg"></span>
          </div>

          <div class="field">
            <label for="date_of_birth">Date of Birth <span class="required-star" aria-hidden="true">*</span></label>
            <input
              type="date"
              id="date_of_birth"
              name="date_of_birth"
              required
              max="<?= date('Y-m-d', strtotime('-1 day')) ?>"
              autocomplete="bday"
              value="<?= oldValue($old, 'date_of_birth') ?>"
            >
            <span id="dob_error" class="error-msg"></span>
          </div>

          <div class="field">
            <span class="field-label">Gender <span class="required-star" aria-hidden="true">*</span></span>
            <div class="radio-group" role="radiogroup" aria-label="Gender">
              <?php foreach (['Male', 'Female', 'Other'] as $genderOption): ?>
                <label class="radio-option">
                  <input
                    type="radio"
                    name="gender"
                    value="<?= $genderOption ?>"
                    <?= $selectedGender === $genderOption ? 'checked' : '' ?>
                    required
                  >
                  <span><?= $genderOption ?></span>
                </label>
              <?php endforeach; ?>
            </div>
            <span id="gender_error" class="error-msg"></span>
          </div>
        </div>
      </fieldset>

      <!-- Section B: Contact Information -->
      <fieldset class="form-section">
        <legend>
          <span class="section-badge" aria-hidden="true">B</span>
          Contact Information
        </legend>

        <div class="form-grid">
          <div class="field">
            <label for="email">Email Address <span class="required-star" aria-hidden="true">*</span></label>
            <span class="hint">Confirmation details will be linked to this email.</span>
            <input
              type="email"
              id="email"
              name="email"
              required
              autocomplete="email"
              autocorrect="off"
              autocapitalize="none"
              spellcheck="false"
              placeholder="you@example.com"
              value="<?= oldValue($old, 'email', $defaultEmail) ?>"
            >
            <span id="email_error" class="error-msg"></span>
          </div>

          <div class="field">
            <label for="mobile">Mobile Number <span class="required-star" aria-hidden="true">*</span></label>
            <span class="hint">10-digit mobile number without spaces or country code.</span>
            <input
              type="tel"
              id="mobile"
              name="mobile"
              required
              inputmode="numeric"
              pattern="\d{10}"
              maxlength="10"
              autocomplete="tel-national"
              placeholder="9876543210"
              value="<?= oldValue($old, 'mobile') ?>"
            >
            <span id="mobile_error" class="error-msg"></span>
          </div>

          <div class="field field-full">
            <label for="address">Complete Address <span class="required-star" aria-hidden="true">*</span></label>
            <textarea
              id="address"
              name="address"
              required
              maxlength="300"
              autocomplete="street-address"
              placeholder="House/Flat No., Street, Locality"
            ><?= oldValue($old, 'address') ?></textarea>
            <span id="address_error" class="error-msg"></span>
          </div>

          <div class="field">
            <label for="city">City <span class="required-star" aria-hidden="true">*</span></label>
            <input
              type="text"
              id="city"
              name="city"
              required
              maxlength="80"
              autocomplete="address-level2"
              placeholder="e.g., Bengaluru"
              value="<?= oldValue($old, 'city') ?>"
            >
            <span id="city_error" class="error-msg"></span>
          </div>

          <div class="field">
            <label for="state">State <span class="required-star" aria-hidden="true">*</span></label>
            <input
              type="text"
              id="state"
              name="state"
              required
              maxlength="80"
              autocomplete="address-level1"
              placeholder="e.g., Karnataka"
              value="<?= oldValue($old, 'state') ?>"
            >
            <span id="state_error" class="error-msg"></span>
          </div>

          <div class="field">
            <label for="pincode">PIN Code <span class="required-star" aria-hidden="true">*</span></label>
            <span class="hint">6-digit postal PIN code.</span>
            <input
              type="text"
              id="pincode"
              name="pincode"
              required
              inputmode="numeric"
              pattern="\d{6}"
              maxlength="6"
              autocomplete="postal-code"
              placeholder="560001"
              value="<?= oldValue($old, 'pincode') ?>"
            >
            <span id="pincode_error" class="error-msg"></span>
          </div>
        </div>
      </fieldset>

      <!-- Section C: Educational Qualification -->
      <fieldset class="form-section">
        <legend>
          <span class="section-badge" aria-hidden="true">C</span>
          Educational Qualification
        </legend>

        <div class="form-grid">
          <div class="field">
            <label for="qualification">Highest Qualification <span class="required-star" aria-hidden="true">*</span></label>
            <select id="qualification" name="qualification" required>
              <option value="">-- Select Qualification --</option>
              <?php foreach ($qualifications as $qual): ?>
                <option value="<?= $qual ?>" <?= $selectedQualification === $qual ? 'selected' : '' ?>>
                  <?= $qual ?>
                </option>
              <?php endforeach; ?>
            </select>
            <span id="qualification_error" class="error-msg"></span>
          </div>

          <div class="field">
            <label for="institution">Institution Name <span class="required-star" aria-hidden="true">*</span></label>
            <input
              type="text"
              id="institution"
              name="institution"
              required
              maxlength="150"
              placeholder="School / College / University Name"
              value="<?= oldValue($old, 'institution') ?>"
            >
            <span id="institution_error" class="error-msg"></span>
          </div>

          <div class="field">
            <label for="passing_year">Passing Year <span class="required-star" aria-hidden="true">*</span></label>
            <input
              type="text"
              id="passing_year"
              name="passing_year"
              required
              inputmode="numeric"
              pattern="\d{4}"
              maxlength="4"
              placeholder="e.g., 2025"
              value="<?= oldValue($old, 'passing_year') ?>"
            >
            <span id="passing_year_error" class="error-msg"></span>
          </div>

          <div class="field">
            <label for="percentage">Percentage / CGPA <span class="required-star" aria-hidden="true">*</span></label>
            <span class="hint">Enter percentage (e.g., 84.5) or CGPA (e.g., 8.6).</span>
            <input
              type="text"
              id="percentage"
              name="percentage"
              required
              maxlength="10"
              placeholder="e.g., 85.4 or 8.7"
              value="<?= oldValue($old, 'percentage') ?>"
            >
            <span id="percentage_error" class="error-msg"></span>
          </div>
        </div>
      </fieldset>

      <!-- Section D: Course Selection -->
      <fieldset class="form-section">
        <legend>
          <span class="section-badge" aria-hidden="true">D</span>
          Course Selection
        </legend>

        <div class="form-grid">
          <div class="field">
            <label for="course_category">Course Category <span class="required-star" aria-hidden="true">*</span></label>
            <select
              id="course_category"
              name="course_category"
              required
              data-selected="<?= $selectedCategory ?>"
            >
              <option value="">-- Select Category --</option>
              <?php foreach ($categories as $category): ?>
                <option value="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>">
                  <?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
            <span id="category_error" class="error-msg"></span>
          </div>

          <div class="field">
            <label for="course_name">Course Name <span class="required-star" aria-hidden="true">*</span></label>
            <select
              id="course_name"
              name="course_name"
              required
              disabled
              data-selected="<?= $selectedCourse ?>"
            >
              <option value="">-- Select Category First --</option>
            </select>
            <span id="course_error" class="error-msg"></span>
          </div>

          <div class="field">
            <label for="course_duration">Course Duration</label>
            <input
              type="text"
              id="course_duration"
              name="course_duration"
              readonly
              placeholder="Auto-filled on course selection"
            >
          </div>

          <div class="field">
            <label for="course_fee_display">Course Fee</label>
            <input
              type="text"
              id="course_fee_display"
              readonly
              placeholder="Auto-filled on course selection"
            >
            <input type="hidden" id="course_fee" name="course_fee" value="">
          </div>

          <div class="course-preview-card" id="coursePreviewCard" aria-live="polite">
            <div class="course-preview-header">
              <h3 class="course-preview-title" id="previewTitle"></h3>
              <span class="course-preview-level" id="previewLevel"></span>
            </div>
            <p class="course-preview-desc" id="previewDesc"></p>
          </div>
        </div>
      </fieldset>

      <div class="form-submit-bar">
        <p class="form-submit-note">All fields marked with <span class="required-star">*</span> are required.</p>
        <button type="submit" id="submitBtn" class="btn btn-primary">Complete Enrollment</button>
      </div>
    </form>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-bottom">
        &copy; <?= date('Y') ?> EduNova Online Course Enrollment System. Need help? Email admissions@edunova.edu
      </div>
    </div>
  </footer>

  <script src="js/script.js"></script>
</body>
</html>
