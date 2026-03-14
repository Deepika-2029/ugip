<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "college_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle Add Event
if (isset($_POST['add_event'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);
    $category = $_POST['category'];
    $department_id = $_POST['department_id'] ?: 'NULL';
    $organizer = mysqli_real_escape_string($conn, $_POST['organizer']);
    $contact_email = mysqli_real_escape_string($conn, $_POST['contact_email']);
    $contact_phone = mysqli_real_escape_string($conn, $_POST['contact_phone']);
    $max_participants = $_POST['max_participants'] ?: 'NULL';
    $registration_deadline = $_POST['registration_deadline'] ?: 'NULL';
    $status = $_POST['status'];
    $featured = isset($_POST['featured']) ? 1 : 0;
    $banner_image = '';
    
    // Handle image upload
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
        $target_dir = "../../../assets/images/events/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = time() . '_' . basename($_FILES['banner_image']['name']);
        $target_file = $target_dir . $image_name;
        if (move_uploaded_file($_FILES['banner_image']['tmp_name'], $target_file)) {
            $banner_image = $image_name;
        }
    }
    
    $query = "INSERT INTO events (title, description, event_date, event_time, venue, category, department_id, 
              organizer, contact_email, contact_phone, max_participants, registration_deadline, status, featured, banner_image) 
              VALUES ('$title', '$description', '$event_date', '$event_time', '$venue', '$category', $department_id, 
              '$organizer', '$contact_email', '$contact_phone', $max_participants, $registration_deadline, '$status', $featured, '$banner_image')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Event added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle Edit Event
if (isset($_POST['edit_event'])) {
    $id = $_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);
    $category = $_POST['category'];
    $department_id = $_POST['department_id'] ?: 'NULL';
    $organizer = mysqli_real_escape_string($conn, $_POST['organizer']);
    $contact_email = mysqli_real_escape_string($conn, $_POST['contact_email']);
    $contact_phone = mysqli_real_escape_string($conn, $_POST['contact_phone']);
    $max_participants = $_POST['max_participants'] ?: 'NULL';
    $registration_deadline = $_POST['registration_deadline'] ?: 'NULL';
    $status = $_POST['status'];
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    // Handle image upload
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
        $target_dir = "../../../assets/images/events/";
        $image_name = time() . '_' . basename($_FILES['banner_image']['name']);
        $target_file = $target_dir . $image_name;
        if (move_uploaded_file($_FILES['banner_image']['tmp_name'], $target_file)) {
            $banner_image = $image_name;
            $query = "UPDATE events SET banner_image='$banner_image' WHERE id=$id";
            mysqli_query($conn, $query);
        }
    }
    
    $query = "UPDATE events SET 
              title='$title', description='$description', event_date='$event_date', event_time='$event_time', 
              venue='$venue', category='$category', department_id=$department_id, organizer='$organizer', 
              contact_email='$contact_email', contact_phone='$contact_phone', max_participants=$max_participants, 
              registration_deadline=$registration_deadline, status='$status', featured=$featured 
              WHERE id=$id";
    
    if (mysqli_query($conn, $query)) {
        $success = "Event updated successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Handle Delete Event
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Delete banner image
    $img_query = mysqli_query($conn, "SELECT banner_image FROM events WHERE id=$id");
    $img = mysqli_fetch_assoc($img_query);
    if ($img['banner_image'] && file_exists("../../../assets/images/events/" . $img['banner_image'])) {
        unlink("../../../assets/images/events/" . $img['banner_image']);
    }
    
    $query = "DELETE FROM events WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        $success = "Event deleted successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Get event for editing
$edit_event = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM events WHERE id=$id");
    $edit_event = mysqli_fetch_assoc($result);
}

// Toggle Featured Status
if (isset($_GET['toggle_featured'])) {
    $id = $_GET['toggle_featured'];
    $current = $_GET['current'];
    $new = $current == 1 ? 0 : 1;
    mysqli_query($conn, "UPDATE events SET featured=$new WHERE id=$id");
    header("Location: events.php");
    exit();
}

// Fetch all events with department names
$events_query = "SELECT e.*, d.name as department_name,
                (SELECT COUNT(*) FROM event_registrations WHERE event_id = e.id) as registered_count
                FROM events e 
                LEFT JOIN departments d ON e.department_id = d.id 
                ORDER BY 
                    CASE 
                        WHEN e.status = 'ongoing' THEN 1
                        WHEN e.status = 'upcoming' THEN 2
                        ELSE 3
                    END,
                    e.event_date ASC";
