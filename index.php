<!-- pramodkumar702015q@gmail.com -->
 <?php
include "db.php";

// Student Data
$stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Dashboard Counts
$totalStudents = count($students);

$totalFees = $pdo->query("SELECT SUM(fees) FROM students")->fetchColumn();

$paid = $pdo->query("SELECT COUNT(*) FROM students WHERE status='Paid'")->fetchColumn();

$pending = $pdo->query("SELECT COUNT(*) FROM students WHERE status='Pending'")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>

<title>Student Enquiry Dashboard</title>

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


<div class="container">

<!-- Dashboard Cards -->

<div class="cards">

<div class="card blue">
<h3>Total Students</h3>
<h1><?= $totalStudents; ?></h1>
</div>

<div class="card green">
<h3>Total Fees</h3>
<h1>₹<?= $totalFees ? $totalFees : 0; ?></h1>
</div>

<div class="card orange">
<h3>Paid Students</h3>
<h1><?= $paid; ?></h1>
</div>

<div class="card red">
<h3>Pending Students</h3>
<h1><?= $pending; ?></h1>
</div>

</div>


<!-- Search + Add Button -->

<div class="top-bar">

<div class="search-box">

<input
type="text"
id="search"
placeholder="🔍 Search Student..."
onkeyup="searchStudent()">

</div>

<a href="add.php" class="add-btn">
➕ Add Student
</a>

</div>


<!-- Student Table -->

<table id="studentTable">

<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Course</th>

<th>Fees</th>

<th>Status</th>

<th>Created At</th>

<th>Action</th>

</tr>

</thead>

<tbody>
<?php foreach($students as $s): ?>

<tr>

    <td><?= $s['id']; ?></td>

    <td><?= htmlspecialchars($s['name']); ?></td>

    <td><?= htmlspecialchars($s['email']); ?></td>

    <td><?= htmlspecialchars($s['phone']); ?></td>

    <td><?= htmlspecialchars($s['course']); ?></td>

    <td>₹<?= $s['fees']; ?></td>

    <td>
        <?php if($s['status']=="Paid"){ ?>
            <span style="color:green;font-weight:bold;">✅ Paid</span>
        <?php }else{ ?>
            <span style="color:red;font-weight:bold;">⏳ Pending</span>
        <?php } ?>
    </td>

    <td><?= $s['created_at']; ?></td>

    <td>

        <a class="edit-btn"
        href="edit.php?id=<?= $s['id']; ?>">
        ✏ Edit
        </a>

        &nbsp;

        <a class="delete-btn"
        href="delete.php?id=<?= $s['id']; ?>"
        onclick="return confirm('Are you sure you want to delete this student?')">
        🗑 Delete
        </a>

    </td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<footer>

© 2026 Student Enquiry Management System | Made with Nikita 

</footer>

<script>

function searchStudent(){

    let input = document.getElementById("search").value.toLowerCase();

    let table = document.getElementById("studentTable");

    let tr = table.getElementsByTagName("tr");

    for(let i=1;i<tr.length;i++){

        let txt = tr[i].textContent.toLowerCase();

        if(txt.indexOf(input) > -1){

            tr[i].style.display="";

        }else{

            tr[i].style.display="none";

        }

    }

}

</script>

</body>

</html>