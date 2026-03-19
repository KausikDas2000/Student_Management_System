<?php include "config/db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">

<h3>Search Results</h3>

<?php
$search = $_GET['search'];

$res = mysqli_query($conn,"SELECT * FROM students 
WHERE name LIKE '%$search%' 
OR email LIKE '%$search%' 
OR course LIKE '%$search%'");
?>

<table class="table table-bordered">
<tr><th>Name</th><th>Email</th><th>Course</th></tr>

<?php while($row = mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['course'] ?></td>
</tr>
<?php } ?>

</table>

<a href="index.php" class="btn btn-secondary">Back</a>

</body>
</html>