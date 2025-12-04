<?php
include '..\index\connection.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['job_id'])) {
    $job_id = intval($_POST['job_id']);
    $company = $_SESSION["company"];

    // Ensure the job belongs to the logged-in company
    $query = "DELETE FROM jobs WHERE id = ? AND UserName = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "is", $job_id, $company);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "success";
    } else {
        echo "error";
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
