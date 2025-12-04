<?php
session_start();
include('smtp/PHPMailerAutoload.php');
$phone=$_SESSION["phone"];
$email=$_SESSION["email"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = $_POST['email']; // User's email
    $name = $_POST['name']; // User's name

    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // SMTP Server
        $mail->SMTPAuth = true;
        $mail->Username = 'chiral779@gmail.com'; // Your Gmail ID
        $mail->Password = "ecom zlkj tyue uyey"; // Use Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Sender & Recipient
        $mail->setFrom('jobs@gmail.com', 'Find A job');
        $mail->addAddress($to, $name);

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = 'Job Hiring Notification';
        $mail->Body = "
            <p>Dear <strong>$name</strong>,</p>
            <p>Congratulations! You have been hired for the position.</p>
            <p>if you are intersted then contact the company phone:-$phone and 
            Email:-$email
            <p>Best Regards,<br>Your Company</p>
        ";

        // Send Email
        if ($mail->send()) {
            echo "Email sent successfully to $to.";
        } else {
            echo "Error: Email not sent.";
        }
    } catch (Exception $e) {
        echo "Mailer Error: " . $mail->ErrorInfo;
    }
}
?>
