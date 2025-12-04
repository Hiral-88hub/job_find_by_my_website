<?php
include 'com_navbar.php';
?>
<div class="container border">
    
<?php
session_start();
echo "Welcome ".  $_SESSION['company'] ."to our website";
?>
</div>

<?php
    include 'footer_com.php';
?>