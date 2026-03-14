<?php
// admin/super-admin/departments/create.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$page_title = 'Add Department';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $slug = strtolower(str_replace(' ', '-', $name));
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $hod = mysqli_real_escape_string($conn, $_POST['hod']);
    $hod_email = mysqli_real_escape_string($conn, $_POST['hod_email']);
    $hod_phone = mysqli_real_escape_string($conn, $_POST['hod_phone']);
    
    $sql = "INSERT INTO departments (name, code, slug, description, head_of_department, hod_email, hod_phone) 
            VALUES ('$name', '$code', '$slug', '$description', '$hod', '$hod_email', '$hod_phone')";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Department added successfully";
        header('Location: index.php');
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-plus-circle me-2"></i>Add Department</h4>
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
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Department Code</label>
                    <input type="text" name="code" class="form-control" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Head of Department</label>
                    <input type="text" name="hod" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">HOD Email</label>
                    <input type="email" name="hod_email" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">HOD Phone</label>
                    <input type="text" name="hod_phone" class="form-control">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Save Department</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>