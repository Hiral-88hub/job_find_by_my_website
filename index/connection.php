<?php

$l = "localhost";
$u = "root";
$p = "";
$db_name = "job";

// Create connection
$conn = mysqli_connect($l, $u, $p, $db_name);

// Check connection
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>
