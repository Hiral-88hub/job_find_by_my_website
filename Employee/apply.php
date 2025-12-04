<?php
  include '../index/navbar.php';
  include '../index/connection.php'; // Include your DB connection
?>
<?php


$full_name = '';
$email = '';
$phone = '';
$job_name = '';
$Location = '';
$department = '';
$education = '';
$graduation_year = '';
$skills = '';
$experience = '';
$gender = '';
$username='';


if (isset($_POST["apply"])) {
    $username=$_SESSION['user'];
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $job_name = mysqli_real_escape_string($conn, trim($_POST['job_name']));
    $Location = mysqli_real_escape_string($conn, trim($_POST['Location'] ));
    $department = mysqli_real_escape_string($conn, trim($_POST['department']));
    $education = mysqli_real_escape_string($conn, trim($_POST['education'] ));
    $graduation_year = mysqli_real_escape_string($conn, trim($_POST['graduation_year']));
    $skills = mysqli_real_escape_string($conn, trim($_POST['skills'] ));
    $experience = mysqli_real_escape_string($conn, trim($_POST['experience']));
    $gender = mysqli_real_escape_string($conn, trim($_POST['gender']));
   
    // Flag to determine if validation passed
    $valid = true;
    
    //Full Name Validation
    if (empty($full_name)) {
        //echo "<script>alert('Full name is required.');</script>";
        $error1='Full name is required.';
        $valid = false;
    } elseif (!preg_match("/^[a-zA-Z ]{2,50}$/", $full_name)) {
        //echo "<script>alert('Full name must only contain letters and spaces (2-50 characters).');</script>";
        $error2='Full name must only contain letters and spaces (2-50 characters).';
        $valid = false;
    }
   

    // File Upload Handling
    if (isset($_FILES['job_image']) && $_FILES['job_image']['error'] === 0) {
        $image = $_FILES['job_image']['name'];
        $target_dir = "resume/";
        $target_file = $target_dir . basename($image);
        $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validate file type (Only PDF allowed)
        if ($fileType !== 'pdf') {
            //echo "<script>alert('Only PDF files are allowed.');</script>";
            $error3='Only PDF files are allowed.';
            $valid = false;
        }

        // Move uploaded file only if validation is successful
        if ($valid) {
            if (!move_uploaded_file($_FILES["job_image"]["tmp_name"], $target_file)) {
                echo "<script>alert('Failed to upload resume.');</script>";
                $valid = false;
            }
        }
    } else {
        echo "<script>alert('Resume (PDF) is required.');</script>";
        $valid = false;
    }
  
    

    // If validations pass, proceed to move the file and insert into database
    if($valid) {
        
           $query = "INSERT INTO user_apply (`full_name`,`email`,`phone`, `job_name`, `location`, `department`, `education`, `gyear`, `skill`, `experience`,`gender`,`resume`,`UserName`)
                      VALUES ('$full_name','$email','$phone','$job_name','$Location', '$department', '$education', ' $graduation_year','$skills',' $experience','$gender','$image','$username')";
            if (mysqli_query($conn, $query)) {
                $_SESSION["profile"]=$username;
                echo "<script>alert('Your Profile Create successfully!');</script>";
                header('location:../index/home.php');
                exit();
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        
    }
}

?>
    
<title>Create Profile Page</title>
<style>
    .job-form {
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background: #007bff;
        border: none;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background: #0056b3;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    .preview-img {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 10px;
        display: none;
    }
    .error {
    color: red;
    font-size: 14px;
    display: block;
    margin-top: 5px;
}
</style>
    
    

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="job-form">
                <h3 class="text-center text-primary"><i class="fa fa-user m-1"></i>Create Profile</h3>
                <form action="apply.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="full_name"><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" class="form-control" name="full_name" id="full_name" required value="<?php echo $full_name; ?>">
                        <?php   if (!empty($error1)) 
                        {?>
                           <span class="error"><?php echo $error1?></span> 
        
                     <?php }
                     if (!empty($error2)) { ?> 
                     
                           <span class="error"><?php echo $error2?></span> 
        
                     <?php }?>

                    </div>

                    <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" class="form-control" name="email" id="email" value="<?php echo isset($email) ? $email : ''; ?>" required>
                   
                   </div>

                   <div class="form-group">
                   <label for="phone"><i class="fas fa-phone"></i> Phone Number</label>
                   <input type="tel" class="form-control" name="phone" id="phone" value="<?php echo isset($phone) ? $phone : ''; ?>" pattern="[0-9]{10}" required>
                       
                </div>

                   
                    <div class="form-group">
                        <label for="job_name"><i class="fas fa-briefcase"></i> Job Name</label>
                        <input type="text" class="form-control" name="job_name" id="job_name" required value="<?php echo $job_name; ?>">
                    </div>
                    <div class="form-group">
                        <label for="Location"><i class="fas fa-location"></i> Location</label>
                        <input type="text" class="form-control" name="Location" id="Location" required value="<?php echo $Location; ?>"  >
                    </div>

                    <div class="form-group">
                        <label for="department"><i class="fas fa-building" ></i> Department</label>
                        <select class="form-control" name="department" id="department" required>

                      <?php
    $str = "SELECT * FROM department";
    if ($run = mysqli_query($conn, $str)) {
        while ($arr = mysqli_fetch_assoc($run)) {
            $dept = $arr['Depart_name'];
            // Check if the current option matches the posted value
            $selected = $department == $dept ? "selected" : "";
            echo "<option value='$dept' $selected>$dept</option>";
        }
    } 
    ?>
</select>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="education"><i class="fas fa-graduation-cap"></i>Education </label>
                        <input type="text" class="form-control" name="education" id="education" value="<?php echo $education; ?>" required >

                    </div>

                    <div class="form-group">
                    <label for="graduation_year"><i class="fas fa-calendar"></i> Year of Graduation</label>
                   <input type="date" class="form-control" name="graduation_year" id="graduation_year" value="<?php echo isset($graduation_year) ? $graduation_year : ''; ?>" required>
                    </div>


                    <div class="form-group">
                        <label for="skills"><i class="fas fa-code"></i> Skills</label>
                        <input type="text" class="form-control" name="skills" id="skills"
                            placeholder="e.g., PHP, MySQL, JavaScript" value="<?php echo $skills; ?>" required>
                    </div>

                   

                    <div class="form-group">
                    <label for="experience"><i class="fas fa-briefcase"></i> Experience</label>
                    <select class="form-control" name="experience" id="experience" required>
                    <option value="">Select Experience</option>
                    <option value="Fresher" <?php if(isset($experience) && $experience == "Fresher") echo "selected"; ?>>Fresher</option>
                    <option value="1-2 Years" <?php if(isset($experience) && $experience == "1-2 Years") echo "selected"; ?>>1-2 Years</option>
                    <option value="3-5 Years" <?php if(isset($experience) && $experience == "3-5 Years") echo "selected"; ?>>3-5 Years</option>
                    <option value="6-10 Years" <?php if(isset($experience) && $experience == "6-10 Years") echo "selected"; ?>>6-10 Years</option>
                    <option value="10+ Years" <?php if(isset($experience) && $experience == "10+ Years") echo "selected"; ?>>10+ Years</option>
                     </select>
                    </div>

                    <div class="form-group">
    <label for="gender"><i class="fas fa-venus-mars"></i> Gender</label>
    <div>
        <input type="radio" name="gender" id="male" value="Male" <?php if(isset($gender) && $gender == "Male") echo "checked"; ?> required>
        <label for="male">Male</label>

        <input type="radio" name="gender" id="female" value="Female" <?php if(isset($gender) && $gender == "Female") echo "checked"; ?> required>
        <label for="female">Female</label>

        <input type="radio" name="gender" id="other" value="Other" <?php if(isset($gender) && $gender == "Other") echo "checked"; ?> required>
        <label for="other">Other</label>
    </div>
</div>

                    <div class="form-group">
                        <label for="job_image"><i class="fas fa-image"></i>Resume</label>
                        <input type="file" class="form-control-file" name="job_image" id="job_image" required
                            onchange="previewImage(event)">
                    <?php   if (!empty($error3)) 
                        {?>
                           <span class="error"><?php echo $error3?></span> 
        
                     <?php } ?> 

                        
                    </div>
                   


                    <button type="submit" name="apply" class="btn btn-primary btn-block"><i class="fas fa-upload"></i>Submit Profile
                        </button>
                </form>
            </div>
        </div>
    </div>
</div>

     
</div>
<?php
  include '..\index\footer.php';
?>
 
