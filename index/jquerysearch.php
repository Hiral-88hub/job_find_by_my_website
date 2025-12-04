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
$key = '';
$output = '';
 

    if (isset($_POST["a"]))
{   $key=$_POST["a"];
         
    //echo'<br>Search Key: ' . $key;


    $query = "select DISTINCT  Company_Name from jobs where Company_Name LIKE '%" . $key . "%' ";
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
            $output .= '<li>' . htmlspecialchars($row['Company_Name']) . '</li>';
        }
    } else {
        $output .= '<li>city no found</li>';
    }
    $output .= '</ul>';
    echo $output;

}


$key1 = '';
$output1 = '';


if (isset($_POST["b"])) {
    $key1=$_POST["b"];
    // echo  '<br>Search Key: ' . $key1;


    $query = "select DISTINCT Location from jobs where Location LIKE '%" . $key1 . "%' ";
    $result = mysqli_query($conn, $query);


    if (!$result) {

        echo "not run";
    }
    /*else
    {
        echo "run";
    }*/
    $output1 = '<ul class="list-unstyled">';
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            $output1 .= '<li>' . htmlspecialchars($row['Location']) . '</li>';
        }
    } else {
        $output1 .= '<li>city no found</li>';
    }
    $output1 .= '</ul>';
    echo $output1;
}

$key2 = '';
$output2 = '';
if (isset($_POST["c"])) {
    $key2 =  $_POST['c'];
    // echo '<br>Search Key: ' . $key2;


    $query = "select DISTINCT job_name from jobs where job_name LIKE '%" . $key2 . "%' ";
    $result = mysqli_query($conn, $query);


    if (!$result) {

        echo "not run";
    }
    /*else
    {
        echo "run";
    }*/
    $output2 = '<ul class="list-unstyled">';
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            $output2 .= '<li>' . htmlspecialchars($row['job_name']) . '</li>';
        }
    } else {
        $output2 .= '<li>city no found</li>';
    }
    $output2 .= '</ul>';
    echo $output2;
}






?>