
<?php
//include '..\index\footer.php';
?>
<?php
include 'ad_navbar.php';
include '..\index\connection.php';
?>
<style>
.container
    {
        height:52vh;
    }
</style>
<title>Edit Admin</title>

<div class="container mt-5">
    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">Admin</h2>
        <button class="btn btn-success add">
            <i class="fa fa-user-plus"></i> Add New Admin
        </button>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="bg-primary text-white">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Password</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                $str = "SELECT * FROM `admin`";
                $query = mysqli_query($conn, $str);
                while ($run = mysqli_fetch_assoc($query)) {
                    echo "<tr>
                            <td>$i</td>
                            <td>{$run['UserName']}</td>
                            <td>{$run['Password']}</td>
                           
                            
                            <td class='d-flex'>
                                <button class='btn btn-primary btn-sm me-2 edit-btn' data-id='$i' data-pass='{$run['Password']}' data-name='{$run['UserName']}''>
                                  Change Password
                                </button>
                               <button class='btn btn-danger btn-sm ml-2 delete-btn' data-name='{$run['UserName']}'>
    <i class='fa fa-trash'></i>
</button>


                            </td>
                        </tr>";
                    $i++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    <!-- <input type="hidden" id="editId"> -->
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" id="editName" class="form-control">
                    </div>
                   

                     <div class="form-group">
                            <label>Password</label>
                            <input type="text" id="editPass" class="form-control">
                        </div> 
                    <button type="button" class="btn btn-primary" id="saveChanges">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
<link href="..\Employee\sign_up.css" rel="stylesheet">
<!-- Modal -->
<style>
    #togglepassword
    {
        right:0;
    }
</style>
        


<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">Confirm Deletion</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this record?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $(".edit-btn").click(function () {
            // Populate fields with the user data
           window.location.href='../php email sender/index.php';
        });

    //     $("#saveChanges").click(function () {
          

    //         // AJAX call to update data in the database
    //         $.ajax({
    //             url: "update_admin.php",
    //             type: "POST",
    //             data: {
    //                 name: $("#editName").val()
    //             },
    //             success: function (response) {
    //                 alert("Admin updated successfully!");
    //                 location.reload();
    //             }
    //         });
    //     });
     });

    var deleteUserName = null; // Store the user name

    $(document).on("click", ".delete-btn", function () {
        deleteUserName = $(this).data("name"); // Get user name from button
        $("#deleteModal").modal("show"); // Show confirmation modal
    });

    $(document).on("click", ".add", function () {
       window.location.href='../admin/ad_admin.php';
    });

    
    // When the "Confirm Delete" button is clicked
    $("#confirmDelete").click(function () {
        if (deleteUserName) {
            $.ajax({
                url: "delete_admin.php",
                type: "POST",
                data: { name: deleteUserName }, // Pass the name to PHP
                success: function (response) {
                    if (response.trim() === "success") {
                        alert("Record deleted successfully!");
                        location.reload(); // Reload to update the table
                    } else {
                        alert("Failed to delete record.");
                    }
                }
            });
        }
    });
</script>


<?php include 'footer_ad.php'; ?>