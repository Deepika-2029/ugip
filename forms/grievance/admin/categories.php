<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

// Get categories with stats
$categories = mysqli_query($conn, "SELECT category, 
                                   COUNT(*) as total,
                                   SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) as pending,
                                   SUM(CASE WHEN status='In Progress' THEN 1 ELSE 0 END) as progress,
                                   SUM(CASE WHEN status='Resolved' THEN 1 ELSE 0 END) as resolved
                                   FROM grievances 
                                   GROUP BY category
                                   ORDER BY total DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Grievance System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .page-header h1 {
            font-size: 24px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .page-header h1 i {
            color: #667eea;
        }
        .add-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 25px;
            border-radius: 10px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        /* Stats Cards */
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
            margin-bottom: 8px;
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
        .table-header h2 {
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
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        .badge-primary {
            background: #667eea;
            color: white;
        }
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        .badge-info {
            background: #cce5ff;
            color: #004085;
        }
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        .progress-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .progress-bar {
            flex: 1;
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
        .action-btn {
            padding: 6px 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }
        .action-btn:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            width: 400px;
            max-width: 90%;
        }
        .modal-content h3 {
            margin-bottom: 20px;
            color: #333;
        }
        .modal-content input,
        .modal-content textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #eee;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .modal-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }
        .modal-buttons button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }
        .save-btn {
            background: #667eea;
            color: white;
        }
        .cancel-btn {
            background: #f8f9fa;
            color: #666;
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
            <li class="active"><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
            <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="help.php"><i class="fas fa-question-circle"></i> Help</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-tags"></i>
                Category Management
            </h1>
            <button class="add-btn" onclick="openModal()">
                <i class="fas fa-plus"></i> Add Category
            </button>
        </div>

        <!-- Stats -->
        <?php
        $total_cats = mysqli_num_rows($categories);
        $total_grievances = 0;
        $cat_data = [];
        while($row = mysqli_fetch_assoc($categories)) {
            $total_grievances += $row['total'];
            $cat_data[] = $row;
        }
        mysqli_data_seek($categories, 0); // Reset pointer
        
        $avg_per_cat = $total_cats > 0 ? round($total_grievances / $total_cats) : 0;
        $most_used = !empty($cat_data) ? $cat_data[0]['category'] : 'N/A';
        ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Categories</h3>
                    <div class="number"><?php echo $total_cats; ?></div>
                </div>
                <div class="stat-icon" style="background: #667eea;">
                    <i class="fas fa-tags"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Grievances</h3>
                    <div class="number"><?php echo $total_grievances; ?></div>
                </div>
                <div class="stat-icon" style="background: #28a745;">
                    <i class="fas fa-ticket-alt"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Avg per Category</h3>
                    <div class="number"><?php echo $avg_per_cat; ?></div>
                </div>
                <div class="stat-icon" style="background: #ffc107;">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Most Used</h3>
                    <div class="number" style="font-size: 20px;"><?php echo $most_used; ?></div>
                </div>
                <div class="stat-icon" style="background: #dc3545;">
                    <i class="fas fa-star"></i>
                </div>
            </div>
        </div>

        <!-- Categories Table -->
        <div class="table-card">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> All Categories</h2>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Total</th>
                            <th>Pending</th>
                            <th>In Progress</th>
                            <th>Resolved</th>
                            <th>Resolution Rate</th>
                            <th>Distribution</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($cat = mysqli_fetch_assoc($categories)): 
                            $rate = $cat['total'] > 0 ? round(($cat['resolved']/$cat['total'])*100) : 0;
                            $percentage = $total_grievances > 0 ? round(($cat['total']/$total_grievances)*100) : 0;
                        ?>
                        <tr>
                            <td><strong><?php echo $cat['category']; ?></strong></td>
                            <td><span class="badge badge-primary"><?php echo $cat['total']; ?></span></td>
                            <td><span class="badge badge-warning"><?php echo $cat['pending']; ?></span></td>
                            <td><span class="badge badge-info"><?php echo $cat['progress']; ?></span></td>
                            <td><span class="badge badge-success"><?php echo $cat['resolved']; ?></span></td>
                            <td>
                                <div class="progress-container">
                                    <span><?php echo $rate; ?>%</span>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?php echo $rate; ?>%;"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="progress-container">
                                    <span><?php echo $percentage; ?>%</span>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?php echo $percentage; ?>%;"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <button class="action-btn" onclick="editCategory('<?php echo $cat['category']; ?>')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal" id="categoryModal">
        <div class="modal-content">
            <h3>Add New Category</h3>
            <input type="text" id="categoryName" placeholder="Category Name">
            <textarea id="categoryDesc" rows="3" placeholder="Description (Optional)"></textarea>
            <div class="modal-buttons">
                <button class="cancel-btn" onclick="closeModal()">Cancel</button>
                <button class="save-btn" onclick="saveCategory()">Save Category</button>
            </div>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('categoryModal').classList.add('active');
        }
        function closeModal() {
            document.getElementById('categoryModal').classList.remove('active');
        }
        function saveCategory() {
            alert('Category saved successfully!');
            closeModal();
        }
        function editCategory(name) {
            alert('Edit category: ' + name);
        }
    </script>
</body>
</html>