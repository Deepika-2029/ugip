<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & Support</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7fc;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 5px;
            margin-left: 10px;
        }
        .sidebar {
            width: 250px;
            background: white;
            height: 100vh;
            position: fixed;
            top: 70px;
            left: 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            padding: 20px 0;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0 15px;
        }
        .sidebar-menu li {
            margin: 5px 0;
        }
        .sidebar-menu li a {
            padding: 12px 15px;
            display: block;
            color: #666;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .sidebar-menu li:hover a,
        .sidebar-menu li.active a {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .main-content {
            margin-left: 250px;
            margin-top: 70px;
            padding: 30px;
        }
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .help-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .help-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .help-card:hover {
            transform: translateY(-5px);
        }
        .help-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 28px;
        }
        .faq-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        .faq-question {
            font-weight: bold;
            color: #333;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .faq-answer {
            display: none;
            padding: 15px 0 5px;
            color: #666;
            line-height: 1.6;
        }
        .faq-item.active .faq-answer {
            display: block;
        }
        .contact-support {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
        }
        .contact-support h2 {
            color: white;
            margin-bottom: 15px;
        }
        .contact-support p {
            margin-bottom: 20px;
            opacity: 0.9;
        }
        .contact-btn {
            background: white;
            color: #667eea;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: transform 0.3s;
        }
        .contact-btn:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div><i class="fas fa-shield-alt"></i> Grievance System - Admin</div>
        <div>
            <span><?php echo $_SESSION['username']; ?></span>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="sidebar">
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="grievances.php"><i class="fas fa-list"></i> All Grievances</a></li>
            <li><a href="pending.php"><i class="fas fa-clock"></i> Pending</a></li>
            <li><a href="progress.php"><i class="fas fa-spinner"></i> In Progress</a></li>
            <li><a href="resolved.php"><i class="fas fa-check-circle"></i> Resolved</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
            <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li class="active"><a href="help.php"><i class="fas fa-question-circle"></i> Help</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1 style="margin-bottom: 30px;"><i class="fas fa-question-circle"></i> Help & Support</h1>

        <!-- Help Cards -->
        <div class="help-grid">
            <div class="help-card">
                <div class="help-icon"><i class="fas fa-book"></i></div>
                <h3>Documentation</h3>
                <p style="margin: 15px 0; color: #666;">Read detailed guides and documentation</p>
                <a href="#" style="color: #667eea; text-decoration: none;">View Docs →</a>
            </div>
            <div class="help-card">
                <div class="help-icon"><i class="fas fa-video"></i></div>
                <h3>Video Tutorials</h3>
                <p style="margin: 15px 0; color: #666;">Watch step-by-step video guides</p>
                <a href="#" style="color: #667eea; text-decoration: none;">Watch Now →</a>
            </div>
            <div class="help-card">
                <div class="help-icon"><i class="fas fa-headset"></i></div>
                <h3>24/7 Support</h3>
                <p style="margin: 15px 0; color: #666;">Get help from our support team</p>
                <a href="#" style="color: #667eea; text-decoration: none;">Contact Us →</a>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="card">
            <h2 style="margin-bottom: 20px;">Frequently Asked Questions</h2>
            
            <div class="faq-item active">
                <div class="faq-question">
                    How do I change a grievance status?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Go to the grievance details page, click on the status dropdown in the right sidebar, select the new status, and click "Update Status".
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    How to add a new user?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Go to Users page, click on "Add New User" button, fill in the user details and submit.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    How to generate reports?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Go to Reports page, select the date range, and click "Generate Report". You can export as PDF or Excel.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    How to change system settings?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Go to Settings page, update the required fields, and click "Save Changes".
                </div>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="contact-support">
            <h2>Need immediate help?</h2>
            <p>Our support team is available 24/7 to assist you with any issues.</p>
            <a href="#" class="contact-btn"><i class="fas fa-headset"></i> Contact Support</a>
        </div>
    </div>

    <script>
        // FAQ toggle
        document.querySelectorAll('.faq-question').forEach(item => {
            item.addEventListener('click', function() {
                this.parentElement.classList.toggle('active');
            });
        });
    </script>
</body>
</html>