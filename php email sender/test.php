<?php
include('smtp/PHPMailerAutoload.php');

if (isset($_POST['send'])) {
    $to = $_POST['to'];

    // Generate a username with random numbers
    $ml = explode("@", $to);
   // $mt = $ml[0] . rand(1000, 9999);

$otp = rand(1000,9999);
$_SESSION['otp'] = $otp;
    // $pass = $_POST['pass'];

    // Read the HTML template file
    $template = file_get_contents('email_template.html');

    // Replace placeholders with dynamic values
    $template = str_replace('[USERNAME]', $ml[0], $template);
    $template = str_replace('[OTP]', $otp, $template);

    // Create the email body with the template content
    $emailBody = $template;
}

$mail = new PHPMailer();
$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->SMTPSecure = 'tls';
$mail->Host = "smtp.gmail.com";
$mail->Port = 587;
$mail->IsHTML(true);
$mail->CharSet = 'UTF-8';
//$mail->SMTPDebug = 2;
$mail->Username = "dholakrisha342@gmail.com";
$mail->Password = "zyab jsaa moco bpxn";
$mail->SetFrom('dholakrisha342@gmail.com', 'krisha');
$mail->Subject = "Your account info.";
$mail->Body = $emailBody;
$mail->AddAddress($to);

$mail->SMTPOptions = array(
    'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => false
    )
);



if ($mail->Send()) {
    echo "<script>alert('Successfully send! now Enter OTP');</script>";
   
    header("Location:index.php");
    exit();
} else {
    echo "<script>alert('Error Sending OTP!');</script>";
}
?>
