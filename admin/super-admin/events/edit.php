<?php
// admin/super-admin/events/edit.php
require_once '../../../includes/config.php';
require_once '../../includes/auth.php';
requireSuperAdmin();

$id = $_GET['id'] ?? 0;
$result = mysqli_query($conn, "SELECT * FROM events WHERE id = $id");
$event = mysqli_fetch_assoc($result);

if (!$event) {
    header('Location: index.php');
    exit;
}

$page_title = 'Edit Event';
$depts = mysqli_query($conn, "SELECT id, name FROM departments WHERE status='active'");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $event_date = $_POST['event_date'];
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);
    $category = $_POST['category'];
    $department_id = $_POST['department_id'] ?: 'NULL';
    $organizer = mysqli_real_escape_string($conn, $_POST['organizer']);
    $status = $_POST['status'];
    
    $sql = "UPDATE events SET 
            title='$title', description='$description', event_date='$event_date', 
            venue='$venue', category='$category', department_id=$department_id, 
            organizer='$organizer', status='$status' 
            WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Event updated successfully";
        header('Location: index.php');
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-edit me-2"></i>Edit Event</h4>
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
                    <label class="form-label">Event Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo $event['title']; ?>" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required><?php echo $event['description']; ?></textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Event Date</label>
                    <input type="datetime-local" name="event_date" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($event['event_date'])); ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Venue</label>
                    <input type="text" name="venue" class="form-control" value="<?php echo $event['venue']; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option value="seminar" <?php echo $event['category'] == 'seminar' ? 'selected' : ''; ?>>Seminar</option>
                        <option value="workshop" <?php echo $event['category'] == 'workshop' ? 'selected' : ''; ?>>Workshop</option>
                        <option value="conference" <?php echo $event['category'] == 'conference' ? 'selected' : ''; ?>>Conference</option>
                        <option value="cultural" <?php echo $event['category'] == 'cultural' ? 'selected' : ''; ?>>Cultural</option>
                        <option value="sports" <?php echo $event['category'] == 'sports' ? 'selected' : ''; ?>>Sports</option>
                        <option value="other" <?php echo $event['category'] == 'other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-select">
                        <option value="">All Departments</option>
                        <?php while($dept = mysqli_fetch_assoc($depts)): ?>
                        <option value="<?php echo $dept['id']; ?>" <?php echo $dept['id'] == $event['department_id'] ? 'selected' : ''; ?>>
                            <?php echo $dept['name']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Organizer</label>
                    <input type="text" name="organizer" class="form-control" value="<?php echo $event['organizer']; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="upcoming" <?php echo $event['status'] == 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                        <option value="ongoing" <?php echo $event['status'] == 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                        <option value="completed" <?php echo $event['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Update Event</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>