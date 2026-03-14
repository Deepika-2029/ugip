<?php
// admin/includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require login - uses functions.php functions
function requireLogin() {
    if (!isLoggedIn()) {  // isLoggedIn() ab functions.php se aayega
        header('Location: ../index.php');
        exit;
    }
}

// Require super admin
function requireSuperAdmin() {
    requireLogin();
    if ($_SESSION['role'] !== 'super_admin') {
        header('Location: ../dashboard.php');
        exit;
    }
}

// Require department admin
function requireDepartmentAdmin() {
    requireLogin();
    if (!in_array($_SESSION['role'], ['super_admin', 'department_admin'])) {
        header('Location: ../index.php');
        exit;
    }
}

// Require faculty
function requireFaculty() {
    requireLogin();
    if (!in_array($_SESSION['role'], ['super_admin', 'department_admin', 'faculty'])) {
        header('Location: ../index.php');
        exit;
    }
}

// Check permission
function hasPermission($required_role) {
    if (!isLoggedIn()) return false;
    
    if ($_SESSION['role'] == 'super_admin') return true;
    
    if (is_array($required_role)) {
        return in_array($_SESSION['role'], $required_role);
    }
    
    return $_SESSION['role'] == $required_role;
}

// Redirect based on role
function redirectBasedOnRole() {
    $user = getCurrentUser();
    switch ($user['role']) {
        case 'super_admin':
            header('Location: ../super-admin/dashboard.php');
            break;
        case 'department_admin':
            header('Location: ../department/dashboard.php');
            break;
        case 'faculty':
            header('Location: ../faculty/dashboard.php');
            break;
        default:
            header('Location: ../index.php');
    }
    exit;
}

// Get user by ID
function getUserById($user_id) {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM admin_users WHERE id=$user_id");
    return mysqli_fetch_assoc($result);
}
?>