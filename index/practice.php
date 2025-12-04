
    </style>

   <?php
   INCLUDE '..\index\navbar.php';
   INCLUDE '..\index\connection.php';
   ?>
   <style>
   /* Optional: Adjust modal styles if needed */
   .modal.fade .modal-dialog {
     transition: transform 0.3s ease-out;
   }
   </style>
   
   <?php
   $query = "SELECT * FROM company LIMIT 3";
   $result = mysqli_query($conn, $query);
   
   if (!$result) {
       echo "Query failed.";
   }
   
   if (mysqli_num_rows($result) > 0) {
       while ($row = mysqli_fetch_array($result)) {
           $imageData = $row['image']; // Assuming image is stored in a BLOB column
   
           // Create a data URL for the image (base64 encoded)
           $base64Image = base64_encode($imageData);
           $imageSrc = "data:image/jpeg;base64,{$base64Image}"; // Adjust MIME type if needed (png, gif, etc.)
   
           // Form action based on session
           if (isset($_SESSION["user"])) {
               echo "<form action='..\Employee\apply.php' method='post'><div class='card'>";
           } else {
               echo "<form action='..\Employee\signup.php' method='post'><div class='card'>";
           }
   
           // Card content
           echo "<div class='card-body' id='company'>
               <div class='con1'>
                   <img src='{$imageSrc}' alt='Image' class='img-fluid' />  <!-- Display image --> 
               </div>
               <div class='con2'>
                   <h4>{$row['Company_Name']}</h4>
                   <h6>Via <span>TaTa Ltd.</span><br>
                       <i class='fa-solid fa-location-dot m-2' font-size='2px'></i>{$row['Location']}<br>
                       Freelance<br>
                       Architecture
                   </h6>
                   <input type='hidden' value='{$row['Company_Name']}' name='com_store'>
                   <button type='button' class='btn btn-outline-danger' 
                           data-bs-toggle='modal' data-bs-target='#companyModal'
                           data-company-name='{$row['Company_Name']}'
                           data-location='{$row['Location']}'
                           data-email='{$row['Email']}'
                           data-phone='{$row['phone']}'>
                       View Now
                   </button>
               </div>
           </div>";
       }
   }
   ?>
   
   <!-- Modal -->
   <div class="modal fade" id="companyModal" tabindex="-1" aria-labelledby="companyModalLabel" aria-hidden="true">
     <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title" id="companyModalLabel">Company Details</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
           <p><strong>Company Name:</strong> <span id="modalCompanyName"></span></p>
           <p><strong>Location:</strong> <span id="modalLocation"></span></p>
           <p><strong>Email:</strong> <span id="modalEmail"></span></p>
           <p><strong>Phone:</strong> <span id="modalPhone"></span></p>
         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
       </div>
     </div>
   </div>
   
   <script>
   // Ensure Bootstrap's modal JavaScript is functioning
   $(document).ready(function() {
       $('#companyModal').on('show.bs.modal', function (event) {
           var button = $(event.relatedTarget);  // Button that triggered the modal
           var companyName = button.data('company-name');  // Extract company info from data-* attributes
           var location = button.data('location');
           var email = button.data('email');
           var phone = button.data('phone');
   
           // Set the modal content dynamically
           var modal = $(this);
           modal.find('#modalCompanyName').text(companyName);
           modal.find('#modalLocation').text(location);
           modal.find('#modalEmail').text(email);
           modal.find('#modalPhone').text(phone);
       });
   });
   </script>
   
   <?php
   include '..\index\footer.php';
   ?>
   
?>
<!-- Modal -->
<div class="modal fade" id="companyModal" tabindex="-1" aria-labelledby="companyModalLabel" aria-hidden="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="companyModalLabel">Company Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Company Name:</strong> {$row['Company_Name']}</p>
        <p><strong>Location:</strong> {$row['Location']}</p>
        <!-- <p><strong>Email:</strong> {$row['Email']}</p>
        <p><strong>Phone:</strong> {$row['Phone']}</p> -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<script src="..\index\js\jquery-3.7.1.js"></script>
    <script src="..index\js\popper.min.js"></script>
    <script src="..\index\js/bootstrap.min.js"></script>
<script>

// Ensure jQuery is loaded, if you use older Bootstrap version (e.g., Bootstrap 4)
$(document).ready(function() {
    $('#companyModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);  // Button that triggered the modal
        var companyName = button.closest('.con2').find('h4').text();  // Get company name from the button's context
        var location = button.closest('.con2').find('h6').text();
        // var email = button.closest('.con2').find('.email').text();  // Add email in your HTML if needed
        // var phone = button.closest('.con2').find('.phone').text();  // Add phone in your HTML if needed

        var modal = $(this);
        modal.find('.modal-title').text(companyName);
        modal.find('.modal-body p').eq(0).text("Company Name: " + companyName);
        modal.find('.modal-body p').eq(1).text("Location: " + location);
        // modal.find('.modal-body p').eq(2).text("Email: " + email);
        // modal.find('.modal-body p').eq(3).text("Phone: " + phone);
    });
});

    </script>
<?PHP
include '..\index\footer.php';
?>
