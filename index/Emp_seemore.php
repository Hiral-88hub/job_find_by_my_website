<?php include 'navbar.php'; ?>
   
   
<!--<link rel="stylesheet" href="icon/css/all.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
     <script src="js/jquery-3.7.1.js"></script>-->
   
    <section id="home">
        <div class="container-fluid-1 border ">
            <div class="container-1 ">
                <div class="container-2">
                <h3>Here user for you</h3>
                </div>
                    
            </div>

            <!--card group section strat-->
            <div class="container ">
                <div class="grid-container-1  ">
                    <?php

                     $jobname='';
                    $city='';
                    include 'connection.php';
                   
                    if(!empty($_SESSION["job_name"]) && !empty($_SESSION["city"]) )
                    {
                        $jobname=$_SESSION["job_name"];
                        $city=$_SESSION["city"];
                         $query = "select * from user_apply where job_name='$jobname' and location='$city'";
                         //$result = mysqli_query($conn, $query);
                    }
                    elseif(!empty($_SESSION["job_name"]) && empty($_SESSION["city"]))
                    {
                        $jobname=$_SESSION["job_name"];
                        
                         $query = "select * from user_apply where job_name='$jobname' ";
                         //$result = mysqli_query($conn, $query);

                    }
                    elseif(!empty($_SESSION["city"]) && empty($_SESSION["job_name"]))
                    {
                        $city=$_SESSION["city"];
                        
                        $query = "select * from user_apply where location='$city' ";
                        //$result = mysqli_query($conn, $query);
                    }
                    else
                    {
                        $query = "select * from user_apply";
                        //$result = mysqli_query($conn, $query);
                    }
                     $result = mysqli_query($conn, $query);
                     if (!$result) {
                        echo "not run";
                    }
                   /*else
                    {
                        echo "run";
                    }*/
                    while ($row = mysqli_fetch_array($result)) {
                    $modalId =  $row['user_id']; // Unique modal ID
                    $resume= '../Employee/resume/' . $row["resume"];
                    echo "<div class='card'>
                    <div class='card-body'>
                            <div class='con2'>
                            <h4 class='text-primary'>Job Name:-{$row['job_name']}</h4>
                              <h6> <i class='fas fa-building m-2'></i>Department:-{$row['department']}</h6>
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
                        echo " <div id='{$modalId}' class='modal-overlay'>
                            <div class='modal-content'>
                                 <a href='$resume' class='btn btn-outline-primary'> <i class='fas fa-file-pdf'></i>resume</a>
                                <button id='closeModal' class='close-btn'>Close</button>
                            </div>
                        </div>";
                     }
                    

                     // ✅ Unset session variables AFTER the loop, so next refresh shows general output
                     unset($_SESSION['job_name']);
                     unset($_SESSION['city']);


                    
                   
                    ?>

                </div>
            </div>
            <!--card group section end-->
        </div>
    </section>
    <div class="container">
        <br>
    </div>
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
});
//send data to email.php file
$(document).ready(function(){
    $(".hireBtn").click(function(){
        var userEmail = $(this).data("email");
        var userName = $(this).data("name");
        alert(userEmail);
        alert(userName);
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


<?php include 'footer.php'; ?>

