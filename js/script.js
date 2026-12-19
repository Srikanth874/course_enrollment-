/**
 * EduNova — Online Course Enrollment System
 * Dynamic Course Selection, Validation, and UI Interactions
 */

(function () {
  'use strict';

  // ==========================================================
  // 1. Course Catalog Data (6 Categories)
  // ==========================================================
  const COURSE_CATALOG = {
    'Programming': [
      {
        name: 'Python Programming Mastery',
        duration: '8 Weeks',
        fee: 4999,
        level: 'Beginner to Intermediate',
        description: 'Master Python syntax, data structures, OOP, file handling, and real-world automation scripts.'
      },
      {
        name: 'Java & OOP Fundamentals',
        duration: '10 Weeks',
        fee: 5999,
        level: 'Beginner to Intermediate',
        description: 'Build strong object-oriented foundations with Java collections, exception handling, and JDBC.'
      },
      {
        name: 'C++ Data Structures & Algorithms',
        duration: '12 Weeks',
        fee: 6999,
        level: 'Intermediate',
        description: 'Strengthen problem-solving skills with trees, graphs, dynamic programming, and complexity analysis.'
      }
    ],
    'Web Development': [
      {
        name: 'Full Stack Web Development',
        duration: '16 Weeks',
        fee: 9999,
        level: 'Comprehensive',
        description: 'Learn semantic HTML5, modern CSS3, vanilla JavaScript, PHP backends, and cloud databases.'
      },
      {
        name: 'Modern Frontend Engineering',
        duration: '8 Weeks',
        fee: 5499,
        level: 'Beginner to Intermediate',
        description: 'Design responsive interfaces, accessible forms, CSS Grid/Flexbox layouts, and interactive JS.'
      },
      {
        name: 'PHP & Cloud Backend Systems',
        duration: '10 Weeks',
        fee: 6499,
        level: 'Intermediate',
        description: 'Build secure REST APIs, form processors, and Supabase-backed web applications in PHP.'
      }
    ],
    'Data Science': [
      {
        name: 'Data Science & Analytics',
        duration: '14 Weeks',
        fee: 8999,
        level: 'Intermediate',
        description: 'Clean, analyze, and visualize datasets using Python, Pandas, NumPy, and storytelling dashboards.'
      },
      {
        name: 'SQL & Business Intelligence',
        duration: '6 Weeks',
        fee: 4499,
        level: 'Beginner',
        description: 'Write complex SQL queries, joins, window functions, and build actionable KPI reports.'
      },
      {
        name: 'Applied Statistics with Python',
        duration: '10 Weeks',
        fee: 6999,
        level: 'Intermediate',
        description: 'Understand probability, hypothesis testing, regression models, and experimental design.'
      }
    ],
    'Artificial Intelligence': [
      {
        name: 'Machine Learning Foundations',
        duration: '12 Weeks',
        fee: 9499,
        level: 'Intermediate',
        description: 'Train supervised and unsupervised models, evaluate metrics, and deploy predictive pipelines.'
      },
      {
        name: 'Deep Learning & Neural Networks',
        duration: '14 Weeks',
        fee: 11999,
        level: 'Advanced',
        description: 'Explore CNNs, RNNs, transformers, and modern neural architectures for vision and NLP.'
      },
      {
        name: 'Generative AI & Prompt Engineering',
        duration: '8 Weeks',
        fee: 7999,
        level: 'Beginner to Intermediate',
        description: 'Design effective prompts, retrieval-augmented workflows, and responsible AI applications.'
      }
    ],
    'Cloud Computing': [
      {
        name: 'AWS Cloud Practitioner & Solutions',
        duration: '10 Weeks',
        fee: 8499,
        level: 'Intermediate',
        description: 'Architect scalable cloud infrastructure with EC2, S3, IAM, RDS, and serverless services.'
      },
      {
        name: 'Microsoft Azure Fundamentals',
        duration: '8 Weeks',
        fee: 7499,
        level: 'Beginner',
        description: 'Learn cloud concepts, Azure compute, storage, networking, and cloud governance.'
      },
      {
        name: 'DevOps, Docker & Kubernetes',
        duration: '12 Weeks',
        fee: 9999,
        level: 'Advanced',
        description: 'Automate CI/CD pipelines, containerize applications, and orchestrate clusters with Kubernetes.'
      }
    ],
    'Cybersecurity': [
      {
        name: 'Ethical Hacking & Penetration Testing',
        duration: '12 Weeks',
        fee: 9999,
        level: 'Intermediate',
        description: 'Identify vulnerabilities, perform authorized security assessments, and secure systems.'
      },
      {
        name: 'Network Security & Defense',
        duration: '8 Weeks',
        fee: 6999,
        level: 'Beginner to Intermediate',
        description: 'Configure firewalls, IDS/IPS, VPNs, and monitor network traffic for threats.'
      },
      {
        name: 'Web Application Security',
        duration: '10 Weeks',
        fee: 7999,
        level: 'Intermediate',
        description: 'Defend against OWASP Top 10 risks including XSS, CSRF, SQL injection, and broken auth.'
      }
    ]
  };

  function formatINR(amount) {
    return '₹' + Number(amount).toLocaleString('en-IN');
  }

  // ==========================================================
  // 2. Mobile Navigation Toggle
  // ==========================================================
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');

  if (navToggle && navLinks) {
    navToggle.addEventListener('click', function () {
      const isOpen = navLinks.classList.toggle('open');
      navToggle.setAttribute('aria-expanded', String(isOpen));
    });
  }

  // ==========================================================
  // 3. Print Confirmation Button (confirmation.php)
  // ==========================================================
  const printBtn = document.getElementById('printConfirmationBtn');
  if (printBtn) {
    printBtn.addEventListener('click', function () {
      window.print();
    });
  }

  // ==========================================================
  // 3b. Home Page Category Filter Tabs (index.php)
  // ==========================================================
  const categoryTabs = document.getElementById('categoryTabs');
  const coursesGrid = document.getElementById('coursesGrid');
  if (categoryTabs && coursesGrid) {
    const tabs = categoryTabs.querySelectorAll('.category-tab');
    const cards = coursesGrid.querySelectorAll('.course-card-pro');

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        const selected = tab.dataset.category || 'All';

        tabs.forEach(function (t) {
          t.classList.remove('active');
          t.setAttribute('aria-selected', 'false');
        });
        tab.classList.add('active');
        tab.setAttribute('aria-selected', 'true');

        cards.forEach(function (card) {
          if (selected === 'All' || card.dataset.category === selected) {
            card.classList.remove('is-hidden');
          } else {
            card.classList.add('is-hidden');
          }
        });
      });
    });
  }

  // ==========================================================
  // 4. Dynamic Course Selection & Form Validation (enrollment.php)
  // ==========================================================
  const form = document.getElementById('enrollmentForm');
  if (!form) {
    return;
  }

  const categorySelect = document.getElementById('course_category');
  const courseSelect = document.getElementById('course_name');
  const durationInput = document.getElementById('course_duration');
  const feeDisplayInput = document.getElementById('course_fee_display');
  const feeHiddenInput = document.getElementById('course_fee');
  const previewCard = document.getElementById('coursePreviewCard');
  const previewTitle = document.getElementById('previewTitle');
  const previewLevel = document.getElementById('previewLevel');
  const previewDesc = document.getElementById('previewDesc');
  const submitBtn = document.getElementById('submitBtn');

  let isSubmitting = false;

  function clearCourseDetails() {
    durationInput.value = '';
    feeDisplayInput.value = '';
    feeHiddenInput.value = '';
    if (previewCard) {
      previewCard.classList.remove('visible');
    }
  }

  function populateCourses(selectedCategory, preselectedCourse) {
    courseSelect.innerHTML = '';

    const defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.textContent = selectedCategory
      ? '-- Select a Course --'
      : '-- Select Category First --';
    courseSelect.appendChild(defaultOption);

    clearCourseDetails();

    if (!selectedCategory || !COURSE_CATALOG[selectedCategory]) {
      courseSelect.disabled = true;
      return;
    }

    courseSelect.disabled = false;
    const courses = COURSE_CATALOG[selectedCategory];

    courses.forEach(function (course) {
      const option = document.createElement('option');
      option.value = course.name;
      option.textContent = `${course.name} (${course.duration} — ${formatINR(course.fee)})`;
      if (preselectedCourse && preselectedCourse === course.name) {
        option.selected = true;
      }
      courseSelect.appendChild(option);
    });

    if (preselectedCourse) {
      updateCourseDetails(selectedCategory, preselectedCourse);
    }
  }

  function updateCourseDetails(selectedCategory, selectedCourseName) {
    clearCourseDetails();
    if (!selectedCategory || !selectedCourseName || !COURSE_CATALOG[selectedCategory]) {
      return;
    }

    const match = COURSE_CATALOG[selectedCategory].find(function (c) {
      return c.name === selectedCourseName;
    });

    if (!match) {
      return;
    }

    durationInput.value = match.duration;
    feeDisplayInput.value = formatINR(match.fee);
    feeHiddenInput.value = String(match.fee);

    if (previewCard && previewTitle && previewLevel && previewDesc) {
      previewTitle.textContent = `${match.name} — ${match.duration} (${formatINR(match.fee)})`;
      previewLevel.textContent = match.level;
      previewDesc.textContent = match.description;
      previewCard.classList.add('visible');
    }
  }

  categorySelect.addEventListener('change', function () {
    populateCourses(categorySelect.value, '');
    validateField(categorySelect);
    clearFieldError(courseSelect);
  });

  courseSelect.addEventListener('change', function () {
    updateCourseDetails(categorySelect.value, courseSelect.value);
    validateField(courseSelect);
  });

  // Pre-fill category & course from URL query parameters or PHP old value
  const urlParams = new URLSearchParams(window.location.search);
  const initialCategory = categorySelect.dataset.selected || urlParams.get('category') || '';
  const initialCourse = courseSelect.dataset.selected || urlParams.get('course') || '';

  if (initialCategory && COURSE_CATALOG[initialCategory]) {
    categorySelect.value = initialCategory;
    populateCourses(initialCategory, initialCourse);
  } else {
    populateCourses('', '');
  }

  // ==========================================================
  // 5. Friendly Field Validation (on blur/change, clear on input)
  // ==========================================================
  function showFieldError(field, message) {
    const container = field.closest('.field');
    if (!container) return;
    field.classList.add('is-invalid');
    field.classList.remove('is-valid');
    field.setAttribute('aria-invalid', 'true');
    container.classList.add('has-error');

    const errorEl = container.querySelector('.error-msg');
    if (errorEl) {
      errorEl.textContent = message;
      field.setAttribute('aria-describedby', errorEl.id);
    }
  }

  function clearFieldError(field) {
    const container = field.closest('.field');
    if (!container) return;
    field.classList.remove('is-invalid');
    field.removeAttribute('aria-invalid');
    container.classList.remove('has-error');
  }

  function markFieldValid(field) {
    clearFieldError(field);
    if (field.value.trim() !== '') {
      field.classList.add('is-valid');
    }
  }

  function getCustomErrorMessage(field) {
    const value = field.value.trim();
    const id = field.id;

    if (field.hasAttribute('required') && value === '') {
      return 'This field is required.';
    }

    if (id === 'full_name' && value.length < 2) {
      return 'Please enter your full name (at least 2 characters).';
    }

    if (id === 'date_of_birth' && value !== '') {
      const dob = new Date(value);
      const today = new Date();
      if (isNaN(dob.getTime()) || dob >= today) {
        return 'Please enter a valid date of birth in the past.';
      }
    }

    if (id === 'email' && value !== '') {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
      if (!emailRegex.test(value)) {
        return 'Enter a valid email address (e.g., student@example.com).';
      }
    }

    if (id === 'mobile' && value !== '') {
      if (!/^\d{10}$/.test(value)) {
        return 'Enter a valid 10-digit mobile number.';
      }
    }

    if (id === 'pincode' && value !== '') {
      if (!/^\d{6}$/.test(value)) {
        return 'Enter a valid 6-digit PIN code.';
      }
    }

    if (id === 'passing_year' && value !== '') {
      const year = Number(value);
      const maxYear = new Date().getFullYear() + 4;
      if (!/^\d{4}$/.test(value) || year < 1975 || year > maxYear) {
        return `Enter a valid 4-digit passing year (1975–${maxYear}).`;
      }
    }

    if (id === 'percentage' && value !== '') {
      const num = parseFloat(value);
      if (isNaN(num) || num <= 0 || num > 100) {
        return 'Enter a valid Percentage (1–100) or CGPA (up to 10).';
      }
    }

    if (!field.checkValidity()) {
      return field.validationMessage || 'Please enter a valid value.';
    }

    return '';
  }

  function validateField(field) {
    if (field.disabled || field.type === 'hidden' || field.readOnly) {
      return true;
    }

    const msg = getCustomErrorMessage(field);
    if (msg !== '') {
      showFieldError(field, msg);
      return false;
    }

    markFieldValid(field);
    return true;
  }

  function validateGender() {
    const radios = form.querySelectorAll('input[name="gender"]');
    const checked = Array.from(radios).some(function (r) {
      return r.checked;
    });
    const container = radios[0] ? radios[0].closest('.field') : null;
    if (!container) return true;

    if (!checked) {
      container.classList.add('has-error');
      const err = container.querySelector('.error-msg');
      if (err) err.textContent = 'Please select your gender.';
      return false;
    }

    container.classList.remove('has-error');
    return true;
  }

  const interactiveFields = form.querySelectorAll(
    'input:not([type="hidden"]):not([type="radio"]):not([readonly]), select, textarea'
  );

  interactiveFields.forEach(function (field) {
    field.addEventListener('blur', function () {
      if (field.value.trim() !== '' || field.classList.contains('is-invalid')) {
        validateField(field);
      }
    });

    field.addEventListener('input', function () {
      if (field.classList.contains('is-invalid')) {
        const msg = getCustomErrorMessage(field);
        if (msg === '') {
          markFieldValid(field);
        }
      }
    });
  });

  form.querySelectorAll('input[name="gender"]').forEach(function (radio) {
    radio.addEventListener('change', validateGender);
  });

  // ==========================================================
  // 6. Submit Handler & Duplicate Submission Prevention
  // ==========================================================
  form.addEventListener('submit', function (e) {
    if (isSubmitting) {
      e.preventDefault();
      return;
    }

    let firstInvalid = null;
    let allValid = true;

    interactiveFields.forEach(function (field) {
      const ok = validateField(field);
      if (!ok) {
        allValid = false;
        if (!firstInvalid) {
          firstInvalid = field;
        }
      }
    });

    if (!validateGender()) {
      allValid = false;
      if (!firstInvalid) {
        firstInvalid = form.querySelector('input[name="gender"]');
      }
    }

    if (!allValid) {
      e.preventDefault();
      if (firstInvalid) {
        firstInvalid.focus();
      }
      return;
    }

    // Prevent accidental double submission
    isSubmitting = true;
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Submitting Enrollment...';
    }
  });
})();
