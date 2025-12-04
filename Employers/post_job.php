<?php
include '../index/navbar.php';
include '../index/connection.php'; // Include your DB connection

$job_name ="";
$com_name="";
$department="";
$skills="";
$education="";
$Loc="";
$salary_min="";
$salary_max="";
$description="";
$posts="";
$name = $_SESSION["company"];
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $job_name   = mysqli_real_escape_string($conn, $_POST['job_name']);
    $com_name   = mysqli_real_escape_string($conn, $_POST['com_name']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $education  = mysqli_real_escape_string($conn, $_POST['education']);
    $skills     = mysqli_real_escape_string($conn, $_POST['skills']);
    $posts     = mysqli_real_escape_string($conn, $_POST['posts']);
    $Loc        = mysqli_real_escape_string($conn, $_POST['Location']);
    $salary_min = (int) $_POST['salary_min'];
    $salary_max = (int) $_POST['salary_max'];
    $description= mysqli_real_escape_string($conn, $_POST['description']);

    // Flag to determine if validation passed
    $valid = true;
    
    // Salary Validation: min salary should be less than max salary
    if($salary_min >= $salary_max) {
        echo "<script>alert('Minimum salary must be less than maximum salary.');</script>";
        $valid = false;
    }

    // Image Upload Handling with dimension validation (must be exactly 200x200)
    $image = $_FILES['job_image']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($image);

    // If validations pass, proceed to move the file and insert into database
    if($valid) {
        if(!move_uploaded_file($_FILES["job_image"]["tmp_name"], $target_file)) {
            echo "<script>alert('Failed to upload image.');</script>";
        } else {
            $query = "INSERT INTO jobs (`UserName`,`Company_Name`,`job_name`, `department`, `education`, `skills`, `salary_min`, `salary_max`, `job_image`, `description`,`Location`,`Posts`)
                      VALUES ('$name','$com_name','$job_name', '$department', '$education', '$skills', '$salary_min', '$salary_max', '$image', '$description','$Loc',$posts)";
            if (mysqli_query($conn, $query)) {
                    } else {
                echo "Error: " . mysqli_error($conn);
            }
            $query="select * from department where Depart_name='$department'";
            $run=mysqli_query($conn,$query);
           $arr=mysqli_fetch_assoc($run);
            $total=$arr['Total_post'];
            $enter=$total+$posts;
            $query="update department set Total_post=$enter where Depart_name='$department'";
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Job posted successfully!');
                window.location.href='../employers/job_list.php';</script>";
            }else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    }
}

?>
<title>Post a Job</title>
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
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="job-form">
                <h3 class="text-center text-primary"><i class="fas fa-briefcase"></i> Post a Job</h3>
                <form action="post_job.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="com_name"><i class="fas fa-building"></i> Company Name</label>
                        <input type="text" class="form-control" name="com_name" id="com_name" required value="<?php echo $com_name; ?>">
                    </div>

                    <div class="form-group">
                        <label for="job_name"><i class="fas fa-briefcase"></i> Job Title</label>
                        <input type="text" class="form-control" name="job_name" id="job_name" required value="<?php echo $job_name; ?>">
                    </div>
                    <div class="form-group">
                        <label for="Location"><i class="fas fa-location"></i> Location</label>
                        <input type="text" class="form-control" name="Location" id="Location" required value="<?php echo $Loc; ?>"  >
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
                        <label for="education"><i class="fas fa-graduation-cap"></i>Education Required</label>
                        <input type="text" class="form-control" name="education" id="education" value="<?php echo $education; ?>" required >

                    </div>

                    <div class="form-group">
                        <label for="skills"><i class="fas fa-code"></i> Required Skills</label>
                        <input type="text" class="form-control" name="skills" id="skills"
                            placeholder="e.g., PHP, MySQL, JavaScript" value="<?php echo $skills; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="job"><i class="fas fa-code"></i>No Of Required Candidate</label>
                        <input type="number" class="form-control" name="posts" id="posts"
                             value="<?php echo $posts; ?>" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="salary_min"><i class="fa fa-inr"></i>   Salary (Min)</label>
                            <input type="number" class="form-control" name="salary_min" id="salary_min" value="<?php echo $salary_min; ?>" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="salary_max"><i class="fa fa-inr"></i>  Salary (Max)</label>
                            <input type="number" class="form-control" name="salary_max" id="salary_max" value="<?php echo $salary_max; ?>" required>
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
                        <textarea class="form-control" name="description" id="description" value="<?php echo $description; ?>" rows="3" required><?php echo $description; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-upload"></i> Post
                        Job</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function () {
            const imagePreview = document.getElementById('imagePreview');
            imagePreview.src = reader.result;
            imagePreview.style.display = "block";
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
<?php
include '../index/footer.php';
?>