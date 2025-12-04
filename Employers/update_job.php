<?php
include '../index/navbar.php';
include '../index/connection.php';

// Fetch job details
if (isset($_GET['id'])) {
    $job_id = $_GET['id'];
    $query = "SELECT * FROM jobs WHERE id='$job_id'";
    $result = mysqli_query($conn, $query);
    $job = mysqli_fetch_assoc($result);
}

// If the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $job_id = $_POST['job_id'];
    $job_name = mysqli_real_escape_string($conn, $_POST['job_name']);
    $com_name = mysqli_real_escape_string($conn, $_POST['com_name']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $education = mysqli_real_escape_string($conn, $_POST['education']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    $posts = mysqli_real_escape_string($conn, $_POST['posts']);
    $Loc = mysqli_real_escape_string($conn, $_POST['Location']);
    $salary_min = (int) $_POST['salary_min'];
    $salary_max = (int) $_POST['salary_max'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Validate salary
    if ($salary_min >= $salary_max) {
        echo "<script>alert('Minimum salary must be less than maximum salary.');</script>";
    } else {
        // Handle image upload (if a new image is uploaded)
        if ($_FILES['job_image']['name']) {
            $image = $_FILES['job_image']['name'];
            $target_dir = "uploads/";
            $target_file = $target_dir . basename($image);
            move_uploaded_file($_FILES["job_image"]["tmp_name"], $target_file);
        } else {
            // Keep the existing image
            $image = $job['job_image'];
        }

        // Update job in database
        $updateQuery = "UPDATE jobs SET 
                        Company_Name='$com_name', 
                        job_name='$job_name', 
                        department='$department', 
                        education='$education', 
                        skills='$skills', 
                        salary_min='$salary_min', 
                        salary_max='$salary_max', 
                        job_image='$image', 
                        description='$description', 
                        Location='$Loc', 
                        Posts='$posts' 
                        WHERE id='$job_id'";

        if (mysqli_query($conn, $updateQuery)) {
            echo "<script>alert('Job updated successfully!');
            window.location.href='job_list.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<title>Update Job</title>
<style>
    .job-form {
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="job-form">
                <h3 class="text-center text-primary"><i class="fas fa-edit"></i> Update Job</h3>
                <form action="update_job.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="job_id" value="<?= $job['id']; ?>">

                    <div class="form-group">
                        <label for="com_name">Company Name</label>
                        <input type="text" class="form-control" name="com_name" value="<?= $job['Company_Name']; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="job_name">Job Title</label>
                        <input type="text" class="form-control" name="job_name" value="<?= $job['job_name']; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="Location">Location</label>
                        <input type="text" class="form-control" name="Location" value="<?= $job['Location']; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="department">Department</label>
                        <input type="text" class="form-control" name="department" value="<?= $job['department']; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="education">Education Required</label>
                        <input type="text" class="form-control" name="education" value="<?= $job['education']; ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="skills">Required Skills</label>
                        <input type="text" class="form-control" name="skills" value="<?= $job['skills']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="posts">No. of Required Candidates</label>
                        <input type="number" class="form-control" name="posts" value="<?= $job['Posts']; ?>" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="salary_min">Salary (Min)</label>
                            <input type="number" class="form-control" name="salary_min"
                                value="<?= $job['salary_min']; ?>" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="salary_max">Salary (Max)</label>
                            <input type="number" class="form-control" name="salary_max"
                                value="<?= $job['salary_max']; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="job_image"><i class="fas fa-image"></i> Job Image</label>
                        <input type="file" class="form-control-file" name="job_image" onchange="previewImage(event)">
                        <img id="imagePreview" class="preview-img mt-3 img-thumbnail" 
                        style="width: 150px; height: 150px; object-fit: cover;" src="uploads/<?= $job['job_image']; ?>">
                    </div>
                    <!-- <div class="form-group">
                        <label for="job_image"><i class="fas fa-image"></i> Job Image</label>
                        <input type="file" class="form-control-file" name="job_image" id="job_image" required
                            onchange="previewImage(event)">
                        <img id="imagePreview" class="preview-img mt-3">
                    </div> -->
                    <div class="form-group">
                        <label for="description">Job Description</label>
                        <textarea class="form-control" name="description" rows="3"
                            required><?= $job['description']; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-warning btn-block"><i class="fas fa-save"></i> Update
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
            document.getElementById('imagePreview').src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

<?php include '../index/footer.php'; ?>