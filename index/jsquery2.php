<html>

<head>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
</html>

<?php
$l = "localhost";
$u = "root";
$p = "";
$conn = mysqli_connect($l, $u, $p);
if (!$conn) {
    echo "not server";
}

/*else
{
    echo "serevr";
}*/

$db = mysqli_select_db($conn, "job");
if (!$db) {
    echo "<h1>" . "not conn" . "</h1>";
}
/*else
{
    echo "conn";
}*/
$key1 = '';
$output = '';
 

    

if (isset($_POST["a"]))
{   
    $key1=$_POST['a'];
    //echo'<br>Search Key: ' . $key1;


    $query = "select DISTINCT job_name from user_apply where job_name LIKE  '%$key1%' ";
    $result = mysqli_query($conn, $query);


    if (!$result) {

        echo "not run";
    }
    /*else
    {
        echo "run";
    }*/
    $output = '<ul class="list-unstyled">';
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            $output .= '<li>' . htmlspecialchars($row['job_name']) . '</li>';
        }
    } else {
        $output .= '<li>city no found</li>';
    }
    $output .= '</ul>';
    echo $output;
}
$key2 = '';
$output = '';
 

    

if (isset($_POST["b"]))
{   
    $key2=$_POST['b'];
    //echo'<br>Search Key: ' . $key2;


    $query = "select DISTINCT location from user_apply where location LIKE  '%$key2%' ";
    $result = mysqli_query($conn, $query);


    if (!$result) {

        echo "not run";
    }
    /*else
    {
        echo "run";
    }*/
    $output = '<ul class="list-unstyled">';
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            $output .= '<li>' . htmlspecialchars($row['location']) . '</li>';
        }
    } else {
        $output .= '<li>city no found</li>';
    }
    $output .= '</ul>';
    echo $output;
}






?>