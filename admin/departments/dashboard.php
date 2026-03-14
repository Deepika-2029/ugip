<?php
// admin/department/dashboard.php
require_once '../../includes/config.php';
require_once '../includes/auth.php';
requireDepartmentAdmin();

$user = getCurrentUser();
$dept_id = $user['department_id'];

// Get statistics
$stats = [];

// Faculty count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM faculty WHERE department_id=$dept_id AND status='active'");
$stats['faculty'] = mysqli_fetch_assoc($result)['count'];

// Students count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM students WHERE department_id=$dept_id AND status='active'");
$stats['students'] = mysqli_fetch_assoc($result)['count'];

// Notices count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM notices WHERE department_id=$dept_id OR department_id IS NULL");
$stats['notices'] = mysqli_fetch_assoc($result)['count'];

// Events count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM events WHERE department_id=$dept_id OR department_id IS NULL");
$stats['events'] = mysqli_fetch_assoc($result)['count'];

// Recent faculty
$faculty = mysqli_query($conn, "SELECT * FROM faculty WHERE department_id=$dept_id ORDER BY created_at DESC LIMIT 5");

// Recent students
$students = mysqli_query($conn, "SELECT * FROM students WHERE department_id=$dept_id ORDER BY created_at DESC LIMIT 5");

// Department details
$dept = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM departments WHERE id=$dept_id"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Dashboard - <?php echo $user['department_name']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            position: fixed;
            height: 100vh;
            padding: 25px 20px;
            overflow-y: auto;
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar h4 {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 25px;
            font-size: 1.2rem;
            word-break: break-word;
        }
        
        .sidebar h4 i {
            margin-right: 10px;
            font-size: 1.5rem;
        }
        
        .sidebar a {
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.8);
            padding: 12px 15px;
            text-decoration: none;
            margin: 5px 0;
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .sidebar a i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 25px;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.2);
            color: white;
            transform: translateX(5px);
        }
        
        .main-content {
            margin-left: 280px;
            padding: 25px;
        }
        
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h3 {
            margin: 0;
            color: #333;
            font-weight: 600;
        }
        
        .header h3 i {
            color: #f5576c;
            margin-right: 10px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info span {
            color: #666;
        }
        
        .user-info .badge {
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 0.9rem;
        }
        
        .dept-banner {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .dept-banner h2 {
            margin: 0;
            font-size: 1.8rem;
        }
        
        .dept-banner p {
            margin: 5px 0 0;
            opacity: 0.9;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 30px;
            color: white;
        }
        
        .stat-details h3 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            color: #333;
        }
        
        .stat-details p {
            margin: 5px 0 0;
            color: #666;
            font-size: 0.9rem;
        }
        
        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .card-header h5 {
            margin: 0;
            font-weight: 600;
            color: #333;
        }
        
        .card-header h5 i {
            margin-right: 8px;
            color: #f5576c;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th {
            text-align: left;
            padding: 10px;
            background: #f8f9fa;
            color: #555;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .table td {
            padding: 10px;
            border-bottom: 1px solid #f0f0f0;
            color: #666;
        }
        
        .badge {
            padding: 5px 10px;
            border-radius: 50px;
            font-size: 0.8rem;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                display: none;
            }
            .main-content {
                margin-left: 0;
            }
            .row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4><i class="bi bi-building"></i> <?php echo $user['department_name']; ?></h4>
        <a href="dashboard.php" class="active"><i class="bi bi-house-door"></i> Dashboard</a>
        <a href="faculty.php"><i class="bi bi-people"></i> Faculty</a>
        <a href="students.php"><i class="bi bi-mortarboard"></i> Students</a>
        <a href="notices.php"><i class="bi bi-megaphone"></i> Notices</a>
        <a href="../logout.php" style="margin-top: 50px;"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h3><i class="bi bi-diagram-3"></i> Department Dashboard</h3>
            <div class="user-info">
                <span><i class="bi bi-person-circle"></i> <?php echo $user['full_name']; ?></span>
                <span class="badge bg-warning">Department Admin</span>
            </div>
        </div>
        
        <div class="dept-banner">
            <div>
                <h2><?php echo $dept['name']; ?></h2>
                <p><i class="bi bi-code-square"></i> Code: <?php echo $dept['code']; ?> | HOD: <?php echo $dept['head_of_department'] ?? 'Not Assigned'; ?></p>
            </div>
            <div>
                <span class="badge bg-light text-dark p-3">
                    <i class="bi bi-calendar"></i> Est. 1956
                </span>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $stats['faculty']; ?></h3>
                    <p>Faculty Members</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $stats['students']; ?></h3>
                    <p>Students</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f8b500 0%, #fce38a 100%);">
                    <i class="bi bi-megaphone"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $stats['notices']; ?></h3>
                    <p>Notices</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #a8e063 0%, #56ab2f 100%);">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $stats['events']; ?></h3>
                    <p>Events</p>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-people"></i> Recent Faculty</h5>
                    <a href="faculty.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($f = mysqli_fetch_assoc($faculty)): ?>
                            <tr>
                                <td><?php echo $f['name']; ?></td>
                                <td><?php echo $f['designation']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $f['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                        <?php echo $f['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-mortarboard"></i> Recent Students</h5>
                    <a href="students.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Enrollment No</th>
                                <th>Name</th>
                                <th>Semester</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($s = mysqli_fetch_assoc($students)): ?>
                            <tr>
                                <td><?php echo $s['enrollment_no']; ?></td>
                                <td><?php echo $s['name']; ?></td>
                                <td>Semester <?php echo $s['semester']; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>