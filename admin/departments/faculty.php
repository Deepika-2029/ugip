<?php
// admin/department/faculty.php
require_once '../includes/auth.php';
requireDepartmentAdmin();

$user = getCurrentUser();
$dept_id = $user['department_id'];

// Get faculty of this department
$faculty = mysqli_query($conn, "SELECT * FROM faculty WHERE department_id=$dept_id ORDER BY priority, name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Faculty - <?php echo SITE_NAME; ?></title>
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
        }
        
        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .faculty-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        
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
            <h1>Department Faculty - <?php echo $user['department_name']; ?></h1>
        </div>
        
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Faculty ID</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Qualification</th>
                            <th>Experience</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($f = mysqli_fetch_assoc($faculty)): ?>
                        <tr>
                            <td>
                                <?php if($f['profile_pic']): ?>
                                    <img src="../../uploads/<?php echo $f['profile_pic']; ?>" class="faculty-img">
                                <?php else: ?>
                                    <i class="bi bi-person-circle fs-2"></i>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-secondary"><?php echo $f['faculty_id']; ?></span></td>
                            <td><?php echo htmlspecialchars($f['name']); ?></td>
                            <td><?php echo $f['designation']; ?></td>
                            <td><?php echo $f['qualification']; ?></td>
                            <td><?php echo $f['experience']; ?></td>
                            <td><?php echo $f['email']; ?></td>
                            <td><?php echo $f['phone']; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $f['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                    <?php echo ucfirst($f['status']); ?>
                                </span>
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