<?php
include 'navbar.php';
include '..\index\connection.php';
?> 
<title>Admin Dashboard</title>

<div class="container mt-5">
    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">Employers</h2>
        <button class="btn btn-success" data-toggle="modal" data-target="#addEmployerModal">
    <i class="fa fa-user-plus"></i> Add New Employer
</button>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="bg-primary text-white">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Feedback</th>
                 
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                $str = "SELECT * FROM company";
                $query = mysqli_query($conn, $str);
                while ($run = mysqli_fetch_assoc($query)) {
                    echo "<tr>
                            <td>$i</td>
                            <td>{$run['Company_Name']}</td>
                            <td>{$run['Email']}</td>
                            <td>{$run['phone']}</td>
                            <td>{$run['Feedback']}</td>
                          
                            <td class='d-flex'>
                                <button class='btn btn-primary btn-sm me-2 edit-btn'
                                    data-name='{$run['Company_Name']}'
                                    data-email='{$run['Email']}'
                                    data-phone='{$run['phone']}'
                                    data-feedback='{$run['Feedback']}'>
                                    <i class='fa fa-edit'></i>
                                </button>
                                <button class='btn btn-danger btn-sm ml-2 delete-btn' data-name='{$run['Company_Name']}'>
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
                <h5 class="modal-title">Edit Employer</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    <!-- Name Field -->
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" id="editName" class="form-control">
                    </div>
                    <!-- Email Field -->
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="editEmail" class="form-control">
                    </div>
                    <!-- Phone Field -->
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" id="editPhone" class="form-control">
                    </div>
                    <!-- Feedback Field -->
                    <div class="form-group">
                        <label>Feedback</label>
                        <textarea id="editFeedback" class="form-control"></textarea>
                    </div>
                    <!-- Save Changes Button -->
                    <button type="button" class="btn btn-primary" id="changepass">Change Password</button>
                   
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
                <button type="button" class="btn btn-danger"  id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Edit button: Populate modal fields with data attributes from the clicked button.
    $(".edit-btn").click(function(){
        $("#editName").val($(this).data("name")).prop("readonly", true);
        $("#editEmail").val($(this).data("email"));
        $("#editPhone").val($(this).data("phone"));
        $("#editFeedback").val($(this).data("feedback")).prop("readonly", true);
        $("#editModal").modal("show");
    });
         // Change Password button: Store the username in session then redirect
         $("#changepass").click(function () {
            var com = $("#editName").val().trim();
            if(com !== ""){
                $.ajax({
                    url: "set_session.php",
                    type: "POST",
                    data: { com:com},
                    success: function(response) {
                        if(response.trim() === "success"){
                            // Redirect to your change password page
                            window.location.href = '../php email sender/index.php';
                        } else {
                            alert("Failed to set session value.");
                        }
                    },
                    error: function(){
                        alert("Error connecting to the server.");
                    }
                });
            } else {
                alert("Username is empty!");
            }
        });

    // Save Changes: Validate and update employer details via AJAX.
    $("#saveChanges").click(function(){
        var name = $("#editName").val().trim();
        var email = $("#editEmail").val().trim();
        var phone = $("#editPhone").val().trim();
        // Capture the feedback value; this was missing in the original code.
        var feedback = $("#editFeedback").val().trim();

        // Validation flags
        var isValid = true;
        var errorMessage = "";

        // Email validation
        var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!emailPattern.test(email)) {
            errorMessage += "Enter a valid email address.\n";
            isValid = false;
        }

        // Phone validation: expects a 10-digit number starting with 6-9.
        var phonePattern = /^[6-9][0-9]{9}$/;
        if (!phonePattern.test(phone)) {
            errorMessage += "Phone number must be valid (10 digits starting with 6-9).\n";
            isValid = false;
        }

        if (!isValid) {
            alert(errorMessage);
            return;
        }

        // AJAX call to update data in the database.
        $.ajax({
            url: "update_emp.php",
            type: "POST",
            data: {
                name: name,
                email: email,
                phone: phone,
              //  feedback: feedback
            },
            success: function(response){
                alert("User updated successfully!");
                location.reload();
            },
            error: function(){
                alert("Error updating user. Please try again.");
            }
        });
    });
    
    $(document).ready(function() {
    var deleteUserName = null;

    $(document).on("click", ".delete-btn", function() {
        deleteUserName = $(this).data("name");
        console.log("Selected employer:", deleteUserName); // Debugging
        $("#deleteModal").modal("show");
    });

    $("#confirmDelete").click(function() {
        if (!deleteUserName) {
            alert("Error: No employer selected.");
            return;
        }

        $.ajax({
            url: "delete_com.php",
            type: "POST",
            data: { name: deleteUserName },
            dataType: "json", // Expecting JSON response
            success: function(response) {
                console.log("Server response:", response); // Debugging
                if (response.success) {
                    alert(response.message);
                    $("#deleteModal").modal("hide"); // Close modal
                    setTimeout(function() {
                        location.reload(); // Refresh the page
                    }, 500);
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.log("AJAX error:", textStatus, errorThrown); // Debugging
                alert("AJAX request failed.");
            }
        });
    });
});
});

