<?php
include "db.php";

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $fees = $_POST['fees'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare(
        "INSERT INTO students
        (name,email,phone,course,fees,status)
        VALUES(?,?,?,?,?,?)"
    );

    $stmt->execute([
        $name,
        $email,
        $phone,
        $course,
        $fees,
        $status
    ]);

    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Student</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<!-- Navbar -->

<nav>

<h2>🎓 Student Enquiry Dashboard</h2>

<div>

<a href="index.php">Dashboard</a>

<a href="add.php">Add Student</a>

</div>

</nav>


<div class="form-box">

<h2>➕ Add New Student</h2>

<form method="POST">

<input
type="text"
name="name"
placeholder="👤 Enter Student Name"
required>

<input
type="email"
name="email"
placeholder="📧 Enter Email"
required>

<input
type="text"
name="phone"
placeholder="📱 Enter Phone Number"
required>

<input
type="text"
name="course"
placeholder="📚 Enter Course"
required>

<input
type="number"
name="fees"
placeholder="💰 Enter Fees"
required>

<select name="status">

<option value="Pending">⏳ Pending</option>

<option value="Paid">✅ Paid</option>

</select>

<button
type="submit"
name="submit">

💾 Save Student

</button>

</form>

<br>

<center>

<a href="index.php" class="add-btn">
⬅ Back to Dashboard
</a>

</center>

</div>

<footer>

© 2026 Student Enquiry Management System

</footer>

</body>
</html>