<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'feedback_system';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get visitor IP and user agent
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    
    // Personal Information (Optional)
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $department = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
    $year = mysqli_real_escape_string($conn, $_POST['year'] ?? '');
    $roll_number = mysqli_real_escape_string($conn, $_POST['roll_number'] ?? '');
    
    // Feedback Type (Required)
    $feedback_type = mysqli_real_escape_string($conn, $_POST['feedback_type']);
    $feedback_category = mysqli_real_escape_string($conn, $_POST['feedback_category']);
    $feedback_subject = mysqli_real_escape_string($conn, $_POST['feedback_subject']);
    $feedback_message = mysqli_real_escape_string($conn, $_POST['feedback_message']);
    
    // Ratings (Optional)
    $overall_rating = !empty($_POST['overall_rating']) ? (int)$_POST['overall_rating'] : NULL;
    $teaching_rating = !empty($_POST['teaching_rating']) ? (int)$_POST['teaching_rating'] : NULL;
    $infrastructure_rating = !empty($_POST['infrastructure_rating']) ? (int)$_POST['infrastructure_rating'] : NULL;
    $library_rating = !empty($_POST['library_rating']) ? (int)$_POST['library_rating'] : NULL;
    $lab_rating = !empty($_POST['lab_rating']) ? (int)$_POST['lab_rating'] : NULL;
    $canteen_rating = !empty($_POST['canteen_rating']) ? (int)$_POST['canteen_rating'] : NULL;
    $hostel_rating = !empty($_POST['hostel_rating']) ? (int)$_POST['hostel_rating'] : NULL;
    $sports_rating = !empty($_POST['sports_rating']) ? (int)$_POST['sports_rating'] : NULL;
    
    // Specific Questions
    $suggestions_for_improvement = mysqli_real_escape_string($conn, $_POST['suggestions_for_improvement'] ?? '');
    $what_you_like = mysqli_real_escape_string($conn, $_POST['what_you_like'] ?? '');
    $what_needs_improvement = mysqli_real_escape_string($conn, $_POST['what_needs_improvement'] ?? '');
    
    // Staff/Teacher Feedback
    $teacher_name = mysqli_real_escape_string($conn, $_POST['teacher_name'] ?? '');
    $subject_name = mysqli_real_escape_string($conn, $_POST['subject_name'] ?? '');
    $teacher_rating = !empty($_POST['teacher_rating']) ? (int)$_POST['teacher_rating'] : NULL;
    $teacher_comments = mysqli_real_escape_string($conn, $_POST['teacher_comments'] ?? '');
    
    // Event Feedback
    $event_name = mysqli_real_escape_string($conn, $_POST['event_name'] ?? '');
    $event_date = !empty($_POST['event_date']) ? $_POST['event_date'] : NULL;
    $event_rating = !empty($_POST['event_rating']) ? (int)$_POST['event_rating'] : NULL;
    $event_suggestions = mysqli_real_escape_string($conn, $_POST['event_suggestions'] ?? '');
    
    // Website/Portal Feedback
    $page_url = mysqli_real_escape_string($conn, $_POST['page_url'] ?? '');
    $ease_of_use = !empty($_POST['ease_of_use']) ? (int)$_POST['ease_of_use'] : NULL;
    $design_rating = !empty($_POST['design_rating']) ? (int)$_POST['design_rating'] : NULL;
    $technical_issues = mysqli_real_escape_string($conn, $_POST['technical_issues'] ?? '');
    
    // Response Preferences
    $response_required = $_POST['response_required'] ?? 'No';
    $preferred_contact = mysqli_real_escape_string($conn, $_POST['preferred_contact'] ?? '');
    $anonymous = $_POST['anonymous'] ?? 'No';
    
    // File Upload Handling
    $target_dir = "uploads/feedback/";
    
    // Create directory if not exists
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    // Upload Attachment
    $attachment_path = '';
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        $attachment_ext = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
        $attachment_name = time() . '_attachment_' . uniqid() . '.' . $attachment_ext;
        $attachment_target = $target_dir . $attachment_name;
        
        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $attachment_target)) {
            $attachment_path = $attachment_target;
        }
    }
    
    // Upload Screenshot
    $screenshot_path = '';
    if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] == 0) {
        $screenshot_ext = pathinfo($_FILES['screenshot']['name'], PATHINFO_EXTENSION);
        $screenshot_name = time() . '_screenshot_' . uniqid() . '.' . $screenshot_ext;
        $screenshot_target = $target_dir . $screenshot_name;
        
        if (move_uploaded_file($_FILES['screenshot']['tmp_name'], $screenshot_target)) {
            $screenshot_path = $screenshot_target;
        }
    }
    
    // Insert into database
    $sql = "INSERT INTO feedback_submissions (
        full_name, email, phone, department, year, roll_number,
        feedback_type, feedback_category, feedback_subject, feedback_message,
        overall_rating, teaching_rating, infrastructure_rating, library_rating,
        lab_rating, canteen_rating, hostel_rating, sports_rating,
        suggestions_for_improvement, what_you_like, what_needs_improvement,
        teacher_name, subject_name, teacher_rating, teacher_comments,
        event_name, event_date, event_rating, event_suggestions,
        page_url, ease_of_use, design_rating, technical_issues,
        response_required, preferred_contact, anonymous,
        attachment_path, screenshot_path,
        ip_address, user_agent
    ) VALUES (
        '$full_name', '$email', '$phone', '$department', '$year', '$roll_number',
        '$feedback_type', '$feedback_category', '$feedback_subject', '$feedback_message',
        " . ($overall_rating ?? 'NULL') . ", " . ($teaching_rating ?? 'NULL') . ", 
        " . ($infrastructure_rating ?? 'NULL') . ", " . ($library_rating ?? 'NULL') . ",
        " . ($lab_rating ?? 'NULL') . ", " . ($canteen_rating ?? 'NULL') . ", 
        " . ($hostel_rating ?? 'NULL') . ", " . ($sports_rating ?? 'NULL') . ",
        '$suggestions_for_improvement', '$what_you_like', '$what_needs_improvement',
        '$teacher_name', '$subject_name', " . ($teacher_rating ?? 'NULL') . ", '$teacher_comments',
        '$event_name', " . ($event_date ? "'$event_date'" : 'NULL') . ", " . ($event_rating ?? 'NULL') . ", '$event_suggestions',
        '$page_url', " . ($ease_of_use ?? 'NULL') . ", " . ($design_rating ?? 'NULL') . ", '$technical_issues',
        '$response_required', '$preferred_contact', '$anonymous',
        '$attachment_path', '$screenshot_path',
        '$ip_address', '$user_agent'
    )";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Thank you for your valuable feedback! Your feedback ID: FB" . date('Ymd') . str_pad(mysqli_insert_id($conn), 4, '0', STR_PAD_LEFT);
        
        // Send email notification (optional)
        $to = "admin@example.com";
        $subject = "New Feedback Submitted";
        $message = "A new feedback has been submitted.\n\n";
        $message .= "Type: $feedback_type\n";
        $message .= "Subject: $feedback_subject\n";
        $message .= "From: " . ($anonymous == 'Yes' ? 'Anonymous' : $full_name);
        $headers = "From: feedback@example.com";
        
        // mail($to, $subject, $message, $headers); // Uncomment if email configured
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
    <title>Feedback Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4158D0, #C850C0, #FFCC70);
            min-height: 100vh;
            padding: 30px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 30px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #4158D0, #C850C0);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255,255,255,0.1);
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }
        @keyframes shine {
            0% { transform: rotate(45deg) translateX(-100%); }
            100% { transform: rotate(45deg) translateX(100%); }
        }
        .header h1 {
            font-size: 42px;
            margin-bottom: 15px;
            position: relative;
        }
        .header h1 i {
            margin-right: 15px;
        }
        .header p {
            opacity: 0.95;
            font-size: 18px;
        }
        .badge {
            background: #FFD700;
            color: #333;
            padding: 8px 25px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
            margin-top: 15px;
        }
        .form-container {
            padding: 40px;
        }
        .section {
            background: #f8f9fa;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            border-left: 5px solid #4158D0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .section:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        .section h2 {
            color: #4158D0;
            margin-bottom: 25px;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section h2 i {
            font-size: 28px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group.full-width {
            grid-column: span 3;
        }
        .form-group.half-width {
            grid-column: span 1.5;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        label i {
            color: #C850C0;
            margin-right: 5px;
        }
        input, select, textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #4158D0;
            box-shadow: 0 0 0 4px rgba(65,88,208,0.1);
        }
        .rating-group {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        .rating-option {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }
        .rating-option input[type="radio"] {
            width: auto;
            margin-right: 5px;
        }
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 5px;
        }
        .star-rating input {
            display: none;
        }
        .star-rating label {
            font-size: 30px;
            color: #ddd;
            cursor: pointer;
            transition: all 0.2s;
        }
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: #FFD700;
        }
        .file-upload {
            border: 2px dashed #C850C0;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            background: #fff9f9;
            cursor: pointer;
            transition: all 0.3s;
        }
        .file-upload:hover {
            background: #fff0f0;
            border-color: #4158D0;
        }
        .file-upload i {
            font-size: 48px;
            color: #C850C0;
            margin-bottom: 15px;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .checkbox-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: normal;
            cursor: pointer;
        }
        .checkbox-group input[type="checkbox"] {
            width: auto;
        }
        .btn-submit {
            background: linear-gradient(135deg, #4158D0, #C850C0, #FFCC70);
            color: white;
            border: none;
            padding: 20px 50px;
            font-size: 20px;
            font-weight: bold;
            border-radius: 60px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 2px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(65,88,208,0.3);
        }
        .alert {
            padding: 20px 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #155724;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #721c24;
        }
        .info-text {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            padding: 20px;
            border-radius: 12px;
            margin: 15px 0;
            color: #0d47a1;
            font-size: 14px;
            border-left: 4px solid #2196f3;
        }
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e0e0e0;
            border-radius: 4px;
            margin: 20px 0;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4158D0, #C850C0, #FFCC70);
            width: 0%;
            transition: width 0.3s;
        }
        @media (max-width: 1024px) {
            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-group.full-width,
            .form-group.half-width {
                grid-column: span 1;
            }
            .header h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                <i class="fas fa-comment-dots"></i>
                Feedback & Suggestions
            </h1>
            <p>Your Voice Matters - Help Us Improve</p>
            <span class="badge">
                <i class="fas fa-star"></i> Anonymous Feedback Available
            </span>
        </div>

        <div class="form-container">
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle fa-3x"></i>
                <div>
                    <h3>🎉 Thank You for Your Feedback!</h3>
                    <p><?php echo $success; ?></p>
                    <p><strong>We value your opinion and will work on improving.</strong></p>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle fa-3x"></i>
                <div>
                    <h3>Error!</h3>
                    <p><?php echo $error; ?></p>
                </div>
            </div>
            <?php endif; ?>

            <div class="info-text">
                <i class="fas fa-info-circle fa-2x me-3"></i>
                <div>
                    <strong>Your feedback is anonymous if you choose.</strong><br>
                    Fields marked with * are required. All information is confidential.
                </div>
            </div>

            <form method="POST" enctype="multipart/form-data" id="feedbackForm">
                <!-- Feedback Type Section -->
                <div class="section">
                    <h2><i class="fas fa-tag"></i> Feedback Type *</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Feedback Type *</label>
                            <select name="feedback_type" required>
                                <option value="">Select Type</option>
                                <option value="Suggestion">💡 Suggestion</option>
                                <option value="Complaint">⚠️ Complaint</option>
                                <option value="Appreciation">❤️ Appreciation</option>
                                <option value="Query">❓ Query</option>
                                <option value="General">📝 General</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Category *</label>
                            <select name="feedback_category" required>
                                <option value="">Select Category</option>
                                <option value="Academics">📚 Academics</option>
                                <option value="Faculty">👨‍🏫 Faculty</option>
                                <option value="Infrastructure">🏛️ Infrastructure</option>
                                <option value="Library">📖 Library</option>
                                <option value="Laboratory">🔬 Laboratory</option>
                                <option value="Canteen">🍽️ Canteen</option>
                                <option value="Hostel">🏠 Hostel</option>
                                <option value="Sports">⚽ Sports</option>
                                <option value="Administration">📋 Administration</option>
                                <option value="Website">💻 Website</option>
                                <option value="Other">🔄 Other</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Subject *</label>
                            <input type="text" name="feedback_subject" required placeholder="Brief subject of your feedback">
                        </div>
                        <div class="form-group full-width">
                            <label>Your Feedback *</label>
                            <textarea name="feedback_message" rows="5" required placeholder="Please share your detailed feedback..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Personal Information (Optional) -->
                <div class="section">
                    <h2><i class="fas fa-user"></i> Personal Information (Optional)</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" placeholder="Your name">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" placeholder="your@email.com">
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" name="phone" placeholder="10 digit mobile">
                        </div>
                        <div class="form-group">
                            <label>Department</label>
                            <input type="text" name="department" placeholder="e.g., Computer Science">
                        </div>
                        <div class="form-group">
                            <label>Year/Semester</label>
                            <input type="text" name="year" placeholder="e.g., 3rd Year">
                        </div>
                        <div class="form-group">
                            <label>Roll Number</label>
                            <input type="text" name="roll_number" placeholder="Your roll number">
                        </div>
                    </div>
                </div>

                <!-- Ratings Section -->
                <div class="section">
                    <h2><i class="fas fa-star"></i> Rate Your Experience</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Overall Experience</label>
                            <div class="star-rating">
                                <input type="radio" name="overall_rating" value="5" id="overall5"><label for="overall5">★</label>
                                <input type="radio" name="overall_rating" value="4" id="overall4"><label for="overall4">★</label>
                                <input type="radio" name="overall_rating" value="3" id="overall3"><label for="overall3">★</label>
                                <input type="radio" name="overall_rating" value="2" id="overall2"><label for="overall2">★</label>
                                <input type="radio" name="overall_rating" value="1" id="overall1"><label for="overall1">★</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Teaching Quality</label>
                            <div class="star-rating">
                                <input type="radio" name="teaching_rating" value="5" id="teach5"><label for="teach5">★</label>
                                <input type="radio" name="teaching_rating" value="4" id="teach4"><label for="teach4">★</label>
                                <input type="radio" name="teaching_rating" value="3" id="teach3"><label for="teach3">★</label>
                                <input type="radio" name="teaching_rating" value="2" id="teach2"><label for="teach2">★</label>
                                <input type="radio" name="teaching_rating" value="1" id="teach1"><label for="teach1">★</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Infrastructure</label>
                            <div class="star-rating">
                                <input type="radio" name="infrastructure_rating" value="5" id="infra5"><label for="infra5">★</label>
                                <input type="radio" name="infrastructure_rating" value="4" id="infra4"><label for="infra4">★</label>
                                <input type="radio" name="infrastructure_rating" value="3" id="infra3"><label for="infra3">★</label>
                                <input type="radio" name="infrastructure_rating" value="2" id="infra2"><label for="infra2">★</label>
                                <input type="radio" name="infrastructure_rating" value="1" id="infra1"><label for="infra1">★</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Library</label>
                            <div class="star-rating">
                                <input type="radio" name="library_rating" value="5" id="lib5"><label for="lib5">★</label>
                                <input type="radio" name="library_rating" value="4" id="lib4"><label for="lib4">★</label>
                                <input type="radio" name="library_rating" value="3" id="lib3"><label for="lib3">★</label>
                                <input type="radio" name="library_rating" value="2" id="lib2"><label for="lib2">★</label>
                                <input type="radio" name="library_rating" value="1" id="lib1"><label for="lib1">★</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Laboratories</label>
                            <div class="star-rating">
                                <input type="radio" name="lab_rating" value="5" id="lab5"><label for="lab5">★</label>
                                <input type="radio" name="lab_rating" value="4" id="lab4"><label for="lab4">★</label>
                                <input type="radio" name="lab_rating" value="3" id="lab3"><label for="lab3">★</label>
                                <input type="radio" name="lab_rating" value="2" id="lab2"><label for="lab2">★</label>
                                <input type="radio" name="lab_rating" value="1" id="lab1"><label for="lab1">★</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Canteen</label>
                            <div class="star-rating">
                                <input type="radio" name="canteen_rating" value="5" id="can5"><label for="can5">★</label>
                                <input type="radio" name="canteen_rating" value="4" id="can4"><label for="can4">★</label>
                                <input type="radio" name="canteen_rating" value="3" id="can3"><label for="can3">★</label>
                                <input type="radio" name="canteen_rating" value="2" id="can2"><label for="can2">★</label>
                                <input type="radio" name="canteen_rating" value="1" id="can1"><label for="can1">★</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Feedback -->
                <div class="section">
                    <h2><i class="fas fa-pen"></i> Detailed Feedback</h2>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>What do you like the most?</label>
                            <textarea name="what_you_like" rows="3" placeholder="Tell us what you appreciate..."></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label>What needs improvement?</label>
                            <textarea name="what_needs_improvement" rows="3" placeholder="Areas where we can do better..."></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label>Suggestions for improvement</label>
                            <textarea name="suggestions_for_improvement" rows="3" placeholder="Your valuable suggestions..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Teacher Feedback (Optional) -->
                <div class="section">
                    <h2><i class="fas fa-chalkboard-teacher"></i> Teacher/Staff Feedback</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Teacher/Staff Name</label>
                            <input type="text" name="teacher_name" placeholder="Name of teacher/staff">
                        </div>
                        <div class="form-group">
                            <label>Subject/Course</label>
                            <input type="text" name="subject_name" placeholder="Subject name">
                        </div>
                        <div class="form-group">
                            <label>Rating</label>
                            <select name="teacher_rating">
                                <option value="">Select Rating</option>
                                <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                                <option value="4">⭐⭐⭐⭐ Very Good</option>
                                <option value="3">⭐⭐⭐ Good</option>
                                <option value="2">⭐⭐ Average</option>
                                <option value="1">⭐ Poor</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Comments about teacher/staff</label>
                            <textarea name="teacher_comments" rows="3" placeholder="Your feedback about this teacher..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Event Feedback -->
                <div class="section">
                    <h2><i class="fas fa-calendar"></i> Event Feedback</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Event Name</label>
                            <input type="text" name="event_name" placeholder="Name of event">
                        </div>
                        <div class="form-group">
                            <label>Event Date</label>
                            <input type="date" name="event_date">
                        </div>
                        <div class="form-group">
                            <label>Event Rating</label>
                            <select name="event_rating">
                                <option value="">Select Rating</option>
                                <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                                <option value="4">⭐⭐⭐⭐ Very Good</option>
                                <option value="3">⭐⭐⭐ Good</option>
                                <option value="2">⭐⭐ Average</option>
                                <option value="1">⭐ Poor</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Event Suggestions</label>
                            <textarea name="event_suggestions" rows="3" placeholder="How can we improve future events?"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Website Feedback -->
                <div class="section">
                    <h2><i class="fas fa-globe"></i> Website/Portal Feedback</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Page URL</label>
                            <input type="text" name="page_url" placeholder="https://...">
                        </div>
                        <div class="form-group">
                            <label>Ease of Use</label>
                            <select name="ease_of_use">
                                <option value="">Select Rating</option>
                                <option value="5">⭐⭐⭐⭐⭐ Very Easy</option>
                                <option value="4">⭐⭐⭐⭐ Easy</option>
                                <option value="3">⭐⭐⭐ Neutral</option>
                                <option value="2">⭐⭐ Difficult</option>
                                <option value="1">⭐ Very Difficult</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Design Rating</label>
                            <select name="design_rating">
                                <option value="">Select Rating</option>
                                <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                                <option value="4">⭐⭐⭐⭐ Good</option>
                                <option value="3">⭐⭐⭐ Average</option>
                                <option value="2">⭐⭐ Poor</option>
                                <option value="1">⭐ Very Poor</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Technical Issues</label>
                            <textarea name="technical_issues" rows="3" placeholder="Any bugs or technical problems?"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Response Preferences -->
                <div class="section">
                    <h2><i class="fas fa-bell"></i> Response Preferences</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Response Required?</label>
                            <select name="response_required">
                                <option value="No">No, thanks</option>
                                <option value="Yes">Yes, I'd like a response</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Preferred Contact Method</label>
                            <input type="text" name="preferred_contact" placeholder="Email/Phone">
                        </div>
                        <div class="form-group">
                            <label>Anonymous?</label>
                            <select name="anonymous">
                                <option value="No">No, share my info</option>
                                <option value="Yes">Yes, keep anonymous</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- File Uploads -->
                <div class="section">
                    <h2><i class="fas fa-paperclip"></i> Attachments (Optional)</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Attachment</label>
                            <div class="file-upload" onclick="document.getElementById('attachment').click()">
                                <i class="fas fa-file"></i>
                                <p>Click to upload file</p>
                                <small>PDF, DOC, Images (Max 10MB)</small>
                            </div>
                            <input type="file" id="attachment" name="attachment" accept=".pdf,.doc,.docx,.jpg,.png" style="display: none;">
                        </div>
                        <div class="form-group">
                            <label>Screenshot</label>
                            <div class="file-upload" onclick="document.getElementById('screenshot').click()">
                                <i class="fas fa-camera"></i>
                                <p>Click to upload screenshot</p>
                                <small>JPG, PNG (Max 5MB)</small>
                            </div>
                            <input type="file" id="screenshot" name="screenshot" accept="image/*" style="display: none;">
                        </div>
                    </div>
                </div>

                <!-- Declaration -->
                <div class="section">
                    <h2><i class="fas fa-check-circle"></i> Declaration</h2>
                    <div class="checkbox-group">
                        <label>
                            <input type="checkbox" required>
                            <span>I confirm that my feedback is genuine and I understand that it will be used to improve services.</span>
                        </label>
                        <label>
                            <input type="checkbox" name="anonymous" value="Yes">
                            <span>Submit anonymously (your personal information will not be stored)</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Submit Feedback
                </button>
            </form>
        </div>
    </div>

    <script>
        // File upload name display
        document.getElementById('attachment')?.addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });
        
        document.getElementById('screenshot')?.addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });

        // Form validation
        document.getElementById('feedbackForm').addEventListener('submit', function(e) {
            const feedbackType = document.querySelector('select[name="feedback_type"]').value;
            const feedbackCategory = document.querySelector('select[name="feedback_category"]').value;
            const feedbackSubject = document.querySelector('input[name="feedback_subject"]').value;
            const feedbackMessage = document.querySelector('textarea[name="feedback_message"]').value;
            
            if (!feedbackType || !feedbackCategory || !feedbackSubject || !feedbackMessage) {
                e.preventDefault();
                alert('Please fill in all required fields marked with *');
            }
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>