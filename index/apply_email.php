<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user"])) {
    echo "Please login first.";
    exit;
}

include '../index/connection.php';

$username = $_SESSION["user"];

// Fetch count properly
$query = "SELECT COUNT(*) AS count FROM user_apply WHERE UserName = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$count = $data["count"];

if ($count == 0) {
    echo "Please First Create Profile";
    exit;
}

include('smtp/PHPMailerAutoload.php');

$user = $_SESSION["user"];

// Fetch user details
$query = "SELECT * FROM user_apply WHERE UserName = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();
$userData = $result->fetch_assoc();

if (!$userData) {
    echo "User details not found.";
    exit;
}

$fullName = $userData["full_name"];
$userEmail = $userData["email"];
$phone = $userData["phone"];
$jobName = $userData["job_name"];
$location = $userData["location"];
$department = $userData["department"];
$education = $userData["education"];
$gyear = $userData["gyear"];
$skill = $userData["skill"];
$experience = $userData["experience"];
$gender = $userData["gender"];
$resumeFileName = $userData["resume"];
$resumePath = "../Employee/resume/" . $resumeFileName; // Resume path in the 'uploads' folder

if (!isset($_POST["email"]) || !isset($_POST["modal"])) {
    echo "Invalid request.";
    exit;
}

$modalId = $_POST["modal"];
$companyEmail = $_POST["email"];

$mail = new PHPMailer(true);

try {
    // SMTP Configuration
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = "dholakrisha342@gmail.com";
    $mail->Password = "zyab jsaa moco bpxn"; // ⚠️ Consider using environment variables instead
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Sender & Recipient
    $mail->setFrom($userEmail, 'FIND A JOB');
    $mail->addAddress($companyEmail);

    // Attach Resume (if it exists)
    if (!empty($resumeFileName) && file_exists($resumePath)) {
        $mail->addAttachment($resumePath);
    }

    // Email Content
    $mail->isHTML(true);
    $mail->Subject = 'Job Application - ' . $jobName;
    $mail->Body = "
        <p>Hello Sir/Ma'am,</p>
        <p>My Name is <strong>$fullName</strong>, and I am interested in the job opportunity for <strong>$jobName</strong>.</p>
        <p><strong>Details:</strong></p>
        <ul>
            <li><strong>Email:</strong> $userEmail</li>
            <li><strong>Phone:</strong> $phone</li>
            <li><strong>Job Position:</strong> $jobName</li>
            <li><strong>Location:</strong> $location</li>
            <li><strong>Department:</strong> $department</li>
            <li><strong>Education:</strong> $education</li>
            <li><strong>Graduation Year:</strong> $gyear</li>
            <li><strong>Skills:</strong> $skill</li>
            <li><strong>Experience:</strong> $experience</li>
            <li><strong>Gender:</strong> $gender</li>
        </ul>
        <p>Please find my resume attached.</p>
        <p>Looking forward to your response.</p>
        <p>Best Regards,<br>$fullName</p>
    ";

    // Send Email
    if ($mail->send()) {
        // Insert application record
        $insertQuery = "INSERT INTO applied_jobs (com_id, UserName) VALUES (?, ?)";
        
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("is", $modalId, $user);
        
        if ($stmt->execute()) {
            echo "Application email successfully sent!";
        } else {
            echo "Application email sent, but database insertion failed!";
        }
    } else {
        echo "Mailer Error: " . $mail->ErrorInfo;
    }
} catch (Exception $e) {
    // echo "Mailer Error: " . $e->getMessage();
    echo "Applied Already";
}
?>
