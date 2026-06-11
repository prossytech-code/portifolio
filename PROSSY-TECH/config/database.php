<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "prossy_tech"
);

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>