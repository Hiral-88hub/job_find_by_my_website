<?php
    include '..\index\navbar.php';
?>
<title>Contact us Employer</title>
    <link rel="stylesheet" href="contact_us.css">


    <?php
    $e_name = "";
    $feed = "";
    $msg = "";
    $m = 0;
    $error="";
    $error1="";
    include '..\index\connection.php';
    if (isset($_POST["btn"])) {
        $msg = $_POST["msg"];
        //echo $msg;
        $e_name = $_POST["name"];
        // $str = "select UserName,Feedback from user_detail";
        // $query = mysqli_query($conn, $str);
        // if (!$query) {
        //     echo "Not run";
        // }
        // while ($run = mysqli_fetch_assoc($query)) {
        //     $name = $run["UserName"];
        //     if ($name == $e_name) {
        //         $m = 1;
        //         $feed = $run['Feedback'];
        //         if ($feed == "") {
        //             $str1 = "update user_detail set `Feedback`='$msg' where UserName='$name'";
        //             mysqli_query($conn, $str1);
        //         } else {
        //             $up_feed = $feed . "," . $msg;
        //             //echo "ikhfg=".$up_feed;
        //             $str1 = "update user_detail set `Feedback`='$up_feed' where UserName='$name'";
        //             mysqli_query($conn, $str1);
        //         }
        //         // $str1="select * from `user_detail` where UserName=$name";
        //         //  $query1=mysqli_query($conn,$str1);
        //         //  $run1=mysqli_fetch_assoc($query1);
        //         //  $feed=$run1['Feedback'];
        //         //  echo $feed;
        //         // $query1=mysqli_query($conn,$str1);
        //         // $str="update user_detail set `Feedback`='$msg' where `Email`='$email'";
        //         // mysqli_query($conn,$str);
        //         // echo $name;
        //     }

        // } else {
        if($msg<>""&&$e_name<>"")
        {
        $str = "select * from Company";
        $query = mysqli_query($conn, $str);
        while ($run = mysqli_fetch_assoc($query)) {
            $db_name = $run["Company_Name"];
            if ($db_name == $e_name) {
                $m = 1;
                $feed = $run['Feedback'];
                if ($feed == "") {
                    $str1 = "update Company set `Feedback`='$msg' where Company_Name='$e_name'";
                    mysqli_query($conn, $str1);
                } else {
                    $up_feed = $feed . "," . $msg;
                    //echo "ikhfg=".$up_feed;
                    $str1 = "update Company set `Feedback`='$up_feed' where ComPany_Name='$e_name'";
                    mysqli_query($conn, $str1);
                }
            }
        }
     
    }
    else
    {
        if($msg=="")
        {
            $error="Please Enter Message";
          
        }
        if($e_name==""){
            $error1="Please Enter Name";
           }
    }
        //echo $_SESSION["email"];
        //$str="insert into user_detail (``) values ('$msg')";
    }

    ?>
    <?php
    $str = "select * from contact_us";
    $query = mysqli_query($conn, $str);
    while ($run = mysqli_fetch_assoc($query)) {
        $phone = $run["Phone"];
        $loc = $run["Location"];
        $email = $run["Email"];
        $wr = $run["working_hour"];
        $city = $run["city"];
    }
    ?>
    <!--Title section-->
    <div class="body">
      <?php
    if ($m == 0) {
          //  echo "<div class='error main'>Please Enter Currect Name</div>";
        } else {
            echo "<script>alert('Successfully send')</script>";
        }?>
    <h1>CONTACT US</h1>
    <div class="underline"></div>
    <div class="content">
        You can Contact Us for get in touch
        You can ask any question for any query
        <br>
        Fill the Following Form
    </div>
    <div class="container">
        <div class="box-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-lines-fill" viewBox="0 0 16 16">
                <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5 6s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zM11 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1zm2 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1z" />
            </svg> contact Us
            <div class="title-1">
                GET IN <br>TOUCH
            </div>
        </div>
        <!--Location,time ,message information section-->
        <div class="box">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-geo-alt logo" viewBox="0 0 16 16">
                <path
                    d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10" />
                <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
            </svg>
            <h6>Office Location</h6>
            <?php
            echo  $loc;
            ?><br><?php
                    echo  $city;
                    ?>
        </div>
        <div class="box">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="logo bi bi-clock"
                viewBox="0 0 16 16">
                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0" />
            </svg>
            <h6>Working Hours</h6>
            <?php
            echo  $wr;
            ?>
        </div>
        <a href="#fillup">
        <div class="box">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"

                class="logo bi bi-chat-right-text" viewBox="0 0 16 16">
                <path
                    d="M2 1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h9.586a2 2 0 0 1 1.414.586l2 2V2a1 1 0 0 0-1-1zm12-1a2 2 0 0 1 2 2v12.793a.5.5 0 0 1-.854.353l-2.853-2.853a1 1 0 0 0-.707-.293H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2z" />
                <path
                    d="M3 3.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5M3 6a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9A.5.5 0 0 1 3 6m0 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
            </svg>
            <!-- <i class="bi bi-chat-left-dots" src="http://www.w3.org/2000/svg"></i> -->
            <h6>Communication</h6>
            <?php
            echo  "+91" . $phone;
            ?><br><?php
                    echo  $email;
                    ?>
        </div></a>
    </div>

    <div class="form">
        <section id="fillup">
        <!--Form section-->
        <form class="fields" method="post">
            <!-- <div class="inputgroup1">
                <div class="radio">Are You:</div>
                <div class="radio"><input type="radio" name="rad" value="company" <?php if ($rad == "company") {
                                                                                        echo "checked";
                                                                                    } ?>>Company?</div>
                <div class="radio"><input type="radio" name="rad" value="user" <?php if ($rad == "user") {
                                                                                    echo "checked";
                                                                                } ?>>User?</div>
            </div> -->
            <input type="text" value="<?php echo $e_name; ?>" class="input" name="name" placeholder="What's Your UserName ?">
       <?php
    if ($m == 0&&$e_name<>"") {
            echo "<div class='error'>Please Enter Currect Name</div>";
        }else{echo "<div class='error'>$error1</div>"; } ?>
            <!-- <input type="text" name="email" value="<?php echo $email; ?>" class="input" placeholder="Your Email"> -->

            <textarea name="msg" class="input" placeholder="Message"><?php echo $msg; ?></textarea>
            <?php    echo "<div class='error'>$error</div>";  ?>
            <input name="btn" class="button" type="submit" value="send Meassage">

        </form>
        </section>
        <div class="con">
            <div class="text2">
                Have Any Query?
            </div>

            <div class="text">
                CONTACT US
            </div>
            <div class="text2">
                There is neccessary to say any problem
                if you have any problem <br>you can fill form
                using your name we will solve your query.
            </div>

        </div>
    </div>
    </div>
<?php
    include '..\index\footer.php';
?>