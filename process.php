<?php
// Go back to the form if the page is opened directly
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}
date_default_timezone_set("Asia/Kolkata");

$courses = [
    "CSE"  => "B.E. Computer Science & Engineering",
    "AIML" => "B.E. Artificial Intelligence & Machine Learning",
    "ECE"  => "B.E. Electronics & Communication Engineering",
    "ISE"  => "B.E. Information Science & Engineering"
];
$labels = [
    "name" => "Full Name", "usn" => "Student ID / USN", "email" => "Email",
    "mobile" => "Phone Number", "gender" => "Gender", "course" => "Course",
    "semester" => "Semester", "address" => "Address"
];

// Read all values
$d = [];
foreach (["name", "usn", "dob", "gender", "email", "mobile", "address", "course", "semester"] as $key) {
    $v = $_POST[$key] ?? "";
    $d[$key] = is_string($v) ? trim($v) : "";
}
$d["usn"] = strtoupper($d["usn"]);

// Server-side validation (in case JavaScript is off)
$errors = [];
foreach ($d as $key => $v) {
    if ($v === "") $errors[] = ucfirst($key) . " is required.";
}
if ($d["email"] !== "" && !filter_var($d["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Email address is not valid.";
if ($d["mobile"] !== "" && !preg_match("/^[0-9]{10}$/", $d["mobile"])) $errors[] = "Mobile number must be exactly 10 digits.";
if ($d["usn"] !== "" && !preg_match("/^[A-Z0-9]{10}$/", $d["usn"])) $errors[] = "USN must be 10 letters and numbers.";
if ($d["course"] !== "" && !isset($courses[$d["course"]])) $errors[] = "Course is not valid.";

// Escape text before showing it
function e($text) { return htmlspecialchars($text); }

if (!$errors) {
    $fullCourse = $courses[$d["course"]];
    $words = preg_split("/\s+/", $d["name"]);
    $initials = strtoupper(substr($words[0], 0, 1) . (count($words) > 1 ? substr(end($words), 0, 1) : ""));
    $today = date("d M Y");

    // Barcode: bar widths come from the USN so every student gets a different one
    $hash = md5($d["usn"]);
    $x = 0; $rects = "";
    for ($i = 0; $i < 32; $i++) {
        $n = hexdec($hash[$i]);
        $w = 1 + $n % 3;
        $rects .= "<rect x='$x' y='0' width='$w' height='40'/>";
        $x += $w + 1 + $n % 2;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Result</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="title">
        <span class="logo">&#127891;</span>
        <h1><?= $errors ? "Registration Not Completed" : "Registration Successful" ?></h1>
    </div>
    <p><?= $errors ? "Please correct the following and submit again." : "Your student pass has been generated and verified." ?></p>
</header>

<main class="card">
<?php if ($errors): ?>
    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>
    <div class="actions"><a href="index.php" class="btn primary">&larr; Back to Registration</a></div>
<?php else: ?>
    <p class="top">Official Student Enrollment Record &middot; Registered <?= $today ?></p>
    <h3>Registration Verified</h3>

    <div class="result">
        <div class="pass">
            <div class="pass-top"><span>STUDENT PASS</span><span>2026&ndash;27</span></div>
            <div class="badge"><?= e($initials) ?></div>
            <h4><?= e($d["name"]) ?></h4>
            <span class="usn">USN &nbsp;<?= e($d["usn"]) ?></span>
            <p><?= e($fullCourse) ?></p>
            <div class="box">
                <div>BRANCH<b><?= e($d["course"]) ?></b></div>
                <div>SEMESTER<b><?= e(str_replace("Semester", "Sem", $d["semester"])) ?></b></div>
            </div>
            <div class="bars"><svg viewBox="0 0 <?= $x ?> 40" preserveAspectRatio="none" fill="#1c2a4a"><?= $rects ?></svg></div>
            <span class="verified">&#10003; VERIFIED &middot; <?= $today ?></span>
        </div>

        <table>
            <caption>Registration Details</caption>
            <tr><th><?= $labels["name"] ?></th><td><?= e($d["name"]) ?></td></tr>
            <tr><th><?= $labels["usn"] ?></th><td><?= e($d["usn"]) ?></td></tr>
            <tr><th>Date of Birth</th><td><?= e(date("d M Y", strtotime($d["dob"]))) ?></td></tr>
            <tr><th><?= $labels["email"] ?></th><td><?= e($d["email"]) ?></td></tr>
            <tr><th><?= $labels["mobile"] ?></th><td><?= e($d["mobile"]) ?></td></tr>
            <tr><th><?= $labels["gender"] ?></th><td><?= e($d["gender"]) ?></td></tr>
            <tr><th><?= $labels["course"] ?></th><td><?= e($fullCourse) ?></td></tr>
            <tr><th><?= $labels["semester"] ?></th><td><?= e($d["semester"]) ?></td></tr>
            <tr><th><?= $labels["address"] ?></th><td><?= nl2br(e($d["address"])) ?></td></tr>
        </table>
    </div>

    <div class="actions">
        <button class="btn primary" onclick="window.print()">Print Student Pass</button>
        <a href="index.php" class="btn secondary">&larr; Register Another Student</a>
    </div>
<?php endif; ?>
</main>
</body>
</html>
