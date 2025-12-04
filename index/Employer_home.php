<title>Employer home page</title>
 <link rel="stylesheet" href="icon/css/all.css">
 <link rel="stylesheet" href="css/bootstrap.min.css">
 <link rel="stylesheet" href="home.css">
 <script src="js/jquery-3.7.1.js"></script>
<script src="..\index\js\popper.min.js"></script>
<script src="..\index\js\bootstrap.min.js"></script>
<?php
 ob_start();
include 'navbar.php';
?>
<!-- <section id="home"> -->
<?php
echo "<form method='post'  id='myForm'>";
?>
<div class="conteiner-fluid">
     <div class="main">
         <div class="con1">
             <h6>Find Jobs,employment & career Opportunities</h6>
             <h4>Drop Resume & Get </h4>
             <h4>Your Desire Job!</h4>
         </div>

         <div class="container con3 ">
           
             <?php
                   
                    echo  "<div class='item1'>
                        <div class='search1'>
                        <form method='post' id='myForm' autocomplete='off'>
                        Job Name:<br>
                        <input type='text' placeholder='Job keyword'  name='key1' id='job'>
                        <div id='joblist'>
                        </div>
                        </div>
                        </div>";

                    echo "<div class='item1 '>
                        <div class='search1 '>
                          Location:<br>
                         <input type='text' placeholder='City' name='key2' id='city'>
                        <div id='citylist'>
                        </div>
                        </div>
                        </div>";

                    echo "<div class='item2'>
                         <div class='search2 '>
                         <button type='submit' name='submit1' id='findJob' class='btn btn-outline-danger'>FIND A JOB<i class='fa-solid fa-magnifying-glass m-2'></i></button>
                        </div>
                        </div>
                        </div>
                        ";
                        ?>
             <div class="con4">
                 <h6>Trending Keyword,Automotive,Education,Health and Care Engineering</h6>
             </div>
         </div>
     </div>

 </div>
 <?php
 echo "</form>";
 ?>
<!-- </section> -->
<!--section start-->
<section id='dept'>
<div class="container-fluid-1">
     <div class="container-1 text1">
         <h5>Choose Your Category</h5>
     </div>
     <div class="container-2  text2">
         <h6>Here we are provide many category to your job<br>
             oppurtunity so you can choose job in any department</h6>
     </div>
     <!--card group section strat-->
     <div class="container ">
         <div class="grid-container-1  ">
             <?php
 
            include 'connection.php';

            $query = "SELECT * FROM department";
            $result = mysqli_query($conn, $query);

            if (!$result) {
                echo "Query failed!";
            } else {
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        $departmentName = $row['Depart_name']; // Keep the department name as it is
            
                      
                        ?>
                      <!-- Form to Submit Data Without URL -->
                        <form action="depart_emp.php" method="POST" style="display:inline;">
                            <input type="hidden" name="dept_name" value="<?= htmlspecialchars($departmentName); ?>">
                            <div class="card" onclick="this.parentNode.submit();" style="cursor:pointer;">
                                <div class="card-body">
                                    <a class="t1 a1"><?= htmlspecialchars($departmentName); ?></a>
                                    <h6 class="t1"><?= $row['Total_post']; ?> Open position</h6>
                                </div>
                            </div>  
                        </form>
                        <?php
                    }
                }
            }



                ?>

         </div>
     </div>
     
 </div>
</section>
<!--card group section end-->
<!--job card strat-->
<section id='department'>
<div class="container-fluid-2">
     <div class="container-3 text1">
         <h5>Jobs You may Be Interested in </h5>
     </div>
     <div class="container-4  text2">
         <h6>Here we are provide many category to your job<br>
             oppurtunity so you can choose job in any department</h6>
     </div>

     <div class="container ">
         <div class="grid-container-2  ">
             <?php
              include 'connection.php';

               
                $user_name = '';
                $city = '';
                if (isset($_POST['submit1'])) {
                    //echo "Submit button clicked.";                    
                  
                    $_SESSION['job_name'] = $_POST['key1'];
                    $_SESSION['city'] = $_POST['key2'];

                     $job_name = $_POST['key1'];
                     $city = $_POST['key2'];
                     if (empty($job_name) && empty($city)) {
                        $errors = "Please enter a job name or city to search.";
                       // echo $errors;   
                    } else {
                        // Construct SQL query based on search conditions
                        if (!empty($job_name) && !empty($city)) {
                            $query = "SELECT * FROM user_apply WHERE job_name='$job_name' AND location='$city' LIMIT 3";
                        } elseif (!empty($job_name)) {
                            $query = "SELECT * FROM user_apply WHERE job_name='$job_name' LIMIT 3";
                        } elseif (!empty($city)) {
                            $query = "SELECT * FROM user_apply WHERE location='$city' LIMIT 3";
                        }
                    }
                    $result = mysqli_query($conn, $query);

                    if (!$result) {
                        die("Query failed: " . mysqli_error($conn));
                    }
                    else
                    {
                        echo "<script>
                        document.addEventListener('DOMContentLoaded', function() {
                            setTimeout(function() {
                                document.getElementById('department').scrollIntoView({ behavior: 'smooth' });
                            }, 200);
                        });
                    </script>";
                    }
            
                    $numRows = mysqli_num_rows($result);
                
                    } 
                    else {
                        // Default: Display 3 records when no search is performed
                        $query = "SELECT * FROM user_apply LIMIT 3";
                        $result = mysqli_query($conn, $query);
                        $numRows = mysqli_num_rows($result);
                    } 
                     // Display error if both fields are empty
