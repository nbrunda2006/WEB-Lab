<?php
function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}
$fields = ["full_name", "dob", "gender", "email", "phone", "address", "college", "course", "year"];
$data = [];
foreach ($fields as $field) {
    $data[$field] = clean($_POST[$field] ?? "");
}
$errors = [];
foreach ($fields as $field) {
    if ($data[$field] === "") $errors[] = "Please fill in all required fields.";
}
if ($data["email"] !== "" && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
if ($data["phone"] !== "" && !preg_match('/^[0-9]{10}$/', $data["phone"])) $errors[] = "Phone number must contain exactly 10 digits.";
if ($data["dob"] !== "") {
    $birth = DateTimeImmutable::createFromFormat("!Y-m-d", $data["dob"]);
    $today = new DateTimeImmutable("today");
    if (!$birth || $birth->format("Y-m-d") !== $data["dob"] || $birth > $today || $birth > $today->modify("-18 years")) {
        $errors[] = "Applicant must be at least 18 years old and date of birth must be valid.";
    }
}
$labels = ["full_name"=>"Full Name","dob"=>"Date of Birth","gender"=>"Gender","email"=>"Email Address","phone"=>"Phone Number","address"=>"Address","college"=>"College Name","course"=>"Course","year"=>"Year of Study"];
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Registration Result</title><link rel="stylesheet" href="style.css"></head>
<body><header class="site-header"><div class="brand"><span class="brand-mark">S</span><div><strong>StudentPortal</strong><small>ONLINE REGISTRATION</small></div></div></header>
<main class="container"><section class="result-card">
<?php if ($errors): ?>
<h1>Unable to Submit</h1><p>Please correct the following:</p><ul><?php foreach (array_unique($errors) as $error): ?><li><?= clean($error) ?></li><?php endforeach; ?></ul><a href="index.php">← Back to form</a>
<?php else: ?>
<h1 class="success">Registration Submitted Successfully!</h1><p class="subtitle">Your application details are displayed below.</p><div class="details">
<?php foreach ($labels as $key=>$label): ?><div class="detail"><small><?= $label ?></small><strong><?= $data[$key] ?></strong></div><?php endforeach; ?>
</div><div class="actions"><a href="index.php">← Back to form</a><a href="#" onclick="window.print();return false;">Print Details</a></div>
<?php endif; ?></section></main></body></html>
