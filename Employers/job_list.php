<title>Job List</title>
<?php

include '..\index\connection.php';
include '..\index\navbar.php';

$name = $_SESSION["company"];
$page = isset($_GET['page']) ? $_GET['page'] : 1;

// Fetch job data
$query = "SELECT * FROM jobs WHERE UserName='$name' ORDER BY created_at";
$result = mysqli_query($conn, $query);

// Count total jobs
$countQuery = "SELECT COUNT(Posts) AS total FROM jobs";
$countResult = mysqli_query($conn, $countQuery);
$countRow = mysqli_fetch_assoc($countResult);
$totalJobs = $countRow['total'];

?>

<style>
    body {
        background: #f0f5ff;
    }

    .job-list {
        background: #ffffff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .job-card {
        background: #ffffff;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 15px;
        transition: 0.3s;
    }

    .job-card:hover {
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.15);
    }

    .badge-department {
        font-size: 14px;
        padding: 5px 10px;
        border-radius: 5px;
    }

    .modal-content {
        margin: auto !important;
        /* border:20px solid black; */
    }
</style>

<div class="container mt-4">
    <div class="job-list">
        <h3 class="text-primary text-center"><i class="fas fa-briefcase"></i> Job Listings</h3>

        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" id="searchJob" class="form-control" placeholder="Search Job...">
            </div>
            <div class="col-md-4">
                <select id="filterDepartment" class="form-control">
                    <option value="">Filter by Department</option>
                    <?php
                    // Fetch all departments
                    $deptQuery = "SELECT Depart_name FROM department ORDER BY Depart_name ASC";
                    $deptResult = mysqli_query($conn, $deptQuery);

                    while ($deptRow = mysqli_fetch_assoc($deptResult)) {
                        echo '<option value="' . $deptRow['Depart_name'] . '">' . $deptRow['Depart_name'] . '</option>';
                    }
                    ?>
                </select>
            </div>

        </div>
        <style>
            .btn-block {
                margin-top: 0 !important;
            }
        </style>
        <div id="jobContainer">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="job-card p-3 mb-3 shadow-sm rounded" data-department="<?= $row['department']; ?>">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <img src="uploads/<?= $row['job_image']; ?>" class="img-fluid rounded">
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-1"><strong class="text-primary">Job Name: </strong><?= $row['job_name']; ?></h5>
                            <p class="mb-1"><strong>Department: </strong>
                                <span class="badge badge-department badge-<?= $row['department']; ?>">
                                    <?= $row['department']; ?>
                                </span>
                            </p>
                            <p class="mb-1"><strong>Salary: </strong> <?= '₹ ' . $row['salary_min']; ?> -
                                <?= '₹ ' . $row['salary_max']; ?>
                            </p>
                        </div>
                        <div class="col-md-4 d-flex flex-row gap-2">
                            <button class="btn btn-sm btn-primary btn-block view-job-btn" data-toggle="modal"
                                data-target="#jobModal" data-id="<?= $row['id']; ?>"
                                data-image="uploads/<?= $row['job_image']; ?>" data-title="<?= $row['job_name']; ?>"
                                data-department="<?= $row['department']; ?>" data-education="<?= $row['education']; ?>"
                                data-skills="<?= $row['skills']; ?>" data-posts="<?= $row['Posts']; ?>"
                                data-salary="<?= '₹ ' . $row['salary_min']; ?> - <?= '₹ ' . $row['salary_max']; ?>"
                                data-description="<?= htmlspecialchars($row['description']); ?>">
                                <i class="fas fa-eye"></i> View
                            </button>

                            <a href="update_job.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning btn-block">
                                <i class="fas fa-edit"></i> Update
                            </a>

                            <button class="btn btn-sm btn-danger btn-block delete-job-btn" data-id="<?= $row['id']; ?>"
                                data-title="<?= $row['job_name']; ?>" data-toggle="modal" data-target="#deleteJobModal">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Job Modal -->
    <div class="modal fade " id="jobModal" tabindex="-1" role="dialog" aria-labelledby="jobModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl " role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white" id="jobModalLabel">Job Details</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body ml-5">
                    <div class="row">
                        <div class="col-md-10">
                            <img id="jobImage" class="img-fluid rounded">
                        </div>
                        <div class="col-md-10">
                            <strong>Job Title:</strong>
                            <h5 id="jobTitle"></h5>
                            <strong>Department:</strong>
                            <p><span class="badge badge-department" id="jobDepartment"></span></p>
                            <p><strong>Education:</strong> <span id="jobEducation"></span></p>
                            <p><strong>Skills:</strong> <span id="jobSkills"></span></p>
                            <p><strong>Salary:</strong> <span id="jobSalary"></span></p>
                            <p><strong>Total Posts:</strong> <span id="posts"></span></p>
                            <p><strong>Description:</strong></p>
                            <p id="jobDescription"></p>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Search jobs
        document.getElementById('searchJob').addEventListener('keyup', function () {
            let searchValue = this.value.toLowerCase();
            let jobs = document.querySelectorAll('.job-card');
            jobs.forEach(job => {
                let title = job.querySelector('h5').textContent.toLowerCase();
                job.style.display = title.includes(searchValue) ? '' : 'none';
            });
        });
        // Handle modal population
        $('.view-job-btn').click(function () {
            let image = $(this).data('image');
            let title = $(this).data('title');
            let department = $(this).data('department');
            let education = $(this).data('education');
            let skills = $(this).data('skills');
            let salary = $(this).data('salary');
            let description = $(this).data('description');
            let posts = $(this).data('posts');
            let jobId = $(this).data('id');

            $('#jobImage').attr('src', image);
            $('#jobTitle').text(title);
            $('#jobDepartment').text(department);
            $('#jobEducation').text(education);
            $('#jobSkills').text(skills);
            $('#jobSalary').text('' + salary);
            $('#jobDescription').text(description);
            $('#posts').text(posts);
        });

        document.getElementById('filterDepartment').addEventListener('change', function () {
            let selectedDept = this.value.toLowerCase(); // Get selected department
            let jobs = document.querySelectorAll('.job-card'); // Get all job cards

            jobs.forEach(job => {
                let jobDept = job.getAttribute('data-department').toLowerCase(); // Get job department
                if (selectedDept === "" || jobDept === selectedDept) {
                    job.style.display = ''; // Show matching jobs
                } else {
                    job.style.display = 'none'; // Hide non-matching jobs
                }
            });
        });

        $(document).ready(function () {
            let deleteJobId = null;

            // Open delete modal and set job ID
            $('.delete-job-btn').click(function () {
                deleteJobId = $(this).data('id');
                let jobTitle = $(this).data('title');
                $('#deleteJobTitle').text(jobTitle);
            });

            // Confirm delete action
            $('#confirmDelete').click(function () {
                if (deleteJobId) {
                    $.ajax({
                        url: 'delete_job.php',
                        type: 'POST',
                        data: { job_id: deleteJobId },
                        success: function (response) {
                            if (response.trim() === 'success') {
                                location.reload(); // Reload page on success
                            } else {
                                alert('Error deleting job. Try again.');
                            }
                        }
                    });
                }
            });
        });

    </script>
    <style>
        #deleteJobModalLabel {
            color: white;
        }
    </style>
    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteJobModal" tabindex="-1" role="dialog" aria-labelledby="deleteJobModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title" id="deleteJobModalLabel">Confirm Deletion</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete the job "<strong id="deleteJobTitle"></strong>"?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <?php
    include '..\index\footer.php';
    ?>