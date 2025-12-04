<?php
header('Content-Type: application/json'); // Ensure JSON response
include '../index/connection.php';

$response = [];

if (isset($_POST['name'])) {
    $name = $_POST['name'];

    // Delete employee from user_detail table
    $query = "DELETE FROM user_detail WHERE UserName = ?";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        $response['success'] = false;
        $response['message'] = "Query preparation failed: " . $conn->error;
        echo json_encode($response);
        exit;
    }
    $stmt->bind_param("s", $name);
    if ($stmt->execute()) {
        // Now delete associated jobs
        $jobQuery = "DELETE FROM user_apply WHERE UserName = ?";
        $jobStmt = $conn->prepare($jobQuery);

        if (!$jobStmt) {
            $response['success'] = false;
            $response['message'] = "Job query preparation failed: " . $conn->error;
            echo json_encode($response);
            exit;
        }

        $jobStmt->bind_param("s", $name);
        if ($jobStmt->execute()) {
            $response['success'] = true;
            $response['message'] = "User and their jobs deleted successfully!";
        } else {
            $response['success'] = false;
            $response['message'] = "Failed to delete jobs: " . $jobStmt->error;
        }

        $jobStmt->close();
    } else {
        $response['success'] = false;
        $response['message'] = "Failed to delete user: " . $stmt->error;
    }

    $stmt->close();
} else {
    $response['success'] = false;
    $response['message'] = "No user name provided!";
}

// Always return JSON
echo json_encode($response);
$conn->close();
?>
