<?php
// Assignment 2 - PHP handler for online registration form
// Receives POST data, validates on server, displays formatted result.

function clean($value) {
    return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$errors = [];
$data = [
    'Full Name'     => clean($_POST['fullName'] ?? ''),
    'Email'         => clean($_POST['email'] ?? ''),
    'Phone'         => clean($_POST['phone'] ?? ''),
    'Date of Birth' => clean($_POST['dob'] ?? ''),
    'Gender'        => clean($_POST['gender'] ?? ''),
    'Course'        => clean($_POST['course'] ?? ''),
    'Address'       => clean($_POST['address'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $errors[] = 'Please submit the registration form.';
} else {
    if (strlen($data['Full Name']) < 3) $errors[] = 'Enter full name (minimum 3 characters).';
    if (!filter_var($data['Email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[6-9]\d{9}$/', $data['Phone'])) $errors[] = 'Enter a valid 10-digit Indian mobile number.';
    if ($data['Date of Birth'] === '') $errors[] = 'Select date of birth.';
    if (!in_array($data['Gender'], ['Male', 'Female', 'Other'], true)) $errors[] = 'Select gender.';
    if ($data['Course'] === '') $errors[] = 'Select a course.';
    if (strlen($data['Address']) < 10) $errors[] = 'Enter complete address (minimum 10 characters).';
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Result | Vinay C</title>
<link rel="stylesheet" href="css/style.css"></head><body>
<header><h1>Vinay C</h1><p>Online Registration — Result</p></header>
<nav><a href="index.html">Registration Form</a></nav>
<main><section class="card">
<?php if ($errors): ?>
  <h2>Please correct the following</h2>
  <?php foreach ($errors as $e): ?><p class="error"><?php echo $e; ?></p><?php endforeach; ?>
  <p><a class="btn" href="index.html">Back to Form</a></p>
<?php else: ?>
  <h2>Registration Successful</h2>
  <p class="success">Your application has been received. Submitted details:</p>
  <table>
  <?php foreach ($data as $label => $value): ?>
    <tr><th><?php echo $label; ?></th><td><?php echo nl2br($value); ?></td></tr>
  <?php endforeach; ?>
  </table>
  <p><a class="btn" href="index.html">Submit Another Application</a></p>
<?php endif; ?>
</section></main>
<footer>Web Lab Assignment 2 | Vinay C</footer>
</body></html>
