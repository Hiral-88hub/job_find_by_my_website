<?php
 if(session_status() === PHP_SESSION_NONE)
      {
     session_start();  
}
//session_start();
//echo $_SESSION["admin1"];
if(isset($_SESSION["admin1"])||isset($_SESSION["admin_emp"])||isset($_SESSION["admin_com"]))
{
echo "    <style>
    .body{
        width: 80%;
    }
    .container{
        width:70%;
    }
</style>";
    include '..\admin\navbar.php';
    // unset($_SESSION["admin1"]);
}else{
    include '..\index\navbar.php';
}
?>
<style>
    .body {
        color: white;
        background: linear-gradient(to right, rgb(90, 90, 90), rgb(90, 89, 100)), url(../index/img/all1.webp);
        background-size: cover;
        background-blend-mode: multiply;
        /* font-size: 1.3em; */
        /* margin-top:6vh; */
        background: linear-gradient(to right, rgba(21, 21, 187, 0.5), rgba(18, 18, 142, 0.5)), url(../index/img/office1.avif);
        background: linear-gradient(to right, rgba(21, 21, 187, 0.5), rgba(18, 18, 142, 0.5)), url(../index/img/all.jpg);
        background-size: cover;
        padding: 2vh;
        padding-top: 0;
    }

    /* div {
    font-size: 1em;
} */

    .container1 {
        height: 90vh;
        width: 50vw;
        box-shadow: 3px 4px 10px rgb(242, 238, 238);
        background-color: transparent;
        color: white;
        margin: auto;
        /* margin: 10vh auto; */
        padding: 0vh 10vh;
        display: flex;
        flex-direction: column;
        justify-content: space-evenly;
        /* border:20px solid black; */
    }

    .underline1 {
        width: 120px;
        margin-bottom: 10px;
        border-bottom: 2px solid skyblue;
    }

    .input {
        background-color: transparent;
        height: 20vh;
        width: 52vw;
        display: flex;
        flex-direction: column;
        justify-content: space-evenly;
        margin-top: 5vh;
    }

    .inputgroup {
        display: flex;
        align-items: center;
        /* margin-bottom: 20px; */
    }

    .logo {
        height: 17px;
        /* margin-right: -20px; */
        width: 17px;
        /* margin-bottom:-2px;  */
    }

    .input-c {
        color: white;
        background-color: transparent;
        border-color: transparent;
        border-bottom: 2px solid white;
        box-sizing: border-box;
        margin-left: 2vh;
        width: 70%;
    }

    .input-c::placeholder {
        color: rgb(208, 207, 223);
    }

    .btn-confirm {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto;
        width: 100%;
    }

    .logo:hover {
        color: gray;
    }

    .error {
        height: auto;
        width: 80%;
        background: rgba(26, 33, 96, 0.5);
        background-blend-mode: blur(5px);
        color: rgb(238, 231, 231);
        box-sizing: border-box;
        display: inline-flex;
        border-radius: 15px;
        box-shadow: 3px 4px 10px rgb(242, 238, 238);
        margin: 1rem 0;
    }

    .main {
        margin-left: 10vw;
        text-align: center;
        margin-top: 0;
    }

    .confirm {
        background-color: transparent;
        color: white;
        padding: 8px 15px;
        border: none;
        cursor: pointer;
        box-shadow: 3px 4px 10px white;
    }

    .confirm:hover {
        background-color: white;
        color: gray;
    }

    @media(min-width:1404px) {
        .container1{
            width: 50vw;
            height: 60vh;
            padding: 5%;
        }

    }

    @media(max-width:1023px) {
        .container1{
            height: 60vh;
            width: 60vw;
            padding: 5%;
        }

        .input-c {
            width: 35vw;
        }
    }

    #togglePassword {
        background: none;
        border: none;
        cursor: pointer;
        outline: none;
        position: relative;
        right: 2vw;
        padding: 5px;
        color: white;
        overflow: hidden;
    }

    #togglePassword1 {
        background: none;
        border: none;
        cursor: pointer;
        outline: none;
        position: relative;
        right: 2vw;
        padding: 5px;
        color: white;
        overflow: hidden;
    }

    .line {
        color: black;
    }

    #otp {
        display: none;
    }

    #next {
        display: none;
    }
