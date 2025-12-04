<?php
include '..\index\connection.php';

if (isset($_POST['name'])) {
    $name = $_POST['name'];

    // Check if the department is used in the job table
    $checkQuery = "SELECT COUNT(*) as count FROM jobs WHERE department = ?";
    $stmt = $conn->prepare($checkQuery);
    
    if (!$stmt) {
        die("Query preparation failed: " . $conn->error);
    }

    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $count = $row['count'];

    $stmt->close();

    // If count is zero, delete the department
    if ($count == 0) {
        $deleteQuery = "DELETE FROM department WHERE depart_name = ?";
        $stmt = $conn->prepare($deleteQuery);

        if (!$stmt) {
            die("Query preparation failed: " . $conn->error);
        }

        $stmt->bind_param("s", $name);

        if ($stmt->execute()) {
            echo "success"; // Record deleted successfully
        } else {
            echo "Error: " ;
        }

        $stmt->close();
    } else {
        echo "Department cannot be deleted as it is associated with job records.";
    }

    $conn->close();
}
?>