$events_result = mysqli_query($conn, $events_query);

// Fetch departments for dropdown
$depts_query = mysqli_query($conn, "SELECT * FROM departments ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management - UGIP Admin</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <!-- Flatpickr for date/time picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }
        
        /* Professional Header */
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px 30px;
            color: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .admin-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 28px;
        }
        
        .admin-header p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            padding: 30px;
            margin-top: -20px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s ease;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.15);
            border-color: #667eea;
        }
        
        .stat-info h4 {
            color: #666;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .stat-info .number {
            color: #333;
            font-size: 32px;
            font-weight: 700;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
        }
        
        /* Main Container */
        .main-container {
            padding: 0 30px 30px;
        }
        
        /* Action Bar */
        .action-bar {
            background: white;
            padding: 20px 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #eee;
        }
        
        .action-bar h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }
        
        .add-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        /* Table Container */
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid #eee;
        }
        
        .event-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .event-table thead th {
            background: #f8faff;
            padding: 15px;
            font-weight: 600;
            color: #444;
            border-bottom: 2px solid #e0e0e0;
            font-size: 14px;
        }
        
        .event-table tbody td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #555;
            vertical-align: middle;
        }
        
        .event-table tbody tr:hover {
            background: #f8faff;
        }
        
        /* Event Title with Image */
        .event-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .event-thumb {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }
        
        .event-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .event-details {
            flex: 1;
        }
        
        .event-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }
        
        .event-meta {
            font-size: 12px;
            color: #999;
            display: flex;
            gap: 10px;
        }
        
        .event-meta i {
            margin-right: 3px;
        }
        
        /* Category Badges */
        .category-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        
        .category-academic { background: #e3f2fd; color: #1976d2; }
        .category-cultural { background: #f3e5f5; color: #7b1fa2; }
        .category-sports { background: #e8f5e9; color: #388e3c; }
        .category-workshop { background: #fff3e0; color: #f57c00; }
        .category-seminar { background: #ffebee; color: #c62828; }
        .category-other { background: #efebe9; color: #5d4037; }
        
        /* Status Badges */
        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }
        
        .status-upcoming { background: #e3f2fd; color: #1976d2; }
        .status-ongoing { background: #e8f5e9; color: #388e3c; }
        .status-completed { background: #efebe9; color: #5d4037; }
        .status-cancelled { background: #ffebee; color: #c62828; }
        
        /* Featured Badge */
        .featured-badge {
            background: #ffd700;
            color: #333;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 5px;
        }
        
        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 8px;
        }
        
        .action-btn {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 16px;
        }
        
        .btn-view {
            background: #eef2ff;
            color: #667eea;
        }
        
        .btn-edit {
            background: #fff3cd;
            color: #ffc107;
        }
        
        .btn-delete {
            background: #f8d7da;
            color: #dc3545;
        }
        
        .btn-featured {
            background: #fff3e0;
            color: #f57c00;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
        }
        
        /* Modal Styles */
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px 25px;
        }
        
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
        
        .modal-body {
            padding: 25px;
            max-height: 70vh;
            overflow-y: auto;
        }
        
        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #eee;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #444;
            font-size: 14px;
        }
        
        .form-control, .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: none;
            font-weight: 500;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: #388e3c;
            border-left: 4px solid #388e3c;
        }
        
        .alert-danger {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }
        
        /* Quick Stats in Modal */
        .quick-stats {
            background: #f8faff;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        
        .quick-stat-item {
            text-align: center;
        }
        
        .quick-stat-item .label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .quick-stat-item .value {
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
        }
        
        /* Registration Progress */
        .registration-progress {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .progress {
            flex: 1;
            height: 8px;
            border-radius: 10px;
        }
        
        .progress-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
                padding: 20px;
            }
            
            .action-bar {
                flex-direction: column;
                gap: 15px;
            }
            
            .event-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="admin-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2><i class="fas fa-calendar-alt me-2"></i> Event Management</h2>
                <p>Manage all institute events, workshops, and seminars</p>
            </div>
            <div>
                <a href="../dashboard.php" class="btn btn-light">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
    
    <!-- Stats Grid -->
    <?php
    $upcoming = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM events WHERE status='upcoming'"))['count'];
    $ongoing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM events WHERE status='ongoing'"))['count'];
    $completed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM events WHERE status='completed'"))['count'];
    $total_registrations = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM event_registrations"))['count'];
    ?>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-info">
                <h4>Total Events</h4>
                <div class="number"><?php echo mysqli_num_rows($events_result); ?></div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <h4>Upcoming</h4>
                <div class="number"><?php echo $upcoming; ?></div>
            </div>
            <div class="stat-icon" style="background: #1976d2;">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <h4>Ongoing</h4>
                <div class="number"><?php echo $ongoing; ?></div>
            </div>
            <div class="stat-icon" style="background: #388e3c;">
                <i class="fas fa-play"></i>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <h4>Completed</h4>
                <div class="number"><?php echo $completed; ?></div>
            </div>
            <div class="stat-icon" style="background: #5d4037;">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <h4>Registrations</h4>
                <div class="number"><?php echo $total_registrations; ?></div>
            </div>
            <div class="stat-icon" style="background: #f57c00;">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>
    
    <!-- Main Container -->
    <div class="main-container">
        <!-- Alert Messages -->
        <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
        </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <!-- Action Bar -->
        <div class="action-bar">
            <h3><i class="fas fa-calendar-alt me-2" style="color: #667eea;"></i> Events List</h3>
            <button class="add-btn" data-bs-toggle="modal" data-bs-target="#addEventModal">
                <i class="fas fa-plus"></i> Create New Event
            </button>
        </div>
        
        <!-- Events Table -->
        <div class="table-container">
            <table class="event-table" id="eventsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Event Details</th>
                        <th>Date & Time</th>
                        <th>Venue</th>
                        <th>Category</th>
                        <th>Department</th>
                        <th>Registrations</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    mysqli_data_seek($events_result, 0);
                    while ($event = mysqli_fetch_assoc($events_result)): 
                        $registration_percentage = ($event['max_participants'] > 0) ? 
                            round(($event['registered_count'] / $event['max_participants']) * 100) : 0;
                    ?>
                    <tr>
                        <td>#<?php echo $event['id']; ?></td>
                        <td>
                            <div class="event-info">
                                <div class="event-thumb">
                                    <?php if ($event['banner_image'] && file_exists("../../../assets/images/events/" . $event['banner_image'])): ?>
                                        <img src="../../../assets/images/events/<?php echo $event['banner_image']; ?>" alt="Event">
                                    <?php else: ?>
                                        <i class="fas fa-calendar-alt"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="event-details">
                                    <div class="event-title">
                                        <?php echo htmlspecialchars($event['title']); ?>
                                        <?php if ($event['featured']): ?>
                                            <span class="featured-badge"><i class="fas fa-star"></i> Featured</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="event-meta">
                                        <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($event['organizer']); ?></span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div><i class="fas fa-calendar me-1 text-primary"></i> <?php echo date('d M Y', strtotime($event['event_date'])); ?></div>
                            <small><i class="fas fa-clock me-1 text-warning"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($event['venue']); ?></td>
                        <td>
                            <span class="category-badge category-<?php echo $event['category']; ?>">
                                <?php echo ucfirst($event['category']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($event['department_name']): ?>
                                <span class="badge bg-info"><?php echo $event['department_name']; ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary">All</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="registration-progress">
                                <span><?php echo $event['registered_count']; ?>/<?php echo $event['max_participants'] ?: '∞'; ?></span>
                                <?php if ($event['max_participants'] > 0): ?>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: <?php echo $registration_percentage; ?>%"></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $event['status']; ?>">
                                <?php echo ucfirst($event['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="view.php?id=<?php echo $event['id']; ?>" class="action-btn btn-view" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="registrations.php?event_id=<?php echo $event['id']; ?>" class="action-btn btn-info" title="View Registrations" style="background: #d1e7ff; color: #0d6efd;">
                                    <i class="fas fa-users"></i>
                                </a>
                                <a href="?toggle_featured=<?php echo $event['id']; ?>&current=<?php echo $event['featured']; ?>" class="action-btn btn-featured" title="<?php echo $event['featured'] ? 'Remove Featured' : 'Mark Featured'; ?>">
                                    <i class="fas fa-star"></i>
                                </a>
                                <a href="?edit=<?php echo $event['id']; ?>" class="action-btn btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $event['id']; ?>" class="action-btn btn-delete" onclick="confirmDelete(event, <?php echo $event['id']; ?>)" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Add Event Modal -->
    <div class="modal fade" id="addEventModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> Create New Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Event Title *</label>
                                    <input type="text" name="title" class="form-control" required placeholder="e.g., Tech Fest 2025">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Category *</label>
                                    <select name="category" class="form-select" required>
                                        <option value="academic">Academic</option>
                                        <option value="cultural">Cultural</option>
                                        <option value="sports">Sports</option>
                                        <option value="workshop">Workshop</option>
                                        <option value="seminar">Seminar</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Description *</label>
                            <textarea name="description" class="form-control" required placeholder="Event description..."></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Event Date *</label>
                                    <input type="date" name="event_date" class="form-control date-picker" required min="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Event Time *</label>
                                    <input type="time" name="event_time" class="form-control time-picker" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Venue *</label>
                                    <input type="text" name="venue" class="form-control" required placeholder="Main Auditorium">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Organizer *</label>
                                    <input type="text" name="organizer" class="form-control" required placeholder="Dr. Name / Department">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Contact Email</label>
                                    <input type="email" name="contact_email" class="form-control" placeholder="contact@event.com">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Contact Phone</label>
                                    <input type="text" name="contact_phone" class="form-control" placeholder="+91 1234567890">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Department</label>
                                    <select name="department_id" class="form-select">
                                        <option value="">All Departments</option>
                                        <?php while($dept = mysqli_fetch_assoc($depts_query)): ?>
                                            <option value="<?php echo $dept['id']; ?>"><?php echo $dept['name']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Max Participants</label>
                                    <input type="number" name="max_participants" class="form-control" placeholder="100 (Leave empty for unlimited)">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Registration Deadline</label>
                                    <input type="date" name="registration_deadline" class="form-control date-picker">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status *</label>
                                    <select name="status" class="form-select" required>
                                        <option value="upcoming">Upcoming</option>
                                        <option value="ongoing">Ongoing</option>
                                        <option value="completed">Completed</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Banner Image</label>
                                    <input type="file" name="banner_image" class="form-control" accept="image/*">
                                    <small class="text-muted">Recommended size: 1200x600px</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input type="checkbox" name="featured" class="form-check-input" id="featuredCheck">
                            <label class="form-check-label" for="featuredCheck">Mark as Featured Event</label>
                        </div>
                        
                        <!-- Quick Stats Preview -->
                        <div class="quick-stats">
                            <div class="quick-stat-item">
                                <div class="label">Registrations</div>
                                <div class="value">0</div>
                            </div>
                            <div class="quick-stat-item">
                                <div class="label">Capacity</div>
                                <div class="value">∞</div>
                            </div>
                            <div class="quick-stat-item">
                                <div class="label">Days Left</div>
                                <div class="value">-</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_event" class="btn btn-primary">Create Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Edit Event Modal -->
    <?php if ($edit_event): ?>
    <div class="modal fade" id="editEventModal" tabindex="-1" style="display: block;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i> Edit Event</h5>
                    <a href="events.php" class="btn-close"></a>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $edit_event['id']; ?>">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Event Title *</label>
                                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($edit_event['title']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Category *</label>
                                    <select name="category" class="form-select" required>
                                        <option value="academic" <?php echo $edit_event['category'] == 'academic' ? 'selected' : ''; ?>>Academic</option>
                                        <option value="cultural" <?php echo $edit_event['category'] == 'cultural' ? 'selected' : ''; ?>>Cultural</option>
                                        <option value="sports" <?php echo $edit_event['category'] == 'sports' ? 'selected' : ''; ?>>Sports</option>
                                        <option value="workshop" <?php echo $edit_event['category'] == 'workshop' ? 'selected' : ''; ?>>Workshop</option>
                                        <option value="seminar" <?php echo $edit_event['category'] == 'seminar' ? 'selected' : ''; ?>>Seminar</option>
                                        <option value="other" <?php echo $edit_event['category'] == 'other' ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Description *</label>
                            <textarea name="description" class="form-control" required><?php echo htmlspecialchars($edit_event['description']); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Event Date *</label>
                                    <input type="date" name="event_date" class="form-control" value="<?php echo $edit_event['event_date']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Event Time *</label>
                                    <input type="time" name="event_time" class="form-control" value="<?php echo $edit_event['event_time']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Venue *</label>
                                    <input type="text" name="venue" class="form-control" value="<?php echo htmlspecialchars($edit_event['venue']); ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Organizer *</label>
                                    <input type="text" name="organizer" class="form-control" value="<?php echo htmlspecialchars($edit_event['organizer']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Contact Email</label>
                                    <input type="email" name="contact_email" class="form-control" value="<?php echo $edit_event['contact_email']; ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Contact Phone</label>
                                    <input type="text" name="contact_phone" class="form-control" value="<?php echo $edit_event['contact_phone']; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Department</label>
                                    <select name="department_id" class="form-select">
                                        <option value="">All Departments</option>
                                        <?php 
                                        mysqli_data_seek($depts_query, 0);
                                        while($dept = mysqli_fetch_assoc($depts_query)): 
                                        ?>
                                            <option value="<?php echo $dept['id']; ?>" <?php echo $edit_event['department_id'] == $dept['id'] ? 'selected' : ''; ?>>
                                                <?php echo $dept['name']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Max Participants</label>
                                    <input type="number" name="max_participants" class="form-control" value="<?php echo $edit_event['max_participants']; ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Registration Deadline</label>
                                    <input type="date" name="registration_deadline" class="form-control" value="<?php echo $edit_event['registration_deadline']; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status *</label>
                                    <select name="status" class="form-select" required>
                                        <option value="upcoming" <?php echo $edit_event['status'] == 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                        <option value="ongoing" <?php echo $edit_event['status'] == 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                                        <option value="completed" <?php echo $edit_event['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo $edit_event['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Banner Image</label>
                                    <input type="file" name="banner_image" class="form-control" accept="image/*">
                                    <?php if ($edit_event['banner_image']): ?>
                                        <small class="text-muted">Current: <?php echo $edit_event['banner_image']; ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input type="checkbox" name="featured" class="form-check-input" id="featuredCheck" <?php echo $edit_event['featured'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="featuredCheck">Mark as Featured Event</label>
                        </div>
                        
                        <!-- Current Stats -->
                        <?php
                        $registrations = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM event_registrations WHERE event_id = " . $edit_event['id']))['count'];
                        ?>
                        <div class="quick-stats">
                            <div class="quick-stat-item">
                                <div class="label">Registrations</div>
                                <div class="value"><?php echo $registrations; ?></div>
                            </div>
                            <div class="quick-stat-item">
                                <div class="label">Capacity</div>
                                <div class="value"><?php echo $edit_event['max_participants'] ?: '∞'; ?></div>
                            </div>
                            <div class="quick-stat-item">
                                <div class="label">Days Left</div>
                                <div class="value">
                                    <?php 
                                    if ($edit_event['status'] == 'upcoming') {
                                        $days = (strtotime($edit_event['event_date']) - time()) / (60 * 60 * 24);
                                        echo round($days);
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="events.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" name="edit_event" class="btn btn-primary">Update Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <script>
        // Initialize DataTable
        $(document).ready(function() {
            $('#eventsTable').DataTable({
                pageLength: 10,
                order: [[2, 'asc']],
                language: {
                    search: "<i class='fas fa-search'></i> Search:",
                    lengthMenu: "Show _MENU_ events",
                    info: "Showing _START_ to _END_ of _TOTAL_ events",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "<i class='fas fa-chevron-right'></i>",
                        previous: "<i class='fas fa-chevron-left'></i>"
                    }
                }
            });
            
            // Initialize date pickers
            flatpickr(".date-picker", {
                dateFormat: "Y-m-d",
                minDate: "today"
            });
            
            flatpickr(".time-picker", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true
            });
        });
        
        // Confirm Delete
        function confirmDelete(event, id) {
            event.preventDefault();
            Swal.fire({
                title: 'Delete Event?',
                text: "This will also delete all registrations for this event!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '?delete=' + id;
                }
            });
        }
        
        // Show success message
        <?php if (isset($success)): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?php echo $success; ?>',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
        <?php endif; ?>
        
        // Show error message
        <?php if (isset($error)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?php echo $error; ?>',
            confirmButtonColor: '#667eea'
        });
        <?php endif; ?>
        
        // Auto-hide alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>