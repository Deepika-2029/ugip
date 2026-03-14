<?php
// admin/super-admin/students/view.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;
$result = mysqli_query($conn, "SELECT s.*, d.name as department_name FROM students s LEFT JOIN departments d ON s.department_id = d.id WHERE s.id = $id");
$student = mysqli_fetch_assoc($result);

if (!$student) {
    header('Location: index.php');
    exit;
}

$page_title = 'View Student';
include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-eye me-2"></i>View Student</h4>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-header">
        <h5><?php echo $student['name']; ?></h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">Enrollment No</th>
                <td><?php echo $student['enrollment_no']; ?></td>
            </tr>
            <tr>
                <th>Full Name</th>
                <td><?php echo $student['name']; ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $student['email']; ?></td>
            </tr>
            <tr>
                <th>Department</th>
                <td><?php echo $student['department_name']; ?></td>
            </tr>
            <tr>
                <th>Semester</th>
                <td><?php echo $student['semester']; ?></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><?php echo $student['phone']; ?></td>
            </tr>
            <tr>
                <th>Father's Name</th>
                <td><?php echo $student['father_name']; ?></td>
            </tr>
            <tr>
                <th>Mother's Name</th>
                <td><?php echo $student['mother_name']; ?></td>
            </tr>
            <tr>
                <th>Date of Birth</th>
                <td><?php echo $student['dob'] ? date('d M Y', strtotime($student['dob'])) : 'N/A'; ?></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td><?php echo ucfirst($student['gender']); ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo $student['address']; ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-<?php echo $student['status'] == 'active' ? 'success' : 'danger'; ?>">
                        <?php echo ucfirst($student['status']); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <th>Admission Date</th>
                <td><?php echo date('d M Y', strtotime($student['created_at'])); ?></td>
            </tr>
        </table>
        <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn btn-warning">Edit</a>
        <a href="delete.php?id=<?php echo $student['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>