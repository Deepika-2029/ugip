<?php
// includes/functions.php

/**
 * Get settings from database
 */
function getSettings() {
    global $conn;
    $sql = "SELECT * FROM settings WHERE id = 1";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return [
        'site_title' => 'UTTARAKHAND GOVERNMENT INSTITUTE OF POLYTECHNIC, NAINITAL (UGIP)',
        'site_description' => 'Empowering minds through technical education excellence',
        'email' => 'info@ugipnainital.ac.in',
        'phone' => '+91-5942-236644',
        'address' => 'Nainital, Uttarakhand'
    ];
}

/**
 * Get setting value by key
 */
function getSetting($key) {
    $settings = getSettings();
    return $settings[$key] ?? '';
}

/**
 * Sanitize input data
 */
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Display success message
 */
function showSuccess($message) {
    return "<div class='alert alert-success alert-dismissible fade show' role='alert'>
            <i class='fas fa-check-circle'></i> $message
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
}

/**
 * Display error message
 */
function showError($message) {
    return "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
            <i class='fas fa-exclamation-circle'></i> $message
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
}

/**
 * Format date
 */
function formatDate($date, $format = 'd M, Y') {
    return date($format, strtotime($date));
}

/**
 * Get time ago
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    $intervals = array(
        31536000 => 'year',
        2592000 => 'month',
        604800 => 'week',
        86400 => 'day',
        3600 => 'hour',
        60 => 'minute',
        1 => 'second'
    );
    
    foreach ($intervals as $seconds => $label) {
        $count = floor($diff / $seconds);
        if ($count > 0) {
            return $count . ' ' . $label . ($count > 1 ? 's' : '') . ' ago';
        }
    }
    return 'just now';
}

/**
 * Log activity
 */
function logActivity($user_id, $action, $description = '') {
    global $conn;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $username = $_SESSION['username'] ?? 'Unknown';
    
    $sql = "INSERT INTO activity_logs (user_id, username, action, description, ip_address, user_agent) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssss", $user_id, $username, $action, $description, $ip, $user_agent);
    $stmt->execute();
}

/**
 * Upload file
 */
function uploadFile($file, $folder = 'general') {
    $target_dir = UPLOAD_PATH . $folder . '/';
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $file_name = time() . '_' . uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $folder . '/' . $file_name;
    }
    return false;
}

/**
 * Generate random string
 */
function generateRandomString($length = 10) {
    return substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, $length);
}

/**
 * Get department name by ID
 */
function getDepartmentName($dept_id) {
    global $conn;
    $result = mysqli_query($conn, "SELECT name FROM departments WHERE id = $dept_id");
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['name'];
    }
    return 'Unknown';
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

/**
 * Get current user
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? '',
        'role' => $_SESSION['role'] ?? '',
        'full_name' => $_SESSION['full_name'] ?? '',
        'department_id' => $_SESSION['department_id'] ?? null,
        'department_name' => $_SESSION['department_name'] ?? null
    ];
}

/**
 * Generate pagination
 */
function pagination($total_pages, $current_page, $url) {
    $html = '<nav><ul class="pagination justify-content-center">';
    
    // Previous button
    if ($current_page > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . ($current_page - 1) . '">Previous</a></li>';
    }
    
    // Page numbers
    for ($i = 1; $i <= $total_pages; $i++) {
        $active = ($i == $current_page) ? 'active' : '';
        $html .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . $url . '?page=' . $i . '">' . $i . '</a></li>';
    }
    
    // Next button
    if ($current_page < $total_pages) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . ($current_page + 1) . '">Next</a></li>';
    }
    
    $html .= '</ul></nav>';
    return $html;
}

?>