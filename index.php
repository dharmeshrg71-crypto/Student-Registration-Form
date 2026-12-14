<?php
$submitted = false;
$data = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fields = [
        "name", "usn", "email", "phone",
        "gender", "dob", "course", "semester", "address"
    ];

    foreach ($fields as $field) {
        $data[$field] = htmlspecialchars(
            trim($_POST[$field] ?? ""),
            ENT_QUOTES,
            "UTF-8"
        );
    }

    $submitted = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="style.php">
    <script src="script.php" defer></script>
</head>
<body>
<div class="container">

<?php if ($submitted): ?>
    <h1 class="success">Registration Successful!</h1>
    <p class="message">Your application has been submitted successfully.</p>
    <h3>Student Details</h3>

    <table>
        <tr><th>Full Name</th><td><?= $data["name"] ?></td></tr>
        <tr><th>USN</th><td><?= $data["usn"] ?></td></tr>
        <tr><th>Email Address</th><td><?= $data["email"] ?></td></tr>
        <tr><th>Phone Number</th><td><?= $data["phone"] ?></td></tr>
        <tr><th>Gender</th><td><?= $data["gender"] ?></td></tr>
        <tr><th>Date of Birth</th><td><?= $data["dob"] ?></td></tr>
        <tr><th>Course</th><td><?= $data["course"] ?></td></tr>
        <tr><th>Semester</th><td><?= $data["semester"] ?></td></tr>
        <tr><th>Address</th><td><?= nl2br($data["address"]) ?></td></tr>
    </table>

    <a href="index.php" class="back">&larr; Back to Registration Form</a>

<?php else: ?>
    <h1>Student Registration Form</h1>

    <form method="POST" action="index.php" id="registrationForm">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required>

        <label for="usn">USN</label>
        <input type="text" id="usn" name="usn" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone"
               maxlength="10" pattern="[0-9]{10}" required>

        <label for="gender">Gender</label>
        <select id="gender" name="gender" required>
            <option value="Male" selected>Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <label for="dob">Date of Birth</label>
        <input type="date" id="dob" name="dob" required>

        <label for="course">Course</label>
        <input type="text" id="course" name="course" required>

        <label for="semester">Semester</label>
        <select id="semester" name="semester" required>
            <option value="">Select Semester</option>
            <option>1st Semester</option>
            <option>2nd Semester</option>
            <option>3rd Semester</option>
            <option>4th Semester</option>
            <option>5th Semester</option>
            <option>6th Semester</option>
            <option>7th Semester</option>
            <option>8th Semester</option>
        </select>

        <label for="address">Address</label>
        <textarea name="address" id="address" rows="4" required></textarea>
        <small id="addressCount">0 characters</small>

        <button type="submit">Submit Registration</button>
    </form>
<?php endif; ?>

</div>
</body>
</html>
