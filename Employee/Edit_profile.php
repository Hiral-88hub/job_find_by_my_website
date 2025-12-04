<title>Edit Profile</title>
<?php
include '../index/navbar.php';
include '../index/connection.php'; // Include DB connection
if (isset($_SESSION['user'])) {
    $username = $_SESSION['user'];

    $query = "SELECT * FROM user_apply WHERE UserName = '$username'";
    $result = mysqli_query($conn, $query);

    $user = mysqli_fetch_assoc($result);

    $department = $user['department'];
    $gender = $user['gender'];
    $experience = $user['experience'];
    if (isset($_POST["update"])) {
        $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
        $job_name = mysqli_real_escape_string($conn, trim($_POST['job_name']));
        $Location = mysqli_real_escape_string($conn, trim($_POST['Location']));
        $department = mysqli_real_escape_string($conn, trim($_POST['department']));
        $education = mysqli_real_escape_string($conn, trim($_POST['education']));
        $graduation_year = mysqli_real_escape_string($conn, trim($_POST['graduation_year']));
        $skills = mysqli_real_escape_string($conn, trim($_POST['skills']));
        $experience = mysqli_real_escape_string($conn, trim($_POST['experience']));
        $gender = mysqli_real_escape_string($conn, trim($_POST['gender']));

        $update_query = "UPDATE user_apply SET 
        full_name='$full_name', email='$email', phone='$phone', job_name='$job_name', 
        location='$Location', department='$department', education='$education', 
        gyear='$graduation_year', skill='$skills', experience='$experience', gender='$gender' 
        WHERE UserName='$username'";

        if (mysqli_query($conn, $update_query)) {

            echo "<script>alert('Profile Updated Successfully!');</script>";
            header("location:Edit_profile.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
    }

    .profile-container {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        max-width: 700px;
        margin: auto;
    }

    .form-control {
        border-radius: 5px;
        transition: 0.3s;
    }

    .form-control:focus {
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
        border-color: #007bff;
    }

    .btn-primary {
        width: 100%;
        background: #007bff;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background: #0056b3;
    }
</style>
</head>

<body>
    <div class="container mt-5">
        <div class="profile-container">

            <h3 class="text-center text-primary"><i class="fa fa-user-edit"></i> Edit Profile</h3>
            <form action="" method="POST">
                <div class="form-group">
                    <label><i class="fa fa-user"></i> Full Name</label>
                    <input type="text" class="form-control" name="full_name" value="<?php if(isset($user['full_name']))echo $user['full_name']; ?>"
                        required>
                </div>
                <div class="form-group">
                    <label><i class="fa fa-envelope"></i> Email</label>
                    <input type="email" class="form-control" name="email" value="<?php if(isset($user['email']))echo $user['email']; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label><i class="fa fa-phone"></i> Phone</label>
                    <input type="tel" class="form-control" name="phone" value="<?php if(isset($user['phone']))echo $user['phone']; ?>" required>
                </div>

                <div class="form-group">
                    <label><i class="fa fa-briefcase"></i> Job Name</label>
                    <input type="text" class="form-control" name="job_name" value="<?php if(isset($user['job_name']))echo $user['job_name']; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label><i class="fa fa-map-marker-alt"></i> Location</label>
                    <input type="text" class="form-control" name="Location" value="<?php if(isset($user['location']))echo $user['location']; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="department"><i class="fas fa-building"></i> Department</label>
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
                </div>
                <div class="form-group">
                    <label><i class="fa fa-graduation-cap"></i> Education</label>
                    <input type="text" class="form-control" name="education" value="<?php if(isset($user['education']))echo $user['education']; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label><i class="fa fa-calendar"></i> Graduation Year</label>
                    <input type="date" class="form-control" name="graduation_year" value="<?php if(isset($user['gyear']))echo $user['gyear']; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label><i class="fa fa-code"></i> Skills</label>
                    <input type="text" class="form-control" name="skills" value="<?php if(isset($user['skill']))echo $user['skill']; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="experience"><i class="fas fa-briefcase"></i> Experience</label>
                    <select class="form-control" name="experience" id="experience" required>
                        <option value="">Select Experience</option>
                        <option value="Fresher" <?php if (isset($experience) && $experience == "Fresher")
                            echo "selected"; ?>>Fresher</option>
                        <option value="1-2 Years" <?php if (isset($experience) && $experience == "1-2 Years")
                            echo "selected"; ?>>1-2 Years</option>
                        <option value="3-5 Years" <?php if (isset($experience) && $experience == "3-5 Years")
                            echo "selected"; ?>>3-5 Years</option>
                        <option value="6-10 Years" <?php if (isset($experience) && $experience == "6-10 Years")
                            echo "selected"; ?>>6-10 Years</option>
                        <option value="10+ Years" <?php if (isset($experience) && $experience == "10+ Years")
                            echo "selected"; ?>>10+ Years</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="gender"><i class="fas fa-venus-mars"></i> Gender</label>
                    <div>
                        <input type="radio" name="gender" id="male" value="Male" <?php if (isset($gender) && $gender == "Male")
                            echo "checked"; ?> required>
                        <label for="male">Male</label>

                        <input type="radio" name="gender" id="female" value="Female" <?php if (isset($gender) && $gender == "Female")
                            echo "checked"; ?> required>
                        <label for="female">Female</label>

                        <input type="radio" name="gender" id="other" value="Other" <?php if (isset($gender) && $gender == "Other")
                            echo "checked"; ?> required>
                        <label for="other">Other</label>
                    </div>
                </div>
                <div class="form-group">
                    <button type="submit" name="update" class="btn btn-primary mt-3"><i class="fa fa-save"></i> Save
                        Changes</button>
            </form>
        </div>
    </div>
</body>

</html>