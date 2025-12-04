<?php
include '..\index\navbar.php';
include '..\index\connection.php';
?>
<style>
    .pcoded-main-container
    {
        height:62vh;
    }
</style>
<title>Dashboard</title>
  <!-- Add this line for the favicon -->
  <div class="pcoded-main-container">

            <div class="col-xl-12">
                <hr>
                <div class="row">
                    <div class="col-sm-4">
                        <div class="card bg-light">
                            <div class="card-header"><h3>All Jobs</h3></div>
                            <div class="card-body">
                                <?php
                                    $query="select * from jobs";
                                    $run=mysqli_query($conn,$query);
                                    $count=mysqli_num_rows($run);
                                 ?>
                                <h5 class="card-title"><?php echo $count;
                                ?></h5>
                                <p class="card-text">These jobs added by Employers.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card bg-light">
                            <div class="card-header"><h3>Total Department</h3></div>
                            <div class="card-body">
                               
                            
                                <h5 class="card-title"> <?php $query="select * from department";
        $run=mysqli_query($conn,$query);
        $count=mysqli_num_rows($run); echo $count;?></h5>
                                <p class="card-text">These Department in which you can apply.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card bg-light">
                            <div class="card-header"><h3>Applied Jobs</h3></div>
                            <div class="card-body">
                                <?php
                                $user=$_SESSION["user"];
                                   $query3 = "select * from applied_jobs where UserName='$user'";
                                    $retval3=mysqli_query($conn,$query3);
                                    $count3 = mysqli_num_rows($retval3);
                                  
                                 ?>
                                <h5 class="card-title"><?php   echo $count3; ?></h5>
                                <p class="card-text">These jobs added by you in Apply. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<br>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '..\index\footer.php';
?>