<?php
function clean_input(string $key): string {
    return trim((string)($_POST[$key] ?? ""));
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$data = [
    "Full Name" => clean_input("full_name"),
    "Date of Birth" => clean_input("dob"),
    "Gender" => clean_input("gender"),
    "Email Address" => clean_input("email"),
    "Mobile Number" => clean_input("phone"),
    "Address" => clean_input("address"),
    "Current Qualification" => clean_input("qualification"),
    "College / Institution" => clean_input("college"),
    "Course / Department" => clean_input("course")
];

$errors = [];
foreach ($data as $label => $value) {
    if ($value === "") {
        $errors[] = $label . " is required.";
    }
}
if (!filter_var($data["Email Address"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
if (!preg_match('/^[0-9]{10}$/', $data["Mobile Number"])) {
    $errors[] = "Mobile number must contain exactly 10 digits.";
}
if (mb_strlen($data["Full Name"]) < 2) {
    $errors[] = "Please enter a valid full name.";
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Result</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header"><div class="brand">Student<span>Portal</span></div><div class="header-note">REGISTRATION STATUS</div></header>
  <main class="container">
    <?php if ($errors): ?>
      <section class="result-card">
        <h1>Registration not completed</h1>
        <p>Please go back and correct the following details:</p>
        <div class="error"><ul>
          <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
        </ul></div>
        <a class="back-link" href="index.php">← Return to registration form</a>
      </section>
    <?php else: ?>
      <section class="result-card">
        <div class="success-mark">✓</div>
        <p class="eyebrow">SUBMISSION SUCCESSFUL</p>
        <h1>Registration Completed!</h1>
        <p>Your information has been received. Please review the details below.</p>
        <div class="detail-grid">
          <?php foreach ($data as $label => $value): ?>
            <div class="detail"><small><?= e($label) ?></small><strong><?= nl2br(e($value)) ?></strong></div>
          <?php endforeach; ?>
        </div>
        <div class="result-actions">
          <button class="btn btn-primary" onclick="window.print()">Print Details</button>
          <a class="btn btn-light" href="index.php" style="text-decoration:none">New Registration</a>
        </div>
      </section>
    <?php endif; ?>
    <footer>© 2026 Student Portal · Online Registration</footer>
  </main>
</body>
</html>
