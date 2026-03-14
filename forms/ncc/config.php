<?php
// ncc/config.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'ncc_system';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set timezone
date_default_timezone_set('Asia/Kolkata');

// Site configuration
define('SITE_NAME', 'NCC Registration System');
define('UPLOAD_PATH', __DIR__ . '/uploads/ncc/');
define('MAX_FILE_SIZE', 5242880); // 5MB
?>