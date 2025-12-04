<?php
include 'navbar.php';
?>

	<!-- <i class="fas fa-edit text-success" style="font-size:15px"></i>&nbsp;
					</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<i class="fas fa-trash-alt text-danger" style="font-size:15px"></i> -->
             <style>

                .pcoded-main-container{
                        height:100vh;
                        /* margin-top:10%; */
                }
             </style>
                    <title> Admin Dashboard</title>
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
                                   include '..\index\connection.php';
                                   $query2 = "select * from jobs";
                                   $run=mysqli_query($conn,$query2);
                                  
                                 ?>
                                <h5 class="card-title"><?php  echo mysqli_num_rows($run); ?></h5>
                                <p class="card-text">These jobs added by Employers. Employer can also post more jobs in future.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card bg-light">
                            <div class="card-header"><h3>No.of Employer</h3></div>
                            <div class="card-body">
                                <?php
                                    $query2 = "select * from Company";
                                    $run=mysqli_query($conn,$query2);
                                   
                                
                                 ?>
                                <h5 class="card-title"><?php echo mysqli_num_rows($run); ?></h5>
                                <p class="card-text">These candidates that posted jobs.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card bg-light">
                            <div class="card-header"><h3>No.of Employee</h3></div>
                            <div class="card-body">
                               
                                <h5 class="card-title"><?php   $query2 = "select * from user_apply";
                                    $run=mysqli_query($conn,$query2);
                                    echo mysqli_num_rows($run); ?></h5>
                                <p class="card-text">These Employee are on your website. You can also add Employee in future.</p>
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
        