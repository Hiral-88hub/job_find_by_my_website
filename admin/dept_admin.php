<?php
include 'navbar.php';
include '../index/connection.php';

?>

<div class="container mt-5">
        <!-- Dashboard Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">Department</h2>
            <button class="btn btn-success add">
            <i class="fa fa-user-plus"></i> Add New Department
        </button>
        </div>

<div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="bg-primary text-white">
                    <tr>
                       <th>#</th>
                        <th>Name</th>
                        <th>Total_post</th>
                       <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                     $sql = "SELECT * FROM department";
                     $result = mysqli_query($conn, $sql);
                     while ($row = mysqli_fetch_assoc($result)) {
                         echo "<tr>
                             <td>{$row['dept_id']}</td>
                             <td>{$row['Depart_name']}</td>
                             <td>{$row['Total_post']}</td>
                             <td>
                                  <button class='btn btn-primary btn-sm editBtn' 
                data-id=\"{$row['dept_id']}\" 
                data-name=\"{$row['Depart_name']}\" 
                data-post=\"{$row['Total_post']}\">
                <i class='fas fa-edit'></i>
            </button>
            <button class='btn btn-danger btn-sm ml-2 delete-btn' data-name='{$row['Depart_name']}'>
    <i class='fa fa-trash'></i>
                                 </td>
                         </tr>";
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
                    <h5 class="modal-title">Edit Department</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <!-- <input type="hidden" id="editId"> -->
                        <div class="form-group">
                            <!--<label>Department Id</label>-->
                            <input type="hidden" id="editId" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Deaprtment Name</label>
                            <input type="text" id="editName" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Total Post</label>
                            <input type="text" id="total_post" class="form-control" readonly>
                        </div>
                        
                       
                        <button type="button" class="btn btn-primary" id="saveChanges">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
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
<!-- Add Department Modal -->
<div class="modal fade" id="addDepartmentModal" tabindex="-1" aria-labelledby="addDepartmentLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary">Add Department</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Please enter department details below.</p>

                <form id="addDeptForm">
                    <!-- Department Name -->
                    <div class="form-group input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fa fa-building"></i></span>
                        </div>
                        <input name="depart_name" id="depart_name" type="text" class="form-control" placeholder="Enter Department Name" required>
                    </div>
                    <p id="deptNameError" class="text-danger"></p>

                   
                    

                    <!-- Submit Button -->
                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-success w-100">Add Department</button>
                    </div>
                </form>

                <div id="message" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

</body>
</html>


 

    <script>
    
    $(document).ready(function(){
        $(".editBtn").click(function(){
            $("#editId").val($(this).data("id"));
            $("#editName").val($(this).data("name"));
            $("#total_post").val($(this).data("post")); 

            $("#editModal").modal("show");
        });

        $("#saveChanges").click(function(){
            let id = $("#editId").val();
            let dept_name = $("#editName").val();
            let total_post = $("#total_post").val();

            $.ajax({
                url: "update_dept_admin.php",
                type: "POST",
                data: {
                    id: id,
                    name: dept_name,
                    total_post: total_post
                },
                success: function(response){
                    alert("Department updated successfully!");
                    location.reload();
                },
                error: function(){
                    alert("Error updating department.");
                }
            });
        });
    });


    var deletedepartment = null; // Store the department name

$(document).on("click", ".delete-btn", function(){
    deletedepartment = $(this).data("name"); // Get department name from button
    //alert( deletedepartment);
    $("#deleteModal").modal("show"); // Show confirmation modal
});

// When the "Confirm Delete" button is clicked
$("#confirmDelete").click(function(){
    if(deletedepartment) {
        $.ajax({
            url: "delete_dept_admin.php",
            type: "POST",
            data: { name: deletedepartment }, // Pass the name to PHP
            success: function(response) {
                if(response.trim() === "success") {
                    alert("Record deleted successfully!");
                    location.reload(); // Reload to update the table
                } else {
                    alert("Department cannot be deleted as it is associated with job records.");
                    $("#deleteModal").modal("hide");
                }
            }
        });
    }
});

// Show Add Modal when clicking "Add New User" button
$(".add").click(function () {
        $("#addDepartmentModal").modal("show");
    });

    // Handle Form Submission
    $("#addDeptForm").submit(function (e) {
        e.preventDefault(); // Prevent normal form submission

        var formData = $(this).serialize(); // Serialize form data

        $.ajax({
            url: "add_department.php", // PHP script to handle insertion
            type: "POST",
            data: formData,
            success: function (response) {
                if (response.trim() === "success") {
                    $("#message").html('<div class="alert alert-success">Department added successfully!</div>');
                    $("#addDeptForm")[0].reset();
                    $("#addDepartmentModal").modal("hide"); // Close modal
                    location.reload(); // Reload the page to update the table
                } else {
                    $("#message").html('<div class="alert alert-danger">' + response + '</div>');
                }
            }
        });
    });

    </script>
