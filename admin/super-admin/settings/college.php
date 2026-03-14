<?php
// admin/super-admin/settings/college.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$page_title = 'College Information';

// Get current settings
$result = mysqli_query($conn, "SELECT * FROM settings WHERE id = 1");
$settings = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $principal_name = mysqli_real_escape_string($conn, $_POST['principal_name']);
    $principal_title = mysqli_real_escape_string($conn, $_POST['principal_title']);
    $principal_message = mysqli_real_escape_string($conn, $_POST['principal_message']);
    
    $sql = "UPDATE settings SET 
            principal_name='$principal_name', principal_title='$principal_title', 
            principal_message='$principal_message' 
            WHERE id=1";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "College information updated successfully";
        header('Location: college.php');
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-university me-2"></i>College Information</h4>
</div>

<div class="card">
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Principal Name</label>
                    <input type="text" name="principal_name" class="form-control" value="<?php echo $settings['principal_name']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Principal Title</label>
                    <input type="text" name="principal_title" class="form-control" value="<?php echo $settings['principal_title']; ?>">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Principal Message</label>
                    <textarea name="principal_message" class="form-control" rows="5"><?php echo $settings['principal_message']; ?></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Save Information</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>