<?php
include '..\index\connection.php';
// $conn = new mysqli("localhost", "root", "", "job");

// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }
$name = "";
$pass = "";
$email = "";
$phone = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $pass = $_POST['pass'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];


    // if (isset($_POST["rad"])) {
    //     $rad = $_POST["rad"];
    // } else {
    //     $rad = "user";
    // }

    //echo $rad;
 
   $pass1=password_hash($pass,PASSWORD_BCRYPT);
        $str = "insert into `user_detail` (`UserName`, `Password`, `Email`, `Phone`) values ('$name','$pass1','$email',$phone)";
        // $str="INSERT INTO `user_detail` (`UserName`, `Password`, `Email`, `Phone`, `Eduationn`, `Feedback`, `Education`, `Experience`, `Department`, `Job type`, `Location`, `Salary`, `Save jobs`) VALUES ('$email', '$name', '$pass', $phone, 'ggf', 'fgh', 'htfh', 'fgh', 'ftgh', 'fgh', 'fgh', '756756', 'tfhfgh')";
        $query = mysqli_query($conn, $str);

        if (!$query) {

            $error1 = "Please Enter Another Name This is used";
        } else {
            // $count = 1;
            echo "success";
          

        }
  
}
?>

