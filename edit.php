<?php
include "db.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$student){
    die("Student not found!");
}

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $fees = $_POST['fees'];
    $status = $_POST['status'];

    $update = $pdo->prepare(
        "UPDATE students SET
        name=?,
        email=?,
        phone=?,
        course=?,
        fees=?,
        status=?
        WHERE id=?"
    );

    $update->execute([
        $name,
        $email,
        $phone,
        $course,
        $fees,
        $status,
        $id
    ]);

    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Student</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<nav>

<h2>🎓 Student Enquiry Dashboard</h2>

<div>

<a href="index.php">Dashboard</a>

<a href="add.php">Add Student</a>

</div>

</nav>


<div class="form-box">

<h2>✏ Edit Student</h2>

<form method="POST">

<input
type="text"
name="name"
value="<?= htmlspecialchars($student['name']); ?>"
required>

<input
type="email"
name="email"
value="<?= htmlspecialchars($student['email']); ?>"
required>

<input
type="text"
name="phone"
value="<?= htmlspecialchars($student['phone']); ?>"
required>

<input
type="text"
name="course"
value="<?= htmlspecialchars($student['course']); ?>"
required>

<input
type="number"
name="fees"
value="<?= $student['fees']; ?>"
required>

<select name="status">

<option value="Pending"
<?= $student['status']=="Pending" ? "selected" : "" ?>>
⏳ Pending
</option>

<option value="Paid"
<?= $student['status']=="Paid" ? "selected" : "" ?>>
✅ Paid
</option>

</select>

<button
type="submit"
name="update">

💾 Update Student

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