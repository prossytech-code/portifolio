<?php
include("../config/database.php");

$result = mysqli_query($conn,"SELECT * FROM projects");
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
        
<h1>All Projects</h1>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Image</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td>
        <img src="../uploads/<?php echo $row['image']; ?>" width="100">
    </td>
    <td>
    <a href="edit_project?id=<?php echo $row['id']; ?>">Edit</a> |
    <a href="delete_project?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Delete this project?');"> Delete</a>
    </td>
</tr>
<?php } ?>

</table>

   </div>
</body>
</html>
