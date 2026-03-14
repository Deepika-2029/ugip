<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "college_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle Add Department
if (isset($_POST['add_department'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $hod = mysqli_real_escape_string($conn, $_POST['hod']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $established = $_POST['established'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = isset($_POST['status']) ? $_POST['status'] : 'active';
    
    // Check if columns exist
    $check_columns = mysqli_query($conn, "SHOW COLUMNS FROM departments LIKE 'status'");
    if (mysqli_num_rows($check_columns) > 0) {
        $query = "INSERT INTO departments (name, code, hod, email, phone, established_year, description, status) 
                  VALUES ('$name', '$code', '$hod', '$email', '$phone', '$established', '$description', '$status')";
    } else {
        $query = "INSERT INTO departments (name) VALUES ('$name')";
    }
    
    if (mysqli_query($conn, $query)) {
        $success = "Department added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle Edit Department
if (isset($_POST['edit_department'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $hod = mysqli_real_escape_string($conn, $_POST['hod']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $established = $_POST['established'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = isset($_POST['status']) ? $_POST['status'] : 'active';
    
    // Check if columns exist
    $check_columns = mysqli_query($conn, "SHOW COLUMNS FROM departments LIKE 'status'");
    if (mysqli_num_rows($check_columns) > 0) {
        $query = "UPDATE departments SET 
                  name='$name', code='$code', hod='$hod', email='$email', 
                  phone='$phone', established_year='$established', 
                  description='$description', status='$status' 
                  WHERE id=$id";
    } else {
        $query = "UPDATE departments SET name='$name' WHERE id=$id";
    }
    
    if (mysqli_query($conn, $query)) {
        $success = "Department updated successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle Delete Department
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM departments WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        $success = "Department deleted successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Get department for editing
$edit_department = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM departments WHERE id=$id");
    $edit_department = mysqli_fetch_assoc($result);
}

// Check if status column exists
$status_column_exists = mysqli_num_rows(mysqli_query($conn, "SHOW COLUMNS FROM departments LIKE 'status'")) > 0;

// Fetch all departments with counts - FIXED VERSION
$departments_query = "SELECT d.*";
if ($status_column_exists) {
    $departments_query .= ", 
                      (SELECT COUNT(*) FROM faculty WHERE department_id = d.id) as faculty_count,
                      (SELECT COUNT(*) FROM students WHERE department_id = d.id) as student_count";
} else {
    $departments_query .= ", 
                      (SELECT COUNT(*) FROM faculty WHERE department_id = d.id) as faculty_count,
                      (SELECT COUNT(*) FROM students WHERE department_id = d.id) as student_count";
}
$departments_query .= " FROM departments d ORDER BY d.created_at DESC";

$departments_result = mysqli_query($conn, $departments_query);

// Fetch counts for stats - FIXED VERSION
$total_depts = mysqli_num_rows($departments_result);

// Safely get active departments count
if ($status_column_exists) {
    $active_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM departments WHERE status='active'");
    $active_depts = $active_result ? mysqli_fetch_assoc($active_result)['count'] : 0;
} else {
    $active_depts = $total_depts; // If no status column, consider all active
}

$total_faculty = 0;
$fac_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM faculty");
if ($fac_result) {
    $total_faculty = mysqli_fetch_assoc($fac_result)['count'];
}

$total_students = 0;
$std_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM students");
if ($std_result) {
    $total_students = mysqli_fetch_assoc($std_result)['count'];
}

// Fetch departments for dropdown
$depts_query = mysqli_query($conn, "SELECT * FROM departments ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Management - UGIP Admin</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            background: #f4f7fc;
        }
        
        /* Professional Header */
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 30px;
            color: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .admin-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 28px;
        }
        
        .admin-header p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            padding: 30px;
            margin-top: -20px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s ease;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.15);
            border-color: #667eea;
        }
        
        .stat-info h4 {
            color: #666;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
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
            color: white;
            font-size: 28px;
        }
        
        /* Main Container */
        .main-container {
            padding: 0 30px 30px;
        }
        
        /* Action Bar */
        .action-bar {
            background: white;
            padding: 20px 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #eee;
        }
        
        .action-bar h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }
        
        .add-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        /* Table Container */
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid #eee;
        }
        
        .dept-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .dept-table thead th {
            background: #f8faff;
            padding: 15px;
            font-weight: 600;
            color: #444;
            border-bottom: 2px solid #e0e0e0;
            font-size: 14px;
        }
        
        .dept-table tbody td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #555;
            vertical-align: middle;
        }
        
        .dept-table tbody tr:hover {
            background: #f8faff;
        }
        
        .dept-name {
            font-weight: 600;
            color: #333;
        }
        
        .dept-code {
            background: #eef2ff;
            color: #667eea;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .hod-info {
            display: flex;
            flex-direction: column;
        }
        
        .hod-name {
            font-weight: 500;
            color: #333;
        }
        
        .hod-contact {
            font-size: 12px;
            color: #999;
        }
        
        .count-badge {
            display: inline-block;
            background: #eef2ff;
            color: #667eea;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
        
        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        
        .status-active {
            background: #e6f7e6;
            color: #28a745;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #dc3545;
        }
        
        .action-btns {
            display: flex;
            gap: 8px;
        }
        
        .action-btn {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 16px;
        }
        
        .btn-view {
            background: #eef2ff;
            color: #667eea;
        }
        
        .btn-edit {
            background: #fff3cd;
            color: #ffc107;
        }
        
        .btn-delete {
            background: #f8d7da;
            color: #dc3545;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
        }
        
        /* Modal Styles */
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px 25px;
        }
        
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
        
        .modal-body {
            padding: 25px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #444;
            font-size: 14px;
        }
        
        .form-control, .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: none;
            font-weight: 500;
        }
        
        .alert-success {
            background: #e6f7e6;
            color: #28a745;
            border-left: 4px solid #28a745;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #dc3545;
            border-left: 4px solid #dc3545;
        }
        
        /* Quick Stats in Modal */
        .quick-stats {
            background: #f8faff;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        
        .quick-stat-item {
            text-align: center;
        }
        
        .quick-stat-item .label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .quick-stat-item .value {
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
                padding: 20px;
            }
            
            .action-bar {
                flex-direction: column;
                gap: 15px;
            }
            
            .dept-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="admin-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2>Department Management</h2>
                <p>Manage all academic departments efficiently</p>
            </div>
            <div>
                <a href="../dashboard.php" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
    
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-info">
                <h4>Total Departments</h4>
                <div class="number"><?php echo $total_depts; ?></div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-building"></i>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <h4>Active Departments</h4>
                <div class="number"><?php echo $active_depts; ?></div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <h4>Total Faculty</h4>
                <div class="number"><?php echo $total_faculty; ?></div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-person-badge"></i>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <h4>Total Students</h4>
                <div class="number"><?php echo $total_students; ?></div>
            </div>
            <div class="stat-icon">
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>
    
    <!-- Main Container -->
    <div class="main-container">
        <!-- Alert Messages -->
        <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success; ?>
        </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <!-- Action Bar -->
        <div class="action-bar">
            <h3><i class="bi bi-building me-2" style="color: #667eea;"></i> Departments List</h3>
            <button class="add-btn" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
                <i class="bi bi-plus-lg"></i> Add New Department
            </button>
        </div>
        
        <!-- Departments Table -->
        <div class="table-container">
            <table class="dept-table" id="departmentsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Department</th>
                        <th>HOD</th>
                        <th>Contact</th>
                        <th>Established</th>
                        <th>Faculty</th>
                        <th>Students</th>
                        <?php if ($status_column_exists): ?>
                        <th>Status</th>
                        <?php endif; ?>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    mysqli_data_seek($departments_result, 0);
                    while ($dept = mysqli_fetch_assoc($departments_result)): 
                    ?>
                    <tr>
                        <td>#<?php echo $dept['id']; ?></td>
                        <td>
                            <div class="dept-name"><?php echo htmlspecialchars($dept['name']); ?></div>
                            <?php if (isset($dept['code']) && $dept['code']): ?>
                                <span class="dept-code"><?php echo htmlspecialchars($dept['code']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="hod-info">
                                <span class="hod-name"><?php echo isset($dept['hod']) ? htmlspecialchars($dept['hod']) : 'Not Assigned'; ?></span>
                                <?php if (isset($dept['email']) && $dept['email']): ?>
                                    <span class="hod-contact"><?php echo htmlspecialchars($dept['email']); ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <?php echo isset($dept['phone']) ? htmlspecialchars($dept['phone']) : '-'; ?>
                        </td>
                        <td><?php echo isset($dept['established_year']) ? $dept['established_year'] : '-'; ?></td>
                        <td>
                            <span class="count-badge">
                                <i class="bi bi-person-badge me-1"></i> <?php echo $dept['faculty_count'] ?? 0; ?>
                            </span>
                        </td>
                        <td>
                            <span class="count-badge">
                                <i class="bi bi-people me-1"></i> <?php echo $dept['student_count'] ?? 0; ?>
                            </span>
                        </td>
                        <?php if ($status_column_exists): ?>
                        <td>
                            <span class="status-badge <?php echo ($dept['status'] ?? 'active') == 'active' ? 'status-active' : 'status-inactive'; ?>">
                                <?php echo ucfirst($dept['status'] ?? 'active'); ?>
                            </span>
                        </td>
                        <?php endif; ?>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn btn-view" onclick="viewDepartment(<?php echo $dept['id']; ?>)" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="?edit=<?php echo $dept['id']; ?>" class="action-btn btn-edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="?delete=<?php echo $dept['id']; ?>" class="action-btn btn-delete" onclick="return confirmDelete(event, <?php echo $dept['id']; ?>)" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Add Department Modal -->
    <div class="modal fade" id="addDepartmentModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i> Add New Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Department Name *</label>
                                    <input type="text" name="name" class="form-control" required placeholder="e.g., Computer Science">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Department Code</label>
                                    <input type="text" name="code" class="form-control" placeholder="e.g., CS001">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Head of Department</label>
                                    <input type="text" name="hod" class="form-control" placeholder="Dr. Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>HOD Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="hod@department.edu">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Contact Number</label>
                                    <input type="text" name="phone" class="form-control" placeholder="+91 1234567890">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Established Year</label>
                                    <input type="number" name="established" class="form-control" placeholder="2000" min="1900" max="2025">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" placeholder="Department description..."></textarea>
                        </div>
                        
                        <?php if ($status_column_exists): ?>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Quick Stats Preview -->
                        <div class="quick-stats">
                            <div class="quick-stat-item">
                                <div class="label">Faculty</div>
                                <div class="value">0</div>
                            </div>
                            <div class="quick-stat-item">
                                <div class="label">Students</div>
                                <div class="value">0</div>
                            </div>
                            <div class="quick-stat-item">
                                <div class="label">Courses</div>
                                <div class="value">0</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_department" class="btn btn-primary">Add Department</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Edit Department Modal -->
    <?php if ($edit_department): ?>
    <div class="modal fade" id="editDepartmentModal" tabindex="-1" style="display: block;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i> Edit Department</h5>
                    <a href="index.php" class="btn-close"></a>
                </div>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $edit_department['id']; ?>">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Department Name *</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($edit_department['name']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Department Code</label>
                                    <input type="text" name="code" class="form-control" value="<?php echo isset($edit_department['code']) ? htmlspecialchars($edit_department['code']) : ''; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Head of Department</label>
                                    <input type="text" name="hod" class="form-control" value="<?php echo isset($edit_department['hod']) ? htmlspecialchars($edit_department['hod']) : ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>HOD Email</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo isset($edit_department['email']) ? $edit_department['email'] : ''; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Contact Number</label>
                                    <input type="text" name="phone" class="form-control" value="<?php echo isset($edit_department['phone']) ? htmlspecialchars($edit_department['phone']) : ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Established Year</label>
                                    <input type="number" name="established" class="form-control" value="<?php echo isset($edit_department['established_year']) ? $edit_department['established_year'] : ''; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control"><?php echo isset($edit_department['description']) ? htmlspecialchars($edit_department['description']) : ''; ?></textarea>
                        </div>
                        
                        <?php if ($status_column_exists): ?>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="active" <?php echo (isset($edit_department['status']) && $edit_department['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo (isset($edit_department['status']) && $edit_department['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Current Stats -->
                        <div class="quick-stats">
                            <?php
                            $fac_count = 0;
                            $fac_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM faculty WHERE department_id = " . $edit_department['id']);
                            if ($fac_result) $fac_count = mysqli_fetch_assoc($fac_result)['count'];
                            
                            $std_count = 0;
                            $std_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM students WHERE department_id = " . $edit_department['id']);
                            if ($std_result) $std_count = mysqli_fetch_assoc($std_result)['count'];
                            ?>
                            <div class="quick-stat-item">
                                <div class="label">Faculty</div>
                                <div class="value"><?php echo $fac_count; ?></div>
                            </div>
                            <div class="quick-stat-item">
                                <div class="label">Students</div>
                                <div class="value"><?php echo $std_count; ?></div>
                            </div>
                            <div class="quick-stat-item">
                                <div class="label">Courses</div>
                                <div class="value">3</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" name="edit_department" class="btn btn-primary">Update Department</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Initialize DataTable
        $(document).ready(function() {
            $('#departmentsTable').DataTable({
                pageLength: 10,
                language: {
                    search: "<i class='bi bi-search'></i> Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ departments",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                },
                order: [[0, 'desc']]
            });
        });
        
        // View Department Function
        function viewDepartment(id) {
            Swal.fire({
                title: 'Department Details',
                html: 'Loading department information...',
                didOpen: () => {
                    Swal.showLoading();
                    // Redirect to view page after 1 second
                    setTimeout(() => {
                        window.location.href = 'view.php?id=' + id;
                    }, 1000);
                }
            });
        }
        
        // Confirm Delete Function
        function confirmDelete(event, id) {
            event.preventDefault();
            Swal.fire({
                title: 'Delete Department?',
                text: "This action cannot be undone! All associated faculty and students data will be affected.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '?delete=' + id;
                }
            });
            return false;
        }
        
        // Show success message with animation
        <?php if (isset($success)): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?php echo $success; ?>',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
        <?php endif; ?>
        
        // Show error message
        <?php if (isset($error)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?php echo $error; ?>',
            confirmButtonColor: '#667eea'
        });
        <?php endif; ?>
        
        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>