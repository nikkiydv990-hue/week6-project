<?php
include "db.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $stmt = $pdo->prepare("UPDATE students SET name=?, email=?, phone=?, course=? WHERE id=?");
    $stmt->execute([$name,$email,$phone,$course,$id]);

    header("Location: index.php");
    exit;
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
    <h2>Student Enquiry Manager</h2>
    <div>
        <a href="index.php">Home</a>
        <a href="add.php">Add Student</a>
    </div>
</nav>

<div class="container">
    <div class="card">

        <h2>Edit Student</h2>

        <form method="POST">

            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>

            <label>Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>" required>

            <label>Course</label>
            <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required>

            <button type="submit" name="update">Update Student</button>

        </form>

        <br>

        <a href="index.php" class="btn">Back to Home</a>

    </div>
</div>

<footer>
    <p>© 2026 Student Enquiry Manager | Developed by Nikki Kumari</p>
</footer>

</body>
</html>