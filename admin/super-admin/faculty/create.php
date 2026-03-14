<?php
// admin/super-admin/faculty/create.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$page_title = 'Add Faculty';
$depts = mysqli_query($conn, "SELECT id, name FROM departments WHERE status='active'");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $faculty_id = mysqli_real_escape_string($conn, $_POST['faculty_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $department_id = $_POST['department_id'];
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    $sql = "INSERT INTO faculty (faculty_id, name, email, password, department_id, designation, qualification, experience, phone) 
            VALUES ('$faculty_id', '$name', '$email', '$password', $department_id, '$designation', '$qualification', '$experience', '$phone')";
    
    if (mysqli_query($conn, $sql)) {
        $faculty_id_inserted = mysqli_insert_id($conn);
        $username = strtolower(str_replace(' ', '.', $name));
        mysqli_query($conn, "INSERT INTO admin_users (username, password, email, role, faculty_id, department_id, full_name) 
                           VALUES ('$username', '$password', '$email', 'faculty', $faculty_id_inserted, $department_id, '$name')");
        
        $_SESSION['success'] = "Faculty added successfully";
        header('Location: index.php');
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-plus-circle me-2"></i>Add Faculty</h4>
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
                    <label class="form-label">Faculty ID</label>
                    <input type="text" name="faculty_id" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-select" required>
                        <option value="">Select Department</option>
                        <?php while($dept = mysqli_fetch_assoc($depts)): ?>
                        <option value="<?php echo $dept['id']; ?>"><?php echo $dept['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Designation</label>
                    <input type="text" name="designation" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Qualification</label>
                    <input type="text" name="qualification" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Experience</label>
                    <input type="text" name="experience" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Save Faculty</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>