<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Securely read submitted data
function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

$fullname = clean($_POST["fullname"] ?? "");
$dob      = clean($_POST["dob"] ?? "");
$gender   = clean($_POST["gender"] ?? "");
$email    = clean($_POST["email"] ?? "");
$phone    = clean($_POST["phone"] ?? "");
$college  = clean($_POST["college"] ?? "");
$course   = clean($_POST["course"] ?? "");
$year     = clean($_POST["year"] ?? "");
$rollno   = clean($_POST["rollno"] ?? "");
$address  = clean($_POST["address"] ?? "");
$city     = clean($_POST["city"] ?? "");
$pincode  = clean($_POST["pincode"] ?? "");

$errors = [];

// Server-side validation
if (strlen($fullname) < 3) {
    $errors[] = "Enter a valid full name.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}

if (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {
    $errors[] = "Enter a valid mobile number.";
}

if (!preg_match("/^[0-9]{6}$/", $pincode)) {
    $errors[] = "Enter a valid PIN code.";
}

if ($dob === "" || strtotime($dob) === false || $dob > date("Y-m-d")) {
    $errors[] = "Enter a valid date of birth.";
}

if ($gender === "" || $college === "" || $course === "" ||
    $year === "" || $rollno === "" || strlen($address) < 5 ||
    $city === "") {
    $errors[] = "Please complete all required fields.";
}

if (($_POST["terms"] ?? "") !== "yes") {
    $errors[] = "Please accept the declaration.";
}

// Display errors if validation fails
if (!empty($errors)) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration Error</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="result-card">
            <h1>⚠️ Registration Error</h1>
            <?php foreach ($errors as $error): ?>
                <p class="error-item">
                    <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
                </p>
            <?php endforeach; ?>
            <a href="index.php" class="back-btn">Go Back</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="result-card">

    <div class="success-icon">✓</div>

    <h1>Registration Successful!</h1>

    <p class="success-message">
        Congratulations! Your student registration details
        have been submitted successfully.
    </p>

    <div class="result-heading">
        <h2>📋 Registration Details</h2>
    </div>

    <div class="details-grid">

        <div class="detail">
            <span>Full Name</span>
            <strong><?= $fullname ?></strong>
        </div>

        <div class="detail">
            <span>Date of Birth</span>
            <strong><?= $dob ?></strong>
        </div>

        <div class="detail">
            <span>Gender</span>
            <strong><?= $gender ?></strong>
        </div>

        <div class="detail">
            <span>Email Address</span>
            <strong><?= $email ?></strong>
        </div>

        <div class="detail">
            <span>Mobile Number</span>
            <strong><?= $phone ?></strong>
        </div>

        <div class="detail">
            <span>College Name</span>
            <strong><?= $college ?></strong>
        </div>

        <div class="detail">
            <span>Course</span>
            <strong><?= $course ?></strong>
        </div>

        <div class="detail">
            <span>Year of Study</span>
            <strong><?= $year ?></strong>
        </div>

        <div class="detail">
            <span>Roll Number</span>
            <strong><?= $rollno ?></strong>
        </div>

        <div class="detail">
            <span>City</span>
            <strong><?= $city ?></strong>
        </div>

        <div class="detail">
            <span>PIN Code</span>
            <strong><?= $pincode ?></strong>
        </div>

        <div class="detail full-width">
            <span>Address</span>
            <strong><?= $address ?></strong>
        </div>

    </div>

    <div class="result-actions">
        <button onclick="window.print()" class="print-btn">
            🖨 Print Details
        </button>

        <a href="index.php" class="back-btn">
            ← New Registration
        </a>
    </div>

    <p class="footer-note">
        Thank you for registering with us! 🎓
    </p>

</div>

</body>
</html>