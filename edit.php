<?php
include "config/db.php";

$id = $_GET['id'];
$res = mysqli_query($conn,"SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($res);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    if($_FILES['image']['name']){
        $img = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$img);
    } else {
        $img = $row['image'];
    }

    mysqli_query($conn,"UPDATE students SET 
    name='$name', email='$email', phone='$phone',
    course='$course', image='$img' WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">

<h3>Edit Student</h3>

<form method="POST" enctype="multipart/form-data">
<input type="text" name="name" value="<?= $row['name'] ?>" class="form-control mb-2">
<input type="email" name="email" value="<?= $row['email'] ?>" class="form-control mb-2">
<input type="text" name="phone" value="<?= $row['phone'] ?>" class="form-control mb-2">
<input type="text" name="course" value="<?= $row['course'] ?>" class="form-control mb-2">
<input type="file" name="image" class="form-control mb-2">

<button name="update" class="btn btn-primary">Update</button>
</form>

</body>
</html>