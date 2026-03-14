<?php
// admin/super-admin/users/delete.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;

// Don't allow deleting super admin (id=1)
if ($id != 1) {
    mysqli_query($conn, "DELETE FROM admin_users WHERE id = $id");
    $_SESSION['success'] = "User deleted successfully";
}

header('Location: index.php');
exit;
?>