if (!empty($errors)) {
    echo "<p style='color:red;'>" . $errors . "</p>";
} else {
    // Display search results or default records
    while ($row = mysqli_fetch_array($result)) {
        $modalId = $row['user_id'];
        $resume= '../Employee/resume/' . $row["resume"];
        echo "<div class='card'>
                   <div class='card-body'>
                           <div class='con2'>
                           <h4 class='text-primary'>Job Name:-{$row['job_name']}</h4>
                             <h6><i class='fas fa-building m-2'></i>Department:-{$row['department']}</h6>
                           <h6>
                               <i class='fa-solid fa-location-dot m-2' font-size='2px'></i>Location:-{$row['location']}
                               <br>
                           </h6>
                         
                           <button class='btn btn-success hireBtn' data-email='{$row['email']}' data-name='{$row['full_name']}'>
                            Contact 
                        </button>";
                           echo " 
                           <button  type='submit' name='submit3'  data-modal='{$modalId}'   class='btn   btn-outline-danger viewButton'>View Now</button>
                       
                       </div>
                       </div>
                       </div>";

                       echo "
                       <div id='{$modalId}' class='modal-overlay'>
                           <div class='modal-content'>
                           <!-- Modal Header -->
        <h2 class='modal-title'>{$row['full_name']}</h2>
        <!-- Modal Form -->
        <div class='modal-form'>

            <div class='modal-row'>
                <label><i class='fa fa-envelope'></i>Email</label>
                <input type='text' value='{$row['email']}' readonly>
            </div>

            <div class='modal-row'>
                <label><i class='fa fa-phone'></i>phone</label>
                <input type='text' value='{$row['phone']}' readonly>
            </div>

            <div class='modal-row'>
                <label><i class='fas fa-graduation-cap'></i>Job Name</label>
                <input type='text' value='{$row['job_name']}' readonly>
            </div>

            <div class='modal-row'>
                <label><i class='fas fa-map-marker-alt'></i>location</label>
                <input type='text' value='{$row['location']}' readonly>
            </div>

             <div class='modal-row'>
                <label><i class='fas fa-building'></i>Department</label>
                <input type='text' value='{$row['department']}' readonly>
            </div>

            <div class='modal-row'>
                <label><i class='fas fa-briefcase'></i>Experience</label>
                <input type='text' value='{$row['experience']}' readonly>
            </div>

            
      
                        <a href='$resume' class='btn btn-outline-primary'> <i class='fas fa-file-pdf'></i>resume</a>
                              
                         </div>
                               <!-- Close Button -->
                               <button id='closeModal' class='close-btn'>Close</button>
                       
                           </div>
                       </div>";
                       
    }
}
                     // Show "See More" button only if more than 1 record is found
    if ($numRows == 3) {
        echo "<form method='post'>
                <div class='see-more'>
                    <button type='submit' name='see_more' class='btn btn-outline-danger'>See More <i class='fa-solid fa-arrow-right m-2'></i></button>
                </div>
              </form>";

        if (isset($_POST['see_more'])) {
            header("location:Emp_seemore.php");
            exit;
        }
    }
         

                    
                ?>
         </div>
     </div>
            </section>
    <script>
     document.addEventListener("DOMContentLoaded", function () {
    // Select all "View Now" buttons
    document.querySelectorAll(".viewButton").forEach(button => {
        button.addEventListener("click", function () {
            let modalId = this.getAttribute("data-modal"); // Get correct modal ID
            let modal = document.getElementById(modalId); // Select modal by ID
            if (modal) {
                modal.classList.add("show"); // Fade-in effect
            }
        });
    });

    // Select all close buttons inside modals
    document.querySelectorAll(".close-btn").forEach(button => {
        button.addEventListener("click", function () {
            this.closest(".modal-overlay").classList.remove("show"); // Fade-out effect
        });
    });

    // Close modal when clicking outside modal content
    document.querySelectorAll(".modal-overlay").forEach(modal => {
        modal.addEventListener("click", function (e) {
            if (e.target === modal) {
                modal.classList.remove("show"); // Fade-out effect
            }
        });

    });
    function viewResume(resumeUrl) {
        console.log("Opening resume:", resumeUrl); // Debugging
        window.open(resumeUrl, "_blank"); // Opens in a new tab
    }
    

   
});
</script>


           

    
<!-- </section> -->
     <section id="ser">
         <div class="container">
             <br>
         </div>
         <div class="container-fliud-3 border">
             <div class="text1">
                 <p><span>|</span> WHAT WE OFFERS</p>
             </div>
             <div class="text2 ">
                 <h3>Our Services</h3>
             </div>

         </div>

         <div class="container-5 border con5">
             <div class="container-6 ">
                 <div class="text">
                     <h6><span>|</span>Our Services</h6>
                     <h2>Find A Job <br>
                         From Our <br>Website</h2>

                 </div>

                 <div class="text3 ">
                 <p>Find & Hire is a powerful job portal designed to connect 
                    job seekers with employers effortlessly. Our platform offers 
                    a seamless experience where users can search for jobs,
                     apply with ease, and post job openings in just a few clicks.<br>
                     Job seekers can create and manage their profiles, showcasing their 
                     skills to potential employers, while companies can post,
                      edit, and delete job listings as needed.<br> 
                      Whether you're looking for your dream job or the perfect candidate,
                       Find & Hire simplifies the hiring process,
                        making job searching and recruitment faster and more efficient.
                        </p>
                 </div>
             </div>
             <?php
                $q="select * from service";
                $result=mysqli_query($conn,$q);
                $row=mysqli_fetch_array($result);
                ?>
             <div class="container-7 ">
                 <div class="grid-container-3 ">
                     <div class="card ">
                         <div class="card-body">
                         <i class="fa fa-search icon1"></i>
                             <h3>Search A Job</h3>
                             <h6><?php echo $row["search"]?></h6>
                         </div>
                     </div>
                     <div class="card">
                         <div class="card-body">
                         <i class="fa-solid fa-building icon1"></i>
                             <h3>Analysis</h3>
                             <h6><?php echo $row["apply"]?></h6>
                         </div>
                     </div>
                     <div class="card ">
                         <div class="card-body">
                         <i class="fas fa-clipboard-check icon1"></i>
                             <h3>Get Result</h3>
                             <h6><?php echo $row["result"]?></h6>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </section>

     <!--job card end-->

     <!--section end-->
     <div class="container">
         <br>
     </div>

