<?php
  include '..\index\navbar.php';
?>
     <link rel="stylesheet" href="sign_up.css">
      <title>sign up</title>
     <?php
ob_start();
        include '..\index\connection.php';
        // $conn = new mysqli("localhost", "root", "", "job");

        // if ($conn->connect_error) {
        //     die("Connection failed: " . $conn->connect_error);
        // }
        $name = "";
        $pass = "";
        $email = "";
        $phone = "";
        $error1 = "";
        $error2 = "";
        $error3 = "";
        $error4 = "";
        // $rad = "";
        // $count = 0;
        // $place="User Name";
        //  if(isset($POST['name'])  && isset($_POST['pass']) && isset($_POST['email']) && isset($_POST['phone']))
        //     {
        //     $name=$_POST['name'];
        //     $pass=$_POST['pass'];
        //     $email=$_POST['email'];
        //     $phone=$_POST['phone'];
        //  }

        // while ($result = mysqli_fetch_assoc($query)) {
        //     echo $result["UserName"];
        // }

        if (isset($_POST["signup"])) {
            $name = $_POST['name'];
            $pass = $_POST['pass'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $exp = "/^[6-9][0-9]{9}$/";

            // if (isset($_POST["rad"])) {
            //     $rad = $_POST["rad"];
            // } else {
            //     $rad = "user";
            // }

            //echo $rad;
            $passwordPattern = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";

            if (preg_match('/^[A-Za-z]/', $name) && preg_match($passwordPattern, $pass) && preg_match($exp, $phone) && filter_var($email, FILTER_VALIDATE_EMAIL) && $name != "" && $pass != "" && $email != "" && $phone != "") {
                //echo $name,$pass,$email,$phone;
                // if ($rad == "user") {
                 $pass1=password_hash($pass,PASSWORD_BCRYPT);
                $str = "insert into `user_detail` (`UserName`, `Password`, `Email`, `Phone`) values ('$name','$pass1','$email',$phone)";
                    // $str="INSERT INTO `user_detail` (`UserName`, `Password`, `Email`, `Phone`, `Eduationn`, `Feedback`, `Education`, `Experience`, `Department`, `Job type`, `Location`, `Salary`, `Save jobs`) VALUES ('$email', '$name', '$pass', $phone, 'ggf', 'fgh', 'htfh', 'fgh', 'ftgh', 'fgh', 'fgh', '756756', 'tfhfgh')";
                    $query = mysqli_query($conn, $str);
                   
                // } else {
                //     // echo "ccom";
                //     $str = "insert into `company` (`Company_Name`, `password`, `Email`, `phone`) values ('$name','$pass','$email',$phone)";
                //     // $str="INSERT INTO `user_detail` (`UserName`, `Password`, `Email`, `Phone`, `Eduationn`, `Feedback`, `Education`, `Experience`, `Department`, `Job type`, `Location`, `Salary`, `Save jobs`) VALUES ('$email', '$name', '$pass', $phone, 'ggf', 'fgh', 'htfh', 'fgh', 'ftgh', 'fgh', 'fgh', '756756', 'tfhfgh')";
                //     $query = mysqli_query($conn, $str);
                
            
                // }
                //   $str="select `Email` from `user_detail`";
                //   $query= mysqli_query($conn, $str);
                //   while($run=mysqli_fetch_assoc($query))
                //   {
                //       $em_db= $run["Email"];

                //   }
                if (!$query) {
                    // echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    //     <strong>Not Successs!</strong> This User Name or Company Name already Exist Please Enter Other Name ! 
                    //     <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                    //       <span aria-hidden='true'>&times;</span>
                    //     </button> 
                    //   </div>";
                    // $count = 0;
                    $error1 = "Please Enter Another Name This is used";
                } else {
                    // $count = 1;
                    echo "inserted";
                    $_SESSION["user"] = $name;
                    //  echo $_SESSION["user"];
                    echo "<script> alert('Success Registered');
                    window.location.href='../index/home.php';
                    </script>"; 
                    // echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    //     <strong>Successs!</strong> You are successfully registred ! 
                    //     <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                    //       <span aria-hidden='true'>&times;</span>
                    //     </button> 
                    //   </div>  ";
                }
            } else {
                if ($name == "") {
                    $error1 = " Please Enter Name !";
                } else if (!preg_match('/^[A-Za-z]/', $name)) {
                    $error1 = "User Name must be start from letter!";
                }
                // if ($rad == "") {
                //     $error0 = " Please select user or company !";
                // }
                if ($email == "") {
                    $error2 = " Please Enter Email !";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error2 = "Please Enter valid Email";
                }
                if ($pass == "") {
                    $error3 = " Please Enter Password !";
                } elseif (!preg_match($passwordPattern, $pass)) {
                    $error3 = " Password must be at least 8 characters long, contain at least one uppercase letter, one number, and one special character.!";
                }
                if ($phone == "") {
                    $error4 = " Please Enter Phone !";
                } elseif (!preg_match($exp, $phone)) {
                    $error4 = "Please Enter Valid 10 number Mobile number!";
                }
                //                 echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                //   <strong>Not Successs!</strong> $error1 $error3 $error2 $error4    
                //   <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                //     <span aria-hidden='true'>&times;</span>
                //   </button> </div>";
                //echo 'Please Enter All value';
            }
        }
        ?>
     <!--Title Section-->
	 <div class="body">
     <div class="containerbox">
         <div class="title">
             <h3 class="title">Sign up</h3>
             <div class="underline"></div>
             Please enter information, password must have at least 8
             digit with uppercase,lowercase and number
             We will send email on your account
         </div>
         <div class="input">
             <form method="post">
                 <!-- <div class="inputgroup1">
                     <div class="radio">Are You:</div>
                     <div class="radio"><input type="radio" name="rad" value="company" /* if ($rad == "company") {
                                                                                            echo "checked";
                                                                                        } >Company?</div>
                     <div class="radio"><input type="radio" name="rad" value="user"  if ($rad == "user") {
                                                                                        echo "checked";
                                                                                    } */?>>User?</div>
                 </div> -->
                 
                 <div class="inputgroup">
                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person logo" viewBox="0 0 16 16">
                         <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                     </svg>
                     <input name="name" type="text" value="<?php echo $name; ?>" class="input-c" placeholder="Enter User Name" />


                 </div>
                 <?php
                    echo  "<p class='error'>" . $error1 . "</p>";
                    ?>
                 <div class="inputgroup">
                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="logo bi bi-file-lock" viewBox="0 0 16 16">
                         <path d="M8 5a1 1 0 0 1 1 1v1H7V6a1 1 0 0 1 1-1m2 2.076V6a2 2 0 1 0-4 0v1.076c-.54.166-1 .597-1 1.224v2.4c0 .816.781 1.3 1.5 1.3h3c.719 0 1.5-.484 1.5-1.3V8.3c0-.627-.46-1.058-1-1.224M6.105 8.125A.64.64 0 0 1 6.5 8h3a.64.64 0 0 1 .395.125c.085.068.105.133.105.175v2.4c0 .042-.02.107-.105.175A.64.64 0 0 1 9.5 11h-3a.64.64 0 0 1-.395-.125C6.02 10.807 6 10.742 6 10.7V8.3c0-.042.02-.107.105-.175" />
                         <path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1" />
                     </svg>
                     <input name="pass" type="password" value='<?php echo $pass; ?>' class="input-c" placeholder="Password" id="password" /><br><br>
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
                 <?php
                    echo "<p class='error'>" . $error3 . "</p>";
                    ?>
                 <div class="inputgroup">
                     <!--form Section-->
                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope logo" viewBox="0 0 16 16">
                         <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
                     </svg>
                     <input name="email" value='<?php echo $email; ?>' type="text" class="input-c" placeholder="Example@gmail.com">

                 </div>
                 <?php
                    echo "<p class='error'>" . $error2 . "</p>";
                    ?>
                 <div class="inputgroup">
                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone logo" viewBox="0 0 16 16">
                         <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
                     </svg>
                     <input name="phone" type="text" class="input-c" value='<?php echo $phone; ?>' placeholder="Phone Number"><br>
                 </div>
                 <?php
                    echo "<p class='error'>" . $error4 . "</p>";
                    ?>
         </div>
         <div class="btn-signup">
             <!-- <div class="checkbox">
                 <input type="checkbox" value="keep me sign up">Keep me sign up
             </div> -->
	<div class="btn">
             <button type="submit" id="submit" name="signup" value="signup" class="signup">Signup</button>
			 </div>
            <div class="login">
            <a href="login.php">Click For Login</a>
            </div>
             </form>
             <!--form Section end-->
             <!-- <div class="bottom">
            google and facebook signin section
             <div class="signin"><a href="#">sign-up with google</a></div>
             <div class="signin"><a href="#">sign-up with facebook</a></div>
         </div>-->

             <!-- <div class="for-pass">
                 <a href="forget_pass.php">Forger-password?</a>
             </div> -->
         </div>
     </div>
 
     <script>
         const passwordInput = document.getElementById('password');
         const togglePasswordButton = document.getElementById('togglePassword');
         const eyeIcon = document.getElementById('eyeIcon');
         const eyeclos = document.getElementById('eyeclos');
         togglePasswordButton.addEventListener('click', () => {
             // Toggle the input type
             const isPassword = passwordInput.type === 'password' ?
                 'password' : 'text';

             // Update the eye icon
             if (isPassword == 'password') {
                 eyeIcon.style.display = 'none';
                 eyeclos.style.display = 'block';
                 passwordInput.type = 'text';
             } else {
                 eyeIcon.style.display = 'block';
                 eyeclos.style.display = 'none';
                 passwordInput.type = 'password';
             }
         });
        //  document.getElementById("submit").addEventListener("click", function(event) {
        //      const radio = document.querySelector('input[name="rad"]:checked');
        
        //      localStorage.setItem("type", radio.value);
            //  alert(insertcheck);
            //  if (radio != "" && insertcheck == 1) {
            //      localStorage.setItem("type", radio.value);
            //      window.location.href = "login.php";

            //  } else {
            //      alert("please select company or user");
            //  }
        //  });
     </script>
	 </div>
  <?php
    include '..\index\footer.php';
?>