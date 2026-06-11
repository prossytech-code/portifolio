<?php
include("../config/database.php");

    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM projects WHERE id='$id'");

    header("Location: view_projects");
    
?>