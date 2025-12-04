<?php
include '..\index\connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    // $feedback = $_POST['feedback'];

    $sql = "UPDATE user_detail SET Email='$email',Phone='$phone' WHERE UserName='$name'";

if(mysqli_query($conn, $sql))
{
    echo "success";
} else {
    echo "Error: " . mysqli_error($conn);
}

}
?>
