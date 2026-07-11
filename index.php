<!-- pramodkumar702015q@gmail.com@gmail.com -->

<?php
include "db.php";

$stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll();

$totalStudents = count($students);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Enquiry Manager</title>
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
        <h2>Welcome</h2>
        <p>Manage student enquiries quickly and easily.</p>
        <br>
        <a href="add.php" class="btn">+ Add New Student</a>
    </div>

    <div class="card">
        <h3>Total Students: <?php echo $totalStudents; ?></h3>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Action</th>
            </tr>

            <?php foreach($students as $student): ?>
            <tr>
                <td><?= $student['id']; ?></td>
                <td><?= htmlspecialchars($student['name']); ?></td>
                <td><?= htmlspecialchars($student['email']); ?></td>
                <td><?= htmlspecialchars($student['phone']); ?></td>
                <td><?= htmlspecialchars($student['course']); ?></td>
                <td>
                    <a href="edit.php?id=<?= $student['id']; ?>">Edit</a> |
                    <a href="delete.php?id=<?= $student['id']; ?>" onclick="return confirm('Delete this student?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>

        </table>
    </div>

</div>

<footer>
    <p>© 2026 Student Enquiry Manager | Developed by Nikita</p>
</footer>

</body>
</html>