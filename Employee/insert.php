<?php
include '..\index\connection.php';

?>
<?php

$fname="";
$city="";
$dob="";
$gen="";
$degree="";
$college="";
$gradyear="";
$subject="";

if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        
      $fname=$_POST['full_name'];
      $city=$_POST['city'];
      $dob=$_POST['dob'];
      $gen=$_POST['gender'];
      $degree=$_POST['degree'];
      $college=$_POST['college'];
      $gradyear=$_POST['gradyear'];
      $subject=$_POST['subject'];

      $uploadDir ="file/";
      $resumePath = ""; 
  
      // Check if file was uploaded
      if (!empty($_FILES['resume']['name'])) {
          $resumeName = basename($_FILES["resume"]["name"]);
          $resumeTmp = $_FILES["resume"]["tmp_name"];
          $resumePath = $uploadDir . time() . "_" . $resumeName; // Unique file name
          
   

      if (!move_uploaded_file($resumeTmp, $resumePath)) {
        echo json_encode(["status" => "error", "message" => "File upload failed."]);
        exit;
    }
} else {
    echo json_encode(["status" => "error", "message" => "No file uploaded."]);
    exit;
}

   $sql = "INSERT INTO user_apply (full_name, city, dob, gender, degree, college, grad_year, subject,resume) 
      VALUES ('$fname', '$city', '$dob', '$gen', '$degree', '$college', '$gradyear', '$subject','$resume_name')";
$result = mysqli_query($conn, $sql);

if ($result) {
  echo "Data inserted successfully!";
             } else {
  echo "Error";
}

     
          
}
  
?>

  
       

    

   

   

 