<?php
$name=$_SESSION["company"];
$q="select * from company where Company_Name='$name'";
$r=mysqli_query($conn,$q);

$row=mysqli_fetch_assoc($r);
$phone=$row["phone"];
$email=$row["Email"];

$_SESSION["phone"]=$phone;
$_SESSION["email"]=$email;
?>
     <?php include "footer.php"; ?>



     <script>
         $(document).ready(function() {
             function setupAutoComplete(inputSelector, listSelector, dataKey) {
                 $(inputSelector).keyup(function() {
                     var inputVal = $(this).val();

                     if (inputVal !== '') {
                         $.ajax({
                             url: "jsquery2.php",
                             method: "POST",
                             data: {
                                 [dataKey]: inputVal
                             },
                             success: function(data) {
                                 $(listSelector).fadeIn().html(data);
                             },
                             error: function() {
                                 console.error("Error fetching data from server.");
                             }
                         });
                     } else {
                         $(listSelector).fadeOut();
                     }
                 });

                 // Hide suggestions when a suggestion is clicked
                 $(document).on('click', `${listSelector} li`, function() {
                     $(inputSelector).val($(this).text());
                     $(listSelector).fadeOut();
                 });
             }

             // Setup autocomplete for job and city
             setupAutoComplete('#job', '#joblist', 'a');
             setupAutoComplete('#city', '#citylist', 'b');
            
         });
     </script>
     <!-- JavaScript for Smooth Fade-in & Fade-out -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    let viewModal = new bootstrap.Modal(document.getElementById("viewModal"));

    document.querySelectorAll(".openModal").forEach(button => {
        button.addEventListener("click", function() {
            let id = this.getAttribute("data-id");  
            document.getElementById("modalTitle").innerText = "Details for: " + id;
            document.getElementById("modalContent").innerText = "More details about this company.";

            // Open the modal with fade effect
            viewModal.show();
        });
    });

    // Ensure modal fades out when clicking close button
    document.querySelector(".closeModal").addEventListener("click", function() {
        viewModal.hide();
    });
});


$(document).ready(function(){
    $(".hireBtn").click(function(){
        var userEmail = $(this).data("email");
        var userName = $(this).data("name");
       // alert(userEmail);
       // alert(userName);
        $.ajax({
            url: "Email.php",
            type: "POST",
            data: {
                email: userEmail,
                name: userName
            },
            success: function(response) {
                alert(response);
            }
        });
    });
});



</script>





