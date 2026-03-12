<?php
function old($name){ return isset($_POST[$name]) ? htmlspecialchars($_POST[$name]) : ''; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $pincode = trim($_POST['pincode'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '') {
        $errors[] = 'Name is a mandatory field.';
    }
    if ($city === '') {
        $errors[] = 'City is a mandatory field.';
    }
    if (!preg_match('/^\d{6}$/', $pincode)) {
        $errors[] = 'Pin code must be exactly 6 digits.';
    }
    if (!preg_match('/^\d{10}$/', $phone)) {
        $errors[] = 'Phone number must be exactly 10 digits.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email address is invalid.';
    }
} else {
    // If accessed directly, redirect back to form
    header('Location: customer_form.html');
    exit;
}
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Customer Submission Result</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f8fafc;padding:28px}
    .card{max-width:700px;margin:0 auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 18px rgba(2,6,23,.08)}
    h1{color:#0f172a;font-size:18px;margin:0 0 8px}
    ul{color:#b91c1c}
    table{border-collapse:collapse;width:100%;margin-top:10px}
    td{padding:8px;border:1px solid #e6eef6}
    .actions{margin-top:12px}
    a.button{display:inline-block;padding:8px 12px;border-radius:6px;background:#0369a1;color:#fff;text-decoration:none}
  </style>
</head>
<body>
  <div class="card">
    <?php if (!empty($errors)): ?>
      <h1>Validation Errors</h1>
      <p>Please correct the following:</p>
      <ul>
        <?php foreach ($errors as $err): ?>
          <li><?php echo htmlspecialchars($err); ?></li>
        <?php endforeach; ?>
      </ul>
      <div class="actions">
        <a class="button" href="customer_form.html">Go back to form</a>
      </div>
    <?php else: ?>
      <h1>Registration Successful</h1>
      <p>The submitted customer details are:</p>
      <table>
        <tr><td><strong>Name</strong></td><td><?php echo old('name'); ?></td></tr>
        <tr><td><strong>City</strong></td><td><?php echo old('city'); ?></td></tr>
        <tr><td><strong>Pin Code</strong></td><td><?php echo old('pincode'); ?></td></tr>
        <tr><td><strong>Phone</strong></td><td><?php echo old('phone'); ?></td></tr>
        <tr><td><strong>Email</strong></td><td><?php echo old('email'); ?></td></tr>
      </table>
      <div class="actions">
        <a class="button" href="customer_form.html">Register another</a>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>