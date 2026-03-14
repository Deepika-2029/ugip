<?php
// admin/super-admin/students/delete.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;
mysqli_query($conn, "DELETE FROM students WHERE id = $id");
$_SESSION['success'] = "Student deleted successfully";
header('Location: index.php');
exit;
?>