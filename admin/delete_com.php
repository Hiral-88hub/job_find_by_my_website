<?php
include '../index/connection.php'; // Corrected path separator

if(isset($_POST['name'])) {
    $name = $_POST['name'];
    $response = [];

    // Delete employer from the company table
    $query = "DELETE FROM company WHERE Company_Name = ?";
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
        $username = $name;
        $jobQuery = "DELETE FROM jobs WHERE UserName = ?";
        $jobStmt = $conn->prepare($jobQuery);

        if (!$jobStmt) {
            $response['success'] = false;
            $response['message'] = "Job query preparation failed: " . $conn->error;
            echo json_encode($response);
            exit;
        }

        $jobStmt->bind_param("s", $username);
        if ($jobStmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Employer and their jobs deleted successfully!";
        } else {
            $response['success'] = false;
            $response['message'] = "Failed to delete jobs: " . $jobStmt->error;
        }

        $jobStmt->close();
    } else {
        $response['success'] = false;
        $response['message'] = "Failed to delete employer: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    echo json_encode($response);
}
?>
