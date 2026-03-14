<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Application Portal</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            max-width: 600px;
            margin: 20px;
            padding: 40px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
        }
        h1 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 36px;
        }
        p {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        .btn {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: bold;
            transition: 0.3s;
            margin: 10px;
        }
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102,126,234,0.4);
        }
        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 30px 0;
        }
        .feature {
            text-align: center;
        }
        .feature i {
            font-size: 30px;
            color: #667eea;
            margin-bottom: 10px;
        }
        .btn-track {
            background: #28a745;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <h1>📋 Leave Application Portal</h1>
        <p>Apply for leave, track your applications, and manage your leave requests easily.</p>
        
        <div class="features">
            <div class="feature">
                <i class="fas fa-calendar-plus"></i>
                <h3>Apply Leave</h3>
            </div>
            <div class="feature">
                <i class="fas fa-clock"></i>
                <h3>Track Status</h3>
            </div>
            <div class="feature">
                <i class="fas fa-history"></i>
                <h3>Leave History</h3>
            </div>
        </div>

        <a href="leave_form.php" class="btn">
            <i class="fas fa-paper-plane"></i> Apply for Leave
        </a>
        <a href="track.php" class="btn btn-track">
            <i class="fas fa-search"></i> Track Application
        </a>
        <p style="margin-top: 20px; color: #999; font-size: 14px;">
            <i class="fas fa-shield-alt"></i> Secure & Confidential
        </p>
    </div>
</body>
</html>