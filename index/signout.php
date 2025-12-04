
<?php
session_start();
$role=$_GET["role"];
    if(isset($_SESSION["admin"])&&$role=="admin")
    {
        unset($_SESSION["admin"]);
        header("location:..\admin\dashboard.php");

    }elseif($_SESSION["user"]&&$role=="user")
    {
        unset($_SESSION["user"]);
        header("location:..\Employee\login.php");

    }elseif($_SESSION["company"]&&$role=="company")
 {  
    unset($_SESSION["company"]);
    header("location:..\Employers\login_com.php");
 }
   // header("location:..\index\home.php");
?>