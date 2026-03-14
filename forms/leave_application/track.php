<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'leave_system';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$application = null;
$error = '';

if (isset($_POST['track'])) {
    $app_id = mysqli_real_escape_string($conn, $_POST['application_id']);
    
    // Extract numeric ID from format LEAVE202503140001
    if (preg_match('/LEAVE(\d{4})(\d{2})(\d{2})(\d{4})/', $app_id, $matches)) {
        $year = $matches[1];
        $month = $matches[2];
        $day = $matches[3];
        $num = ltrim($matches[4], '0');
        
        $query = "SELECT * FROM leave_applications WHERE id = $num";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $application = mysqli_fetch_assoc($result);
        } else {
            $error = "Application not found!";
        }
    } else {
        $error = "Invalid application ID format!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Track Leave Application</title>
    <style>
        body { font-family: Arial; padding: 20px; background: linear-gradient(135deg, #667eea, #764ba2); }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        button { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .status { padding: 10px; border-radius: 5px; margin: 10px 0; }
        .pending { background: #fff3cd; color: #856404; }
        .approved { background: #d4edda; color: #155724; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Track Leave Application</h2>
        <form method="POST">
            <input type="text" name="application_id" placeholder="Enter Application ID (e.g., LEAVE202503140001)" required>
            <button type="submit" name="track">Track</button>
        </form>
        
        <?php if ($error): ?>
            <div style="color: red; margin-top: 20px;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($application): ?>
            <div style="margin-top: 30px;">
                <h3>Application Details</h3>
                <p><strong>Name:</strong> <?php echo $application['student_name']; ?></p>
                <p><strong>Roll Number:</strong> <?php echo $application['roll_number']; ?></p>
                <p><strong>Leave Type:</strong> <?php echo $application['leave_type']; ?></p>
                <p><strong>From:</strong> <?php echo $application['from_date']; ?></p>
                <p><strong>To:</strong> <?php echo $application['to_date']; ?></p>
                <p><strong>Status:</strong> 
                    <span class="status <?php echo strtolower($application['application_status']); ?>">
                        <?php echo $application['application_status']; ?>
                    </span>
                </p>
                <p><strong>Submitted on:</strong> <?php echo $application['submission_date']; ?></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>