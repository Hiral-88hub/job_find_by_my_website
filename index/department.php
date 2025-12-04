<?php include 'navbar.php'; ?>

<title>Department</title>

<section id="home">
    <div class="container-fluid-1 border ">
        <div class="container-1 ">
            <div class="container-2">
                <?php

                if (isset($_POST['dept_name'])) {
                    $_SESSION['dept'] = $_POST['dept_name']; // Get department name from form
                }
                $deptName = $_SESSION['dept'];
                echo "<h2>Employers in $deptName Department</h2>
                </div>
                    
            </div>  

            <!--card group section strat-->
            <div class='container'>
                <div class='grid-container-1  ''>";


                $job = '';
                $city = '';
                include 'connection.php';

                if (!empty($_SESSION['com']) && !empty($_SESSION['job']) && !empty($_SESSION['city'])) {
                    $com = $_SESSION['com'];
                    $job = $_SESSION['job'];
                    $city = $_SESSION['city'];

                    $query = "select * from jobs where Company_Name='$com' AND job_name='$job' AND Location='$city' and department='$deptName'";
                } elseif (!empty($_SESSION['com']) && empty($_SESSION['job']) && empty($_SESSION['city'])) {
                    $com = $_SESSION['com'];
                   

                    $query = "select * from jobs where Company_Name='$com' and department='$deptName'";
                } elseif (empty($_SESSION['com']) && !empty($_SESSION['job']) && empty($_SESSION['city'])) {
                  
                    $job = $_SESSION['job'];
                   

                    $query = "select * from jobs where  job_name='$job' and department='$deptName'";
                } elseif (empty($_SESSION['com']) && empty($_SESSION['job']) && !empty($_SESSION['city'])) {
                  
                    
                    $city = $_SESSION['city'];

                    $query = "select * from jobs where Location='$city' and department='$deptName'";
                } else {

                    $query = "select * from jobs where department='$deptName' ";
                }

                /*else
                 {
                     echo "run";
                 }*/
                 $result = mysqli_query($conn, $query);
                            
                 if (!$result) {
                    echo "not run";
                }
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        $modalId = $row['id'];
                        $imageSrc = '../Employers/uploads/' . $row["job_image"];
                       
                        $query3="select * from company where Company_Name='{$row['UserName']}'";
                        $run1=mysqli_query($conn,$query3);
                        $arr=mysqli_fetch_assoc($run1);
                        $email=$arr['Email'];

                        echo "
        <div class='card'>
            <div class='card-body' id='company'>
            <div class='con1'>
                            <img src='{$imageSrc}' alt='Image' class='img-fluid' style='width: 250px; height: 150px; object-fit: cover; border-radius: 0px;'/> <!-- Display image -->
                        </div>
                <div class='con2'>
                    <h4><i class='fas fa-building m-2'></i>{$row['Company_Name']}</h4>
                    <h6>
                        <i class='fa-solid fa-location-dot m-2'></i> {$row['Location']}<br>
                    </h6>
                <button class='btn btn-outline-danger apply' data-modal='{$modalId}' data-email=$email>Apply Now</button>
                    
                    
                    <button type='button' data-modal='{$modalId}' class='btn btn-outline-danger viewButton'>View Now</button>
                       
                    </div>
            </div>
        </div>";

                        echo "    
<div id='{$modalId}' class='modal-overlay'>
    <div class='modal-content'>

       

        <!-- Modal Header -->
        <h2 class='modal-title'>{$row['Company_Name']}</h2>

        <!-- Modal Form -->
        <div class='modal-form'>

            <div class='modal-row'>
                <label><i class='fas fa-map-marker-alt'></i> Location</label>
                <input type='text' value='{$row['Location']}' readonly>
            </div>

            <div class='modal-row'>
                <label><i class='fas fa-building'></i>Department</label>
                <input type='text' value='{$row['department']}' readonly>
            </div>

            <div class='modal-row'>
                <label><i class='fas fa-graduation-cap'></i>Education</label>
                <input type='text' value='{$row['education']}' readonly>
            </div>

            <div class='modal-row'>
                <label><i class='fas fa-briefcase'></i>Job Name</label>
                <input type='text' value='{$row['job_name']}' readonly>
            </div>

             <div class='modal-row'>
                <label><i class='fas fa-rupee-sign'></i> Min Salary</label>
                <input type='text' value='{$row['salary_min']}' readonly>
            </div>

            <div class='modal-row'>
                <label><i class='fas fa-rupee-sign'></i> Max Salary</label>
                <input type='text' value='{$row['salary_max']}' readonly>
            </div>

            
        </div>
        
             <!-- Close Button -->
        <button class='close-btn' onclick='closeModal(\"{$modalId}\")'>Close</button>
          
    </div>
</div>";


                    }
                } else {
                    echo 'No Employers Found in this Department';
                }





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
    $(document).ready(function(){
    $(".apply").click(function(){
        var userEmail = $(this).data("email");
        var id=$(this).data("modal");
         alert(userEmail);
        if (confirm("Are you sure you want to send the job application email?")) {
       
        $.ajax({
            url: "apply_email.php",
            type: "POST",
            data: {
                email: userEmail,
                modal: id
            },
            success: function(response) {
                alert(response);
            }
        });
    }  
    });
});
</script>


<?php include 'footer.php'; ?>