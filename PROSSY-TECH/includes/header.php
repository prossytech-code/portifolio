<?php
$business = "PROSSY TECH";
$owner = "Ahabwe Prossy Promise";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $business; ?></title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<!-- HEADER -->

<header>

<div class="logo">
    <img src="images/logo.png" alt="Logo">
    <h2><?php echo $business; ?></h2>
</div>

<nav>
    <a href="home">Home</a>
    <a href="about">About</a>
    <a href="skills">Skills</a>
    <a href="services">Services</a>
    <a href="portfolio">Portfolio</a>
    <a href="contact">Contact</a>
</nav>

<a href="contact" class="btn">Let's Talk</a>

</header>

<!-- HERO -->

<section class="hero" id="home">

<div class="hero-image">
    <img src="images/pf.jpg" alt="pf">
</div>

<div class="hero-content">

<span class="tag">Welcome To <?php echo $business; ?></span>

<h1>
Technology Solutions &
Digital Innovation
</h1>

<p>
Professional Website Development,
Database Programming,
Graphics Design,
IT Support and Digital Solutions.
</p>

<a href="contact" class="btn">
Contact Me
</a>

</div>

</section>
