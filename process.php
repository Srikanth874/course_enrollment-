<?php
/**
 * EduNova — Online Course Enrollment System
 * Backend Form Processor & Supabase Integration
 */
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db_connect.php';

$student = requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: enrollment.php');
    exit;
}

/**
 * Redirect back to the enrollment form with error messages and preserved input.
 *
 * @param array<int, string> $errors
 * @param array<string, mixed> $oldInput
 */
function redirectWithErrors(array $errors, array $oldInput): never
{
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old'] = $oldInput;
    header('Location: enrollment.php', true, 303);
    exit;
}

// 1. CSRF & Duplicate Submission Nonce Verification
$submittedCsrf = (string) ($_POST['csrf_token'] ?? '');
$sessionCsrf = (string) ($_SESSION['csrf_token'] ?? '');
if ($submittedCsrf === '' || $sessionCsrf === '' || !hash_equals($sessionCsrf, $submittedCsrf)) {
    redirectWithErrors(['Security token expired or invalid. Please submit the form again.'], $_POST);
}

$submittedNonce = (string) ($_POST['form_nonce'] ?? '');
$sessionNonce = (string) ($_SESSION['form_nonce'] ?? '');
if ($submittedNonce === '' || $sessionNonce === '' || !hash_equals($sessionNonce, $submittedNonce)) {
    redirectWithErrors(['This form has already been submitted or your session expired.'], []);
}

// 2. Canonical Course Catalog (Server-side source of truth for duration & fee)
$courseCatalog = [
    'Programming' => [
        'Python Programming Mastery' => ['duration' => '8 Weeks', 'fee' => 4999.00],
        'Java & OOP Fundamentals' => ['duration' => '10 Weeks', 'fee' => 5999.00],
        'C++ Data Structures & Algorithms' => ['duration' => '12 Weeks', 'fee' => 6999.00],
    ],
    'Web Development' => [
        'Full Stack Web Development' => ['duration' => '16 Weeks', 'fee' => 9999.00],
        'Modern Frontend Engineering' => ['duration' => '8 Weeks', 'fee' => 5499.00],
        'PHP & Cloud Backend Systems' => ['duration' => '10 Weeks', 'fee' => 6499.00],
    ],
    'Data Science' => [
        'Data Science & Analytics' => ['duration' => '14 Weeks', 'fee' => 8999.00],
        'SQL & Business Intelligence' => ['duration' => '6 Weeks', 'fee' => 4499.00],
        'Applied Statistics with Python' => ['duration' => '10 Weeks', 'fee' => 6999.00],
    ],
    'Artificial Intelligence' => [
        'Machine Learning Foundations' => ['duration' => '12 Weeks', 'fee' => 9499.00],
        'Deep Learning & Neural Networks' => ['duration' => '14 Weeks', 'fee' => 11999.00],
        'Generative AI & Prompt Engineering' => ['duration' => '8 Weeks', 'fee' => 7999.00],
    ],
    'Cloud Computing' => [
        'AWS Cloud Practitioner & Solutions' => ['duration' => '10 Weeks', 'fee' => 8499.00],
        'Microsoft Azure Fundamentals' => ['duration' => '8 Weeks', 'fee' => 7499.00],
        'DevOps, Docker & Kubernetes' => ['duration' => '12 Weeks', 'fee' => 9999.00],
    ],
    'Cybersecurity' => [
        'Ethical Hacking & Penetration Testing' => ['duration' => '12 Weeks', 'fee' => 9999.00],
        'Network Security & Defense' => ['duration' => '8 Weeks', 'fee' => 6999.00],
        'Web Application Security' => ['duration' => '10 Weeks', 'fee' => 7999.00],
    ],
];

