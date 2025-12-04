<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION["admin_com"])) {
//    echo "
//    <style>
//    .body{
//     width:80%;
// }
//    .container1{
//   width:10%;
// }
//    </style>";
    include '..\admin\navbar.php';

} else {
    include '..\index\navbar.php';
}
?>
    <link rel="stylesheet" href="forget_pass.css">
    <title>Forget password Employers</title>
    <?php

    //   echo $_SESSION["user"];
    $error1 = "";
    $error2 = "";
    $error3 = "";
    $count = 0;
    $error = "";
    //    session_start();
    include '..\index\connection.php';
    // if (isset($_SESSION['cu_name'])) {
    //     $name = $_SESSION['cu_name'];
    //     echo "Email from session: " . htmlspecialchars($name);
    // } 
    $pass = "";
    $pass_new = "";
    // echo htmlspecialchars($_GET['name']);
    if (isset($_POST["confirm"])) {
        if (isset($_SESSION["admin_com"])) {
            $name = $_SESSION["admin_com"];
        } else {
            if (isset($_SESSION["company_name"])) {
                $name = $_SESSION["company_name"];
            }
            else
            {
                $name = $_SESSION["company"];
            }
        }
        // echo $name;
        // $type=$_POST["type"];
        // echo $type;
    
        //  echo $name;
    
        $pass = $_POST['pass'];
        // echo $pass;
        $pass_new = $_POST['pass_new'];
        $passwordPattern = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";
        $passwordPattern = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";

        if ($pass == $pass_new && $pass != "" && preg_match($passwordPattern, $pass)) {
            $pass1 = password_hash($pass, PASSWORD_BCRYPT);

            $str1 = "update `company` set Password='$pass1' where Company_Name='$name'";
            $query1 = mysqli_query($conn, $str1);
            $count = mysqli_affected_rows($conn);
            //  echo $count;
            if ($count == 0) {
                $error = "This Password has already used";
            } else {
                if (isset($_SESSION["admin_com"])) {
                    unset($_SESSION["admin_com"]);
                    echo "<script> alert('Password Changed Successfully');
                            window.location.href='../admin/employers.php';
                            </script>";
                } else {
                    unset($_SESSION["company_name"]);
                    echo "<script> alert('Password Changed Successfully');
             window.location.href='../Employee/login.php';
             </script>";
                }
            }
            //    }
    
            // }
            // }
            // else
            // {
            //     $str1="update `Company` set Password='$pass' where Company_Name='$name'";
            //     $query=mysqli_query($conn,$str1);
            //   //  $run1=mysqli_fetch_assoc($query);
            //     $c= mysqli_num_rows($query);
            //     if(!$query ||$c==0)
            //     {
            //         echo "no found";
            //     }
            // }
    
        } else {
            if ($pass == "" || $pass == "") {
                $error1 = " please Enter Password ";
            }

            if ($pass <> $pass_new) {
                $error2 = " Please Enter Same password ";
            } else
                if (!preg_match($passwordPattern, $pass)) {
                    $error3 = " Password have at least 8 character,uppercase,Special Symbol,Number";
                }
        }
        //echo $name,$pass,$email,$phone;
    }

    ?>
    <!--Title Section-->
    <div class="body">
    <div class="error main">
        <?php echo $error . $error2 . $error3; ?>
    </div>
    <div class="container1">
   
        <div class="title">
            <h3 class="title">Forget Password</h3>
            <div class="underline1"></div>
            Please enter Password
            We will change password<br>
            Confirm password should same as password
        </div>
        <div class="input">
            <form method="POST">

                <div class="inputgroup">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="logo bi bi-file-lock" viewBox="0 0 16 16">
  <path d="M8 5a1 1 0 0 1 1 1v1H7V6a1 1 0 0 1 1-1m2 2.076V6a2 2 0 1 0-4 0v1.076c-.54.166-1 .597-1 1.224v2.4c0 .816.781 1.3 1.5 1.3h3c.719 0 1.5-.484 1.5-1.3V8.3c0-.627-.46-1.058-1-1.224M6.105 8.125A.64.64 0 0 1 6.5 8h3a.64.64 0 0 1 .395.125c.085.068.105.133.105.175v2.4c0 .042-.02.107-.105.175A.64.64 0 0 1 9.5 11h-3a.64.64 0 0 1-.395-.125C6.02 10.807 6 10.742 6 10.7V8.3c0-.042.02-.107.105-.175"/>
  <path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1"/>
