
<?php
$name = $email = $phone = $college = "";
$department = $year = $gender = $message = "";
$submitted = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $phone = htmlspecialchars(trim($_POST["phone"] ?? ""));
    $college = htmlspecialchars(trim($_POST["college"] ?? ""));
    $department = htmlspecialchars(trim($_POST["department"] ?? ""));
    $year = htmlspecialchars(trim($_POST["year"] ?? ""));
    $gender = htmlspecialchars(trim($_POST["gender"] ?? ""));

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL)
        && $phone && $college && $department && $year && $gender) {
        $submitted = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body>

<div class="container">

<?php if ($submitted): ?>

    <h1>Registration Successful!</h1>
    <p class="success">Your application has been submitted successfully.</p>

    <h2>Submitted Details</h2>

    <div class="details">
        <p><b>Full Name:</b> <?php echo $name; ?></p>
        <p><b>Email:</b> <?php echo $email; ?></p>
        <p><b>Contact Number:</b> <?php echo $phone; ?></p>
        <p><b>College Name:</b> <?php echo $college; ?></p>
        <p><b>Department:</b> <?php echo $department; ?></p>
        <p><b>Year of Study:</b> <?php echo $year; ?></p>
        <p><b>Gender:</b> <?php echo $gender; ?></p>
    </div>

    <a href="index.php" class="back">Register Another Student</a>

<?php else: ?>

    <h1>Student Registration</h1>
    <p class="subtitle">Please fill in the details below to register.</p>

    <form method="POST" action="index.php" id="registrationForm">

        <label>Full Name</label>
        <input type="text" name="name" id="name" placeholder="Enter your full name" required>

        <label>Email Address</label>
        <input type="email" name="email" id="email" placeholder="Enter your email" required>

        <label>Contact Number</label>
        <input type="tel" name="phone" id="phone" placeholder="Enter your contact number" required>

        <label>College Name</label>
        <input type="text" name="college" id="college" placeholder="Enter your college name" required>

        <label>Department</label>
            <select name="department" id="department" required>
                <option value="">Select Department</option>
                <option value="CSE">CSE</option>
                <option value="AIDS">AIDS</option>
                <option value="AIML">AIML</option>
                <option value="ECE">ECE</option>
                <option value="CIVIL">CIVIL</option>
                <option value="MECHANIC">MECHANIC</option>
            </select>

        <label>Year of Study</label>
        <select name="year" id="year" required>
            <option value="">Select Year</option>
            <option value="1st Year">1st Year</option>
            <option value="2nd Year">2nd Year</option>
            <option value="3rd Year">3rd Year</option>
            <option value="4th Year">4th Year</option>
        </select>

        <label>Gender</label>
        <div class="gender">
            <label><input type="radio" name="gender" value="Male" required> Male</label>
            <label><input type="radio" name="gender" value="Female"> Female</label>
            <label><input type="radio" name="gender" value="Other"> Other</label>
        </div>

        <button type="submit">Submit Application</button>

    </form>

<?php endif; ?>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>
