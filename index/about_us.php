<?php
include '..\index\navbar.php';
?>
<title>About us</title>
   <link rel="stylesheet" href="..\index\about_us.css">
    <!--Title Section-->
    <div class="body">
    <h2>About Us</h2>
    <div class="container1">
        <div class="i i1"></div>
        <div class="i i2"></div>
        <div class="i i3"></div>
        <div class="i i4"></div>
    </div>
    <br><br>
    <div class="content">
        <h2>
            We Are hiring eduatiion and non educational person
        </h2>
        <h4>
            You can easily apply to job book
            We provide features for Notification Services,
            Feedback,Location related job and easily apply,
            You can Easily Apply to Job Book
            We provide features for online interview,Notification Services,
            Feedback,Location related job and easily apply
        </h4>
    </div>
    <!--middle section of advertisement-->
    <div class="mediacon">
        <div class="m1">
            <h6>2024</h6>Founded
        </div>
        <div class="m1">
            <?php
        include '..\index\connection.php';
        $query="select * from jobs";
        $run=mysqli_query($conn,$query);
        $count=mysqli_num_rows($run);
            ?>
            <h6><?php echo $count;?></h6>Jobs
        </div>
        <div class="m1">
            <h6>
            <?php
       
        $query="select * from user_detail";
        $run=mysqli_query($conn,$query);
        $count=mysqli_num_rows($run);
        $query="select * from company";
        $run=mysqli_query($conn,$query);
        $count1=mysqli_num_rows($run); echo $count+$count1;?></h6>Users
        </div>
        <div class="m1">
            <h6><?php echo $count; ?></h6>Employee
        </div>
        <div class="m1">
            <h6><?php echo $count1; ?></h6>Employers
        </div>
        <div class="m1">
            <h6>  <?php
       
       $query="select * from department";
       $run=mysqli_query($conn,$query);
       $count=mysqli_num_rows($run);
       echo $count; ?> </h6>Department
        </div>
    </div>
    <!--Ending section-->
    <h2>Our Visulization</h2>
    <video autoplay muted loop="unlimiteds" class="video">
        <source src="img/video1.mp4" type="video/mp4"> </video>
           <div class="content1">
           <h2>
                Our Startup Journey
            </h2>
            <h4>
                In 2023 we started for Learning
                After many attemps our final goal achieved in 2024
                Now we able to help many people for get a job,
                We also help to companies,homes for hire skilled,knowlegable employee 
            </h4>
           </div> 
       </div><?php
include '..\index\footer.php';
?>
      
