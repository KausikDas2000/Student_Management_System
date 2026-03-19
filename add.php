<?php include "config/db.php";

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$img);

    mysqli_query($conn, "INSERT INTO students(name,email,phone,course,image)
    VALUES('$name','$email','$phone','$course','$img')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">

<h3>Add Student</h3>

<form method="POST" enctype="multipart/form-data">
<input type="text" name="name" placeholder="Name" class="form-control mb-2" required>
<input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
<input type="text" name="phone" placeholder="Phone" class="form-control mb-2">
<input type="text" name="course" placeholder="Course" class="form-control mb-2">
<input type="file" name="image" class="form-control mb-2">

<button name="submit" class="btn btn-success">Add</button>
</form>

</body>
</html>