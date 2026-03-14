<?php
$conn = mysqli_connect("localhost", "root", "", "college_db");

if (isset($_GET['dept_id'])) {
    $dept_id = $_GET['dept_id'];
    $query = mysqli_query($conn, "SELECT * FROM faculty WHERE department_id = $dept_id ORDER BY name");
    
    echo '<option value="">Select Faculty</option>';
    while ($fac = mysqli_fetch_assoc($query)) {
        echo '<option value="' . $fac['id'] . '">' . htmlspecialchars($fac['name']) . '</option>';
    }
}
?>