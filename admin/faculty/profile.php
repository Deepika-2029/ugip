<?php
// admin/faculty/profile.php
require_once '../includes/auth.php';
requireFaculty();

$user = getCurrentUser();
$faculty_id = $user['faculty_id'];

$message = '';

// Get faculty details
$faculty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT f.*, d.name as dept_name FROM faculty f 
                                                   LEFT JOIN departments d ON f.department_id = d.id 
                                                   WHERE f.id=$faculty_id"));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $sql = "UPDATE faculty SET name='$name', email='$email', phone='$phone', address='$address' WHERE id=$faculty_id";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['full_name'] = $name;
        $message = "Profile updated successfully!";
        $faculty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT f.*, d.name as dept_name FROM faculty f 
                                                           LEFT JOIN departments d ON f.department_id = d.id 
                                                           WHERE f.id=$faculty_id"));
    }
    
    // Change password if provided
    if (!empty($_POST['new_password'])) {
        $current_password = md5($_POST['current_password']);
        $new_password = md5($_POST['new_password']);
        
        $check = mysqli_query($conn, "SELECT id FROM faculty WHERE id=$faculty_id AND password='$current_password'");
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($conn, "UPDATE faculty SET password='$new_password' WHERE id=$faculty_id");
            $message = "Profile and password updated successfully!";
        } else {
            $error = "Current password is incorrect!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .main-content {
            margin-left: 280px;
            padding: 20px;
        }
        
        .header {
            background: white;
            border-radius: 15px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 30px;
        }
        
        .profile-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 40px;
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/faculty-sidebar.php'; ?>
    
    <div class="main-content">
        <div class="header">
            <h1>My Profile</h1>
        </div>
        
        <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="profile-icon">
                <i class="bi bi-person-circle"></i>
            </div>
            
            <div class="text-center mb-4">
                <h3><?php echo $faculty['name']; ?></h3>
                <p class="text-muted"><?php echo $faculty['designation']; ?> - <?php echo $faculty['dept_name']; ?></p>
                <p><span class="badge bg-primary">Faculty ID: <?php echo $faculty['faculty_id']; ?></span></p>
            </div>
            
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $faculty['name']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $faculty['email']; ?>" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo $faculty['phone']; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Qualification</label>
                        <input type="text" class="form-control" value="<?php echo $faculty['qualification']; ?>" readonly disabled>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="3"><?php echo $faculty['address']; ?></textarea>
                </div>
                
                <hr class="my-4">
                
                <h5 class="mb-3">Change Password</h5>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" onkeyup="validatePassword(this)">
                    </div>
                </div>
                <small class="text-muted">Leave blank to keep current password</small>
                
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function validatePassword(input) {
            const newPass = document.querySelector('input[name="new_password"]').value;
            if (input.value !== newPass) {
                input.setCustomValidity('Passwords do not match');
            } else {
                input.setCustomValidity('');
            }
        }
    </script>
</body>
</html>