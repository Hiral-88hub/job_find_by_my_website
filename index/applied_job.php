<?php
include '..\index\navbar.php';

if (!isset($_SESSION["user"])) {
    echo "Please login first.";
    exit;
}

include('connection.php');

$user = $_SESSION["user"];

// Fetch applied jobs with company info using INNER JOIN
$query = "SELECT j.* 
          FROM applied_jobs aj
          INNER JOIN jobs j ON aj.com_id = j.id
          WHERE aj.UserName = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-5">
    <h2 class="mb-4">Applied Jobs</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Job Name</th>
                <th>Company Name</th>
                <th>Company Image</th>
                <th>Company Location</th>
                <th>Department</th>
                <th>Posts</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["job_name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["Company_Name"]); ?></td>
                    <td>
                        <div class="form-group">
                            <img id="imagePreview" class="preview-img mt-3 img-thumbnail" 
                                 style="width: 150px; height: 150px; object-fit: cover;" 
                                 src="..\Employers\uploads\<?php echo htmlspecialchars($row["job_image"]); ?>">
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($row["Location"]); ?></td>
                    <td><?php echo htmlspecialchars($row["department"]); ?></td>
                    <td><?php echo htmlspecialchars($row["Posts"]); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php
include '..\index\footer.php';
?>
