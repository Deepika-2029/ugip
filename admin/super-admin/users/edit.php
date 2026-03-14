<?php
// admin/super-admin/users/edit.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;
$result = mysqli_query($conn, "SELECT * FROM admin_users WHERE id = $id");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header('Location: index.php');
    exit;
}

$page_title = 'Edit User';
$depts = mysqli_query($conn, "SELECT id, name FROM departments WHERE status='active'");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $role = $_POST['role'];
    $status = $_POST['status'];
    $department_id = ($role == 'department_admin' && !empty($_POST['department_id'])) ? $_POST['department_id'] : 'NULL';
    
    $sql = "UPDATE admin_users SET 
            email='$email', full_name='$full_name', role='$role', 
            department_id=$department_id, status='$status' 
            WHERE id=$id";
    
    if (!empty($_POST['new_password'])) {
        $password = md5($_POST['new_password']);
        $sql = "UPDATE admin_users SET 
                email='$email', full_name='$full_name', role='$role', 
                department_id=$department_id, status='$status', password='$password' 
                WHERE id=$id";
    }
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "User updated successfully";
        header('Location: index.php');
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-edit me-2"></i>Edit User</h4>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" value="<?php echo $user['username']; ?>" readonly disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo $user['full_name']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" name="new_password" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" id="role" <?php echo $id == 1 ? 'disabled' : ''; ?>>
                        <option value="super_admin" <?php echo $user['role'] == 'super_admin' ? 'selected' : ''; ?>>Super Admin</option>
                        <option value="department_admin" <?php echo $user['role'] == 'department_admin' ? 'selected' : ''; ?>>Department Admin</option>
                        <option value="faculty" <?php echo $user['role'] == 'faculty' ? 'selected' : ''; ?>>Faculty</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3" id="deptField" style="<?php echo $user['role'] == 'department_admin' ? 'display:block' : 'display:none'; ?>">
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-select">
                        <option value="">Select Department</option>
                        <?php while($dept = mysqli_fetch_assoc($depts)): ?>
                        <option value="<?php echo $dept['id']; ?>" <?php echo $dept['id'] == $user['department_id'] ? 'selected' : ''; ?>>
                            <?php echo $dept['name']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $user['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('role')?.addEventListener('change', function() {
    var deptField = document.getElementById('deptField');
    if (this.value == 'department_admin') {
        deptField.style.display = 'block';
    } else {
        deptField.style.display = 'none';
    }
});
</script>

<?php include '../../includes/footer.php'; ?>