<?php
// admin/department/notices.php
require_once '../includes/auth.php';
requireDepartmentAdmin();

$user = getCurrentUser();
$dept_id = $user['department_id'];

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM notices WHERE id=$id");
    header('Location: notices.php?msg=deleted');
    exit;
}

// Handle Status Toggle
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    mysqli_query($conn, "UPDATE notices SET status = IF(status='active', 'inactive', 'active') WHERE id=$id");
    header('Location: notices.php?msg=toggled');
    exit;
}

// Get notices for this department
$notices = mysqli_query($conn, "SELECT * FROM notices WHERE department_id=$dept_id ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Notices - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .main-content {
            margin-left: 280px;
            padding: 20px;
        }
        
        .header {
            background: white;
            border-radius: 15px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .btn-action {
            padding: 5px 10px;
            margin: 0 2px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }
        
        .btn-edit { background: #17a2b8; }
        .btn-toggle { background: #ffc107; color: #333; }
        .btn-delete { background: #dc3545; }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/department-sidebar.php'; ?>
    
    <div class="main-content">
        <div class="header">
            <h1>Department Notices</h1>
            <a href="../notices/add.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add Notice
            </a>
        </div>
        
        <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <?php 
            if ($_GET['msg'] == 'deleted') echo "Notice deleted successfully!";
            if ($_GET['msg'] == 'toggled') echo "Notice status updated!";
            ?>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Published By</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($notice = mysqli_fetch_assoc($notices)): ?>
                        <tr>
                            <td><?php echo $notice['id']; ?></td>
                            <td>
                                <?php echo htmlspecialchars($notice['title']); ?>
                                <?php if($notice['important']): ?>
                                    <span class="badge bg-danger">Important</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d-m-Y', strtotime($notice['date'])); ?></td>
                            <td><?php echo $notice['category']; ?></td>
                            <td><?php echo $notice['published_by']; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $notice['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                    <?php echo ucfirst($notice['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="../notices/edit.php?id=<?php echo $notice['id']; ?>" class="btn-action btn-edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="?toggle=<?php echo $notice['id']; ?>" class="btn-action btn-toggle">
                                    <i class="bi bi-toggle-on"></i>
                                </a>
                                <a href="?delete=<?php echo $notice['id']; ?>" class="btn-action btn-delete" 
                                   onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>