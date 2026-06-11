<!-- PORTFOLIO -->

<?php
include("config/database.php");
?>

<section class="portfolio-section" id="portfolio">
<link rel="stylesheet" href="css/style.css">

<h2>My Portfolio</h2>

<div class="portfolio-container">

<?php

$projects = mysqli_query($conn,
"SELECT * FROM projects ORDER BY id DESC");

while($row = mysqli_fetch_assoc($projects)){

?>

<div class="portfolio-card">

<img
src="uploads/<?php echo $row['image']; ?>"
style="object-fit:cover;border-radius:10px;">

<h3><?php echo $row['title']; ?></h3>

<p><?php echo $row['description']; ?></p>

</div>

<?php } ?>

</div>

</section>