</script>

<div class="modal fade" id="addEmployerModal" tabindex="-1" role="dialog" aria-labelledby="addEmployerModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title text-primary">Add Employer</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <p>Please enter employer details below.</p>

                <form id="addEmployerForm" method="post">
                    <!-- Company Name -->
                    <div class="form-group input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fa fa-building"></i></span>
                        </div>
                        <input name="company_name" type="text" class="form-control" placeholder="Enter Company Name" required>
                    </div>
                    <p id="companyNameError" class="text-danger"></p>

                    <!-- Password -->
                    <div class="form-group input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fa fa-lock"></i></span>
                        </div>
                        <input name="password" id="password" type="password" class="form-control" placeholder="Enter Password" required>
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="fa fa-eye text-primary" id="togglePassword" style="cursor: pointer;"></i>
                            </span>
                        </div>
                    </div>
                    <p id="passwordError" class="text-danger"></p>

                    <!-- Email -->
                    <div class="form-group input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                        </div>
                        <input name="email" type="email" class="form-control" placeholder="Example@gmail.com" required>
                    </div>
                    <p id="emailError" class="text-danger"></p>

                    <!-- Phone -->
                    <div class="form-group input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fa fa-phone"></i></span>
                        </div>
                        <input name="phone" type="tel" class="form-control" placeholder="Phone Number" required>
                    </div>
                    <p id="phoneError" class="text-danger"></p>

                   
                    
                    <!-- Submit Button -->
                    <div class="form-group text-center">
                        <button name="addEmployer" type="submit" id="submitEmployer" class="btn btn-success w-100">Add Employer</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<script>
$(document).ready(function () {
    $("#addEmployerForm").submit(function (event) {
        event.preventDefault(); // Prevent page refresh

        // Get input values
        let company_name = $("input[name='company_name']").val().trim();
        let email = $("input[name='email']").val().trim();
        let phone = $("input[name='phone']").val().trim();
        let password = $("input[name='password']").val().trim();
        
      

        // Validation Patterns
        let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        let phonePattern = /^[0-9]{10}$/;
        let passwordPattern = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

        // Clear previous error messages
        $(".text-danger").text("");

        let isValid = true;

        // Validation Checks
        if (company_name === "") {
            $("#companyNameError").text("Company Name is required.");
            isValid = false;
        }
        if (!emailPattern.test(email)) {
            $("#emailError").text("Enter a valid email.");
            isValid = false;
        }
        if (!phonePattern.test(phone)) {
            $("#phoneError").text("Enter a valid 10-digit phone number.");
            isValid = false;
        }
        if (!passwordPattern.test(password)) {
            $("#passwordError").text("Password must be 8+ chars, 1 uppercase, 1 lowercase, 1 number.");
            isValid = false;
        }
        

        // If all validations pass, send data via AJAX
        if (isValid) {
            $.ajax({
                url: "add_Employers.php",
                type: "POST",
                data: {
                    company_name: company_name,
                    email: email,
                    phone: phone,
                    password: password,
                   
                },
                success: function (response) {
                    if (response.trim() === "success") {
                        alert("Employer added successfully!");
                        $("#addEmployerForm")[0].reset();
                        $("#addEmployerModal").modal("hide");
                        
                        $("#addEmployerModal").on("hidden.bs.modal", function () {
                         console.log("Reloading page...");
                        window.location.reload();
                        });

                    } else {
                        alert("Error: " + response);
                    }
                },
                error: function () {
                    alert("Something went wrong. Try again.");
                }
            });
        }
    });

    // Password Toggle Functionality
    $("#togglePassword").click(function () {
        let passwordField = $("#password");
        let passwordFieldType = passwordField.attr("type");

        if (passwordFieldType === "password") {
            passwordField.attr("type", "text");
            $(this).removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            passwordField.attr("type", "password");
            $(this).removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });
});
</script>