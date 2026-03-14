<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

// Get date range
$from_date = isset($_GET['from']) ? $_GET['from'] : date('Y-m-d', strtotime('-30 days'));
$to_date = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');

// Summary stats
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE DATE(created_at) BETWEEN '$from_date' AND '$to_date'"))['count'];
$resolved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE DATE(created_at) BETWEEN '$from_date' AND '$to_date' AND status='Resolved'"))['count'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE DATE(created_at) BETWEEN '$from_date' AND '$to_date' AND status='Pending'"))['count'];
$progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE DATE(created_at) BETWEEN '$from_date' AND '$to_date' AND status='In Progress'"))['count'];

// Category breakdown
$categories = mysqli_query($conn, "SELECT category, COUNT(*) as count FROM grievances WHERE DATE(created_at) BETWEEN '$from_date' AND '$to_date' GROUP BY category");

// Daily data
$daily = mysqli_query($conn, "SELECT DATE(created_at) as date, COUNT(*) as count FROM grievances WHERE DATE(created_at) BETWEEN '$from_date' AND '$to_date' GROUP BY DATE(created_at) ORDER BY date");

// Priority breakdown
$priority = mysqli_query($conn, "SELECT priority, COUNT(*) as count FROM grievances WHERE DATE(created_at) BETWEEN '$from_date' AND '$to_date' GROUP BY priority");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Grievance System</title>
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
            font-size: 20px;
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
            gap: 8px;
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
            width: 260px;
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
            gap: 12px;
            color: #666;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
        }
        .sidebar-menu li:hover,
        .sidebar-menu li.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar-menu li:hover a,
        .sidebar-menu li.active a {
            color: white;
        }
        .sidebar-menu li i {
            width: 20px;
        }
        /* Main Content */
        .main-content {
            margin-left: 260px;
            margin-top: 70px;
            padding: 30px;
        }
        /* Page Header */
        .page-header {
            margin-bottom: 30px;
        }
        .page-header h1 {
            font-size: 28px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .page-header h1 i {
            color: #667eea;
        }
        /* Filter Card */
        .filter-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .filter-form {
            display: flex;
            gap: 20px;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        .filter-group {
            flex: 1;
            min-width: 200px;
        }
        .filter-group label {
            display: block;
            margin-bottom: 8px;
            color: #666;
            font-size: 13px;
            font-weight: 500;
        }
        .filter-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
        }
        .filter-group input:focus {
            border-color: #667eea;
            outline: none;
        }
        .filter-actions {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5a67d8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card h3 {
            font-size: 14px;
            color: #999;
            font-weight: 400;
            margin-bottom: 10px;
        }
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 12px;
            color: #28a745;
        }
        /* Chart Grid */
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }
        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .chart-card h3 {
            margin-bottom: 20px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
        }
        .chart-container {
            height: 300px;
            position: relative;
        }
        /* Table Card */
        .table-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .table-header h3 {
            font-size: 18px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            color: #666;
            font-weight: 600;
            font-size: 13px;
            border-bottom: 2px solid #e0e0e0;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            color: #666;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .progress-bar {
            width: 100px;
            height: 6px;
            background: #f0f0f0;
            border-radius: 3px;
            overflow: hidden;
            display: inline-block;
            margin-left: 10px;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">
            <i class="fas fa-shield-alt"></i>
            <span>Grievance System - Admin</span>
        </div>
        <div class="user-menu">
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['username']; ?></span>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="grievances.php"><i class="fas fa-list"></i> All Grievances</a></li>
            <li><a href="pending.php"><i class="fas fa-clock"></i> Pending</a></li>
            <li><a href="progress.php"><i class="fas fa-spinner"></i> In Progress</a></li>
            <li><a href="resolved.php"><i class="fas fa-check-circle"></i> Resolved</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
            <li class="active"><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="help.php"><i class="fas fa-question-circle"></i> Help</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-chart-bar"></i>
                Reports & Analytics
            </h1>
        </div>

        <!-- Filter Card -->
        <div class="filter-card">
            <form method="GET" class="filter-form">
                <div class="filter-group">
                    <label>From Date</label>
                    <input type="date" name="from" value="<?php echo $from_date; ?>">
                </div>
                <div class="filter-group">
                    <label>To Date</label>
                    <input type="date" name="to" value="<?php echo $to_date; ?>">
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Apply Filter
                    </button>
                    <a href="export_report.php?from=<?php echo $from_date; ?>&to=<?php echo $to_date; ?>" class="btn btn-success">
                        <i class="fas fa-download"></i> Export
                    </a>
                </div>
            </form>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Grievances</h3>
                <div class="stat-number"><?php echo $total; ?></div>
                <div class="stat-label">In selected period</div>
            </div>
            <div class="stat-card">
                <h3>Resolved</h3>
                <div class="stat-number"><?php echo $resolved; ?></div>
                <div class="stat-label"><?php echo $total > 0 ? round(($resolved/$total)*100) : 0; ?>% resolution rate</div>
            </div>
            <div class="stat-card">
                <h3>Pending</h3>
                <div class="stat-number"><?php echo $pending; ?></div>
                <div class="stat-label">Awaiting action</div>
            </div>
            <div class="stat-card">
                <h3>In Progress</h3>
                <div class="stat-number"><?php echo $progress; ?></div>
                <div class="stat-label">Being processed</div>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="chart-grid">
            <!-- Daily Trend Chart -->
            <div class="chart-card">
                <h3><i class="fas fa-chart-line" style="color: #667eea;"></i> Daily Trend</h3>
                <div class="chart-container">
                    <canvas id="dailyChart"></canvas>
                </div>
            </div>

            <!-- Priority Distribution Chart -->
            <div class="chart-card">
                <h3><i class="fas fa-chart-pie" style="color: #764ba2;"></i> Priority Distribution</h3>
                <div class="chart-container">
                    <canvas id="priorityChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Category Breakdown Table -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fas fa-tags"></i> Category Breakdown</h3>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Count</th>
                            <th>Percentage</th>
                            <th>Distribution</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($categories)): ?>
                        <tr>
                            <td><strong><?php echo $row['category']; ?></strong></td>
                            <td><?php echo $row['count']; ?></td>
                            <td><?php echo $total > 0 ? round(($row['count']/$total)*100, 1) : 0; ?>%</td>
                            <td>
                                <div class="progress-bar" style="width: 200px;">
                                    <div class="progress-fill" style="width: <?php echo $total > 0 ? ($row['count']/$total)*100 : 0; ?>%;"></div>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Daily Chart
        const dailyCtx = document.getElementById('dailyChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: [<?php 
                    $dates = [];
                    $counts = [];
                    while($row = mysqli_fetch_assoc($daily)) {
                        $dates[] = "'" . date('d M', strtotime($row['date'])) . "'";
                        $counts[] = $row['count'];
                    }
                    echo implode(',', $dates);
                ?>],
                datasets: [{
                    label: 'Grievances',
                    data: [<?php echo implode(',', $counts); ?>],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#667eea'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Priority Chart
        const priorityCtx = document.getElementById('priorityChart').getContext('2d');
        new Chart(priorityCtx, {
            type: 'doughnut',
            data: {
                labels: [<?php 
                    $priorities = [];
                    $p_counts = [];
                    while($row = mysqli_fetch_assoc($priority)) {
                        $priorities[] = "'" . $row['priority'] . "'";
                        $p_counts[] = $row['count'];
                    }
                    echo implode(',', $priorities);
                ?>],
                datasets: [{
                    data: [<?php echo implode(',', $p_counts); ?>],
                    backgroundColor: [
                        '#28a745', // Low
                        '#ffc107', // Medium
                        '#fd7e14', // High
                        '#dc3545'  // Urgent
                    ],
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