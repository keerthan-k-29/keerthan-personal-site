<?php
// Display the successful submission once, then clear it from the session.
session_start();
$registration = $_SESSION['registration_result'] ?? null;
unset($_SESSION['registration_result']);

if (!$registration || !is_array($registration)) {
    header('Location: index.html');
    exit;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$formattedDate = DateTime::createFromFormat('!Y-m-d', $registration['dob']);
$displayDate = $formattedDate ? $formattedDate->format('F j, Y') : $registration['dob'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f4f6f8">
  <title>Registration submitted | Student Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page-shell result-shell">
    <header class="result-heading">
      <div class="success-mark" aria-hidden="true">✓</div>
      <p class="eyebrow">APPLICATION RECEIVED</p>
      <h1>Thank you, <?= e($registration['full_name']) ?>.</h1>
      <p class="intro">Your registration information has been submitted successfully.</p>
    </header>

    <section class="result-card" aria-labelledby="submitted-details">
      <div class="result-card-heading"><div><p class="eyebrow">REGISTRATION SUMMARY</p><h2 id="submitted-details">Submitted information</h2></div><span class="summary-badge">Complete</span></div>
      <dl class="result-details">
        <div><dt>Full name</dt><dd><?= e($registration['full_name']) ?></dd></div>
        <div><dt>Email address</dt><dd><a href="mailto:<?= e($registration['email']) ?>"><?= e($registration['email']) ?></a></dd></div>
        <div><dt>Phone number</dt><dd><?= e($registration['phone']) ?></dd></div>
        <div><dt>Date of birth</dt><dd><?= e($displayDate) ?></dd></div>
        <div><dt>Gender</dt><dd><?= e($registration['gender']) ?></dd></div>
        <div class="result-wide"><dt>Address</dt><dd><?= nl2br(e($registration['address'])) ?></dd></div>
        <div><dt>Course / department</dt><dd><?= e($registration['course']) ?></dd></div>
        <div><dt>Qualification</dt><dd><?= e($registration['qualification']) ?></dd></div>
      </dl>
      <p class="result-security-note"><span aria-hidden="true">●</span> Your password is not displayed or stored.</p>
    </section>
    <div class="result-actions"><a class="button button-primary" href="index.html">Back to registration form</a></div>
    <footer class="page-footer">Student Registration · Web Technology Assignment 2</footer>
  </main>
</body>
</html>
