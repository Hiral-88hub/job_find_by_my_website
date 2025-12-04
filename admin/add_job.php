<?php
include '../index/connection.php'; // Database connection

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $username = $_POST['username2'] ?? ''; // Get username from user input
    $com_name = $_POST['com_name'] ?? ''; // Fixed: Corrected key
    $job_name = $_POST['job_name'] ?? '';
    $location = $_POST['Location'] ?? '';
    $department = $_POST['department'] ?? '';
    $education = $_POST['education'] ?? '';
    $skills = $_POST['skills'] ?? '';
    $salary_min = $_POST['salary_min'] ?? 0;
    $salary_max = $_POST['salary_max'] ?? 0;
    $description = $_POST['description'] ?? '';
    $post = $_POST['posts'] ?? 0; // Ensure it's an integer

    // Handle file upload
    $job_image = isset($_FILES['job_image']['name']) ? $_FILES['job_image']['name'] : '';

    if (!empty($job_image)) {
        $target_dir = "../Employers/uploads/";
        $target_file = $target_dir . basename($job_image);
        if (!move_uploaded_file($_FILES['job_image']['tmp_name'], $target_file)) {
            echo json_encode(["success" => false, "error" => "File upload failed"]);
            exit();
        }
    } else {
        echo json_encode(["success" => false, "error" => "No image uploaded"]);
        exit();
    }

      // **Step 1: Check if username exists in the company table**
      $check_sql = "SELECT COUNT(*) FROM company WHERE Company_Name = ?";
      if ($stmt = $conn->prepare($check_sql)) {
          $stmt->bind_param("s", $username);
          $stmt->execute();
          $stmt->bind_result($user_count);
          $stmt->fetch();
          $stmt->close();
  
          if ($user_count == 0) {
              echo json_encode(["success" => false, "error" => "Username does not exist in company table"]);
              exit();
          }
      } else {
          echo json_encode(["success" => false, "error" => $conn->error]);
          exit();
      }

    // Insert data into database
    $sql = "INSERT INTO jobs (UserName, job_name, location, department, education, skills, salary_min, salary_max, job_image, description, Company_Name, Posts) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters with correct types
        $stmt->bind_param("sssssssisssi", $username, $job_name, $location, $department, $education, $skills, $salary_min, $salary_max, $job_image, $description, $com_name, $post);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "error" => $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "error" => $conn->error]);
    }
}
$conn->close();
?>
