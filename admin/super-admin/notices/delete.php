<?php
// admin/super-admin/notices/delete.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;
mysqli_query($conn, "DELETE FROM notices WHERE id = $id");
$_SESSION['success'] = "Notice deleted successfully";
header('Location: index.php');
exit;
?>