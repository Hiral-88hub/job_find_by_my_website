<?php
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(isset($_POST['username'])){
    $_SESSION["admin_emp"] = $_POST['username'];
    echo "success";
} else if(isset($_POST['com'])){
 //  echo $_POST['com'];
    $_SESSION["admin_com"] = $_POST['com'];
    echo "success";
} else {
    echo "failed";
}
?>

