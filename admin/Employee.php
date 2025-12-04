

<?php
//include '..\index\footer.php';
?>
<?php
// include 'ad_navbar.php';
include 'navbar.php';
include '..\index\connection.php';
?>
<title>Admin Dashboard</title>




<div class="container mt-5">
    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">Employee</h2>
        <button class="btn btn-success add">
            <i class="fa fa-user-plus"></i> Add New User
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
                $str = "SELECT * FROM user_detail";
                $query = mysqli_query($conn, $str);
                while ($run = mysqli_fetch_assoc($query)) {
                    echo "<tr>
                            <td>$i</td>
                            <td>{$run['UserName']}</td>
                            <td>{$run['Email']}</td>
                            <td>{$run['Phone']}</td>
                            <td>{$run['Feedback']}</td>
                            <td class='d-flex'>
                                <button class='btn btn-primary btn-sm me-2 edit-btn' data-id='$i' data-pass='{$run['Password']}' data-name='{$run['UserName']}' data-email='{$run['Email']}' data-phone='{$run['Phone']}' data-feedback='{$run['Feedback']}'>
                                    <i class='fa fa-edit'></i>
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
                <form method="post" id="editForm">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="username" id="editName" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="editEmail" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" id="editPhone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Feedback</label>
                        <textarea id="editFeedback" class="form-control"></textarea>
                    </div>
                    <!-- Change Password Button -->
                    <button type="button" class="btn btn-primary" id="changepass">Change Password</button>
                    <button type="button" class="btn btn-primary" id="saveChanges">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>





<!-- Modal -->
<style>
    #togglepassword
    {
        right:0 !important;
    }
</style>
<div class="modal fade" id="add">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title text-primary">Add</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal Body -->
        
            <div class="modal-body">
                <p>Please enter your details below.</p>

                <form method="post">
                    <!-- Username -->
                    <div class="form-group input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fa fa-user"></i></span>
                        </div>
                        <input name="name" type="text" class="form-control" placeholder="Enter User Name" required>
                    </div>
                    <p id="nameError" class="text-danger"></p>
                    <!-- Password -->
                    <div class="form-group input-group">
    <div class="input-group-prepend">
        <span class="input-group-text"><i class="fa fa-lock"></i></span>
    </div>
    <input name="pass" id="password" type="password" class="form-control" placeholder="Password" required>
    <div class="input-group-append w-2 text-center">
        <span class="input-group-text">
            <i class="fa fa-eye text-primary" id="togglePassword" style="cursor: pointer;"></i>
        </span>
    </div>
</div>
<p id="passError" class="text-danger"></p>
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
                        <button name="signup" type="submit" id="submit1" class="btn btn-success w-100">Add</button>
                    </div>

                    <!-- Login Link -->
                 
                </form>
            </div>

        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
    $("#togglePassword").click(function () {
        let passwordField = $("#password");
        let type = passwordField.attr("type") === "password" ? "text" : "password";
        passwordField.attr("type", type);

        // Toggle Eye Icon
        $(this).toggleClass("fa-eye fa-eye-slash");
    });
});
    $(document).ready(function () {
        $("#submit1").click(function (event) {
            event.preventDefault(); // Prevent form from refreshing

            // Get input values
            let name = $("input[name='name']").val().trim();
            let email = $("input[name='email']").val().trim();
            let phone = $("input[name='phone']").val().trim();
            let password = $("input[name='pass']").val().trim();

            // Validation Regex Patterns
            let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            let phonePattern = /^[0-9]{10}$/;
            let passwordPattern =/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

            // Clear previous error messages
            $(".error").html("");

            let isValid = true;

            // Name validation
            if (name === "") {
                $("#nameError").html("<span class='text-danger'>Name is required.</span>");
                isValid = false;
            }

            // Email validation
            if (!emailPattern.test(email)) {
                $("#emailError").html("<span class='text-danger'>Enter a valid email address.</span>");
                isValid = false;
            }

            // Phone validation
            if (!phonePattern.test(phone)) {
                $("#phoneError").html("<span class='text-danger'>Enter a valid 10-digit phone number.</span>");
                isValid = false;
            }

            // Password validation
            if (!passwordPattern.test(password)) {
                $("#passError").html("<span class='text-danger'>Password must have 8+ chars, 1 uppercase, 1 lowercase, 1 number.</span>");
                isValid = false;
            }

            // If all validations pass, send data using AJAX
            if (isValid) {
                $.ajax({
                    url: "add_user.php", // PHP script to handle data insertion
                    type: "POST",
                    data: {
                        name: name,
                        email: email,
                        phone: phone,
                        pass: password
                    },
                    success: function (response) {
                        if (response.trim() === "success") {
                            alert("User added successfully!");
                             // Clear form fields
        $("input[name='name']").val("");
        $("input[name='email']").val("");
        $("input[name='phone']").val("");
        $("input[name='pass']").val("");
        
        // Close the modal
        

        
                            location.reload(); // Refresh page after success
                        } else {
                            alert("User already exist " + response);
                        }
                    },
                    error: function () {
                        alert("Something went wrong. Try again.");
                    }
                });
            }
        });
    });
</script>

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
        // Open modal and populate fields when edit-btn is clicked
        $(".edit-btn").click(function () {
            $("#editName").val($(this).data("name")).prop("readonly", true);
            $("#editEmail").val($(this).data("email"));
            $("#editPhone").val($(this).data("phone"));
            $("#editFeedback").val($(this).data("feedback")).prop("readonly", true);
            $("#editModal").modal("show");
        });

        // Change Password button: Store the username in session then redirect
        $("#changepass").click(function () {
            var username = $("#editName").val().trim();
            if(username !== ""){
                $.ajax({
                    url: "set_session.php",
                    type: "POST",
                    data: { username: username },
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

        // Save Changes button AJAX (your existing code)
        $("#saveChanges").click(function () {
            var email = $("#editEmail").val().trim();
            var phone = $("#editPhone").val().trim();
            // var feedback = $("#editFeedback").val().trim();
            var name= $("#editName").val().trim();
            // Validate email and phone here if needed

            $.ajax({
                url: "update_user.php",
                type: "POST",
                data: {
                    name: name,
                    email: email,
                    phone: phone
                    // feedback: feedback
                },
                success: function (response) {
                    alert("User updated successfully!");
                    location.reload();
                }
            });
        });
    });

 
   
    var deleteUserName = null;

    // Open modal when delete button is clicked
    $(document).on("click", ".delete-btn", function () {
        deleteUserName = $(this).data("name");
        console.log("Selected User for Deletion:", deleteUserName); // Debugging
        $("#deleteModal").modal("show");
    });

    // Confirm delete action
    $("#confirmDelete").click(function () {
        if (!deleteUserName) {
            alert("Error: No user selected.");
            return;
        }

        $.ajax({
            url: "delete_user.php",  // Make sure this file exists
            type: "POST",
            data: { name: deleteUserName },
            dataType: "json", // Expect JSON response
            success: function (response) {
                console.log("AJAX Success Response:", response); // Debugging

                if (response.success) {
                    alert(response.message);
                    $("#deleteModal").modal("hide"); // Close modal
                    setTimeout(function () {
                        location.reload(); // Refresh page after deletion
                    }, 500);
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log("AJAX Error:", textStatus, errorThrown); // Debugging
                console.log("Full Response:", jqXHR.responseText); // Capture server error
                alert("AJAX request failed. Check console (F12 > Console) for details.");
            }
        });
    });


</script>


