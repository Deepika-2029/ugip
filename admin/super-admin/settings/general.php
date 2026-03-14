<?php
// admin/super-admin/settings/general.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$page_title = 'General Settings';

// Get current settings
$result = mysqli_query($conn, "SELECT * FROM settings WHERE id = 1");
$settings = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $site_title = mysqli_real_escape_string($conn, $_POST['site_title']);
    $site_description = mysqli_real_escape_string($conn, $_POST['site_description']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $sql = "UPDATE settings SET 
            site_title='$site_title', site_description='$site_description', 
            email='$email', phone='$phone', address='$address' 
            WHERE id=1";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Settings updated successfully";
        header('Location: general.php');
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-cog me-2"></i>General Settings</h4>
</div>

<div class="card">
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-12 mb-3">
                    <label class="form-label">Site Title</label>
                    <input type="text" name="site_title" class="form-control" value="<?php echo $settings['site_title']; ?>" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Site Description</label>
                    <textarea name="site_description" class="form-control" rows="3"><?php echo $settings['site_description']; ?></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $settings['email']; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo $settings['phone']; ?>">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"><?php echo $settings['address']; ?></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>