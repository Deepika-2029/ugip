<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

// ==================== ALL STATISTICS QUERIES ====================

// Basic Stats
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances"))['count'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE status='Pending'"))['count'];
$progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE status='In Progress'"))['count'];
$resolved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE status='Resolved'"))['count'];
$rejected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE status='Rejected'"))['count'];

// Today's Stats
$today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE DATE(created_at) = CURDATE()"))['count'];
$today_resolved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE DATE(created_at) = CURDATE() AND status='Resolved'"))['count'];

// Priority Stats
$urgent = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE priority='Urgent'"))['count'];
$high = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE priority='High'"))['count'];
$medium = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE priority='Medium'"))['count'];
$low = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE priority='Low'"))['count'];

// Category Stats
$categories = mysqli_query($conn, "SELECT category, COUNT(*) as count FROM grievances GROUP BY category");

// User Stats
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='user'"))['count'];
$active_today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as count FROM grievances WHERE DATE(created_at) = CURDATE()"))['count'];

// Average Response Time (in hours)
$avg_response = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg FROM grievances WHERE status='Resolved'"))['avg'];

// Monthly Stats for Chart
$monthly = mysqli_query($conn, "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count FROM grievances GROUP BY month ORDER BY month DESC LIMIT 6");

$grievances = mysqli_query($conn, "SELECT g.*, u.username, u.email FROM grievances g JOIN users u ON g.user_id = u.id ORDER BY g.created_at DESC LIMIT 10");

// Top Users
$top_users = mysqli_query($conn, "SELECT u.username, u.email, COUNT(g.id) as total, SUM(CASE WHEN g.status='Resolved' THEN 1 ELSE 0 END) as resolved FROM users u LEFT JOIN grievances g ON u.id = g.user_id WHERE u.role='user' GROUP BY u.id ORDER BY total DESC LIMIT 5");

// Pending Grievances by Category
$pending_by_category = mysqli_query($conn, "SELECT category, COUNT(*) as count FROM grievances WHERE status='Pending' GROUP BY category");

