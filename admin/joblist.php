
<?php
include 'navbar.php';
include '../index/connection.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Start session only if it's not already active
}

//header('Content-Type: application/json');

// if (isset($_SESSION['username'])) {
//     echo  $_SESSION['username'];
// } else {
//     echo  "null";
// }
?>

    <style>
        body {
            background: #f0f5ff;
        }
        .job-list {
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .job-card {
            background: #ffffff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 15px;
            transition: 0.3s;
        }
        .job-card:hover {
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.15);
        }
    
     /* Add a max height and enable scrolling */
     #jobContainer {
        max-height: 500px; /* Adjust based on your row height */
        overflow-y: auto;  /* Enables vertical scrolling */
    }
    .job-card {
        border: 1px solid #ddd;
        padding: 10px;
        margin-bottom: 10px;
        border-radius: 5px;
        background-color: #f9f9f9;
    }
</style>
    </style>
<?php
$q='select * from jobs';
$result=mysqli_query($conn,$q);

?>

<div class="container mt-4">
    <div class="job-list">
        <h3 class="text-primary text-center"><i class="fas fa-briefcase"></i> Job Listings</h3>

        <div class="row mb-3">
          
            <div class="col-md-4">
                <button class="btn btn-success" data-toggle="modal" data-target="#addJobModal">
                    <i class="fas fa-plus"></i> Add New Job
                </button>
            
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#signupModal">
  Sign Up
</button>
            </div>
        </div>

        <div id="jobContainer">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="job-card" data-id="<?= $row['id']; ?>">
                    <div class="row">
                        <div class="col-md-2">
                            <img src="../Employers/uploads/<?= $row['job_image']; ?>" class="img-fluid rounded">
                        </div>
                        <div class="col-md-7">
                            <p><strong>Job Name:</strong><?= $row['job_name']; ?></p>
                            <p><strong>Salary:</strong> <?= $row['salary_min']; ?> - <?= $row['salary_max']; ?></p>
                        </div>
                        <div class="col-md-3 text-right">
                            <button class="btn btn-sm btn-primary view-job-btn"
                                data-toggle="modal"
                                data-target="#jobModal"
                                data-id="<?= $row['id']; ?>"
                                data-image="../Employers/uploads/<?= $row['job_image']; ?>"
                                data-name="<?=$row['Company_Name'];?>"
                                data-title="<?= $row['job_name']; ?>"
                                data-education="<?= $row['education']; ?>"
                                data-skills="<?= $row['skills']; ?>"
                                data-post="<?=$row['Posts'];?>"
                                data-salary="<?= $row['salary_min']; ?> - <?= $row['salary_max']; ?>"
                                data-description="<?= htmlspecialchars($row['description']); ?>">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<!-- Job Details Modal -->
<div class="modal fade" id="jobModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Job Details</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <img id="jobImage" class="img-fluid rounded">
                    </div>
                    <div class="col-md-8">
                        <h5 id="Company_Name"></h5>
                        <p><strong>Education:</strong> <span id="jobTitle"></span></p>
                        <p><strong>Education:</strong> <span id="jobEducation"></span></p>
                        <p><strong>Skills:</strong> <span id="jobSkills"></span></p>
                        <p><strong>Salary:</strong> <span id="jobSalary"></span></p>
                        <p><strong>Total Posts:</strong> <span id="posts"></span></p> 
                        <p><strong>Description:</strong> <span id="jobDescription"></span></p>
                       
                        
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
    

    // Show job details in modal
    $('.view-job-btn').click(function() {
        $('#jobImage').attr('src', $(this).data('image'));
        $('#Company_Name').text($(this).data('name'));
        $('#jobTitle').text($(this).data('title'));
        $('#jobEducation').text($(this).data('education'));
        $('#jobSkills').text($(this).data('skills'));
        $('#jobSalary').text($(this).data('salary'));
        $('#jobDescription').text($(this).data('description'));
        $('#posts').text($(this).data('post'));
       
       
    });
</script>




<!-- Add New Job Modal -->
<div class="modal fade" id="addJobModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add New Job</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
            <form id="jobForm" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                        <label for="username"><i class="fas fa-user"></i> Username</label>
                        <input type="text" class="form-control" name="username2" id="username2" required>
                    </div>

                <div class="form-group">
                 <label for="com_name"><i class="fas fa-building"></i> Company Name</label>
                <input type="text" class="form-control" name="com_name" id="com_name" required>
            </div>
    
               

                     <div class="form-group">
                        <label for="job_name"><i class="fas fa-briefcase"></i> Job Title</label>
                        <input type="text" class="form-control" name="job_name" id="job_name" required>
                    </div>
                    <div class="form-group">
                        <label for="Location"><i class="fas fa-location"></i> Location</label>
                        <input type="text" class="form-control" name="Location" id="Location" required >
                    </div>

                    <div class="form-group">
                        <label for="department"><i class="fas fa-building" ></i> Department</label>
                        <select class="form-control" name="department" id="department" required>

                     <?php
    $str = "SELECT * FROM department";
    if ($run = mysqli_query($conn, $str)) {
        while ($arr = mysqli_fetch_assoc($run)) {
            $dept = $arr['Depart_name'];
            //Check if the current option matches the posted value
            $selected = $department == $dept ? "selected" : "";
            echo "<option value='$dept' $selected>$dept</option>";
        }
    } 
    ?> 
