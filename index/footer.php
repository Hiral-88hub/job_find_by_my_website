
<link rel="stylesheet" href="..\index\css\bootstrap.min.css">
    <link rel="stylesheet" href="..\index\icon\css\all.min.css">
    <link rel="stylesheet" href="..\index\footer1.css">
  
<div class="grid-container-4 "> 
<div class="card1">
<div class="card-body">
<h3>Quick Links</h3>
<i class="fa-solid fa-arrow-right errow1 "></i><a href="..\index\home.php">Home</a><br>
<i class="fa-solid fa-arrow-right errow1 "></i><a href="..\index\home.php#ser">Service</a><br>
   <i class="fa-solid fa-arrow-right errow1"></i><a href="..\index\about_us.php">About Us</a><br>
   <i class="fa-solid fa-arrow-right errow1"></i><a href="..\Employers\contact_us_com.php">Contact</a>   

    </div>
    </div>

    <div class="card1">
    <div class="card-body">
    <h3>About Job</h3>
    <h6>If you find a job then our website is <br>best platform to get job.<br>
        you can easly find and get job.</h6>
    </div>
    </div>
    <?php
include 'connection.php';

$query="select * from contact_us ";
$result=mysqli_query($conn,$query);


while($row=mysqli_fetch_array($result))
{
    echo '<div class="card1">
    <div class="card-body">
    <h3>Contact Us</h3>';
    echo '<h6>Email:'.' '.$row["Email"].'</h6>';
    echo '<h6>Phone:+91'.' '.$row["Phone"].'</h6>';
    echo '<h6>Address:'.' '.$row["Location"].' '.$row["city"].'.'.'</h6>
    
    </div>
       </div>';
    }

?>
<div class="card1">
       <div class="card-body">
       <h3>Follow Us</h3>
       <h6><i class="fa-brands fa-square-facebook  m-2" style="color:skyblue;"></i>Facebook<br>
      <i class="fa-brands fa-square-twitter m-2" style="color:green;"></i>Twitter<br>
      <i class="fa-brands fa-square-instagram m-2"  style="color:pink;"></i>Instagram<br>
    <i class="fa-brands fa-linkedin m-2" style="color:white;"></i>LinkedIn <br></h6>
     
       </div>
       </div>
</div>

    <!-- <div class="container1"> -->
   
           
            
    <!-- if(isset($_SESSION["user"]))
            {
                echo "<i class='fa-solid fa-arrow-right errow1'></i><a href='..\Employee\contact_us.php'>".$row['contact']."</a>";
            }
            else if(isset($_SESSION["comapny"]))
            {
            echo "<i class='fa-solid fa-arrow-right errow1'></i><a href='..\Employers\contact_us_com.php'>".$row['contact']."</a>";   
            }       -->
           
            

           

        <!-- </div> -->
</body>
</html>

