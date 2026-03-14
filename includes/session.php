<?php
// includes/session.php

class Session {
    
    /**
     * Start session if not started
     */
    public static function init() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Set session variable
     */
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }
    
    /**
     * Get session variable
     */
    public static function get($key) {
        return $_SESSION[$key] ?? null;
    }
    
    /**
     * Check if session variable exists
     */
    public static function has($key) {
        return isset($_SESSION[$key]);
    }
    
    /**
     * Delete session variable
     */
    public static function delete($key) {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    
    /**
     * Destroy all session
     */
    public static function destroy() {
        session_destroy();
    }
    
    /**
     * Set flash message
     */
    public static function setFlash($type, $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
    
    /**
     * Get flash message
     */
    public static function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
    
    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']) && isset($_SESSION['role']);
    }
    
    /**
     * Get current user
     */
    public static function currentUser() {
        if (!self::isLoggedIn()) return null;
        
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
     * Require login
     */
    public static function requireLogin() {
        self::init();
        if (!self::isLoggedIn()) {
            redirect(SITE_URL . 'admin/index.php');
        }
    }
    
    /**
     * Require role
     */
    public static function requireRole($role) {
        self::requireLogin();
        $user_role = $_SESSION['role'] ?? '';
        
        if (is_array($role)) {
            if (!in_array($user_role, $role)) {
                redirect(SITE_URL . 'admin/index.php');
            }
        } else {
            if ($user_role != $role && $user_role != 'super_admin') {
                redirect(SITE_URL . 'admin/index.php');
            }
        }
    }
}
?>