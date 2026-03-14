<?php
// admin/super-admin/departments/edit.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;
$result = mysqli_query($conn, "SELECT * FROM departments WHERE id = $id");
$department = mysqli_fetch_assoc($result);

if (!$department) {
    header('Location: index.php');
    exit;
}

$page_title = 'Edit Department';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $hod = mysqli_real_escape_string($conn, $_POST['hod']);
    $hod_email = mysqli_real_escape_string($conn, $_POST['hod_email']);
    $hod_phone = mysqli_real_escape_string($conn, $_POST['hod_phone']);
    $status = $_POST['status'];
    
    $sql = "UPDATE departments SET 
            name='$name', code='$code', description='$description', 
            head_of_department='$hod', hod_email='$hod_email', hod_phone='$hod_phone',
            status='$status' 
            WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Department updated successfully";
        header('Location: index.php');
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-edit me-2"></i>Edit Department</h4>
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
                    <label class="form-label">Department Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $department['name']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Department Code</label>
                    <input type="text" name="code" class="form-control" value="<?php echo $department['code']; ?>" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?php echo $department['description']; ?></textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Head of Department</label>
                    <input type="text" name="hod" class="form-control" value="<?php echo $department['head_of_department']; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">HOD Email</label>
                    <input type="email" name="hod_email" class="form-control" value="<?php echo $department['hod_email']; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">HOD Phone</label>
                    <input type="text" name="hod_phone" class="form-control" value="<?php echo $department['hod_phone']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?php echo $department['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $department['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Update Department</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>