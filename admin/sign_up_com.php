<?php
session_start();
include '../index/connection.php'; // Ensure correct path

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $phone = trim($_POST['phone']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

  

    // Check if email already exists
    $checkEmail = "SELECT * FROM company WHERE email = ?";
    $stmt = $conn->prepare($checkEmail);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "Email already registered!";
    } else {
        // Insert user into company table
        $query = "INSERT INTO company (Email,Company_Name, phone, password) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssss", $email, $username, $phone, $password);
        
        if ($stmt->execute()) {
            // Store username in session
            $_SESSION['username'] = $username;
            echo "Sign-up successful!";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
   
}
?>
