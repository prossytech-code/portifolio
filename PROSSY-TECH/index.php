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

<span class="tag">WELCOME! TO <?php echo $business; ?></span>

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

<!-- ABOUT -->

<section class="about-section" id="about">

<div class="about-img">
    <img src="images/bg.jpg" alt="">
</div>

<div class="about-content">

<span>About Me</span>

<h2>
Building Professional Digital Solutions
</h2>

<p>
My name is <?php echo $owner; ?>.

I am an Information Technology student at
Victoria University and founder of PROSSY TECH.

I specialize in Website Development,
Database Programming and management, Graphics Design,
Computer Maintenance and IT Consultancy.
</p>

<div class="info-box">
<p><strong>Name:</strong> <?php echo $owner; ?></p>
<p><strong>Business:</strong> PROSSY TECH & PROSSY STORE</p>
<p><strong>Location:</strong> Kampala, Uganda</p>
<p><strong>Email:</strong> prossytech004@gmail.com</p>
</div>

</div>

</section>

<!-- SKILLS -->

<section class="skills-section" id="skills">

<h2>My Work Skills</h2>

<div class="skills-container">

<div class="skill-card">
<h3>HTML & CSS</h3>
<div class="progress">
<div class="progress-bar" style="width:98%">98%</div>
</div>
</div>

<div class="skill-card">
<h3>PHP & MySQL</h3>
<div class="progress">
<div class="progress-bar" style="width:95%">95%</div>
</div>
</div>

<div class="skill-card">
<h3>JavaScript</h3>
<div class="progress">
<div class="progress-bar" style="width:65%">65%</div>
</div>
</div>

<div class="skill-card">
<h3>Database Programming & Management</h3>
<div class="progress">
<div class="progress-bar" style="width:95%">95%</div>
</div>
</div>

<div class="skill-card">
<h3>Web Development & Design</h3>
<div class="progress">
<div class="progress-bar" style="width:95%">95%</div>
</div>
</div>

</div>

</section>

<!-- SERVICES -->

<section class="services-section" id="services">

<h2>My Services</h2>

<div class="services-container">

<div class="service-card">
<i class="fas fa-code"></i>
<h3>Website Development</h3>
<p>Responsive business and school websites.</p>
</div>

<div class="service-card">
<i class="fas fa-database"></i>
<h3>Database Systems</h3>
<p>PHP & MySQL database solutions.</p>
</div>

<div class="service-card">
<i class="fas fa-paint-brush"></i>
<h3>Graphics Design</h3>
<p>Logos, posters, banners and branding.</p>
</div>

<div class="service-card">
<i class="fas fa-laptop"></i>
<h3>IT Support</h3>
<p>Computer maintenance and troubleshooting.</p>
</div>

</div>

</section>

<!-- PORTFOLIO -->

<?php
include("config/database.php");
?>

<section class="portfolio-section" id="portfolio">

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

<!-- CONTACT -->
<?php
include("config/database.php");

if(isset($_POST['send']))
{
    echo "Form submitted";

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO messages(name,email,message)
            VALUES('$name','$email','$message')";

    if(mysqli_query($conn,$sql))
    {
        echo " Message saved";
    }
    else
    {
        echo mysqli_error($conn);
    }
}
?>
<section class="contact-section" id="contact">

<h2>Contact Me</h2>

<form method="POST">

<input type="text" name="name"
placeholder="Your Name" required>

<input type="email" name="email"
placeholder="Your Email" required>

<input type="text" name="Phone_number" placeholder="Phone_number">

<textarea name="message"
placeholder="Your Message"
required></textarea>

<button type="submit" name="send">Send Message</button><br>

<div class="social-links d-none d-md-flex align-items-center">
          <a href=" " class="tiktok"><i class="fab fa-tiktok"></i></a>
          <a href=" " class="facebook"><i class="fab fa-facebook-f"></i></a>
          <a href=" " class="instagram"><i class="fab fa-instagram"></i></a>
          <a href=" " class="linkedin"><i class="fab fa-linkedin"></i></a>
          <a href=" " class="youtube"><i class="fab fa-youtube"></i></a>
          <a href=" " class="github"><i class="fab fa-github"></i></a>
</div>

</form>

</section>

<!-- FOOTER -->

<footer>
    <h2>PROSSY TECH</h2>
    <p>Technology Solutions & Digital Innovation</p>
    <p>&copy; 2026 All Rights Reserved.</p>
</footer>

</body>
</html>