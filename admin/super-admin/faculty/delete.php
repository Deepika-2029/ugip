<?php
// admin/super-admin/faculty/delete.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;

// Delete from admin_users first (foreign key constraint)
mysqli_query($conn, "DELETE FROM admin_users WHERE faculty_id = $id");
// Then delete faculty
mysqli_query($conn, "DELETE FROM faculty WHERE id = $id");

$_SESSION['success'] = "Faculty deleted successfully";
header('Location: index.php');
exit;
?>