// Recent Comments
$recent_comments = mysqli_query($conn, "SELECT c.*, u.username, g.title FROM comments c JOIN users u ON c.user_id = u.id JOIN grievances g ON c.grievance_id = g.id ORDER BY c.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7fc;
        }
        /* Navbar */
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .logo {
            font-size: 22px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 8px;
        }
        .logout-btn {
            background: #ff4757;
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        .logout-btn:hover {
            background: #ff3838;
            transform: translateY(-2px);
        }
        /* Sidebar */
        .sidebar {
            width: 280px;
            background: white;
            height: 100vh;
            position: fixed;
            top: 70px;
            left: 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            padding: 20px 0;
            overflow-y: auto;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0 15px;
        }
        .sidebar-menu li {
            margin: 5px 0;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .sidebar-menu li a {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #666;
            text-decoration: none;
            border-radius: 10px;
        }
        .sidebar-menu li:hover, .sidebar-menu li.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar-menu li:hover a, .sidebar-menu li.active a {
            color: white;
        }
        .sidebar-menu li i {
            width: 20px;
        }
        .badge {
            background: #ff4757;
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 12px;
            margin-left: auto;
        }
        /* Main Content */
        .main-content {
            margin-left: 280px;
            margin-top: 70px;
            padding: 30px;
        }
        /* Welcome Card */
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .welcome-text h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .welcome-text p {
            opacity: 0.9;
        }
        .date-box {
            background: rgba(255,255,255,0.2);
            padding: 15px 25px;
            border-radius: 15px;
            text-align: center;
        }
        .date-box .day {
            font-size: 32px;
            font-weight: bold;
        }
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-info h3 {
            font-size: 14px;
            color: #999;
            font-weight: 400;
            margin-bottom: 5px;
        }
        .stat-info .number {
            font-size: 32px;
            font-weight: bold;
            color: #333;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }
        /* Chart Grid */
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .chart-card h3 {
            margin-bottom: 20px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        canvas {
            max-height: 300px;
        }
        /* Tables */
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .card-header h2 {
            font-size: 18px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .view-all {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            padding: 15px 10px;
            color: #999;
            font-weight: 500;
            font-size: 13px;
            border-bottom: 2px solid #eee;
        }
        td {
            padding: 15px 10px;
            border-bottom: 1px solid #eee;
            color: #666;
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-progress { background: #cce5ff; color: #004085; }
        .status-resolved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        
        .priority-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .priority-low { background: #d4edda; color: #155724; }
        .priority-medium { background: #fff3cd; color: #856404; }
        .priority-high { background: #f8d7da; color: #721c24; }
        .priority-urgent { background: #dc3545; color: white; }
        
        .action-btn {
            padding: 6px 12px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            transition: all 0.3s;
        }
        .action-btn:hover {
            background: #5a67d8;
        }
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #f0f0f0;
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 4px;
        }
        .mini-table {
            font-size: 14px;
        }
        .mini-table td {
            padding: 10px 5px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-shield-alt"></i>
            <span><?php echo SITE_NAME; ?> - Admin</span>
        </div>
        <div class="user-menu">
            <div class="user-info">
                <i class="fas fa-user-circle fa-lg"></i>
                <span><?php echo $_SESSION['username']; ?></span>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
        <ul class="sidebar-menu">
            <li class="active">
                <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            </li>
            <li>
                <a href="grievances.php"><i class="fas fa-list"></i> All Grievances <span class="badge"><?php echo $total; ?></span></a>
            </li>
            <li>
                <a href="pending.php"><i class="fas fa-clock"></i> Pending <span class="badge"><?php echo $pending; ?></span></a>
            </li>
            <li>
                <a href="progress.php"><i class="fas fa-spinner"></i> In Progress <span class="badge"><?php echo $progress; ?></span></a>
            </li>
            <li>
                <a href="resolved.php"><i class="fas fa-check-circle"></i> Resolved <span class="badge"><?php echo $resolved; ?></span></a>
            </li>
            <li>
                <a href="users.php"><i class="fas fa-users"></i> Users <span class="badge"><?php echo $total_users; ?></span></a>
            </li>
            <li>
                <a href="categories.php"><i class="fas fa-tags"></i> Categories</a>
            </li>
            <li>
                <a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
            </li>
            <li>
                <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
            </li>
            <li>
                <a href="help.php"><i class="fas fa-question-circle"></i> Help</a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <div class="welcome-text">
                <h1>Welcome back, <?php echo $_SESSION['username']; ?>! 👋</h1>
                <p>Here's what's happening with your grievance system today.</p>
            </div>
            <div class="date-box">
                <div class="day"><?php echo date('d'); ?></div>
                <div><?php echo date('M Y, l'); ?></div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Grievances</h3>
                    <div class="number"><?php echo $total; ?></div>
                    <small>+<?php echo $today; ?> today</small>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                    <i class="fas fa-ticket-alt"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Pending</h3>
                    <div class="number"><?php echo $pending; ?></div>
                    <small><?php echo $total > 0 ? round(($pending/$total)*100) : 0; ?>% of total</small>
                </div>
                <div class="stat-icon" style="background: #ffc107;">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>In Progress</h3>
                    <div class="number"><?php echo $progress; ?></div>
                    <small><?php echo $total > 0 ? round(($progress/$total)*100) : 0; ?>% of total</small>
                </div>
                <div class="stat-icon" style="background: #17a2b8;">
                    <i class="fas fa-spinner"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Resolved</h3>
                    <div class="number"><?php echo $resolved; ?></div>
                    <small><?php echo $today_resolved; ?> resolved today</small>
                </div>
                <div class="stat-icon" style="background: #28a745;">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>

        <!-- Second Row Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Urgent Priority</h3>
                    <div class="number" style="color: #dc3545;"><?php echo $urgent; ?></div>
                </div>
                <div class="stat-icon" style="background: #dc3545;">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>High Priority</h3>
                    <div class="number" style="color: #fd7e14;"><?php echo $high; ?></div>
                </div>
                <div class="stat-icon" style="background: #fd7e14;">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Users</h3>
                    <div class="number"><?php echo $total_users; ?></div>
                    <small><?php echo $active_today; ?> active today</small>
                </div>
                <div class="stat-icon" style="background: #20c997;">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Avg Response</h3>
                    <div class="number"><?php echo round($avg_response) ?: 0; ?>h</div>
                    <small>Average time</small>
                </div>
                <div class="stat-icon" style="background: #6f42c1;">
                    <i class="fas fa-hourglass-half"></i>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="chart-grid">
            <!-- Monthly Trend Chart -->
            <div class="chart-card">
                <h3><i class="fas fa-chart-line" style="color: #667eea;"></i> Monthly Trend</h3>
                <canvas id="monthlyChart"></canvas>
            </div>
            
            <!-- Priority Distribution Chart -->
            <div class="chart-card">
                <h3><i class="fas fa-chart-pie" style="color: #764ba2;"></i> Priority Distribution</h3>
                <canvas id="priorityChart"></canvas>
            </div>
        </div>

        <!-- Recent Grievances Table -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-list" style="color: #667eea;"></i> Recent Grievances</h2>
                <a href="grievances.php" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($grievances)): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo substr($row['title'], 0, 30); ?>...</td>
                            <td><?php echo $row['category']; ?></td>
                            <td>
                                <span class="priority-badge priority-<?php echo strtolower($row['priority']); ?>">
                                    <?php echo $row['priority']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo str_replace(' ', '', strtolower($row['status'])); ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <a href="view_grievance.php?id=<?php echo $row['id']; ?>" class="action-btn">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <!-- Top Users -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-trophy" style="color: #ffc107;"></i> Top Users</h2>
                </div>
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Total</th>
                            <th>Resolved</th>
                            <th>Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($top_users)): ?>
                        <tr>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo $row['total']; ?></td>
                            <td><?php echo $row['resolved']; ?></td>
                            <td>
                                <?php $rate = $row['total'] > 0 ? round(($row['resolved']/$row['total'])*100) : 0; ?>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $rate; ?>%;"></div>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Recent Comments -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-comments" style="color: #20c997;"></i> Recent Comments</h2>
                </div>
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Comment</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($recent_comments)): ?>
                        <tr>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo substr($row['comment'], 0, 30); ?>...</td>
                            <td><?php echo date('H:i', strtotime($row['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Category Distribution -->
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-chart-bar" style="color: #6610f2;"></i> Grievances by Category</h2>
            </div>
            <table style="width: 100%;">
                <?php while($row = mysqli_fetch_assoc($categories)): ?>
                <tr>
                    <td style="width: 200px;"><?php echo $row['category']; ?></td>
                    <td>
                        <div class="progress-bar">
                            <?php $percentage = $total > 0 ? round(($row['count']/$total)*100) : 0; ?>
                            <div class="progress-fill" style="width: <?php echo $percentage; ?>%;"></div>
                        </div>
                    </td>
                    <td style="width: 50px;"><?php echo $row['count']; ?></td>
                    <td style="width: 50px;"><?php echo $percentage; ?>%</td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <!-- Chart Scripts -->
    <script>
    // Monthly Chart
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: [<?php 
                $months = [];
                $counts = [];
                while($row = mysqli_fetch_assoc($monthly)) {
                    $months[] = "'" . date('M Y', strtotime($row['month'] . '-01')) . "'";
                    $counts[] = $row['count'];
                }
                echo implode(',', array_reverse($months));
            ?>],
            datasets: [{
                label: 'Grievances',
                data: [<?php echo implode(',', array_reverse($counts)); ?>],
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Priority Chart
    const priorityCtx = document.getElementById('priorityChart').getContext('2d');
    new Chart(priorityCtx, {
        type: 'doughnut',
        data: {
            labels: ['Urgent', 'High', 'Medium', 'Low'],
            datasets: [{
                data: [<?php echo $urgent; ?>, <?php echo $high; ?>, <?php echo $medium; ?>, <?php echo $low; ?>],
                backgroundColor: ['#dc3545', '#fd7e14', '#ffc107', '#28a745'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    </script>
</body>
</html>