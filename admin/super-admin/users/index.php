<?php
// admin/super-admin/users/index.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$page_title = 'Manage Admin Users';
$result = mysqli_query($conn, "SELECT * FROM admin_users ORDER BY role, username");

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-users-cog me-2"></i>Admin Users</h4>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add User</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover datatable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Last Login</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['full_name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td>
                        <span class="badge bg-<?php 
                            echo $row['role'] == 'super_admin' ? 'danger' : 
                                ($row['role'] == 'department_admin' ? 'warning' : 'info'); 
                        ?>">
                            <?php echo ucwords(str_replace('_', ' ', $row['role'])); ?>
                        </span>
                    </td>
                    <td><?php echo $row['last_login'] ? date('d M Y', strtotime($row['last_login'])) : 'Never'; ?></td>
                    <td>
                        <span class="badge bg-<?php echo $row['status'] == 'active' ? 'success' : 'danger'; ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <?php if($row['id'] != 1): ?>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>