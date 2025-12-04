<?php

include '../index/connection.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    // $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);
   // $department = mysqli_real_escape_string($conn, $_POST['department']);
    //$loc = mysqli_real_escape_string($conn, $_POST['loc']);

    // Update query
    $query = "UPDATE `company` SET `Email`='$email', `phone`='$phone' WHERE `Company_Name`='$name'";
    
    if (mysqli_query($conn, $query)) {
        echo "success";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>