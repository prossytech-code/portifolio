<?php
include("../config/database.php");

if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp, "../uploads/".$image);

    mysqli_query($conn,
    "INSERT INTO projects(title,description,image)
     VALUES('$title','$description','$image')");

    echo "<script>alert('Project Added Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Projects</title>
    <link rel="stylesheet" type="text/css" href="../css/admin.css">
</head>
<body>
    <div class="container">

<h1>Add New Project</h1>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Project Title" required><br><br>

    <textarea name="description" placeholder="Project Description" required></textarea><br><br>

    <input type="file" name="image" required><br><br>

    <button type="submit" name="submit">Add Project</button>
</form>
    </div>
</body>
</html>