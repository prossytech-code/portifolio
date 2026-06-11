<?php
include("../config/database.php");

mysqli_query($conn,"UPDATE messages SET status = 'read'");

$result = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
?>

<h2>Contact Messages</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone_number</th>
    <th>Message</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['Phone_number']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo $row['created_at']; ?></td>

    <td>
        <a href="reply_message?id=<?php echo 
        $row['id']; ?>" class="btn-reply">
        Reply
        </a>
    </td>

</tr>
<?php } ?>

</table>