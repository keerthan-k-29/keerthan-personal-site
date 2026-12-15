<?php
// Server-side validation and processing. No database is used.
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

function posted_text(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function clean_text(string $value): string
{
    return trim(strip_tags($value));
}

$fullName = clean_text(posted_text('full_name'));
$email = posted_text('email');
$phone = clean_text(posted_text('phone'));
$dob = posted_text('dob');
$gender = posted_text('gender');
$address = clean_text(posted_text('address'));
$course = clean_text(posted_text('course'));
$qualification = clean_text(posted_text('qualification'));
$password = posted_text('password');
$errors = [];

if ($fullName === '' || strlen($fullName) < 2 || strlen($fullName) > 80) {
    $errors[] = 'Full name is required and must be between 2 and 80 characters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
    $errors[] = 'Enter a valid email address (up to 120 characters).';
}
$digitsOnly = preg_replace('/\D/', '', $phone);
if (!preg_match('/^\+?[0-9\s()\-]{7,20}$/', $phone) || strlen($digitsOnly) < 7 || strlen($digitsOnly) > 15) {
    $errors[] = 'Enter a valid phone number with 7 to 15 digits.';
}
$birthDate = DateTime::createFromFormat('!Y-m-d', $dob);
$dateIssues = DateTime::getLastErrors();
if (!$birthDate || ($dateIssues !== false && ($dateIssues['warning_count'] > 0 || $dateIssues['error_count'] > 0)) || $birthDate->format('Y-m-d') !== $dob || $dob > date('Y-m-d')) {
    $errors[] = 'Enter a valid date of birth that is not in the future.';
}
$allowedGenders = ['Female', 'Male', 'Non-binary', 'Prefer not to say'];
if (!in_array($gender, $allowedGenders, true)) {
    $errors[] = 'Choose one of the available gender options.';
}
if ($address === '' || strlen($address) > 300) {
    $errors[] = 'Address is required and must be 300 characters or fewer.';
}
if ($course === '' || strlen($course) > 100) {
    $errors[] = 'Course / department is required and must be 100 characters or fewer.';
}
if ($qualification === '' || strlen($qualification) > 100) {
    $errors[] = 'Qualification is required and must be 100 characters or fewer.';
}
if (strlen($password) < 8 || strlen($password) > 72 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
    $errors[] = 'Password must be 8 to 72 characters and include at least one letter and one number.';
}

if ($errors) {
    http_response_code(422);
    ?>
    <!doctype html>
    <html lang="en">
    <head>
      <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Check your registration | Student Registration</title>
      <link rel="stylesheet" href="style.css">
    </head>
    <body>
      <main class="page-shell server-message-page">
        <section class="server-message-card" role="alert">
          <p class="eyebrow">REGISTRATION NOT SUBMITTED</p>
          <h1>Please check your information</h1>
          <p class="server-intro">We found the following issue(s):</p>
          <ul class="server-error-list">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ul>
          <a class="button button-primary" href="index.html">Return to the form</a>
        </section>
      </main>
    </body>
    </html>
    <?php
    exit;
}

// Store only safe display fields in the session. The password is never saved or displayed.
$_SESSION['registration_result'] = [
    'full_name' => $fullName,
    'email' => $email,
    'phone' => $phone,
    'dob' => $dob,
    'gender' => $gender,
    'address' => $address,
    'course' => $course,
    'qualification' => $qualification,
];

header('Location: result.php');
exit;
?>
