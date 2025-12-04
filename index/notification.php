
<button class="btn btn-success hireBtn" data-email="chiral779@gmail.com" data-name="hiral">
    Hire
</button>
 <script src="..\index\js\jquery-3.7.1.js"></script>
    <script src="..\index\js\popper.min.js"></script>
    <script src="..\index\js\bootstrap.min.js"></script>
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script>
$(document).ready(function(){
    $(".hireBtn").click(function(){
        var userEmail = $(this).data("email");
        var userName = $(this).data("name");
        alert(userEmail);
        alert(userName);
        $.ajax({
            url: "Email.php",
            type: "POST",
            data: {
                email: userEmail,
                name: userName
            },
            success: function(response) {
                alert(response);
            }
        });
    });
});
</script>
