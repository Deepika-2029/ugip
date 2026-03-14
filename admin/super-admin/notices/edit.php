<?php
// admin/super-admin/notices/edit.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;
$result = mysqli_query($conn, "SELECT * FROM notices WHERE id = $id");
$notice = mysqli_fetch_assoc($result);

if (!$notice) {
    header('Location: index.php');
    exit;
}

$page_title = 'Edit Notice';
$depts = mysqli_query($conn, "SELECT id, name FROM departments WHERE status='active'");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $date = $_POST['date'];
    $category = $_POST['category'];
    $department_id = $_POST['department_id'] ?: 'NULL';
    $important = isset($_POST['important']) ? 1 : 0;
    
    $sql = "UPDATE notices SET 
            title='$title', description='$description', date='$date', 
            category='$category', department_id=$department_id, important=$important 
            WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Notice updated successfully";
        header('Location: index.php');
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-edit me-2"></i>Edit Notice</h4>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-12 mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo $notice['title']; ?>" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="5" required><?php echo $notice['description']; ?></textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="<?php echo $notice['date']; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option value="General" <?php echo $notice['category'] == 'General' ? 'selected' : ''; ?>>General</option>
                        <option value="Academic" <?php echo $notice['category'] == 'Academic' ? 'selected' : ''; ?>>Academic</option>
                        <option value="Exam" <?php echo $notice['category'] == 'Exam' ? 'selected' : ''; ?>>Exam</option>
                        <option value="Holiday" <?php echo $notice['category'] == 'Holiday' ? 'selected' : ''; ?>>Holiday</option>
                        <option value="Event" <?php echo $notice['category'] == 'Event' ? 'selected' : ''; ?>>Event</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-select">
                        <option value="">All Departments</option>
                        <?php while($dept = mysqli_fetch_assoc($depts)): ?>
                        <option value="<?php echo $dept['id']; ?>" <?php echo $dept['id'] == $notice['department_id'] ? 'selected' : ''; ?>>
                            <?php echo $dept['name']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="important" class="form-check-input" id="important" <?php echo $notice['important'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="important">Mark as Important</label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Update Notice</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>