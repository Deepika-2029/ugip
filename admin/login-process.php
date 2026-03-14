<?php
// admin/login-process.php
session_start();
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    // Check in admin_users table
    $sql = "SELECT * FROM admin_users WHERE username='$username' AND password='$password' AND role='$role' AND status='active'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        
        if ($user['department_id']) {
            $_SESSION['department_id'] = $user['department_id'];
            $dept = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM departments WHERE id=" . $user['department_id']));
            $_SESSION['department_name'] = $dept['name'];
        }
        
        // Update last login
        mysqli_query($conn, "UPDATE admin_users SET last_login=NOW() WHERE id=" . $user['id']);
        
        // Redirect based on role
        switch ($user['role']) {
            case 'super_admin': 
                header('Location: super-admin/dashboard.php'); 
                break;
            case 'department_admin': 
                header('Location: department/dashboard.php'); 
                break;
            case 'faculty': 
                header('Location: faculty/dashboard.php'); 
                break;
            default:
                header('Location: index.php');
        }
        exit;
    } else {
        header('Location: index.php?error=invalid');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>