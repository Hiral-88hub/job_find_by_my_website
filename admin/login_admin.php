<?php
// include '..\index\navbar.php';
?>
     <link rel="stylesheet" href="login_admin.css">
   <title>Login Admin</title>
  
<div>
    <?php
    ob_start();
    include 'navbar.php';
    include '../index/connection.php';
    // $conn = new mysqli("localhost", "root", "", "job");

    // if ($conn->connect_error) {
    //     die("Connection failed: " . $conn->connect_error);
    // }
    $name = "";
    $pass = "";
    $email = "";
    $count = 0;
    $error1 = "";
    $error="";
    $error3 = "";
    $error0="";
    $db_check="";
    if(isset($_POST["forget"]))
    {
      $name=$_POST['name'];
      if($name<>"")
      {
         $str="select * from admin where BINARY UserName='$name'";
         $query=mysqli_query($conn,$str);
         $count=mysqli_num_rows($query);
        if($count==1)
        {   
             $run=mysqli_fetch_assoc($query);
             $db_check=$run['UserName']; 
             echo $db_check;
              $_SESSION["admin1"]=$db_check;
            // echo $_SESSION["company"];
  //  echo "<script> window.location.href='..\php email sender\index.php')</script>";
           header("location:..\php email sender\index.php");
           exit();
        }
        else{
        $error1="please Enter currect Name";
        }
      }
      else
      {
         $error1="please Enter Name";
      }
   
    }
    if (isset($_POST['name'])) {
        $name = $_POST['name'];
    }
   
    if (isset($_POST["login"])) {

        $name = $_POST['name'];
        $pass = $_POST['pass'];

        if ($name != "" && $pass != "") {
          
                $str = "select * from `admin` where BINARY `UserName`='$name' and BINARY `Password`='$pass'";
                // $str="INSERT INTO `user_detail` (`UserName`, `Password`, `Email`, `Phone`, `Eduationn`, `Feedback`, `Education`, `Experience`, `Department`, `Job type`, `Location`, `Salary`, `Save jobs`) VALUES ('$email', '$name', '$pass', $phone, 'ggf', 'fgh', 'htfh', 'fgh', 'ftgh', 'fgh', 'fgh', '756756', 'tfhfgh')";
                $query = mysqli_query($conn, $str);
                $count = mysqli_num_rows($query);
                  
            if ($count == 0) {
                $error="Please Enter currect Password or name";
            } else {
           
                $_SESSION["admin"] = $name;
                // $_SESSION["admin1"] = $name;
            echo "<script> alert('Successfull login');
            window.location.href='../admin/dashboard.php';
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
    <!--Title Section--> 

<?php

   
    ?> <div class="body">
      <?php
                    echo "<p class='error main'>" . $error . "</p>";
                    ?>
    <div class="container1">
        <!-- <div class="text"> -->
            <div class="title">
                <h3 class="title">Login
                </h3>
                <div class="underline"></div>
                Please enter name and password<br>
                We will login You
            </div>
            <div class="input">
                <form method="post">
                   
                    <div class="inputgroup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person logo" viewBox="0 0 16 16">
  <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
</svg>
                        <input name="name" id="name" type="text" value="<?php echo $name; ?>" class="input-c" placeholder="Enter admin Name" />
                       
                    </div>
                    <?php
                    echo "<p class='error'>" . $error1 . "</p>";
                    ?>
                    <div class="inputgroup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="logo bi bi-file-lock" viewBox="0 0 16 16">
  <path d="M8 5a1 1 0 0 1 1 1v1H7V6a1 1 0 0 1 1-1m2 2.076V6a2 2 0 1 0-4 0v1.076c-.54.166-1 .597-1 1.224v2.4c0 .816.781 1.3 1.5 1.3h3c.719 0 1.5-.484 1.5-1.3V8.3c0-.627-.46-1.058-1-1.224M6.105 8.125A.64.64 0 0 1 6.5 8h3a.64.64 0 0 1 .395.125c.085.068.105.133.105.175v2.4c0 .042-.02.107-.105.175A.64.64 0 0 1 9.5 11h-3a.64.64 0 0 1-.395-.125C6.02 10.807 6 10.742 6 10.7V8.3c0-.042.02-.107.105-.175"/>
  <path d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1"/>
</svg>
                        <input name="pass" type="password" value='<?php echo $pass; ?>' class="input-c" placeholder="password" id="password" /><br><br>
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
            </div>
            <center>
                <div class="bottom">
                <button type="submit" name="forget">Forget Password?</button>
             
                </div>
            </center>
            <div class="btn-login">
                <!-- <div class="checkbox">
                 <input type="checkbox" value="keep me sign up">Keep me sign up
             </div> -->

                <button type="submit" name="login" value="login" class="login">Login</button>

                <!-- <div class="register">
                    <a href="sign_up_com.php">Registred ? Click For Registration </a>
                </div> -->
    <!-- <input type="hidden" id="type" name="type"> -->
                </form>
            </div>
            <!--form Section end-->
            <!-- <div class="bottom">
            google and facebook signin section
             <div class="signin"><a href="#">sign-up with google</a></div>
             <div class="signin"><a href="#">sign-up with facebook</a></div>
         </div>-->
        </div>
    </div>

<?php

   //  include 'footer_ad.php';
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