</select>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="education"><i class="fas fa-graduation-cap"></i>Education Required</label>
                        <input type="text" class="form-control" name="education" id="education"  required >

                    </div>

                    <div class="form-group">
                        <label for="skills"><i class="fas fa-code"></i> Required Skills</label>
                        <input type="text" class="form-control" name="skills" id="skills"
                            placeholder="e.g., PHP, MySQL, JavaScript"  required>
                    </div>

                    <div class="form-group">
                        <label for="job"><i class="fas fa-code"></i>Number Of Required Candidate</label>
                        <input type="number" class="form-control" name="posts" id="posts"
                            required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="salary_min"><i class="fa fa-inr"></i>  Salary (Min)</label>
                            <input type="number" class="form-control" name="salary_min" id="salary_min" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="salary_max"><i class="fa fa-inr"></i>   Salary (Max)</label>
                            <input type="number" class="form-control" name="salary_max" id="salary_max" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="job_image"><i class="fas fa-image"></i> Job Image</label>
                        <input type="file" class="form-control-file" name="job_image" id="job_image" required
                            onchange="previewImage(event)">
                        <img id="imagePreview" class="preview-img mt-3">
                    </div>

                    <div class="form-group">
                        <label for="description"><i class="fas fa-align-left"></i> Job Description</label>
                        <textarea class="form-control" name="description" id="description" rows="3" required></textarea>
                    </div> 
                    <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-upload"></i> Add Job
                </button>
            
                       
                </form> 
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function () {
    // Handle form submission via AJAX
    $("#jobForm").submit(function (event) {
        event.preventDefault(); // Prevent default form submission

        let formData = new FormData(this);
        console.log([...formData.entries()]); // Debug: Show form data in console

        $.ajax({
            url: "add_job.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response); // Debug: Check full response

                try {
                    let jsonResponse = JSON.parse(response);
                    
                    if (jsonResponse.success) {
                        alert("Job added successfully!");
                        $("#jobForm")[0].reset(); // Reset form fields
                        $("#addJobModal").modal('hide'); // Close modal
                        setTimeout(() => location.reload(), 1000); // Reload page
                    } else {
                        alert("Error: " + jsonResponse.error);
                    }
                } catch (e) {
                    alert("Unexpected response: " + response);
                }
            },
            error: function (xhr, status, error) {
                console.log("AJAX Error: " + error);
                alert("Something went wrong. Please try again.");
            }
        });
    });
});
</script>



<!-- Sign Up Modal -->
<div class="modal fade" id="signupModal" tabindex="-1" role="dialog" aria-labelledby="signupModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="signupModalLabel">Sign Up</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="signupForm" method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          
          <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="comname" name="comname" required>
          </div>

          <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" class="form-control" id="phone" name="phone" required>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>
          <button type="submit"  class="btn btn-primary">Sign Up</button>
        </form>
      </div>
    </div>
  </div>
</div>






<script>

   $(document).on("submit", "#signupForm", function (event) {
        event.preventDefault(); // Prevent default form submission

        // Get values and trim spaces
        let email = $("#email").val().trim();
        let username = $("#comname").val().trim();
        let phone = $("#phone").val().trim();
        let password = $("#password").val().trim();
        //alert(email);
        //alert(username);
        //alert(phone);
        //alert(password);

        // Validate empty fields
        if (!email || !username || !phone || !password) {
            alert("All fields are required!");
            return;
        }

        // Email validation
        let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
        if (!email.match(emailPattern)) {
            alert("Invalid email format!");
            return;
        }

        // Phone validation (10-digit number only)
        let phonePattern = /^[0-9]{10}$/;
        if (!phone.match(phonePattern)) {
            alert("Enter a valid 10-digit phone number!");
            return;
        }

        // AJAX request to send data to the server
        $.ajax({
            url: "sign_up_com.php",
            type: "POST",
            data: {
                email: email,
                username: username,
                phone: phone,
                password: password
            },
            success: function (response) {
                alert(response); // Show server response
                if (response.includes("success")) {
                    $("#signupForm")[0].reset(); // Reset form on success
                    $("#signupModal").modal("hide"); // Close modal
                }
            }
        });
    });
</script>
