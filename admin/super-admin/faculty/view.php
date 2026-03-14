<?php
// admin/super-admin/faculty/view.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;
$result = mysqli_query($conn, "SELECT f.*, d.name as department_name FROM faculty f LEFT JOIN departments d ON f.department_id = d.id WHERE f.id = $id");
$faculty = mysqli_fetch_assoc($result);

if (!$faculty) {
    header('Location: index.php');
    exit;
}

$page_title = 'View Faculty';
include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-eye me-2"></i>View Faculty</h4>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-header">
        <h5><?php echo $faculty['name']; ?></h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">Faculty ID</th>
                <td><?php echo $faculty['faculty_id']; ?></td>
            </tr>
            <tr>
                <th>Full Name</th>
                <td><?php echo $faculty['name']; ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $faculty['email']; ?></td>
            </tr>
            <tr>
                <th>Department</th>
                <td><?php echo $faculty['department_name']; ?></td>
            </tr>
            <tr>
                <th>Designation</th>
                <td><?php echo $faculty['designation']; ?></td>
            </tr>
            <tr>
                <th>Qualification</th>
                <td><?php echo $faculty['qualification']; ?></td>
            </tr>
            <tr>
                <th>Experience</th>
                <td><?php echo $faculty['experience']; ?></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><?php echo $faculty['phone']; ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-<?php echo $faculty['status'] == 'active' ? 'success' : 'danger'; ?>">
                        <?php echo ucfirst($faculty['status']); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <th>Last Login</th>
                <td><?php echo $faculty['last_login'] ? date('d M Y h:i A', strtotime($faculty['last_login'])) : 'Never'; ?></td>
            </tr>
            <tr>
                <th>Joined On</th>
                <td><?php echo date('d M Y', strtotime($faculty['created_at'])); ?></td>
            </tr>
        </table>
        <a href="edit.php?id=<?php echo $faculty['id']; ?>" class="btn btn-warning">Edit</a>
        <a href="delete.php?id=<?php echo $faculty['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>