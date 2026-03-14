<?php
// ncc/success.php
session_start();
$app_no = $_SESSION['app_no'] ?? 'NCC' . date('Y') . '00001';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <link rel="stylesheet" href="assets/css/ncc.css">
</head>
<body>
    <div class="success-container">
        <h1>🎉 Registration Successful!</h1>
        <p>Your Application Number: <strong><?php echo $app_no; ?></strong></p>
        <p>Please save this number for future reference.</p>
        <a href="index.php" class="btn">Go to Home</a>
    </div>
</body>
</html>