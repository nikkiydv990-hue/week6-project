<?php
include "db.php";

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $stmt = $pdo->prepare("INSERT INTO students(name,email,phone,course) VALUES(?,?,?,?)");
    $stmt->execute([$name,$email,$phone,$course]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>Student Enquiry Manager</h2>
    <div>
        <a href="index.php">Home</a>
        <a href="add.php">Add Student</a>
    </div>
</nav>

<div class="container">

<div class="card">
<h2>Add Student Enquiry</h2>

<form method="POST">

<label>Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Phone</label>
<input type="text" name="phone" required>

<label>Course</label>
<input type="text" name="course" required>

<button type="submit" name="submit">Save Student</button>

</form>

<br>

<a href="index.php" class="btn">Back to Home</a>

</div>

</div>

<footer>
<p>© 2026 Student Enquiry Manager | Developed by Nikita</p>
</footer>

</body>
</html>