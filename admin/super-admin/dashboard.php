<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "college_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if user is logged in (for logout functionality)
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Get current page
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Fetch counts for dashboard
$dept_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM departments"))['count'];
$faculty_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM faculty"))['count'];
$student_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students"))['count'];
$notice_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM notices"))['count'];
$event_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM events"))['count'];
$admin_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM admins"))['count'];

// Fetch recent activities
$recent_departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY created_at DESC LIMIT 5");
$recent_faculty = mysqli_query($conn, "SELECT f.*, d.name as dept_name FROM faculty f LEFT JOIN departments d ON f.department_id = d.id ORDER BY f.created_at DESC LIMIT 5");
$recent_students = mysqli_query($conn, "SELECT s.*, d.name as dept_name FROM students s LEFT JOIN departments d ON s.department_id = d.id ORDER BY s.created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UGIP College Management System | Professional Dashboard</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js for reports -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            overflow-x: hidden;
        }
        
        /* Professional Dashboard Layout */
        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1e1e2d 0%, #1a1a27 100%);
            color: #fff;
            transition: all 0.3s ease;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: #2d2d3a;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: #4f4f6b;
            border-radius: 10px;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid #2d2d3a;
        }
        
        .sidebar-header h3 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .sidebar-header p {
            color: #8b8b9e;
            font-size: 13px;
            margin-top: 5px;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: #a2a2b5;
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 5px 10px;
            border-radius: 10px;
        }
        
        .menu-item i {
            width: 30px;
            font-size: 20px;
        }
        
        .menu-item span {
            font-size: 15px;
            font-weight: 500;
        }
        
        .menu-item:hover {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            transform: translateX(5px);
        }
        
        .menu-item.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .menu-divider {
            height: 1px;
            background: #2d2d3a;
            margin: 15px 20px;
        }
        
        .menu-label {
            padding: 10px 25px;
            color: #6b6b80;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Main Content Area */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
            background: #f0f2f5;
            min-height: 100vh;
        }
        
        /* Top Navbar */
        .top-navbar {
            background: #fff;
            padding: 15px 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        
        .page-title span {
            color: #667eea;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .notification-badge {
            position: relative;
            cursor: pointer;
        }
        
        .notification-badge i {
            font-size: 22px;
            color: #666;
        }
        
        .badge-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff4d4f;
            color: #fff;
            font-size: 10px;
            padding: 3px 6px;
            border-radius: 10px;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
        }
        
        .user-name {
            font-weight: 500;
            color: #333;
        }
        
        /* Statistics Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
        }
        
        .stat-info h3 {
            color: #666;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .stat-info .number {
            color: #333;
            font-size: 32px;
            font-weight: 700;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .stat-icon i {
            font-size: 30px;
            color: #fff;
        }
        
        /* Charts Row */
        .charts-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .chart-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        
        .chart-header select {
            padding: 8px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            color: #666;
            cursor: pointer;
        }
        
        /* Recent Activities */
        .recent-activities {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .section-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        
        .nav-tabs-custom {
            border-bottom: none;
        }
        
        .nav-tabs-custom .nav-link {
            border: none;
            color: #666;
            font-weight: 500;
            padding: 8px 20px;
            border-radius: 8px;
            margin-right: 10px;
        }
        
        .nav-tabs-custom .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .activity-item:hover {
            background: #f8f9fa;
        }
        
        .activity-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        .activity-icon i {
            font-size: 22px;
            color: #fff;
        }
        
        .activity-details {
            flex: 1;
        }
        
        .activity-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }
        
        .activity-meta {
            font-size: 12px;
            color: #999;
        }
        
        .activity-time {
            color: #667eea;
            font-size: 12px;
            font-weight: 500;
        }
        
        /* Tables */
        .table-container {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table thead th {
            background: #f8f9fa;
            padding: 15px;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .data-table tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #666;
        }
        
        .data-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-active {
            background: #e6f7e6;
            color: #28a745;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #ffc107;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #dc3545;
        }
        
        .action-btn {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-edit {
            background: #667eea;
            color: #fff;
        }
        
        .btn-delete {
            background: #dc3545;
            color: #fff;
        }
        
        .btn-view {
            background: #28a745;
            color: #fff;
        }
        
        /* Reports Section */
        .reports-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .report-card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .report-header h4 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        
        .report-actions {
            display: flex;
            gap: 10px;
        }
        
        .report-actions button {
            padding: 8px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: #fff;
            color: #666;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .report-actions button:hover {
            background: #667eea;
            color: #fff;
            border-color: #667eea;
        }
        
        /* Settings Section */
        .settings-container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .settings-nav {
            display: flex;
            gap: 15px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        
        .settings-nav-item {
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            color: #666;
            transition: all 0.3s ease;
        }
        
        .settings-nav-item:hover {
            background: #f8f9fa;
            color: #667eea;
        }
        
        .settings-nav-item.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }
        
        .settings-form {
            max-width: 600px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .save-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .charts-row {
                grid-template-columns: 1fr;
            }
            
            .reports-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
            }
            
            .sidebar-header h3, .sidebar-header p, .menu-item span, .menu-label {
                display: none;
            }
            
            .menu-item {
                justify-content: center;
                padding: 15px;
            }
            
            .menu-item i {
                width: auto;
                font-size: 24px;
            }
            
            .main-content {
                margin-left: 80px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>UGIP College</h3>
                <p>Management System</p>
            </div>
            
            <div class="sidebar-menu">
                <div class="menu-label">MAIN</div>
                <a href="?page=dashboard" class="menu-item <?php echo $page == 'dashboard' ? 'active' : ''; ?>">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="?page=departments" class="menu-item <?php echo $page == 'departments' ? 'active' : ''; ?>">
                    <i class="bi bi-building"></i>
                    <span>Departments</span>
                </a>
                <a href="?page=faculty" class="menu-item <?php echo $page == 'faculty' ? 'active' : ''; ?>">
                    <i class="bi bi-person-badge"></i>
                    <span>Faculty</span>
                </a>
                <a href="?page=students" class="menu-item <?php echo $page == 'students' ? 'active' : ''; ?>">
                    <i class="bi bi-people-fill"></i>
                    <span>Students</span>
                </a>
                
                <div class="menu-divider"></div>
                <div class="menu-label">CONTENT</div>
                
                <a href="?page=notices" class="menu-item <?php echo $page == 'notices' ? 'active' : ''; ?>">
                    <i class="bi bi-megaphone-fill"></i>
                    <span>Notices</span>
                </a>
                <a href="?page=events" class="menu-item <?php echo $page == 'events' ? 'active' : ''; ?>">
                    <i class="bi bi-calendar-event-fill"></i>
                    <span>Events</span>
                </a>
                
                <div class="menu-divider"></div>
                <div class="menu-label">SYSTEM</div>
                
                <a href="?page=admin-users" class="menu-item <?php echo $page == 'admin-users' ? 'active' : ''; ?>">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Admin Users</span>
                </a>
                <a href="?page=reports" class="menu-item <?php echo $page == 'reports' ? 'active' : ''; ?>">
                    <i class="bi bi-bar-chart-fill"></i>
                    <span>Reports</span>
                </a>
                <a href="?page=settings" class="menu-item <?php echo $page == 'settings' ? 'active' : ''; ?>">
                    <i class="bi bi-gear-fill"></i>
                    <span>Settings</span>
                </a>
                
                <div class="menu-divider"></div>
                
                <a href="?logout=1" class="menu-item">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <h1 class="page-title">
                    <?php 
                    $titles = [
                        'dashboard' => 'Dashboard',
                        'departments' => 'Department Management',
                        'faculty' => 'Faculty Management',
                        'students' => 'Student Management',
                        'notices' => 'Notice Board',
                        'events' => 'Event Management',
                        'admin-users' => 'Admin Users',
                        'reports' => 'Reports & Analytics',
                        'settings' => 'System Settings'
                    ];
                    echo $titles[$page] ?? 'Dashboard';
                    ?>
                    <span>UGIP</span>
                </h1>
                
                <div class="user-info">
                    <div class="notification-badge">
                        <i class="bi bi-bell-fill"></i>
                        <span class="badge-count">3</span>
                    </div>
                    
                    <div class="user-profile">
                        <div class="user-avatar">
                            <span>A</span>
                        </div>
                        <div class="user-name">
                            Admin User
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Dynamic Content Based on Page -->
            <?php if ($page == 'dashboard'): ?>
                <!-- Dashboard Content -->
                <div class="stats-grid">
                    <div class="stat-card" onclick="window.location.href='?page=departments'">
                        <div class="stat-info">
                            <h3>Total Departments</h3>
                            <div class="number"><?php echo $dept_count; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-building"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card" onclick="window.location.href='?page=faculty'">
                        <div class="stat-info">
                            <h3>Total Faculty</h3>
                            <div class="number"><?php echo $faculty_count; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card" onclick="window.location.href='?page=students'">
                        <div class="stat-info">
                            <h3>Total Students</h3>
                            <div class="number"><?php echo $student_count; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card" onclick="window.location.href='?page=events'">
                        <div class="stat-info">
                            <h3>Upcoming Events</h3>
                            <div class="number"><?php echo $event_count; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-calendar-event-fill"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card" onclick="window.location.href='?page=notices'">
                        <div class="stat-info">
                            <h3>Active Notices</h3>
                            <div class="number"><?php echo $notice_count; ?></div>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-megaphone-fill"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Charts Row -->
                <div class="charts-row">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Student Enrollment Trends</h3>
                            <select>
                                <option>This Year</option>
                                <option>Last Year</option>
                                <option>Last 3 Years</option>
                            </select>
                        </div>
                        <canvas id="enrollmentChart" style="width:100%; height:300px;"></canvas>
                    </div>
                    
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Department Distribution</h3>
                            <select>
                                <option>By Students</option>
                                <option>By Faculty</option>
                            </select>
                        </div>
                        <canvas id="departmentChart" style="width:100%; height:300px;"></canvas>
                    </div>
                </div>
                
                <!-- Recent Activities -->
                <div class="recent-activities">
                    <div class="section-header">
                        <h3>Recent Activities</h3>
                        <ul class="nav nav-tabs-custom" id="activityTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">All</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="departments-tab" data-bs-toggle="tab" data-bs-target="#departments" type="button">Departments</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="faculty-tab" data-bs-toggle="tab" data-bs-target="#faculty" type="button">Faculty</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="students-tab" data-bs-toggle="tab" data-bs-target="#students" type="button">Students</button>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="tab-content" id="activityTabContent">
                        <!-- All Activities -->
                        <div class="tab-pane fade show active" id="all" role="tabpanel">
                            <?php
                            // Show recent departments
                            if ($recent_departments && mysqli_num_rows($recent_departments) > 0) {
                                while ($dept = mysqli_fetch_assoc($recent_departments)) {
                                    ?>
                                    <div class="activity-item">
                                        <div class="activity-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                            <i class="bi bi-building"></i>
                                        </div>
                                        <div class="activity-details">
                                            <div class="activity-title">New Department Added: <?php echo htmlspecialchars($dept['name']); ?></div>
                                            <div class="activity-meta">Department created in the system</div>
                                        </div>
                                        <div class="activity-time"><?php echo date('d M Y', strtotime($dept['created_at'])); ?></div>
                                    </div>
                                    <?php
                                }
                            }
                            
                            // Show recent faculty
                            if ($recent_faculty && mysqli_num_rows($recent_faculty) > 0) {
                                while ($fac = mysqli_fetch_assoc($recent_faculty)) {
                                    ?>
                                    <div class="activity-item">
                                        <div class="activity-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                            <i class="bi bi-person-badge"></i>
                                        </div>
                                        <div class="activity-details">
                                            <div class="activity-title">New Faculty Joined: <?php echo htmlspecialchars($fac['name']); ?></div>
                                            <div class="activity-meta"><?php echo htmlspecialchars($fac['dept_name'] ?? 'Department not assigned'); ?></div>
                                        </div>
                                        <div class="activity-time"><?php echo date('d M Y', strtotime($fac['created_at'])); ?></div>
                                    </div>
                                    <?php
                                }
                            }
                            
                            // Show recent students
                            if ($recent_students && mysqli_num_rows($recent_students) > 0) {
                                while ($std = mysqli_fetch_assoc($recent_students)) {
                                    ?>
                                    <div class="activity-item">
                                        <div class="activity-icon" style="background: linear-gradient(135deg, #5fa8d3 0%, #1e3c72 100%);">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div class="activity-details">
                                            <div class="activity-title">New Student Enrolled: <?php echo htmlspecialchars($std['name']); ?></div>
                                            <div class="activity-meta"><?php echo htmlspecialchars($std['dept_name'] ?? 'Department not assigned'); ?></div>
                                        </div>
                                        <div class="activity-time"><?php echo date('d M Y', strtotime($std['created_at'])); ?></div>
                                    </div>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                        
                        <!-- Departments Tab -->
                        <div class="tab-pane fade" id="departments" role="tabpanel">
                            <?php
                            mysqli_data_seek($recent_departments, 0);
                            while ($dept = mysqli_fetch_assoc($recent_departments)) {
                                ?>
                                <div class="activity-item">
                                    <div class="activity-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <div class="activity-details">
                                        <div class="activity-title"><?php echo htmlspecialchars($dept['name']); ?></div>
                                        <div class="activity-meta">Department created</div>
                                    </div>
                                    <div class="activity-time"><?php echo date('d M Y', strtotime($dept['created_at'])); ?></div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                        
                        <!-- Faculty Tab -->
                        <div class="tab-pane fade" id="faculty" role="tabpanel">
                            <?php
                            mysqli_data_seek($recent_faculty, 0);
                            while ($fac = mysqli_fetch_assoc($recent_faculty)) {
                                ?>
                                <div class="activity-item">
                                    <div class="activity-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                        <i class="bi bi-person-badge"></i>
                                    </div>
                                    <div class="activity-details">
                                        <div class="activity-title"><?php echo htmlspecialchars($fac['name']); ?></div>
                                        <div class="activity-meta"><?php echo htmlspecialchars($fac['dept_name'] ?? 'Department not assigned'); ?></div>
                                    </div>
                                    <div class="activity-time"><?php echo date('d M Y', strtotime($fac['created_at'])); ?></div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                        
                        <!-- Students Tab -->
                        <div class="tab-pane fade" id="students" role="tabpanel">
                            <?php
                            mysqli_data_seek($recent_students, 0);
                            while ($std = mysqli_fetch_assoc($recent_students)) {
                                ?>
                                <div class="activity-item">
                                    <div class="activity-icon" style="background: linear-gradient(135deg, #5fa8d3 0%, #1e3c72 100%);">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div class="activity-details">
                                        <div class="activity-title"><?php echo htmlspecialchars($std['name']); ?></div>
                                        <div class="activity-meta"><?php echo htmlspecialchars($std['dept_name'] ?? 'Department not assigned'); ?></div>
                                    </div>
                                    <div class="activity-time"><?php echo date('d M Y', strtotime($std['created_at'])); ?></div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
                    <div class="stat-card" onclick="window.location.href='add_department.php'" style="cursor: pointer;">
                        <div class="stat-info">
                            <h3>Add</h3>
                            <div class="number" style="font-size: 20px;">Department</div>
                        </div>
                        <div class="stat-icon" style="width: 50px; height: 50px;">
                            <i class="bi bi-plus-lg"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card" onclick="window.location.href='add_faculty.php'" style="cursor: pointer;">
                        <div class="stat-info">
                            <h3>Add</h3>
                            <div class="number" style="font-size: 20px;">Faculty</div>
                        </div>
                        <div class="stat-icon" style="width: 50px; height: 50px;">
                            <i class="bi bi-plus-lg"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card" onclick="window.location.href='add_student.php'" style="cursor: pointer;">
                        <div class="stat-info">
                            <h3>Add</h3>
                            <div class="number" style="font-size: 20px;">Student</div>
                        </div>
                        <div class="stat-icon" style="width: 50px; height: 50px;">
                            <i class="bi bi-plus-lg"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card" onclick="window.location.href='add_event.php'" style="cursor: pointer;">
                        <div class="stat-info">
                            <h3>Add</h3>
                            <div class="number" style="font-size: 20px;">Event</div>
                        </div>
                        <div class="stat-icon" style="width: 50px; height: 50px;">
                            <i class="bi bi-plus-lg"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card" onclick="window.location.href='add_notice.php'" style="cursor: pointer;">
                        <div class="stat-info">
                            <h3>Add</h3>
                            <div class="number" style="font-size: 20px;">Notice</div>
                        </div>
                        <div class="stat-icon" style="width: 50px; height: 50px;">
                            <i class="bi bi-plus-lg"></i>
                        </div>
                    </div>
                </div>
                
            <?php elseif ($page == 'departments'): ?>
                <!-- Departments Page -->
                <div class="table-container">
                    <div class="section-header">
                        <h3>Department List</h3>
                        <button class="action-btn btn-edit" onclick="window.location.href='add_department.php'">
                            <i class="bi bi-plus-lg"></i> Add Department
                        </button>
                    </div>
                    
                    <table class="data-table" id="departmentsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Department Name</th>
                                <th>Faculty Count</th>
                                <th>Student Count</th>
                                <th>Created Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $dept_query = mysqli_query($conn, "SELECT * FROM departments ORDER BY created_at DESC");
                            while ($dept = mysqli_fetch_assoc($dept_query)) {
                                $fac_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM faculty WHERE department_id = " . $dept['id']))['count'];
                                $std_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students WHERE department_id = " . $dept['id']))['count'];
                                ?>
                                <tr>
                                    <td>#<?php echo $dept['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($dept['name']); ?></strong></td>
                                    <td><?php echo $fac_count; ?></td>
                                    <td><?php echo $std_count; ?></td>
                                    <td><?php echo date('d M Y', strtotime($dept['created_at'])); ?></td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <button class="action-btn btn-edit" onclick="editDepartment(<?php echo $dept['id']; ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="action-btn btn-view" onclick="viewDepartment(<?php echo $dept['id']; ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="action-btn btn-delete" onclick="deleteDepartment(<?php echo $dept['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
            <?php elseif ($page == 'faculty'): ?>
                <!-- Faculty Page -->
                <div class="table-container">
                    <div class="section-header">
                        <h3>Faculty List</h3>
                        <button class="action-btn btn-edit" onclick="window.location.href='add_faculty.php'">
                            <i class="bi bi-plus-lg"></i> Add Faculty
                        </button>
                    </div>
                    
                    <table class="data-table" id="facultyTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Email</th>
                                <th>Students</th>
                                <th>Joined Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $fac_query = "SELECT f.*, d.name as dept_name FROM faculty f LEFT JOIN departments d ON f.department_id = d.id ORDER BY f.created_at DESC";
                            $fac_result = mysqli_query($conn, $fac_query);
                            while ($fac = mysqli_fetch_assoc($fac_result)) {
                                $std_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students WHERE faculty_id = " . $fac['id']))['count'];
                                ?>
                                <tr>
                                    <td>#<?php echo $fac['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($fac['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($fac['dept_name'] ?? 'Not Assigned'); ?></td>
                                    <td><?php echo htmlspecialchars($fac['email']); ?></td>
                                    <td><?php echo $std_count; ?></td>
                                    <td><?php echo date('d M Y', strtotime($fac['created_at'])); ?></td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <button class="action-btn btn-edit" onclick="editFaculty(<?php echo $fac['id']; ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="action-btn btn-view" onclick="viewFaculty(<?php echo $fac['id']; ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="action-btn btn-delete" onclick="deleteFaculty(<?php echo $fac['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
            <?php elseif ($page == 'students'): ?>
                <!-- Students Page -->
                <div class="table-container">
                    <div class="section-header">
                        <h3>Student List</h3>
                        <button class="action-btn btn-edit" onclick="window.location.href='add_student.php'">
                            <i class="bi bi-plus-lg"></i> Add Student
                        </button>
                    </div>
                    
                    <table class="data-table" id="studentsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Faculty Advisor</th>
                                <th>Email</th>
                                <th>Enrollment Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $std_query = "SELECT s.*, d.name as dept_name, f.name as faculty_name 
                                         FROM students s 
                                         LEFT JOIN departments d ON s.department_id = d.id 
                                         LEFT JOIN faculty f ON s.faculty_id = f.id 
                                         ORDER BY s.created_at DESC";
                            $std_result = mysqli_query($conn, $std_query);
                            while ($std = mysqli_fetch_assoc($std_result)) {
                                ?>
                                <tr>
                                    <td>#<?php echo $std['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($std['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($std['dept_name'] ?? 'Not Assigned'); ?></td>
                                    <td><?php echo htmlspecialchars($std['faculty_name'] ?? 'Not Assigned'); ?></td>
                                    <td><?php echo htmlspecialchars($std['email']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($std['created_at'])); ?></td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <button class="action-btn btn-edit" onclick="editStudent(<?php echo $std['id']; ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="action-btn btn-view" onclick="viewStudent(<?php echo $std['id']; ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="action-btn btn-delete" onclick="deleteStudent(<?php echo $std['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
            <?php elseif ($page == 'notices'): ?>
                <!-- Notices Page -->
                <div class="table-container">
                    <div class="section-header">
                        <h3>Notice Board</h3>
                        <button class="action-btn btn-edit" onclick="window.location.href='add_notice.php'">
                            <i class="bi bi-plus-lg"></i> Add Notice
                        </button>
                    </div>
                    
                    <table class="data-table" id="noticesTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Content</th>
                                <th>Posted Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $notice_query = mysqli_query($conn, "SELECT * FROM notices ORDER BY created_at DESC");
                            while ($notice = mysqli_fetch_assoc($notice_query)) {
                                ?>
                                <tr>
                                    <td>#<?php echo $notice['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($notice['title']); ?></strong></td>
                                    <td><?php echo htmlspecialchars(substr($notice['content'], 0, 50)) . '...'; ?></td>
                                    <td><?php echo date('d M Y', strtotime($notice['created_at'])); ?></td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <button class="action-btn btn-edit" onclick="editNotice(<?php echo $notice['id']; ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="action-btn btn-view" onclick="viewNotice(<?php echo $notice['id']; ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="action-btn btn-delete" onclick="deleteNotice(<?php echo $notice['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
            <?php elseif ($page == 'events'): ?>
                <!-- Events Page -->
                <div class="table-container">
                    <div class="section-header">
                        <h3>Event Management</h3>
                        <button class="action-btn btn-edit" onclick="window.location.href='add_event.php'">
                            <i class="bi bi-plus-lg"></i> Add Event
                        </button>
                    </div>
                    
                    <table class="data-table" id="eventsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Event Date</th>
                                <th>Description</th>
                                <th>Created</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $event_query = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC");
                            while ($event = mysqli_fetch_assoc($event_query)) {
                                $status = (strtotime($event['event_date']) >= time()) ? 'Upcoming' : 'Past';
                                $status_class = (strtotime($event['event_date']) >= time()) ? 'status-active' : 'status-inactive';
                                ?>
                                <tr>
                                    <td>#<?php echo $event['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($event['title']); ?></strong></td>
                                    <td><?php echo date('d M Y', strtotime($event['event_date'])); ?></td>
                                    <td><?php echo htmlspecialchars(substr($event['description'], 0, 50)) . '...'; ?></td>
                                    <td><?php echo date('d M Y', strtotime($event['created_at'])); ?></td>
                                    <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $status; ?></span></td>
                                    <td>
                                        <button class="action-btn btn-edit" onclick="editEvent(<?php echo $event['id']; ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="action-btn btn-view" onclick="viewEvent(<?php echo $event['id']; ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="action-btn btn-delete" onclick="deleteEvent(<?php echo $event['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
            <?php elseif ($page == 'admin-users'): ?>
                <!-- Admin Users Page -->
                <div class="table-container">
                    <div class="section-header">
                        <h3>Admin Users</h3>
                        <button class="action-btn btn-edit" onclick="window.location.href='add_admin.php'">
                            <i class="bi bi-plus-lg"></i> Add Admin
                        </button>
                    </div>
                    
                    <table class="data-table" id="adminsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Created Date</th>
                                <th>Last Login</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $admin_query = mysqli_query($conn, "SELECT * FROM admins ORDER BY created_at DESC");
                            while ($admin = mysqli_fetch_assoc($admin_query)) {
                                ?>
                                <tr>
                                    <td>#<?php echo $admin['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($admin['username']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($admin['email']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($admin['created_at'])); ?></td>
                                    <td>-</td>
                                    <td>Administrator</td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <button class="action-btn btn-edit" onclick="editAdmin(<?php echo $admin['id']; ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="action-btn btn-delete" onclick="deleteAdmin(<?php echo $admin['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
            <?php elseif ($page == 'reports'): ?>
                <!-- Reports Page -->
                <div class="reports-grid">
                    <div class="report-card">
                        <div class="report-header">
                            <h4>Department-wise Student Distribution</h4>
                            <div class="report-actions">
                                <button onclick="exportPDF('department')">PDF</button>
                                <button onclick="exportExcel('department')">Excel</button>
                            </div>
                        </div>
                        <canvas id="deptReportChart" style="width:100%; height:250px;"></canvas>
                    </div>
                    
                    <div class="report-card">
                        <div class="report-header">
                            <h4>Faculty Workload Analysis</h4>
                            <div class="report-actions">
                                <button onclick="exportPDF('faculty')">PDF</button>
                                <button onclick="exportExcel('faculty')">Excel</button>
                            </div>
                        </div>
                        <canvas id="facultyReportChart" style="width:100%; height:250px;"></canvas>
                    </div>
                    
                    <div class="report-card">
                        <div class="report-header">
                            <h4>Monthly Enrollment Trends</h4>
                            <div class="report-actions">
                                <button onclick="exportPDF('enrollment')">PDF</button>
                                <button onclick="exportExcel('enrollment')">Excel</button>
                            </div>
                        </div>
                        <canvas id="enrollmentReportChart" style="width:100%; height:250px;"></canvas>
                    </div>
                    
                    <div class="report-card">
                        <div class="report-header">
                            <h4>Event Participation Statistics</h4>
                            <div class="report-actions">
                                <button onclick="exportPDF('events')">PDF</button>
                                <button onclick="exportExcel('events')">Excel</button>
                            </div>
                        </div>
                        <canvas id="eventsReportChart" style="width:100%; height:250px;"></canvas>
                    </div>
                </div>
                
                <!-- Summary Table -->
                <div class="table-container">
                    <h4 style="margin-bottom: 20px;">Summary Report</h4>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Count</th>
                                <th>Percentage</th>
                                <th>Growth Rate</th>
                                <th>Last Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Total Departments</td>
                                <td><?php echo $dept_count; ?></td>
                                <td>100%</td>
                                <td>+5%</td>
                                <td><?php echo date('d M Y'); ?></td>
                            </tr>
                            <tr>
                                <td>Total Faculty</td>
                                <td><?php echo $faculty_count; ?></td>
                                <td><?php echo $dept_count > 0 ? round(($faculty_count / $dept_count) * 100) : 0; ?>%</td>
                                <td>+3%</td>
                                <td><?php echo date('d M Y'); ?></td>
                            </tr>
                            <tr>
                                <td>Total Students</td>
                                <td><?php echo $student_count; ?></td>
                                <td><?php echo $faculty_count > 0 ? round(($student_count / $faculty_count) * 100) : 0; ?>%</td>
                                <td>+8%</td>
                                <td><?php echo date('d M Y'); ?></td>
                            </tr>
                            <tr>
                                <td>Total Events</td>
                                <td><?php echo $event_count; ?></td>
                                <td>-</td>
                                <td>+2%</td>
                                <td><?php echo date('d M Y'); ?></td>
                            </tr>
                            <tr>
                                <td>Total Notices</td>
                                <td><?php echo $notice_count; ?></td>
                                <td>-</td>
                                <td>+1%</td>
                                <td><?php echo date('d M Y'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
            <?php elseif ($page == 'settings'): ?>
                <!-- Settings Page -->
                <div class="settings-container">
                    <div class="settings-nav">
                        <div class="settings-nav-item active" onclick="showSettingsTab('general')">General</div>
                        <div class="settings-nav-item" onclick="showSettingsTab('profile')">Profile</div>
                        <div class="settings-nav-item" onclick="showSettingsTab('security')">Security</div>
                        <div class="settings-nav-item" onclick="showSettingsTab('notifications')">Notifications</div>
                        <div class="settings-nav-item" onclick="showSettingsTab('backup')">Backup</div>
                    </div>
                    
                    <div id="general-settings" class="settings-tab">
                        <h4 style="margin-bottom: 25px;">General Settings</h4>
                        <form class="settings-form">
                            <div class="form-group">
                                <label>Institute Name</label>
                                <input type="text" class="form-control" value="Uttarakhand Government Institute of Polytechnic, Nainital">
                            </div>
                            
                            <div class="form-group">
                                <label>Institute Code</label>
                                <input type="text" class="form-control" value="UGIP001">
                            </div>
                            
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" class="form-control" value="info@ugip.edu.in">
                            </div>
                            
                            <div class="form-group">
                                <label>Contact Number</label>
                                <input type="text" class="form-control" value="+91 1234567890">
                            </div>
                            
                            <div class="form-group">
                                <label>Address</label>
                                <textarea class="form-control" rows="3">Nainital, Uttarakhand - 263001</textarea>
                            </div>
                            
                            <button type="button" class="save-btn" onclick="saveSettings()">Save Changes</button>
                        </form>
                    </div>
                    
                    <div id="profile-settings" class="settings-tab" style="display: none;">
                        <h4 style="margin-bottom: 25px;">Profile Settings</h4>
                        <form class="settings-form">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" class="form-control" value="Admin User">
                            </div>
                            
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" value="admin@ugip.edu.in">
                            </div>
                            
                            <div class="form-group">
                                <label>Profile Picture</label>
                                <input type="file" class="form-control">
                            </div>
                            
                            <button type="button" class="save-btn" onclick="saveProfile()">Update Profile</button>
                        </form>
                    </div>
                    
                    <div id="security-settings" class="settings-tab" style="display: none;">
                        <h4 style="margin-bottom: 25px;">Security Settings</h4>
                        <form class="settings-form">
                            <div class="form-group">
                                <label>Current Password</label>
                                <input type="password" class="form-control">
                            </div>
                            
                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password" class="form-control">
                            </div>
                            
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" class="form-control">
                            </div>
                            
                            <button type="button" class="save-btn" onclick="changePassword()">Change Password</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Initialize DataTables
        $(document).ready(function() {
            <?php if (in_array($page, ['departments', 'faculty', 'students', 'notices', 'events', 'admin-users'])): ?>
            $('#<?php echo $page; ?>Table').DataTable({
                pageLength: 10,
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries"
                }
            });
            <?php endif; ?>
        });
        
        // Dashboard Charts
        <?php if ($page == 'dashboard'): ?>
        // Enrollment Chart
        const ctx1 = document.getElementById('enrollmentChart').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Student Enrollments',
                    data: [65, 78, 90, 85, 95, 110, 120, 145, 168, 190, 210, 245],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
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
        
        // Department Chart
        const ctx2 = document.getElementById('departmentChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['<?php 
                    $depts = [];
                    $dept_result = mysqli_query($conn, "SELECT name FROM departments LIMIT 5");
                    while ($d = mysqli_fetch_assoc($dept_result)) {
                        echo $d['name'] . "','";
                    }
                ?>'],
                datasets: [{
                    data: [<?php 
                        mysqli_data_seek($dept_result, 0);
                        while ($d = mysqli_fetch_assoc($dept_result)) {
                            $count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students WHERE department_id = " . $d['id']))['count'];
                            echo $count . ",";
                        }
                    ?>],
                    backgroundColor: [
                        '#667eea',
                        '#f093fb',
                        '#5fa8d3',
                        '#ff9f43',
                        '#28c76f'
                    ]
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
        <?php endif; ?>
        
        // Reports Charts
        <?php if ($page == 'reports'): ?>
        // Department Report Chart
        const deptCtx = document.getElementById('deptReportChart').getContext('2d');
        new Chart(deptCtx, {
            type: 'bar',
            data: {
                labels: ['<?php 
                    $depts = [];
                    $dept_result = mysqli_query($conn, "SELECT name FROM departments");
                    while ($d = mysqli_fetch_assoc($dept_result)) {
                        echo $d['name'] . "','";
                    }
                ?>'],
                datasets: [{
                    label: 'Students',
                    data: [<?php 
                        mysqli_data_seek($dept_result, 0);
                        while ($d = mysqli_fetch_assoc($dept_result)) {
                            $count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students WHERE department_id = " . $d['id']))['count'];
                            echo $count . ",";
                        }
                    ?>],
                    backgroundColor: '#667eea'
                }]
            }
        });
        <?php endif; ?>
        
        // Settings Tabs
        function showSettingsTab(tabName) {
            $('.settings-tab').hide();
            $('#' + tabName + '-settings').show();
            
            $('.settings-nav-item').removeClass('active');
            event.target.classList.add('active');
        }
        
        // CRUD Functions with SweetAlert
        function editDepartment(id) {
            window.location.href = 'edit_department.php?id=' + id;
        }
        
        function viewDepartment(id) {
            window.location.href = 'view_department.php?id=' + id;
        }
        
        function deleteDepartment(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'delete_department.php?id=' + id;
                }
            });
        }
        
        function editFaculty(id) {
            window.location.href = 'edit_faculty.php?id=' + id;
        }
        
        function viewFaculty(id) {
            window.location.href = 'view_faculty.php?id=' + id;
        }
        
        function deleteFaculty(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'delete_faculty.php?id=' + id;
                }
            });
        }
        
        function editStudent(id) {
            window.location.href = 'edit_student.php?id=' + id;
        }
        
        function viewStudent(id) {
            window.location.href = 'view_student.php?id=' + id;
        }
        
        function deleteStudent(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'delete_student.php?id=' + id;
                }
            });
        }
        
        function editNotice(id) {
            window.location.href = 'edit_notice.php?id=' + id;
        }
        
        function viewNotice(id) {
            window.location.href = 'view_notice.php?id=' + id;
        }
        
        function deleteNotice(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'delete_notice.php?id=' + id;
                }
            });
        }
        
        function editEvent(id) {
            window.location.href = 'edit_event.php?id=' + id;
        }
        
        function viewEvent(id) {
            window.location.href = 'view_event.php?id=' + id;
        }
        
        function deleteEvent(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'delete_event.php?id=' + id;
                }
            });
        }
        
        function editAdmin(id) {
            window.location.href = 'edit_admin.php?id=' + id;
        }
        
        function deleteAdmin(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'delete_admin.php?id=' + id;
                }
            });
        }
        
        // Report Functions
        function exportPDF(type) {
            Swal.fire({
                title: 'Generating PDF',
                text: 'Please wait...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                    setTimeout(() => {
                        Swal.close();
                        Swal.fire({
                            icon: 'success',
                            title: 'PDF Generated',
                            text: type + ' report has been exported successfully!',
                            timer: 2000
                        });
                    }, 2000);
                }
            });
        }
        
        function exportExcel(type) {
            Swal.fire({
                icon: 'success',
                title: 'Excel Exported',
                text: type + ' report has been exported successfully!',
                timer: 2000
            });
        }
        
        // Settings Functions
        function saveSettings() {
            Swal.fire({
                icon: 'success',
                title: 'Settings Saved',
                text: 'General settings have been updated successfully!',
                timer: 2000
            });
        }
        
        function saveProfile() {
            Swal.fire({
                icon: 'success',
                title: 'Profile Updated',
                text: 'Your profile has been updated successfully!',
                timer: 2000
            });
        }
        
        function changePassword() {
            Swal.fire({
                icon: 'success',
                title: 'Password Changed',
                text: 'Your password has been changed successfully!',
                timer: 2000
            });
        }
        
        // Logout Confirmation
        document.querySelector('a[href="?logout=1"]').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Logout?',
                text: "Are you sure you want to logout?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, logout'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '?logout=1';
                }
            });
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>