</style>
<title>Mail sender</title>
<?php
// Remove OTP after successful verification
$pass = "";
$pass_new = "";
$entered_otp = "";
$stored_otp = 0;
if (isset($_POST['verify'])) {
    if (isset($_POST['otp'])) {
        $entered_otp = $_POST['otp']; // User-entered OTP
    }
    if (isset($_SESSION['otp'])) {
        $stored_otp = $_SESSION['otp']; // OTP stored in session
    }
    if ($entered_otp == $stored_otp && $stored_otp <> 0) {
        unset($_SESSION['otp']);
        echo "<script>alert('OTP Verified Successfully!');</script>";
        if (isset($_SESSION["user_name"])||isset($_SESSION["admin_emp"])) {
           // header("Location:..\Employee\forget_pass.php");// Remove OTP after successful verification
           echo '<script>window.location.replace("../Employee/forget_pass.php");</script>';
           exit();
        } else if (isset($_SESSION["company_name"])||isset($_SESSION["admin_com"])) {
           
           // header("Location:..\Employers\forget_pass_com.php");// Remove OTP after successful verification
           echo '<script>window.location.replace("../Employers/forget_pass_com.php");</script>';
           exit();
        }  elseif(isset($_SESSION["admin1"]))
        {
            echo '<script>window.location.replace("../admin/forget_pass_ad.php");</script>';
            exit();
        }
    } 
  
    else {
        echo "<script>alert('Invalid OTP. Please try again.');
         window.onload = function() {
        let next = document.getElementById('next');
        let send = document.getElementById('send');
        let otp = document.getElementById('otp');
        send.style.display = 'none'; // Enable the send button
        next.style.display = 'block'; // Show next element
        otp.style.display = 'block'; // Show OTP input
    };
        </script>";
    }
}
// // echo htmlspecialchars($_GET['name']);
if (isset($_POST["send"])) {
    include('smtp/PHPMailerAutoload.php');
    $to = $_POST['to'];

    // Generate a username with random numbers
    $ml = explode("@", $to);
    // $mt = $ml[0] . rand(1000, 9999);
    $otp = rand(1000, 9999);
    $_SESSION['otp'] = $otp;
    // $pass = $_POST['pass'];
    // Read the HTML template file
    $template = file_get_contents('email_template.html');
    // Replace placeholders with dynamic values
    $template = str_replace('[USERNAME]', $ml[0], $template);
    $template = str_replace('[OTP]', $otp, $template);
    // Create the email body with the template content
    $emailBody = $template;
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
    $mail->SetFrom('FIND A JOB', 'FIND A JOB');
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
        echo "<script>
    window.onload = function() {
        alert('Successfully sent! Now enter OTP');
        let email=document.getElementById('email');
        let next = document.getElementById('next');
        let send = document.getElementById('send');
        let otp = document.getElementById('otp');
         send.style.display = 'none';
         email.style.display = 'none';
        send.disabled = true; // Enable the send button
        next.style.display = 'block'; // Show next element
        otp.style.display = 'block'; // Show OTP input
    };
</script>";


        // header("Location:index.php");
        // exit();
    } else {
        echo "<script>alert('Error Sending OTP!');</script>";
    }
    // // $type=$_POST["type"];
// // echo $type;

    // //  echo $name;

    //     // $pass = $_POST['pass'];
