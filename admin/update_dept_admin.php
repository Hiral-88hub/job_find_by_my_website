<?php

include '../index/connection.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id=$_POST['id'];
    $dept_name = $_POST['name'];
    $total_post = $_POST['total_post'];

   

    // Update query
    $sql = "UPDATE department SET Depart_name='$dept_name'where dept_id='$id'  ";

    
    if (mysqli_query($conn, $sql)) {
        echo "Department updated successfully!";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
    
    mysqli_close($conn);
}
?>

