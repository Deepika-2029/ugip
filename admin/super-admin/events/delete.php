<?php
// admin/super-admin/events/delete.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;
mysqli_query($conn, "DELETE FROM events WHERE id = $id");
$_SESSION['success'] = "Event deleted successfully";
header('Location: index.php');
exit;
?>