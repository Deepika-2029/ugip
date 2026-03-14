<?php
// includes/database.php

/**
 * Get all departments
 */
function getDepartments($status = 'active') {
    global $conn;
    $sql = "SELECT * FROM departments WHERE status = '$status' ORDER BY name";
    return $conn->query($sql);
}

/**
 * Get department by ID
 */
function getDepartment($id) {
    global $conn;
    $sql = "SELECT * FROM departments WHERE id = $id";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

/**
 * Get all faculty
 */
function getFaculty($dept_id = null) {
    global $conn;
    $sql = "SELECT f.*, d.name as department_name 
            FROM faculty f 
            LEFT JOIN departments d ON f.department_id = d.id";
    if ($dept_id) {
        $sql .= " WHERE f.department_id = $dept_id";
    }
    $sql .= " ORDER BY f.name";
    return $conn->query($sql);
}

/**
 * Get faculty by ID
 */
function getFacultyById($id) {
    global $conn;
    $sql = "SELECT f.*, d.name as department_name 
            FROM faculty f 
            LEFT JOIN departments d ON f.department_id = d.id 
            WHERE f.id = $id";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

/**
 * Get all students
 */
function getStudents($dept_id = null, $semester = null) {
    global $conn;
    $sql = "SELECT s.*, d.name as department_name 
            FROM students s 
            LEFT JOIN departments d ON s.department_id = d.id";
    $where = [];
    if ($dept_id) $where[] = "s.department_id = $dept_id";
    if ($semester) $where[] = "s.semester = $semester";
    
    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    $sql .= " ORDER BY s.name";
    return $conn->query($sql);
}

/**
 * Get student by ID
 */
function getStudent($id) {
    global $conn;
    $sql = "SELECT s.*, d.name as department_name 
            FROM students s 
            LEFT JOIN departments d ON s.department_id = d.id 
            WHERE s.id = $id";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

/**
 * Get all notices
 */
function getNotices($dept_id = null, $limit = null) {
    global $conn;
    $sql = "SELECT n.*, d.name as department_name 
            FROM notices n 
            LEFT JOIN departments d ON n.department_id = d.id";
    if ($dept_id) {
        $sql .= " WHERE n.department_id = $dept_id OR n.department_id IS NULL";
    }
    $sql .= " ORDER BY n.date DESC, n.important DESC";
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    return $conn->query($sql);
}

/**
 * Get notice by ID
 */
function getNotice($id) {
    global $conn;
    $sql = "SELECT n.*, d.name as department_name 
            FROM notices n 
            LEFT JOIN departments d ON n.department_id = d.id 
            WHERE n.id = $id";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

/**
 * Get all events
 */
function getEvents($dept_id = null, $status = 'upcoming', $limit = null) {
    global $conn;
    $sql = "SELECT e.*, d.name as department_name 
            FROM events e 
            LEFT JOIN departments d ON e.department_id = d.id";
    $where = [];
    if ($dept_id) {
        $where[] = "(e.department_id = $dept_id OR e.department_id IS NULL)";
    }
    if ($status) {
        $where[] = "e.status = '$status'";
    }
    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    $sql .= " ORDER BY e.event_date ASC";
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    return $conn->query($sql);
}

/**
 * Get event by ID
 */
function getEvent($id) {
    global $conn;
    $sql = "SELECT e.*, d.name as department_name 
            FROM events e 
            LEFT JOIN departments d ON e.department_id = d.id 
            WHERE e.id = $id";
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

/**
 * Dashboard statistics
 */
function getDashboardStats() {
    global $conn;
    $stats = [];
    
    $result = $conn->query("SELECT COUNT(*) as count FROM departments WHERE status='active'");
    $stats['departments'] = $result->fetch_assoc()['count'];
    
    $result = $conn->query("SELECT COUNT(*) as count FROM faculty WHERE status='active'");
    $stats['faculty'] = $result->fetch_assoc()['count'];
    
    $result = $conn->query("SELECT COUNT(*) as count FROM students WHERE status='active'");
    $stats['students'] = $result->fetch_assoc()['count'];
    
    $result = $conn->query("SELECT COUNT(*) as count FROM notices WHERE status='active'");
    $stats['notices'] = $result->fetch_assoc()['count'];
    
    return $stats;
}

/**
 * Search function
 */
function search($query, $type = 'all') {
    global $conn;
    $results = [];
    
    if ($type == 'all' || $type == 'faculty') {
        $sql = "SELECT 'faculty' as type, id, name, email, designation, department_id 
                FROM faculty WHERE name LIKE '%$query%' OR email LIKE '%$query%'";
        $results['faculty'] = $conn->query($sql);
    }
    
    if ($type == 'all' || $type == 'students') {
        $sql = "SELECT 'student' as type, id, name, email, enrollment_no, department_id 
                FROM students WHERE name LIKE '%$query%' OR email LIKE '%$query%' OR enrollment_no LIKE '%$query%'";
        $results['students'] = $conn->query($sql);
    }
    
    if ($type == 'all' || $type == 'notices') {
        $sql = "SELECT 'notice' as type, id, title, description, date 
                FROM notices WHERE title LIKE '%$query%' OR description LIKE '%$query%'";
        $results['notices'] = $conn->query($sql);
    }
    
    return $results;
}
?>