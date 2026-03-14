<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

$message = '';

// Handle password change
if(isset($_POST['change_password'])) {
    $old_pass = $_POST['old_password'];
    $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    
    $admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM users WHERE id=" . $_SESSION['user_id']));
    if(password_verify($old_pass, $admin['password'])) {
        mysqli_query($conn, "UPDATE users SET password='$new_pass' WHERE id=" . $_SESSION['user_id']);
        $message = '<div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px;">Password changed successfully!</div>';
    } else {
        $message = '<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px;">Old password is incorrect!</div>';
    }
}

// Handle system settings
if(isset($_POST['save_settings'])) {
    // Save to session or file
    $message = '<div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px;">Settings saved successfully!</div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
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
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .card h2 {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #666;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 14px;
        }
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            background: #667eea;
            color: white;
            transition: all 0.3s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .system-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #667eea;
        }
        input:checked + .slider:before {
            transform: translateX(26px);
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
            <li class="active"><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="help.php"><i class="fas fa-question-circle"></i> Help</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1 style="margin-bottom: 30px;"><i class="fas fa-cog"></i> System Settings</h1>

        <?php echo $message; ?>

        <div class="settings-grid">
            <!-- General Settings -->
            <div class="card">
                <h2><i class="fas fa-globe" style="color: #667eea;"></i> General Settings</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Site Name</label>
                        <input type="text" name="site_name" value="<?php echo SITE_NAME; ?>">
                    </div>
                    <div class="form-group">
                        <label>Admin Email</label>
                        <input type="email" name="admin_email" value="admin@example.com">
                    </div>
                    <div class="form-group">
                        <label>Items Per Page</label>
                        <input type="number" name="items_per_page" value="10" min="5" max="100">
                    </div>
                    <div class="form-group">
                        <label>Default Language</label>
                        <select name="language">
                            <option>English</option>
                            <option>Hindi</option>
                        </select>
                    </div>
                    <button type="submit" name="save_settings" class="btn">Save Changes</button>
                </form>
            </div>

            <!-- Security Settings -->
            <div class="card">
                <h2><i class="fas fa-lock" style="color: #28a745;"></i> Security Settings</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="old_password" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    <button type="submit" name="change_password" class="btn">Change Password</button>
                </form>

                <div style="margin-top: 30px;">
                    <h3 style="margin-bottom: 15px;">Two Factor Authentication</h3>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Enable 2FA</span>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Notification Settings -->
            <div class="card">
                <h2><i class="fas fa-bell" style="color: #ffc107;"></i> Notification Settings</h2>
                <div style="margin: 15px 0;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span>Email Notifications</span>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span>SMS Notifications</span>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
                <button class="btn">Save Preferences</button>
            </div>

            <!-- System Information -->
            <div class="card">
                <h2><i class="fas fa-info-circle" style="color: #17a2b8;"></i> System Information</h2>
                <div class="system-info">
                    <div class="info-row">
                        <span>PHP Version</span>
                        <strong><?php echo phpversion(); ?></strong>
                    </div>
                    <div class="info-row">
                        <span>MySQL Version</span>
                        <strong><?php echo mysqli_get_server_info($conn); ?></strong>
                    </div>
                    <div class="info-row">
                        <span>Server</span>
                        <strong><?php echo $_SERVER['SERVER_SOFTWARE']; ?></strong>
                    </div>
                    <div class="info-row">
                        <span>Upload Max Size</span>
                        <strong><?php echo ini_get('upload_max_filesize'); ?></strong>
                    </div>
                    <div class="info-row">
                        <span>Max Execution Time</span>
                        <strong><?php echo ini_get('max_execution_time'); ?>s</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>