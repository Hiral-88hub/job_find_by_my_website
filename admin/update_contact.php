<?php
// Database connection
include '..\admin\navbar.php';
include '..\index\connection.php';

// Fetch the current data of the contact
$sql = "SELECT * FROM contact_us";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Check if the form is submitted
if (isset($_POST["update"])) {
    // Get the form data
    $location = $_POST['location'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $working_hours = $_POST['working_hours'];
    $city = $_POST['city'];

    // Update the contact data
    $update_sql = "UPDATE contact_us SET `Location` = '$location', `Email` = '$email', `Phone` = '$phone', `working_hour` = '$working_hours', `city` = '$city'";
    
    if (mysqli_query($conn, $update_sql)) {
        // Redirect to the same page to fetch updated data
       // header("Location: " . $_SERVER['PHP_SELF']);
        // exit();
        echo "Record Update Successfully";
    } else {
        echo "Error: " . $update_sql . "<br>" . $conn->error;
    }
}

// Fetch the latest data again after update
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$conn->close();
?>
<title>Update Contact Us</title>
    
    <div class="container mt-5">
        <h2>Edit Contact Info</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="location" class="form-label">Location</label>
                <input required type="text" class="form-control" id="location" name="location" value="<?php echo htmlspecialchars($row['Location']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input required type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($row['Email']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input required type="number" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($row['Phone']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="working_hours" class="form-label">Working Hours</label>
                <input required type="text" class="form-control" id="working_hours" name="working_hours" value="<?php echo htmlspecialchars($row['working_hour']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="city" class="form-label">City</label>
                <input required type="text" class="form-control" id="city" name="city" value="<?php echo htmlspecialchars($row['city']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary" name="update">Update</button>
        </form>
    </div>

 <?php
    // include '..\admin\footer_ad.php';
    ?>
