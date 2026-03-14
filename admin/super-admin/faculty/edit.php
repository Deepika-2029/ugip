<?php
// admin/super-admin/faculty/edit.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;
$result = mysqli_query($conn, "SELECT * FROM faculty WHERE id = $id");
$faculty = mysqli_fetch_assoc($result);

if (!$faculty) {
    header('Location: index.php');
    exit;
}

$page_title = 'Edit Faculty';
$depts = mysqli_query($conn, "SELECT id, name FROM departments WHERE status='active'");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $department_id = $_POST['department_id'];
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $status = $_POST['status'];
    
    $sql = "UPDATE faculty SET 
            name='$name', email='$email', department_id=$department_id, 
            designation='$designation', qualification='$qualification', 
            experience='$experience', phone='$phone', status='$status' 
            WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        // Update admin_users also
        mysqli_query($conn, "UPDATE admin_users SET full_name='$name', email='$email', status='$status' WHERE faculty_id=$id");
        
        $_SESSION['success'] = "Faculty updated successfully";
        header('Location: index.php');
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-edit me-2"></i>Edit Faculty</h4>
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
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $faculty['name']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $faculty['email']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-select" required>
                        <?php while($dept = mysqli_fetch_assoc($depts)): ?>
                        <option value="<?php echo $dept['id']; ?>" <?php echo $dept['id'] == $faculty['department_id'] ? 'selected' : ''; ?>>
                            <?php echo $dept['name']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Designation</label>
                    <input type="text" name="designation" class="form-control" value="<?php echo $faculty['designation']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Qualification</label>
                    <input type="text" name="qualification" class="form-control" value="<?php echo $faculty['qualification']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Experience</label>
                    <input type="text" name="experience" class="form-control" value="<?php echo $faculty['experience']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo $faculty['phone']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?php echo $faculty['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $faculty['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Update Faculty</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>