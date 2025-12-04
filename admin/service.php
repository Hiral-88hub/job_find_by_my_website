<?php
include 'navbar.php';
?>
<?php
include '../index/connection.php'; // Include database connection
$search="";
$apply="";
$result="";
// Fetch the current data of the contact
$sql = "SELECT * FROM service";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

 $row["search"];
if(isset($_POST["update"]))
{
    $search=$_POST["search"];
    $apply=$_POST["apply"];
    $result=$_POST["result"];

  $q="update service set search='$search',apply='$apply',result='$result'";
  $result=mysqli_query($conn,$q);
  if(!$result)
  {
    echo 'not run';
  }
 else {
    echo "<script>alert('Update service successfully!'); window.location.href='service.php';</script>";
}
}
// Fetch the latest data again after update
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<div class="container mt-5">
        <div class="card shadow-lg p-4">
            <h2 class="text-center text-primary">Update Service</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="search">Search:</label>
                    <textarea class="form-control" id="search" name="search"  required><?php echo htmlspecialchars($row['search']); ?></textarea>

                </div>

                <div class="form-group">
                    <label for="apply">Apply:</label>
                    <textarea class="form-control" id="apply" name="apply" required><?php echo htmlspecialchars($row['apply']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="result">Result:</label>
                    <textarea class="form-control" id="result" name="result"  required><?php echo htmlspecialchars($row['result']); ?></textarea>
                </div>

                <button type="submit"  name="update" class="btn btn-primary btn-block">Update</button>
            </form>
</body>
</html>