</svg>
                    <input id="password" name="pass" type="password" value='<?php echo $pass; ?>' class="input-c" placeholder="password"><br><br>
                    <button id="togglePassword" type="button">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                        </svg>
                        <!-- <img height="20px" width="20px" src="eye.jpeg"  id="eyeIcon"> -->
                        <svg style="display:none;" id="eyeclos" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash-fill" viewBox="0 0 16 16">
                            <path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7 7 0 0 0 2.79-.588M5.21 3.088A7 7 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474z" />
                            <path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12z" />
                        </svg>
                    </button>
                </div>
                <div class="error">
                    <?php echo $error1; ?> 
                </div>
                <div class="inputgroup">
                    <!--form Section-->
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="logo bi bi-file-lock" viewBox="0 0 16 16">
  <path d="M8 5a1 1 0 0 1 1 1v1H7V6a1 1 0 0 1 1-1m2 2.076V6a2 2 0 1 0-4 0v1.076c-.54.166-1 .597-1 1.224v2.4c0 .816.781 1.3 1.5 1.3h3c.719 0 1.5-.484 1.5-1.3V8.3c0-.627-.46-1.058-1-1.224M6.105 8.125A.64.64 0 0 1 6.5 8h3a.64.64 0 0 1 .395.125c.085.068.105.133.105.175v2.4c0 .042-.02.107-.105.175A.64.64 0 0 1 9.5 11h-3a.64.64 0 0 1-.395-.125C6.02 10.807 6 10.742 6 10.7V8.3c0-.042.02-.107.105-.175"/>
  <path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1"/>
</svg>
                    <input id="password1" name="pass_new" value='<?php echo $pass_new; ?>' type="password" class="input-c" placeholder="Confirm Password">
                    <button id="togglePassword1" type="button">
                        <svg id="eyeIcon1" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                        </svg>
                        <!-- <img height="20px" width="20px" src="eye.jpeg"  id="eyeIcon"> -->
                        <svg style="display:none;" id="eyeclos1" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash-fill" viewBox="0 0 16 16">
                            <path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7 7 0 0 0 2.79-.588M5.21 3.088A7 7 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474z" />
                            <path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12z" />
                        </svg>
                    </button>
                </div>
                <div class="error">
                    <?php echo $error1; ?> 
                </div>
        </div>
        <div class="btn-confirm">
            <!-- <div class="checkbox">
                <input type="checkbox" value="keep me sign up">Remember me
            </div> -->
            <button type="submit" name="confirm" value="Confirm" class="confirm">Confirm</button>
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
    <script>
        const passwordInput = document.getElementById('password');
        const togglePasswordButton = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeclos = document.getElementById('eyeclos');
        const passwordInput1 = document.getElementById('password1');
        const togglePasswordButton1 = document.getElementById('togglePassword1');
        const eyeIcon1 = document.getElementById('eyeIcon1');
        const eyeclos1 = document.getElementById('eyeclos1');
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
        togglePasswordButton1.addEventListener('click', () => {
            const isPassword1 = passwordInput1.type === 'password' ?
                'password' : 'text';

            // Update the eye icon
            if (isPassword1 === 'password') {
                eyeIcon1.style.display = 'none';
                eyeclos1.style.display = 'block';
                passwordInput1.type = 'text';
            } else {
                eyeIcon1.style.display = 'block';
                eyeclos1.style.display = 'none';
                passwordInput1.type = 'password';
            }
        });
//         window.onload = function () {
//     const username = localStorage.getItem("username");

//     // const type = localStorage.getItem("type");
//         // console.log("No username found in localStorage");
//         // // Optional: Redirect back to login if username is missing
       
   
//         //  console.log("Username found:",type);
//         // Use the username as needed (e.g., display it, prefill fields, etc.)
//         document.getElementById("username-display").value = username;
//         // document.getElementById("type").value = type;
        

// };

    </script>
<?php
if (isset($_SESSION["admin_com"])) {
    echo "</body>
    </html>";
} else {
    include '..\index\footer.php';
}
?>
