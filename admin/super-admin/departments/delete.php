<?php
// admin/super-admin/departments/delete.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;
mysqli_query($conn, "DELETE FROM departments WHERE id = $id");
$_SESSION['success'] = "Department deleted successfully";
header('Location: index.php');
exit;
?>