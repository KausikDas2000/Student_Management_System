<?php include "config/db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Student Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Student Management System</h2>

<a href="add.php" class="btn btn-primary mb-3">Add Student</a>

<form method="GET" action="search.php" class="mb-3">
    <input type="text" name="search" placeholder="Search..." class="form-control">
</form>

<?php
$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$res = mysqli_query($conn, "SELECT * FROM students LIMIT $start,$limit");
?>

<table class="table table-bordered">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Image</th><th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['course'] ?></td>
<td><img src="uploads/<?= $row['image'] ?>" width="50"></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<?php
$total = mysqli_query($conn, "SELECT COUNT(*) as count FROM students");
$count = mysqli_fetch_assoc($total)['count'];
$pages = ceil($count / $limit);

for($i=1;$i<=$pages;$i++){
    echo "<a href='?page=$i' class='btn btn-secondary m-1'>$i</a>";
}
?>

</body>
</html>