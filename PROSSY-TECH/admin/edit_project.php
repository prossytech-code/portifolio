<?php
include("../config/database.php");

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM projects WHERE id='$id'");
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title=$_POST['title'];
    $description=$_POST['description'];

    mysqli_query($conn,
    "UPDATE projects
    SET title='$title',
    description='$description'
    WHERE id='$id'");

    header("Location:view_projects");
}
?>

<form method="POST">

<input type="text"
name="title"
value="<?php echo $row['title']; ?>">

<br><br>

<textarea name="description"><?php echo $row['description']; ?></textarea>

<br><br>

<input type="submit" name="update" value="Update Project">

</form>