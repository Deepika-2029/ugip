<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config.php';

// Session start - IMPORTANT
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Debug - show session
echo "<!-- Session data: " . print_r($_SESSION, true) . " -->";

// Check login
if (!isset($_SESSION['user_id'])) {
    // Not logged in - redirect
    header('Location: login.php');
    exit();
}

// Database connection check
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Users Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f0f2f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        h1 {
            color: #333;
            margin: 0;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .logout-btn {
            background: #ff4444;
            color: white;
            padding: 8px 20px;
            text-decoration: none;
            border-radius: 5px;
        }
        .logout-btn:hover {
            background: #cc0000;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #1a1a2e;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .role-badge {
            background: #4CAF50;
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
        }
        .role-badge.admin {
            background: #ff4444;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .stat-card .number {
            font-size: 28px;
            font-weight: bold;
            color: #1a1a2e;
        }
        .success {
            color: #4CAF50;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Users Management</h1>
            <div class="user-info">
                <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></strong></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <?php
        // Get statistics
        $total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
        $admin_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='admin'"))['count'];
        $user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='user'"))['count'];
        ?>

        <div class="stats">
            <div class="stat-card">
                <h3>Total Users</h3>
                <div class="number"><?php echo $total_users; ?></div>
            </div>
            <div class="stat-card">
                <h3>Admins</h3>
                <div class="number"><?php echo $admin_count; ?></div>
            </div>
            <div class="stat-card">
                <h3>Regular Users</h3>
                <div class="number"><?php echo $user_count; ?></div>
            </div>
        </div>

        <?php
        // Get all users
        $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
        
        if ($result && mysqli_num_rows($result) > 0) {
            echo "<table>";
            echo "<tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                  </tr>";
            
            while($row = mysqli_fetch_assoc($result)) {
                $role_class = ($row['role'] == 'admin') ? 'admin' : '';
                echo "<tr>";
                echo "<td>#" . $row['id'] . "</td>";
                echo "<td><strong>" . htmlspecialchars($row['username']) . "</strong></td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td><span class='role-badge $role_class'>" . $row['role'] . "</span></td>";
                echo "<td>" . date('d M Y H:i', strtotime($row['created_at'])) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color:red; text-align:center; padding:50px;'>No users found!</p>";
        }
        ?>
        
        <div style="margin-top: 20px; color: #666; font-size: 12px; text-align: center;">
            <p>Page loaded at: <?php echo date('Y-m-d H:i:s'); ?></p>
            <p>Session ID: <?php echo session_id(); ?></p>
            <p>Logged in as: <?php echo $_SESSION['username']; ?> (ID: <?php echo $_SESSION['user_id']; ?>)</p>
        </div>
    </div>
</body>
</html>