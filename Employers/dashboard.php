<?php
include '..\index\navbar.php';
include '..\index\connection.php';
?>
<title>Dashboard</title>
  <!-- Add this line for the favicon -->
  <div class="pcoded-main-container">

            <div class="col-xl-12">
                <hr>
                <div class="row">
                    <div class="col-sm-4">
                        <div class="card bg-light">
                            <div class="card-header"><h3>No.of Posted Jobs</h3></div>
                            <div class="card-body">
                                <?php
                                   
                                 ?>
                                <h5 class="card-title"> <?php
                                $count=0;
                                $name=$_SESSION["company"];
                                    $query="select * from jobs where UserName='$name'";
                                    $run=mysqli_query($conn,$query);
                                    $count=mysqli_num_rows($run);
                                    echo $count;
                                 ?></h5>
                                <p class="card-text">These jobs added by you. You can also post more jobs in future.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card bg-light">
                            <div class="card-header"><h3>No.of Candidate</h3></div>
                            <div class="card-body">
                            
                                <h5 class="card-title"><?php   $query="select * from user_apply";
                                    $run=mysqli_query($conn,$query);
                                    $count=mysqli_num_rows($run);
                                    echo $count; ?></h5>
                                <p class="card-text">These candidates that are Ready for get a job.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card bg-light">
                            <div class="card-header"><h3>Total Department</h3></div>
                            <div class="card-body">
                                <?php
                                   $query3 = "select * from department";
                                    $retval3=mysqli_query($conn,$query3);
                                    $count3 = mysqli_num_rows($retval3);
                                  
                                 ?>
                                <h5 class="card-title"> <?php echo $count3;?></h5>
                                <p class="card-text">These jobs added by you. You can also post more jobs in future.</p>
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