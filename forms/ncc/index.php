<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NCC Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f2f5;
        }
        .header {
            background: #013220;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .nav {
            background: #006400;
            padding: 10px;
            text-align: center;
        }
        .nav a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 5px;
        }
        .nav a:hover {
            background: #FFD700;
            color: #013220;
        }
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 15px 30px;
            background: #013220;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 18px;
        }
        .btn:hover {
            background: #006400;
        }
        .footer {
            background: #013220;
            color: white;
            text-align: center;
            padding: 15px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🇮🇳 National Cadet Corps (NCC)</h1>
        <p>Unity & Discipline</p>
    </div>

    <div class="nav">
        <a href="index.php">Home</a>
        <a href="ncc_form.php">Registration Form</a>
    </div>

    <div class="container">
        <h2>Welcome to NCC Registration</h2>
        <p>Join India's premier youth organization. Develop leadership, character, and discipline.</p>
        <a href="ncc_form.php" class="btn">📝 Apply Now</a>
        <p style="margin-top: 20px; color: #666;">Registration for <?php echo date('Y'); ?> batch is now open!</p>
    </div>

    <div class="footer">
        © <?php echo date('Y'); ?> NCC India | Contact: ncc@gov.in
    </div>
</body>
</html>