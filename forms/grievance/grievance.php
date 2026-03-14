<?php
require_once 'config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    
    // File upload handling
    $file_path = '';
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
        $clean_name = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', pathinfo($_FILES['attachment']['name'], PATHINFO_FILENAME));
        $file_name = $clean_name . '.' . $file_extension;
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
            $file_path = $target_file;
        }
    }
    
    // First check if user exists, if not create new user
    $check_user = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check_user) > 0) {
        $user = mysqli_fetch_assoc($check_user);
        $user_id = $user['id'];
    } else {
        // Create new user
        $default_pass = password_hash('user123', PASSWORD_DEFAULT);
        mysqli_query($conn, "INSERT INTO users (username, password, email, phone, role) VALUES ('$name', '$default_pass', '$email', '$phone', 'user')");
        $user_id = mysqli_insert_id($conn);
    }
    
    $sql = "INSERT INTO grievances (user_id, title, description, category, priority, file_path) 
            VALUES ('$user_id', '$title', '$description', '$category', '$priority', '$file_path')";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Your grievance has been submitted successfully! Reference ID: #" . mysqli_insert_id($conn);
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> | Submit Grievance</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }
        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo i {
            font-size: 28px;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .nav-links a:hover {
            background: rgba(255,255,255,0.2);
        }
        .nav-links .admin-btn {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
        }
        /* Container */
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        /* Header */
        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .page-header h1 {
            font-size: 36px;
            color: #333;
            margin-bottom: 10px;
        }
        .page-header p {
            color: #666;
            font-size: 16px;
        }
        .page-header i {
            color: #667eea;
            margin-right: 5px;
        }
        /* Form Card */
        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .form-header h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .form-header p {
            opacity: 0.9;
            font-size: 14px;
        }
        .form-body {
            padding: 40px;
        }
        /* Grid Layout */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .full-width {
            grid-column: span 2;
        }
        /* Form Groups */
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 14px;
        }
        label i {
            color: #667eea;
            margin-right: 5px;
        }
        .input-group {
            position: relative;
        }
        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }
        textarea {
            padding: 12px 15px;
            min-height: 120px;
            resize: vertical;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        /* File Upload */
        .file-upload {
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .file-upload:hover {
            border-color: #667eea;
            background: #f8f9fa;
        }
        .file-upload i {
            font-size: 40px;
            color: #667eea;
            margin-bottom: 10px;
        }
        .file-upload p {
            color: #666;
            font-size: 14px;
        }
        .file-upload small {
            color: #999;
            font-size: 12px;
        }
        #file-name {
            margin-top: 10px;
            color: #667eea;
            font-size: 14px;
        }
        /* Submit Button */
        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 16px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        /* Alerts */
        .alert {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .alert i {
            font-size: 24px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        /* Footer */
        .footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #666;
            border-top: 1px solid #ddd;
        }
        .footer i {
            color: #667eea;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .full-width {
                grid-column: span 1;
            }
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-shield-alt"></i>
            <span><?php echo SITE_NAME; ?></span>
        </div>
        <div class="nav-links">
            <a href="grievance.php"><i class="fas fa-home"></i> Home</a>
            <a href="track.php"><i class="fas fa-search"></i> Track Grievance</a>
            <a href="admin/login.php" class="admin-btn"><i class="fas fa-lock"></i> Admin Login</a>
        </div>
    </nav>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-edit"></i> Submit Your Grievance</h1>
            <p>Please provide your details and describe your issue below. We'll get back to you within 24-48 hours.</p>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Success!</strong> <?php echo $success; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Error!</strong> <?php echo $error; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-file-alt"></i> Grievance Form</h2>
                <p>All fields marked with * are required</p>
            </div>
            <div class="form-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-grid">
                        <!-- Personal Details -->
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Full Name *</label>
                            <div class="input-group">
                                <i class="fas fa-user"></i>
                                <input type="text" name="name" placeholder="Enter your full name" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email *</label>
                            <div class="input-group">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" placeholder="your@email.com" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Phone Number</label>
                            <div class="input-group">
                                <i class="fas fa-phone"></i>
                                <input type="tel" name="phone" placeholder="+91 98765 43210">
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Title *</label>
                            <div class="input-group">
                                <i class="fas fa-tag"></i>
                                <input type="text" name="title" placeholder="Brief title of your grievance" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-folder"></i> Category *</label>
                            <div class="input-group">
                                <i class="fas fa-folder"></i>
                                <select name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="Academic">📚 Academic</option>
                                    <option value="Administrative">📋 Administrative</option>
                                    <option value="Infrastructure">🏛️ Infrastructure</option>
                                    <option value="Examination">📝 Examination</option>
                                    <option value="Hostel">🏠 Hostel</option>
                                    <option value="Library">📖 Library</option>
                                    <option value="Other">⚡ Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-exclamation-triangle"></i> Priority *</label>
                            <div class="input-group">
                                <i class="fas fa-exclamation-triangle"></i>
                                <select name="priority" required>
                                    <option value="Low">🟢 Low</option>
                                    <option value="Medium" selected>🟡 Medium</option>
                                    <option value="High">🟠 High</option>
                                    <option value="Urgent">🔴 Urgent</option>
                                </select>
                            </div>
                        </div>

                        <!-- Description - Full Width -->
                        <div class="full-width">
                            <div class="form-group">
                                <label><i class="fas fa-align-left"></i> Description *</label>
                                <textarea name="description" placeholder="Please describe your grievance in detail..." required></textarea>
                            </div>
                        </div>

                        <!-- File Upload - Full Width -->
                        <div class="full-width">
                            <div class="form-group">
                                <label><i class="fas fa-paperclip"></i> Attachment (Optional)</label>
                                <div class="file-upload" onclick="document.getElementById('file-input').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Click to upload or drag and drop</p>
                                    <small>PDF, DOC, DOCX, JPG, PNG (Max 5MB)</small>
                                    <div id="file-name"></div>
                                </div>
                                <input type="file" id="file-input" name="attachment" style="display: none;" 
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                       onchange="document.getElementById('file-name').innerHTML = '<i class=\'fas fa-check\'></i> ' + this.files[0].name">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Submit Grievance
                    </button>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><i class="fas fa-copyright"></i> <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </div>

    <script>
        // Drag and drop functionality
        const fileUpload = document.querySelector('.file-upload');
        const fileInput = document.getElementById('file-input');

        fileUpload.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileUpload.style.borderColor = '#667eea';
            fileUpload.style.background = '#f8f9fa';
        });

        fileUpload.addEventListener('dragleave', (e) => {
            e.preventDefault();
            fileUpload.style.borderColor = '#ddd';
            fileUpload.style.background = 'white';
        });

        fileUpload.addEventListener('drop', (e) => {
            e.preventDefault();
            fileUpload.style.borderColor = '#ddd';
            fileUpload.style.background = 'white';
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                document.getElementById('file-name').innerHTML = '<i class=\'fas fa-check\'></i> ' + files[0].name;
            }
        });
    </script>
</body>
</html>