// 3. Collect & Trim Inputs
$fullName = trim((string) ($_POST['full_name'] ?? ''));
$dob = trim((string) ($_POST['date_of_birth'] ?? ''));
$gender = trim((string) ($_POST['gender'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$mobile = trim((string) ($_POST['mobile'] ?? ''));
$address = trim((string) ($_POST['address'] ?? ''));
$city = trim((string) ($_POST['city'] ?? ''));
$state = trim((string) ($_POST['state'] ?? ''));
$pincode = trim((string) ($_POST['pincode'] ?? ''));
$qualification = trim((string) ($_POST['qualification'] ?? ''));
$institution = trim((string) ($_POST['institution'] ?? ''));
$passingYear = trim((string) ($_POST['passing_year'] ?? ''));
$percentage = trim((string) ($_POST['percentage'] ?? ''));
$courseCategory = trim((string) ($_POST['course_category'] ?? ''));
$courseName = trim((string) ($_POST['course_name'] ?? ''));

// 4. Server-Side Validation
$errors = [];

if (strlen($fullName) < 2 || strlen($fullName) > 100) {
    $errors[] = 'Full Name must be between 2 and 100 characters.';
}

$dobDate = DateTime::createFromFormat('Y-m-d', $dob);
if (!$dobDate || $dobDate->format('Y-m-d') !== $dob || $dobDate >= new DateTime('today')) {
    $errors[] = 'Please enter a valid Date of Birth in the past.';
}

if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
    $errors[] = 'Please select a valid Gender.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid Email Address.';
}

if (!preg_match('/^\d{10}$/', $mobile)) {
    $errors[] = 'Mobile Number must be exactly 10 digits.';
}

if ($address === '' || strlen($address) > 300) {
    $errors[] = 'Please enter your Complete Address (maximum 300 characters).';
}

if ($city === '' || strlen($city) > 80) {
    $errors[] = 'Please enter a valid City.';
}

if ($state === '' || strlen($state) > 80) {
    $errors[] = 'Please enter a valid State.';
}

if (!preg_match('/^\d{6}$/', $pincode)) {
    $errors[] = 'PIN Code must be exactly 6 digits.';
}

$allowedQualifications = ['10th', '12th', 'Diploma', 'Undergraduate', 'Postgraduate'];
if (!in_array($qualification, $allowedQualifications, true)) {
    $errors[] = 'Please select a valid Highest Qualification.';
}

if ($institution === '' || strlen($institution) > 150) {
    $errors[] = 'Please enter your Institution Name.';
}

$maxPassingYear = (int) date('Y') + 4;
if (!preg_match('/^\d{4}$/', $passingYear) || (int) $passingYear < 1975 || (int) $passingYear > $maxPassingYear) {
    $errors[] = "Passing Year must be a 4-digit year between 1975 and {$maxPassingYear}.";
}

if (!is_numeric($percentage) || (float) $percentage <= 0 || (float) $percentage > 100) {
    $errors[] = 'Percentage / CGPA must be a valid number between 1 and 100.';
}

if (!isset($courseCatalog[$courseCategory][$courseName])) {
    $errors[] = 'Please select a valid Course Category and Course Name.';
}

if (!empty($errors)) {
    redirectWithErrors($errors, $_POST);
}

// 5. Generate Unique Enrollment ID & Authoritative Course Metadata
$courseMeta = $courseCatalog[$courseCategory][$courseName];
$courseDuration = $courseMeta['duration'];
$courseFee = $courseMeta['fee'];

$randomSuffix = strtoupper(bin2hex(random_bytes(3)));
$enrollmentId = 'ENR-' . date('Y') . '-' . $randomSuffix;
$enrollmentDateIso = gmdate('c');
$enrollmentDateDisplay = date('d M Y, h:i A');

// 6. Insert Record into Supabase
$record = [
    'enrollment_id' => $enrollmentId,
    'full_name' => $fullName,
    'date_of_birth' => $dob,
    'gender' => $gender,
    'email' => strtolower($email),
    'mobile' => $mobile,
    'address' => $address,
    'city' => $city,
    'state' => $state,
    'pincode' => $pincode,
    'qualification' => $qualification,
    'institution' => $institution,
    'passing_year' => (int) $passingYear,
    'percentage' => $percentage,
    'course_category' => $courseCategory,
    'course_name' => $courseName,
    'course_duration' => $courseDuration,
    'course_fee' => $courseFee,
    'enrollment_date' => $enrollmentDateIso,
];

$insertResult = supabaseInsert('enrollments', $record);

if (!$insertResult['success']) {
    redirectWithErrors(
        ['Unable to complete enrollment: ' . $insertResult['error']],
        $_POST
    );
}

// 7. Invalidate One-Time Nonce & Store Confirmation Data
unset($_SESSION['form_nonce']);
$_SESSION['confirmation'] = [
    'enrollment_id' => $enrollmentId,
    'full_name' => $fullName,
    'email' => strtolower($email),
    'mobile' => $mobile,
    'course_category' => $courseCategory,
    'course_name' => $courseName,
    'course_duration' => $courseDuration,
    'course_fee' => '₹' . number_format($courseFee, 2),
    'enrollment_date' => $enrollmentDateDisplay,
];

header('Location: confirmation.php', true, 303);
exit;
