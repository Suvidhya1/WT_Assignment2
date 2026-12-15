
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

header("Cache-Control: no-store");

function getInput($key) {
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$name = getInput("name");
$email = getInput("email");
$phone = getInput("phone");
$gender = getInput("gender");
$course = getInput("course");
$address = getInput("address");

$genders = [
    "Male",
    "Female",
    "Prefer not to say"
];

$courses = [
    "Computer Science",
    "Information Science",
    "Artificial Intelligence",
    "Electronics Engineering",
    "Mechanical Engineering"
];

$valid =
    strlen($name) >= 2 &&
    strlen($name) <= 100 &&
    strlen($email) <= 150 &&
    filter_var($email, FILTER_VALIDATE_EMAIL) &&
    preg_match("/^[0-9]{10}$/", $phone) &&
    in_array($gender, $genders, true) &&
    in_array($course, $courses, true) &&
    $address !== "" &&
    strlen($address) <= 500;

if (!$valid) {
    http_response_code(400);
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

    <div class="container">

        <?php if ($valid): ?>

            <div class="success-icon">✓</div>

            <h1 class="success-title">
                Registration Successful!
            </h1>

            <p class="subtitle">
                Your application has been submitted successfully.
            </p>

            <div class="details">

                <div class="detail-row">
                    <strong>Full Name</strong>
                    <p><?= escape($name) ?></p>
                </div>

                <div class="detail-row">
                    <strong>Email Address</strong>
                    <p><?= escape($email) ?></p>
                </div>

                <div class="detail-row">
                    <strong>Phone Number</strong>
                    <p><?= escape($phone) ?></p>
                </div>

                <div class="detail-row">
                    <strong>Gender</strong>
                    <p><?= escape($gender) ?></p>
                </div>

                <div class="detail-row">
                    <strong>Selected Course</strong>
                    <p><?= escape($course) ?></p>
                </div>

                <div class="detail-row">
                    <strong>Address</strong>
                    <p><?= escape($address) ?></p>
                </div>

            </div>

            <button onclick="window.print()">
                Print Application
            </button>

            <a href="index.html" class="btn secondary-btn">
                New Registration
            </a>

        <?php else: ?>

            <h1>Registration Failed</h1>

            <p class="subtitle">
                Please enter valid information in all fields.
            </p>

            <a href="index.html" class="btn">
                Return to Form
            </a>

        <?php endif; ?>

    </div>

</body>
</html>
