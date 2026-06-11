<?php
include "../config/database.php";

$ip = $_SERVER['REMOTE_ADDR'];

mysqli_query($conn,
"INSERT INTO visitors(ip_address)
VALUES('$ip')");
?>

<?php
header("Location: dashboard");
exit();
?>