<?php
// admin/faculty/dashboard.php
require_once '../../includes/config.php';
require_once '../includes/auth.php';
requireFaculty();

$user = getCurrentUser();
$faculty_id = $user['faculty_id'];

// Get faculty details
$faculty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM faculty WHERE id=$faculty_id"));

// Get department notices
$notices = mysqli_query($conn, "SELECT * FROM notices WHERE department_id={$faculty['department_id']} OR department_id IS NULL ORDER BY date DESC LIMIT 5");

// Get department events
$events = mysqli_query($conn, "SELECT * FROM events WHERE department_id={$faculty['department_id']} OR department_id IS NULL AND status='upcoming' ORDER BY event_date ASC LIMIT 5");

// Get statistics
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM notices WHERE department_id={$faculty['department_id']} OR department_id IS NULL");
$stats['notices'] = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM events WHERE department_id={$faculty['department_id']} OR department_id IS NULL");
$stats['events'] = mysqli_fetch_assoc($result)['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard - <?php echo $faculty['name']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            position: fixed;
            height: 100vh;
            padding: 25px 20px;
            overflow-y: auto;
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar h4 {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 25px;
            font-size: 1.3rem;
        }
        
        .sidebar h4 i {
            margin-right: 10px;
            font-size: 1.8rem;
        }
        
        .sidebar a {
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.8);
            padding: 12px 15px;
            text-decoration: none;
            margin: 5px 0;
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .sidebar a i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 25px;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.2);
            color: white;
            transform: translateX(5px);
        }
        
        .main-content {
            margin-left: 280px;
            padding: 25px;
        }
        
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h3 {
            margin: 0;
            color: #333;
            font-weight: 600;
        }
        
        .header h3 i {
            color: #4facfe;
            margin-right: 10px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info span {
            color: #666;
        }
        
        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        
        .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #4facfe, #00f2fe);
        }
        
        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 50px;
            margin-right: 25px;
            box-shadow: 0 10px 20px rgba(79, 172, 254, 0.3);
        }
        
        .profile-info h4 {
            margin: 0 0 10px;
            font-size: 1.8rem;
            color: #333;
        }
        
        .profile-info p {
            margin: 5px 0;
            color: #666;
        }
        
        .profile-info p i {
            margin-right: 10px;
            color: #4facfe;
            width: 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 30px;
            color: white;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .stat-details h3 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            color: #333;
        }
        
        .stat-details p {
            margin: 5px 0 0;
            color: #666;
        }
        
        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .card-header h5 {
            margin: 0;
            font-weight: 600;
            color: #333;
        }
        
        .card-header h5 i {
            margin-right: 8px;
            color: #4facfe;
        }
        
        .notice-item {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s;
        }
        
        .notice-item:last-child {
            border-bottom: none;
        }
        
        .notice-item:hover {
            background: #f8f9fa;
        }
        
        .notice-item h6 {
            margin: 0 0 5px;
            color: #333;
            font-weight: 600;
        }
        
        .notice-item p {
            margin: 0;
            color: #666;
            font-size: 0.9rem;
        }
        
        .notice-meta {
            display: flex;
            gap: 15px;
            margin-top: 8px;
            font-size: 0.8rem;
            color: #999;
        }
        
        .notice-meta i {
            margin-right: 3px;
        }
        
        .important {
            border-left: 3px solid #dc3545;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                display: none;
            }
            .main-content {
                margin-left: 0;
            }
            .row {
                grid-template-columns: 1fr;
            }
            .profile-card {
                flex-direction: column;
                text-align: center;
            }
            .profile-img {
                margin-right: 0;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4><i class="bi bi-people"></i> Faculty Panel</h4>
        <a href="dashboard.php" class="active"><i class="bi bi-house-door"></i> Dashboard</a>
        <a href="profile.php"><i class="bi bi-person"></i> Profile</a>
        <a href="../logout.php" style="margin-top: 50px;"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h3><i class="bi bi-person-circle"></i> Faculty Dashboard</h3>
            <div class="user-info">
                <span><i class="bi bi-building"></i> <?php echo $user['department_name']; ?></span>
                <span class="badge bg-info">Faculty</span>
            </div>
        </div>
        
        <div class="profile-card">
            <div class="profile-img">
                <i class="bi bi-person-circle"></i>
            </div>
            <div class="profile-info">
                <h4><?php echo $faculty['name']; ?></h4>
                <p><i class="bi bi-person-badge"></i> Faculty ID: <?php echo $faculty['faculty_id']; ?></p>
                <p><i class="bi bi-briefcase"></i> <?php echo $faculty['designation']; ?> | <?php echo $faculty['qualification']; ?></p>
                <p><i class="bi bi-clock-history"></i> Experience: <?php echo $faculty['experience']; ?></p>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-megaphone"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $stats['notices']; ?></h3>
                    <p>Total Notices</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <div class="stat-details">
                    <h3><?php echo $stats['events']; ?></h3>
                    <p>Upcoming Events</p>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-megaphone"></i> Recent Notices</h5>
                    <span class="badge bg-primary">New</span>
                </div>
                <div class="card-body">
                    <?php if(mysqli_num_rows($notices) > 0): ?>
                        <?php while($notice = mysqli_fetch_assoc($notices)): ?>
                        <div class="notice-item <?php echo $notice['important'] ? 'important' : ''; ?>">
                            <h6>
                                <?php echo $notice['title']; ?>
                                <?php if($notice['important']): ?>
                                    <span class="badge bg-danger ms-2">Important</span>
                                <?php endif; ?>
                            </h6>
                            <p><?php echo substr($notice['description'], 0, 100); ?>...</p>
                            <div class="notice-meta">
                                <span><i class="bi bi-calendar"></i> <?php echo date('d M Y', strtotime($notice['date'])); ?></span>
                                <span><i class="bi bi-tag"></i> <?php echo $notice['category']; ?></span>
                                <?php if($notice['file_name']): ?>
                                    <span><i class="bi bi-paperclip"></i> Attachment</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">No notices available</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-calendar-event"></i> Upcoming Events</h5>
                    <span class="badge bg-success">Live</span>
                </div>
                <div class="card-body">
                    <?php if(mysqli_num_rows($events) > 0): ?>
                        <?php while($event = mysqli_fetch_assoc($events)): ?>
                        <div class="notice-item">
                            <h6><?php echo $event['title']; ?></h6>
                            <p><?php echo substr($event['description'], 0, 100); ?>...</p>
                            <div class="notice-meta">
                                <span><i class="bi bi-calendar"></i> <?php echo date('d M Y', strtotime($event['event_date'])); ?></span>
                                <span><i class="bi bi-geo-alt"></i> <?php echo $event['venue']; ?></span>
                                <span><i class="bi bi-tag"></i> <?php echo $event['category']; ?></span>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">No upcoming events</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>