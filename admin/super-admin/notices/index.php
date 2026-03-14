<?php
// admin/super-admin/notices/index.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$page_title = 'Manage Notices';
$result = mysqli_query($conn, "SELECT n.*, d.name as department_name FROM notices n LEFT JOIN departments d ON n.department_id = d.id ORDER BY n.date DESC");

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-bullhorn me-2"></i>Notices</h4>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Notice</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover datatable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Department</th>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Views</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>
                        <?php echo $row['title']; ?>
                        <?php if($row['important']): ?>
                            <span class="badge bg-danger">Important</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $row['department_name'] ?? 'All'; ?></td>
                    <td><?php echo date('d M Y', strtotime($row['date'])); ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['views']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>