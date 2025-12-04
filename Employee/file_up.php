
<?php
session_start();

if(isset($_POST['s1']))
{
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";

     $name=$_FILES['f1']['name'];
    $ex=explode('.',$name);
    echo $ext=end($ex);

    echo $size=$_FILES['f1']['size'];
    echo $tmp=$_FILES['f1']['tmp_name'];
    $ds="file/".$_FILES['f1']['name'];

    // if($size<=1894615 and $ext=='jpg' || $ext=='png' || $ext=='jpeg' )
    // {
         if(move_uploaded_file($tmp,$ds))
        {
            
           echo "uplod";
            //echo "<img src='$ds'>";
        }
    // }
    // else
    // {   
    //     if($size<=1894615)
    //     {
        
    //     }
    //     else
    //     {
    //         echo "size is wrong";
    //     }
    
    //     if($ext=='jpg' || $ext=='png' || $ext=='jpeg' )
    //     {
           
    //     }
    //     else
    //     {
    //         echo "extansion is wrong";
    //     }
        
    // }

}
?>
<html>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="f1" >
    <input type="submit" name="s1" value="submit">
</form> 
</html>
