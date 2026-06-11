<!-- CONTACT -->
<?php
include("config/database.php");

if(isset($_POST['send']))
{
    echo "Form submitted";

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO messages(name,email,Phone_number,message)
            VALUES('$name','$email','$Phone_number','$message')";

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

<link rel="stylesheet" href="css/style.css">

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
