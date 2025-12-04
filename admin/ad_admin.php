<?php
include '../admin/ad_navbar.php';
include '../index/connection.php';

$name = "";
$pass = "";
$email = "";
$count = 0;
$error1 = "";
$error = "";
$error3 = "";
$error0 = "";
$db_check = "";
  
if (isset($_POST['name'])) {
    $name = $_POST['name'];
}

if($_SERVER['REQUEST_METHOD']=="POST"){
    $name = trim($_POST['name']);
    $pass = trim($_POST['pass']);
    
    if ($name != "" && $pass != "") {
        $pass1=password_hash($pass,PASSWORD_BCRYPT);

        $str = "INSERT INTO `admin` VALUES('$name','$pass1')";
            $query = mysqli_query($conn, $str);  
        if($query)
        {
           $_SESSION["admin1"]=$name;
            echo "<script> alert('Successfully add');
            window.location.href='../admin/edit_admin.php';
            </script>"; 
        }
        else{
            echo "<script> alert('Already exist Name');
           
            </script>"; 
        }
    } else {
        if ($name == "") {
            $error1 = " Please Enter Name !";
        }

        if ($pass == "") {
            $error3 = " Please Enter Password !";
        }
    }
}

?>
<style>
    .login{
    margin-left:-90px;
    }
  

</style>

<title>Add Admin</title>
<link rel="stylesheet" href="login_admin.css">
<div class="body">
    <p class="error main"><?php echo $error; ?></p>

    <div class="container1">
        <!-- <div class="text"> -->
        <div class="title">
            <h3 class="title">Add Admin
            </h3>
            <div class="underline"></div>
            Please enter name and password<br>
            We will Add You
        </div>
        <div class="input">
            <form method="post">

                <div class="inputgroup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-person logo" viewBox="0 0 16 16">
                        <path
                            d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                    </svg>
                    <input name="name" id="name" type="text" value="<?php echo $name; ?>" class="input-c"
                        placeholder="Enter Organization Name" />

                </div>
                <p class="error"><?php echo $error1; ?></p>

                <div class="inputgroup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="logo bi bi-file-lock" viewBox="0 0 16 16">
                        <path
                            d="M8 5a1 1 0 0 1 1 1v1H7V6a1 1 0 0 1 1-1m2 2.076V6a2 2 0 1 0-4 0v1.076c-.54.166-1 .597-1 1.224v2.4c0 .816.781 1.3 1.5 1.3h3c.719 0 1.5-.484 1.5-1.3V8.3c0-.627-.46-1.058-1-1.224M6.105 8.125A.64.64 0 0 1 6.5 8h3a.64.64 0 0 1 .395.125c.085.068.105.133.105.175v2.4c0 .042-.02.107-.105.175A.64.64 0 0 1 9.5 11h-3a.64.64 0 0 1-.395-.125C6.02 10.807 6 10.742 6 10.7V8.3c0-.042.02-.107.105-.175" />
                        <path
                            d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1" />
                    </svg>
                    <input name="pass" type="password" value='<?php echo $pass; ?>' class="input-c"
                        placeholder="password" id="password" /><br><br>
                    <button id="togglePassword" type="button">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-eye-fill" viewBox="0 0 16 16">
                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                            <path
                                d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                        </svg>
                        <!-- <img height="20px" width="20px" src="eye.jpeg"  id="eyeIcon"> -->
                        <svg style="display:none;" id="eyeclos" xmlns="http://www.w3.org/2000/svg" width="16"
                            height="16" fill="currentColor" class="bi bi-eye-slash-fill" viewBox="0 0 16 16">
                            <path
                                d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7 7 0 0 0 2.79-.588M5.21 3.088A7 7 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474z" />
                            <path
                                d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12z" />
                        </svg>
                    </button>
                </div>
                <p class="error"><?php echo $error3; ?></p>
                <center>
                <div class="bottom">
                <a href="../admin/login_admin.php" class="text-white">Click for Login</a>
             
                </div>
            </center>
                <div class="btn-login">
                    <!-- <div class="checkbox">
                 <input type="checkbox" value="keep me sign up">Keep me sign up
             </div> -->

                    <button type="submit" name="add1" value="login" class="login">Add</button>
            </form>
        </div>

    </div>
</div>
</div>

<?php

include 'footer_ad.php';
?>
<script>
    // const type=localStorage.getItem("type");
    // alert(type);
    // document.getElementById("type").value = type;
    const passwordInput = document.getElementById('password');
    const togglePasswordButton = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    const eyeclos = document.getElementById('eyeclos');
    togglePasswordButton.addEventListener('click', () => {
        // Toggle the input type
        const isPassword = passwordInput.type === 'password' ?
            'password' : 'text';

        // Update the eye icon
        if (isPassword === 'password') {
            eyeIcon.style.display = 'none';
            eyeclos.style.display = 'block';
            passwordInput.type = 'text';
        } else {
            eyeIcon.style.display = 'block';
            eyeclos.style.display = 'none';
            passwordInput.type = 'password';
        }
    });

</script>
