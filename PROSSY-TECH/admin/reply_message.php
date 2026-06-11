<?php
include("../config/database.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result = mysqli_query($conn, "SELECT * FROM messages WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Message not found.");
}
if(isset($_POST['send']))
{
    $to = $row['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    require '../PHPMailer/_lib/_src/PHPMailer.php';
    require '../PHPMailer/_lib/_src/SMTP.php';
    require '../PHPMailer/_lib/_src/Exception.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer();

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'prossytech004@gmail.com';
    $mail->Password = 'promise49573';

    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('prossytech004@gmail.com', 'Prossy Tech');
    $mail->addAddress($to);

    $mail->Subject = $subject;
    $mail->Body = $message;

    if($mail->send())
    {
        echo "Email sent successfully!";
    }
    else
    {
        echo "Failed to send email.";
    }
}
?>

<form method="POST">
    <h3>Reply to <?php echo isset($row['name']) ? $row['name']: 'Customer'; ?></h3>

    <input type="text" name="subject"
           placeholder="Subject" required><br><br>

    <textarea name="message"
              rows="6" cols="50"
              placeholder="Type reply here..."
              required></textarea><br><br>

    <button name="send">Send Reply</button>
</form>