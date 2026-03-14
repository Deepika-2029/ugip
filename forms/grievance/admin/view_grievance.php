<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get grievance
$result = mysqli_query($conn, "SELECT g.*, u.username, u.email FROM grievances g JOIN users u ON g.user_id = u.id WHERE g.id = $id");
if(mysqli_num_rows($result) == 0) {
    header('Location: grievances.php');
    exit();
}
$grievance = mysqli_fetch_assoc($result);

// Update status
if(isset($_POST['update_status'])) {
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE grievances SET status='$status' WHERE id=$id");
    header("Location: view_grievance.php?id=$id");
    exit();
}

// Add comment
if(isset($_POST['add_comment'])) {
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $admin_id = $_SESSION['user_id'];
    mysqli_query($conn, "INSERT INTO comments (grievance_id, user_id, comment) VALUES ($id, $admin_id, '$comment')");
    header("Location: view_grievance.php?id=$id");
    exit();
}

// Get comments
$comments = mysqli_query($conn, "SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.grievance_id = $id ORDER BY c.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Grievance #<?php echo $id; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7fc;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 5px;
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-progress { background: #cce5ff; color: #004085; }
        .status-resolved { background: #d4edda; color: #155724; }
        
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        .meta-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
        .meta-label {
            color: #999;
            font-size: 12px;
        }
        .meta-value {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        .description {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            line-height: 1.6;
        }
        .comment {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .comment-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .comment-author {
            font-weight: bold;
            color: #667eea;
        }
        textarea, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #eee;
            border-radius: 8px;
            margin: 10px 0;
        }
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5a67d8;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .action-btns {
            display: flex;
            gap: 10px;
            margin: 20px 0;
        }
        .action-btns a {
            flex: 1;
            text-align: center;
            padding: 12px;
            background: #17a2b8;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <i class="fas fa-shield-alt"></i> Grievance System
        </div>
        <div>
            <span><?php echo $_SESSION['username']; ?></span>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <!-- Left Column -->
        <div>
            <div class="card">
                <div class="header">
                    <h1>Grievance #<?php echo str_pad($id, 4, '0', STR_PAD_LEFT); ?></h1>
                    <span class="badge status-<?php echo str_replace(' ', '', strtolower($grievance['status'])); ?>">
                        <?php echo $grievance['status']; ?>
                    </span>
                </div>

                <div class="meta-grid">
                    <div class="meta-item">
                        <div class="meta-label">User</div>
                        <div class="meta-value"><?php echo $grievance['username']; ?></div>
                        <div style="font-size: 13px;"><?php echo $grievance['email']; ?></div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Category</div>
                        <div class="meta-value"><?php echo $grievance['category']; ?></div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Priority</div>
                        <div class="meta-value">
                            <span style="color: <?php 
                                echo $grievance['priority'] == 'High' ? '#dc3545' : 
                                    ($grievance['priority'] == 'Medium' ? '#ffc107' : '#28a745'); ?>">
                                <?php echo $grievance['priority']; ?>
                            </span>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Created</div>
                        <div class="meta-value"><?php echo date('d M Y', strtotime($grievance['created_at'])); ?></div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Last Updated</div>
                        <div class="meta-value"><?php echo date('d M Y', strtotime($grievance['updated_at'])); ?></div>
                    </div>
                </div>

                <h3>Description</h3>
                <div class="description">
                    <?php echo nl2br(htmlspecialchars($grievance['description'])); ?>
                </div>

                <h3>Comments (<?php echo mysqli_num_rows($comments); ?>)</h3>
                <?php while($comment = mysqli_fetch_assoc($comments)): ?>
                <div class="comment">
                    <div class="comment-header">
                        <span class="comment-author"><?php echo $comment['username']; ?></span>
                        <span style="color: #999;"><?php echo date('d M Y, h:i A', strtotime($comment['created_at'])); ?></span>
                    </div>
                    <div><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></div>
                </div>
                <?php endwhile; ?>

                <form method="POST">
                    <textarea name="comment" rows="3" placeholder="Write a comment..." required></textarea>
                    <button type="submit" name="add_comment" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Post Comment
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column -->
        <div>
            <div class="card">
                <h3>Update Status</h3>
                <form method="POST">
                    <select name="status">
                        <option value="Pending" <?php echo $grievance['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="In Progress" <?php echo $grievance['status'] == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                        <option value="Resolved" <?php echo $grievance['status'] == 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-primary" style="width: 100%;">
                        Update Status
                    </button>
                </form>
            </div>

            <div class="card">
                <h3>Quick Actions</h3>
                <div class="action-btns">
                    <a href="mailto:<?php echo $grievance['email']; ?>">
                        <i class="fas fa-envelope"></i> Email
                    </a>
                    <a href="edit_grievance.php?id=<?php echo $id; ?>" style="background: #28a745;">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>