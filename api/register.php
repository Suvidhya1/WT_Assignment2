
<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../index.html");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = $_POST["phone"] ?? "";
$gender = $_POST["gender"] ?? "";
$course = $_POST["course"] ?? "";

if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !preg_match("/^[0-9]{10}$/", $phone)
    || !in_array($gender, ["Male", "Female", "Other"])
    || !in_array($course, ["B.E.", "BCA", "B.Sc.", "B.Com.", "MCA"])) {
    exit("Invalid registration details.");
}

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

date_default_timezone_set("Asia/Kolkata");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Application Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="application">

    <div class="application-header">
        <h1>STUDENT APPLICATION FORM</h1>
        <p>Online Registration System</p>
    </div>

    <h3 class="success">
        Registration Successful!
    </h3>

    <h3>Applicant Details</h3>

    <table>
        <tr>
            <th>Full Name</th>
            <td><?= safe($name) ?></td>
        </tr>
        <tr>
            <th>Email Address</th>
            <td><?= safe($email) ?></td>
        </tr>
        <tr>
            <th>Phone Number</th>
            <td><?= safe($phone) ?></td>
        </tr>
        <tr>
            <th>Gender</th>
            <td><?= safe($gender) ?></td>
        </tr>
        <tr>
            <th>Course Applied</th>
            <td><?= safe($course) ?></td>
        </tr>
        <tr>
            <th>Application Status</th>
            <td>Submitted</td>
        </tr>
    </table>

    <div class="declaration">
        <h3>Declaration</h3>
        <p>
            I hereby declare that the information provided
            in this application is correct to the best
            of my knowledge.
        </p>
    </div>

    <div class="signature">
        <p>Date: <?= date("d/m/Y") ?></p>
        <p>_________________<br>Applicant Signature</p>
    </div>

    <div class="actions">
        <button onclick="window.print()">
            Print Application
        </button>

        <a class="btn" href="../index.html">
            Register Again
        </a>
    </div>

</div>

</body>
</html>