//    // echo $pass;
//     $pass_new = $_POST['pass_new'];
}
ob_end_flush();
?>
<div class="body">
    <div class="error main">
        <?php //echo $error.$error2.$error3; ?>
    </div>
    <div class="container1">

        <div class="title">
            <h3 class="title">Forget Password</h3>
            <div class="underline1"></div>
            Please enter Email
            We will Send OTP<br>
            Confirm OTP..
        </div>
        <div class="input">
            <form method="POST">
                <div class="inputgroup" id="email">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-envelope logo" viewBox="0 0 16 16">
                        <path
                            d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
                    </svg>
                    <input name="to" type="text" value='<?php echo $pass; ?>' class="input-c"
                        placeholder="Enter Email"><br><br>
                    <!-- <button id="togglePassword" type="button">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope logo" viewBox="0 0 16 16">
                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                        </svg>
                         <img height="20px" width="20px" src="eye.jpeg"  id="eyeIcon"> 
                        <svg style="display:none;" id="eyeclos" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope logo" viewBox="0 0 16 16">
                            <path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7 7 0 0 0 2.79-.588M5.21 3.088A7 7 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474z" />
                            <path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12z" />
                        </svg>
                    </button> -->
                </div>
                <div class="error">

                </div>
                <div class="inputgroup" id="otp">
                    <!--form Section-->
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="logo bi bi-file-lock" viewBox="0 0 16 16">
                        <path
                            d="M8 5a1 1 0 0 1 1 1v1H7V6a1 1 0 0 1 1-1m2 2.076V6a2 2 0 1 0-4 0v1.076c-.54.166-1 .597-1 1.224v2.4c0 .816.781 1.3 1.5 1.3h3c.719 0 1.5-.484 1.5-1.3V8.3c0-.627-.46-1.058-1-1.224M6.105 8.125A.64.64 0 0 1 6.5 8h3a.64.64 0 0 1 .395.125c.085.068.105.133.105.175v2.4c0 .042-.02.107-.105.175A.64.64 0 0 1 9.5 11h-3a.64.64 0 0 1-.395-.125C6.02 10.807 6 10.742 6 10.7V8.3c0-.042.02-.107.105-.175" />
                        <path
                            d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1" />
                    </svg>
                    <input name="otp" value='<?php echo $pass_new; ?>' type="text" class="input-c" placeholder="OTP">
                    <!-- <button id="togglePassword1" type="button">
                        <svg id="eyeIcon1" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                        </svg>
                         <img height="20px" width="20px" src="eye.jpeg"  id="eyeIcon"> 
                        <svg style="display:none;" id="eyeclos1" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash-fill" viewBox="0 0 16 16">
                            <path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7 7 0 0 0 2.79-.588M5.21 3.088A7 7 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474z" />
                            <path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12z" />
                        </svg>
                    </button> -->
                </div>
                <div class="error">
                    <?php //echo $error1; ?>
                </div>
        </div>
        <div class="btn-confirm">
            <!-- <div class="checkbox">
                <input type="checkbox" value="keep me sign up">Remember me
            </div> -->
            <button type="submit" name="send" id="send" value="send otp" class="confirm">Send OTP</button>
            <!-- </form> -->
            <!-- <form method="post" action="index.php"> -->
            <button type="submit" name="verify" id="next" value="next" class="confirm">Next</button>
        </div>
        <!-- <input type="hidden" name="username" id="username-display"> -->
        <!-- <input type="hidden" name="type" id="type"> -->

        </form>


        <!--form Section end-->
        <!-- <div class="bottom">
            google and facebook signin section
             <div class="signin"><a href="#">sign-up with google</a></div>
             <div class="signin"><a href="#">sign-up with facebook</a></div>
         </div>-->
        <!-- <p id="username-display"></p> -->
    </div>
</div>
<?php
if(isset($_SESSION["admin1"])||isset($_SESSION["admin_emp"])||isset($_SESSION["admin_com"]))
{
   // include '..\admin\footer_ad.php';
    // unset($_SESSION["admin1"]);
}else{
    include '..\index\footer.php';
}

?>