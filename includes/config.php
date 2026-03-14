<?php
// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ugip_college');

// Site Configuration
define('SITE_URL', 'http://localhost/ugip-college/');
define('SITE_NAME', 'Uttarakhand Government Institute of Polytechnic, Nainital');
define('SITE_SHORT_NAME', 'UGIP');
define('SITE_TAGLINE', 'Empowering minds through technical education');

// Paths
define('ROOT_PATH', dirname(__DIR__) . '/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');
define('ADMIN_PATH', ROOT_PATH . 'admin/');
define('UPLOAD_PATH', ROOT_PATH . 'uploads/');
define('UPLOAD_URL', SITE_URL . 'uploads/');

// Database Connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Database Error: " . $e->getMessage());
}

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Include core functions
require_once INCLUDES_PATH . 'functions.php';
require_once INCLUDES_PATH . 'database.php';
?>s