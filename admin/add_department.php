<?php
include '../index/connection.php'; // Ensure database connection file is included

if(isset( $_POST['depart_name'])){
    //$dept_id = trim($_POST['dept_id']);
    $depart_name = trim($_POST['depart_name']);
    //$total_post = trim($_POST['total_post']);

    if( !empty($depart_name)){
        // Check if depart_name already exists
        $checkQuery = "SELECT depart_name FROM department WHERE depart_name = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bind_param("s", $depart_name);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            echo "error_duplicate"; // Send duplicate error response
        } else {
        // SQL query to insert data
        $query = "INSERT INTO department (Depart_name) VALUES ( ?)";
        $stmt = $conn->prepare($query);

        if($stmt){
            $stmt->bind_param("s",$depart_name);
            if($stmt->execute()){
                echo "success";
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Query preparation failed: " . $conn->error;
        }
    }
    } else {
        echo "All fields are required!";
    }

    $conn->close();
}
?>
