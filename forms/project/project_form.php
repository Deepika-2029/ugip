<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'project_system';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Student Details
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $father_name = mysqli_real_escape_string($conn, $_POST['father_name']);
    $mother_name = mysqli_real_escape_string($conn, $_POST['mother_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $alternate_phone = mysqli_real_escape_string($conn, $_POST['alternate_phone']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    
    // College Details
    $college_name = mysqli_real_escape_string($conn, $_POST['college_name']);
    $college_address = mysqli_real_escape_string($conn, $_POST['college_address']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $branch = mysqli_real_escape_string($conn, $_POST['branch']);
    $semester = $_POST['semester'];
    $roll_number = mysqli_real_escape_string($conn, $_POST['roll_number']);
    $enrollment_number = mysqli_real_escape_string($conn, $_POST['enrollment_number']);
    $batch_year = $_POST['batch_year'];
    
    // Project Details
    $project_title = mysqli_real_escape_string($conn, $_POST['project_title']);
    $project_type = $_POST['project_type'];
    $project_category = mysqli_real_escape_string($conn, $_POST['project_category']);
    $project_domain = mysqli_real_escape_string($conn, $_POST['project_domain']);
    $project_description = mysqli_real_escape_string($conn, $_POST['project_description']);
    $project_objectives = mysqli_real_escape_string($conn, $_POST['project_objectives']);
    $project_scope = mysqli_real_escape_string($conn, $_POST['project_scope']);
    $project_duration_months = $_POST['project_duration_months'];
    $project_start_date = $_POST['project_start_date'];
    $project_end_date = $_POST['project_end_date'];
    $expected_completion_date = $_POST['expected_completion_date'];
    
    // Technology Stack
    $technologies_used = mysqli_real_escape_string($conn, $_POST['technologies_used']);
    $programming_languages = mysqli_real_escape_string($conn, $_POST['programming_languages']);
    $frameworks = mysqli_real_escape_string($conn, $_POST['frameworks']);
    $databases = mysqli_real_escape_string($conn, $_POST['databases']);
    $tools_software = mysqli_real_escape_string($conn, $_POST['tools_software']);
    $platforms = mysqli_real_escape_string($conn, $_POST['platforms']);
    
    // Team Details
    $team_size = $_POST['team_size'];
    $team_members = mysqli_real_escape_string($conn, $_POST['team_members']);
    $team_leader = mysqli_real_escape_string($conn, $_POST['team_leader']);
    $guide_name = mysqli_real_escape_string($conn, $_POST['guide_name']);
    $guide_department = mysqli_real_escape_string($conn, $_POST['guide_department']);
    $guide_email = mysqli_real_escape_string($conn, $_POST['guide_email']);
    $guide_phone = $_POST['guide_phone'];
    
    // Project Status
    $current_status = $_POST['current_status'];
    $progress_percentage = $_POST['progress_percentage'];
    $challenges_faced = mysqli_real_escape_string($conn, $_POST['challenges_faced']);
    $achievements = mysqli_real_escape_string($conn, $_POST['achievements']);
    $future_scope = mysqli_real_escape_string($conn, $_POST['future_scope']);
    
    // Funding & Resources
    $funding_source = mysqli_real_escape_string($conn, $_POST['funding_source']);
    $funding_amount = $_POST['funding_amount'];
    $resources_required = mysqli_real_escape_string($conn, $_POST['resources_required']);
    $resources_available = mysqli_real_escape_string($conn, $_POST['resources_available']);
    
    // Abstract & Keywords
    $abstract = mysqli_real_escape_string($conn, $_POST['abstract']);
    $keywords = mysqli_real_escape_string($conn, $_POST['keywords']);
    $references_used = mysqli_real_escape_string($conn, $_POST['references_used']);
    
    // Demo Details
    $has_demo = $_POST['has_demo'];
    $demo_link = mysqli_real_escape_string($conn, $_POST['demo_link']);
    $demo_video_link = mysqli_real_escape_string($conn, $_POST['demo_video_link']);
    $github_link = mysqli_real_escape_string($conn, $_POST['github_link']);
    $project_link = mysqli_real_escape_string($conn, $_POST['project_link']);
    
    // File Upload Handling
    $target_dir = "uploads/projects/";
    
    // Create directory if not exists
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    // Upload Synopsis
    $synopsis_path = '';
    if (isset($_FILES['synopsis']) && $_FILES['synopsis']['error'] == 0) {
        $synopsis_ext = pathinfo($_FILES['synopsis']['name'], PATHINFO_EXTENSION);
        $synopsis_name = time() . '_synopsis_' . preg_replace('/[^a-zA-Z0-9]/', '_', $student_name) . '.' . $synopsis_ext;
        $synopsis_target = $target_dir . $synopsis_name;
        
        if (move_uploaded_file($_FILES['synopsis']['tmp_name'], $synopsis_target)) {
            $synopsis_path = $synopsis_target;
        }
    }
    
    // Upload Report
    $report_path = '';
    if (isset($_FILES['report']) && $_FILES['report']['error'] == 0) {
        $report_ext = pathinfo($_FILES['report']['name'], PATHINFO_EXTENSION);
        $report_name = time() . '_report_' . preg_replace('/[^a-zA-Z0-9]/', '_', $student_name) . '.' . $report_ext;
        $report_target = $target_dir . $report_name;
        
        if (move_uploaded_file($_FILES['report']['tmp_name'], $report_target)) {
            $report_path = $report_target;
        }
    }
    
    // Upload Presentation
    $presentation_path = '';
    if (isset($_FILES['presentation']) && $_FILES['presentation']['error'] == 0) {
        $presentation_ext = pathinfo($_FILES['presentation']['name'], PATHINFO_EXTENSION);
        $presentation_name = time() . '_presentation_' . preg_replace('/[^a-zA-Z0-9]/', '_', $student_name) . '.' . $presentation_ext;
        $presentation_target = $target_dir . $presentation_name;
        
        if (move_uploaded_file($_FILES['presentation']['tmp_name'], $presentation_target)) {
            $presentation_path = $presentation_target;
        }
    }
    
    // Upload Code Files
    $code_files_path = '';
    if (isset($_FILES['code_files']) && $_FILES['code_files']['error'] == 0) {
        $code_ext = pathinfo($_FILES['code_files']['name'], PATHINFO_EXTENSION);
        $code_name = time() . '_code_' . preg_replace('/[^a-zA-Z0-9]/', '_', $student_name) . '.' . $code_ext;
        $code_target = $target_dir . $code_name;
        
        if (move_uploaded_file($_FILES['code_files']['tmp_name'], $code_target)) {
            $code_files_path = $code_target;
        }
    }
    
    // Upload Output Images
    $output_images_path = '';
    if (isset($_FILES['output_images']) && $_FILES['output_images']['error'] == 0) {
        $output_ext = pathinfo($_FILES['output_images']['name'], PATHINFO_EXTENSION);
        $output_name = time() . '_output_' . preg_replace('/[^a-zA-Z0-9]/', '_', $student_name) . '.' . $output_ext;
        $output_target = $target_dir . $output_name;
        
        if (move_uploaded_file($_FILES['output_images']['tmp_name'], $output_target)) {
            $output_images_path = $output_target;
        }
    }
    
    // Insert into database
    $sql = "INSERT INTO project_submissions (
        student_name, father_name, mother_name, email, phone, alternate_phone, dob, gender,
        college_name, college_address, course, branch, semester, roll_number, enrollment_number, batch_year,
        project_title, project_type, project_category, project_domain, project_description,
        project_objectives, project_scope, project_duration_months, project_start_date, project_end_date, expected_completion_date,
        technologies_used, programming_languages, frameworks, databases, tools_software, platforms,
        team_size, team_members, team_leader, guide_name, guide_department, guide_email, guide_phone,
        current_status, progress_percentage, challenges_faced, achievements, future_scope,
        funding_source, funding_amount, resources_required, resources_available,
        abstract, keywords, references_used,
        synopsis_path, report_path, presentation_path, code_files_path, output_images_path,
        has_demo, demo_link, demo_video_link, github_link, project_link
    ) VALUES (
        '$student_name', '$father_name', '$mother_name', '$email', '$phone', '$alternate_phone', '$dob', '$gender',
        '$college_name', '$college_address', '$course', '$branch', '$semester', '$roll_number', '$enrollment_number', '$batch_year',
        '$project_title', '$project_type', '$project_category', '$project_domain', '$project_description',
        '$project_objectives', '$project_scope', '$project_duration_months', '$project_start_date', '$project_end_date', '$expected_completion_date',
        '$technologies_used', '$programming_languages', '$frameworks', '$databases', '$tools_software', '$platforms',
        '$team_size', '$team_members', '$team_leader', '$guide_name', '$guide_department', '$guide_email', '$guide_phone',
        '$current_status', '$progress_percentage', '$challenges_faced', '$achievements', '$future_scope',
        '$funding_source', '$funding_amount', '$resources_required', '$resources_available',
        '$abstract', '$keywords', '$references_used',
        '$synopsis_path', '$report_path', '$presentation_path', '$code_files_path', '$output_images_path',
        '$has_demo', '$demo_link', '$demo_video_link', '$github_link', '$project_link'
    )";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Project Submitted Successfully! Your Project ID: PROJ" . date('Y') . str_pad(mysqli_insert_id($conn), 5, '0', STR_PAD_LEFT);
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
    <title>Project Submission Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .header h1 {
            font-size: 42px;
            margin-bottom: 15px;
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
            padding: 8px 20px;
            border-radius: 30px;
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
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            border-left: 5px solid #667eea;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .section h2 {
            color: #667eea;
            margin-bottom: 25px;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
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
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        label i {
            color: #667eea;
            margin-right: 5px;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        .file-upload {
            border: 2px dashed #667eea;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s;
        }
        .file-upload:hover {
            background: #f0f3ff;
        }
        .file-upload i {
            font-size: 40px;
            color: #667eea;
            margin-bottom: 10px;
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 20px 50px;
            font-size: 20px;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102,126,234,0.4);
        }
        .alert {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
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
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            color: #0d47a1;
            font-size: 14px;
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
            .form-group.full-width {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                <i class="fas fa-project-diagram"></i>
                Project Submission Portal
            </h1>
            <p>Submit Your Academic/Industrial Projects</p>
            <span class="badge">
                <i class="fas fa-calendar-alt"></i> Submission <?php echo date('Y'); ?>
            </span>
        </div>

        <div class="form-container">
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle fa-3x"></i>
                <div>
                    <h3>🎉 Project Submitted Successfully!</h3>
                    <p><?php echo $success; ?></p>
                    <p><strong>Please save this Project ID for future reference.</strong></p>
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

            <form method="POST" enctype="multipart/form-data">
                <!-- Student Details -->
                <div class="section">
                    <h2><i class="fas fa-user-graduate"></i> Student Details</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="student_name" required placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label>Father's Name *</label>
                            <input type="text" name="father_name" required placeholder="Father's name">
                        </div>
                        <div class="form-group">
                            <label>Mother's Name *</label>
                            <input type="text" name="mother_name" required placeholder="Mother's name">
                        </div>
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" required placeholder="your@email.com">
                        </div>
                        <div class="form-group">
                            <label>Phone *</label>
                            <input type="tel" name="phone" required placeholder="10 digit mobile number">
                        </div>
                        <div class="form-group">
                            <label>Alternate Phone</label>
                            <input type="tel" name="alternate_phone" placeholder="Alternate contact">
                        </div>
                        <div class="form-group">
                            <label>Date of Birth *</label>
                            <input type="date" name="dob" required>
                        </div>
                        <div class="form-group">
                            <label>Gender *</label>
                            <select name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- College Details -->
                <div class="section">
                    <h2><i class="fas fa-university"></i> College Details</h2>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>College Name *</label>
                            <input type="text" name="college_name" required placeholder="Enter college name">
                        </div>
                        <div class="form-group full-width">
                            <label>College Address</label>
                            <textarea name="college_address" rows="2" placeholder="College address"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Course *</label>
                            <input type="text" name="course" required placeholder="e.g., B.Tech, MCA">
                        </div>
                        <div class="form-group">
                            <label>Branch *</label>
                            <input type="text" name="branch" required placeholder="e.g., Computer Science">
                        </div>
                        <div class="form-group">
                            <label>Semester *</label>
                            <input type="number" name="semester" required placeholder="Current semester">
                        </div>
                        <div class="form-group">
                            <label>Roll Number *</label>
                            <input type="text" name="roll_number" required placeholder="College roll number">
                        </div>
                        <div class="form-group">
                            <label>Enrollment Number *</label>
                            <input type="text" name="enrollment_number" required placeholder="University enrollment number">
                        </div>
                        <div class="form-group">
                            <label>Batch Year *</label>
                            <input type="text" name="batch_year" required placeholder="e.g., 2022-2026">
                        </div>
                    </div>
                </div>

                <!-- Project Details -->
                <div class="section">
                    <h2><i class="fas fa-project-diagram"></i> Project Details</h2>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>Project Title *</label>
                            <input type="text" name="project_title" required placeholder="Enter your project title">
                        </div>
                        <div class="form-group">
                            <label>Project Type *</label>
                            <select name="project_type" required>
                                <option value="">Select Type</option>
                                <option value="Major">Major Project</option>
                                <option value="Minor">Minor Project</option>
                                <option value="Research">Research Project</option>
                                <option value="Industrial">Industrial Project</option>
                                <option value="Academic">Academic Project</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Project Category</label>
                            <input type="text" name="project_category" placeholder="e.g., Web Development, AI/ML">
                        </div>
                        <div class="form-group">
                            <label>Domain *</label>
                            <input type="text" name="project_domain" required placeholder="e.g., Healthcare, Education">
                        </div>
                        <div class="form-group full-width">
                            <label>Project Description *</label>
                            <textarea name="project_description" rows="4" required placeholder="Detailed description of your project"></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label>Project Objectives</label>
                            <textarea name="project_objectives" rows="3" placeholder="What are the main objectives?"></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label>Project Scope</label>
                            <textarea name="project_scope" rows="3" placeholder="Scope of the project"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Duration (Months)</label>
                            <input type="number" name="project_duration_months" placeholder="e.g., 6">
                        </div>
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="project_start_date">
                        </div>
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="project_end_date">
                        </div>
                        <div class="form-group">
                            <label>Expected Completion</label>
                            <input type="date" name="expected_completion_date">
                        </div>
                    </div>
                </div>

                <!-- Technology Stack -->
                <div class="section">
                    <h2><i class="fas fa-code"></i> Technology Stack</h2>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>Technologies Used *</label>
                            <input type="text" name="technologies_used" required placeholder="e.g., Python, Java, React, Node.js">
                        </div>
                        <div class="form-group full-width">
                            <label>Programming Languages</label>
                            <input type="text" name="programming_languages" placeholder="e.g., Python, Java, C++">
                        </div>
                        <div class="form-group full-width">
                            <label>Frameworks</label>
                            <input type="text" name="frameworks" placeholder="e.g., Django, React, Laravel">
                        </div>
                        <div class="form-group full-width">
                            <label>Databases</label>
                            <input type="text" name="databases" placeholder="e.g., MySQL, MongoDB">
                        </div>
                        <div class="form-group full-width">
                            <label>Tools & Software</label>
                            <input type="text" name="tools_software" placeholder="e.g., VS Code, Git">
                        </div>
                        <div class="form-group full-width">
                            <label>Platforms</label>
                            <input type="text" name="platforms" placeholder="e.g., Windows, Linux, AWS">
                        </div>
                    </div>
                </div>

                <!-- Team Details -->
                <div class="section">
                    <h2><i class="fas fa-users"></i> Team Details</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Team Size</label>
                            <input type="number" name="team_size" value="1" min="1" max="10">
                        </div>
                        <div class="form-group full-width">
                            <label>Team Members (comma separated)</label>
                            <input type="text" name="team_members" placeholder="Names of team members">
                        </div>
                        <div class="form-group">
                            <label>Team Leader</label>
                            <input type="text" name="team_leader" placeholder="Team leader name">
                        </div>
                        <div class="form-group">
                            <label>Guide Name</label>
                            <input type="text" name="guide_name" placeholder="Project guide name">
                        </div>
                        <div class="form-group">
                            <label>Guide Department</label>
                            <input type="text" name="guide_department" placeholder="Department">
                        </div>
                        <div class="form-group">
                            <label>Guide Email</label>
                            <input type="email" name="guide_email" placeholder="guide@email.com">
                        </div>
                        <div class="form-group">
                            <label>Guide Phone</label>
                            <input type="tel" name="guide_phone" placeholder="Guide contact number">
                        </div>
                    </div>
                </div>

                <!-- Project Status -->
                <div class="section">
                    <h2><i class="fas fa-chart-line"></i> Project Status</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Current Status</label>
                            <select name="current_status">
                                <option value="Idea">Idea Stage</option>
                                <option value="Planning">Planning</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Testing">Testing</option>
                                <option value="Completed">Completed</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Progress %</label>
                            <input type="number" name="progress_percentage" min="0" max="100" value="0">
                        </div>
                        <div class="form-group full-width">
                            <label>Challenges Faced</label>
                            <textarea name="challenges_faced" rows="3" placeholder="Challenges you faced during development"></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label>Achievements</label>
                            <textarea name="achievements" rows="3" placeholder="Achievements so far"></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label>Future Scope</label>
                            <textarea name="future_scope" rows="3" placeholder="Future enhancements"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Abstract & Keywords -->
                <div class="section">
                    <h2><i class="fas fa-file-alt"></i> Abstract & Keywords</h2>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>Abstract *</label>
                            <textarea name="abstract" rows="5" required placeholder="Project abstract/summary"></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label>Keywords</label>
                            <input type="text" name="keywords" placeholder="e.g., AI, Machine Learning, Web">
                        </div>
                        <div class="form-group full-width">
                            <label>References</label>
                            <textarea name="references_used" rows="3" placeholder="References used in project"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Funding & Resources -->
                <div class="section">
                    <h2><i class="fas fa-coins"></i> Funding & Resources</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Funding Source</label>
                            <input type="text" name="funding_source" placeholder="e.g., College, Government">
                        </div>
                        <div class="form-group">
                            <label>Funding Amount (₹)</label>
                            <input type="number" name="funding_amount" step="0.01" placeholder="Amount in ₹">
                        </div>
                        <div class="form-group full-width">
                            <label>Resources Required</label>
                            <textarea name="resources_required" rows="2" placeholder="Resources needed"></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label>Resources Available</label>
                            <textarea name="resources_available" rows="2" placeholder="Resources available"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Demo Links -->
                <div class="section">
                    <h2><i class="fas fa-play-circle"></i> Demo & Links</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Has Demo?</label>
                            <select name="has_demo">
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Demo Link</label>
                            <input type="url" name="demo_link" placeholder="https://your-demo.com">
                        </div>
                        <div class="form-group full-width">
                            <label>Demo Video Link</label>
                            <input type="url" name="demo_video_link" placeholder="https://youtube.com/...">
                        </div>
                        <div class="form-group full-width">
                            <label>GitHub Link</label>
                            <input type="url" name="github_link" placeholder="https://github.com/...">
                        </div>
                        <div class="form-group full-width">
                            <label>Project Link</label>
                            <input type="url" name="project_link" placeholder="https://your-project.com">
                        </div>
                    </div>
                </div>

                <!-- Files Upload -->
                <div class="section">
                    <h2><i class="fas fa-upload"></i> Upload Files</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Synopsis/Proposal</label>
                            <div class="file-upload" onclick="document.getElementById('synopsis').click()">
                                <i class="fas fa-file-pdf"></i>
                                <p>Click to upload synopsis</p>
                                <small>PDF, DOC (Max 10MB)</small>
                            </div>
                            <input type="file" id="synopsis" name="synopsis" accept=".pdf,.doc,.docx" style="display: none;">
                        </div>
                        <div class="form-group">
                            <label>Project Report</label>
                            <div class="file-upload" onclick="document.getElementById('report').click()">
                                <i class="fas fa-file-word"></i>
                                <p>Click to upload report</p>
                                <small>PDF, DOC (Max 20MB)</small>
                            </div>
                            <input type="file" id="report" name="report" accept=".pdf,.doc,.docx" style="display: none;">
                        </div>
                        <div class="form-group">
                            <label>Presentation</label>
                            <div class="file-upload" onclick="document.getElementById('presentation').click()">
                                <i class="fas fa-file-powerpoint"></i>
                                <p>Click to upload PPT</p>
                                <small>PPT, PDF (Max 15MB)</small>
                            </div>
                            <input type="file" id="presentation" name="presentation" accept=".ppt,.pptx,.pdf" style="display: none;">
                        </div>
                        <div class="form-group">
                            <label>Code Files</label>
                            <div class="file-upload" onclick="document.getElementById('code_files').click()">
                                <i class="fas fa-file-code"></i>
                                <p>Click to upload code</p>
                                <small>ZIP, RAR (Max 50MB)</small>
                            </div>
                            <input type="file" id="code_files" name="code_files" accept=".zip,.rar" style="display: none;">
                        </div>
                        <div class="form-group">
                            <label>Output Images</label>
                            <div class="file-upload" onclick="document.getElementById('output_images').click()">
                                <i class="fas fa-images"></i>
                                <p>Click to upload images</p>
                                <small>JPG, PNG (Max 10MB)</small>
                            </div>
                            <input type="file" id="output_images" name="output_images" accept="image/*" style="display: none;">
                        </div>
                    </div>
                </div>

                <!-- Declaration -->
                <div class="section">
                    <h2><i class="fas fa-check-circle"></i> Declaration</h2>
                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" required>
                            <span>I hereby declare that this project is my original work and all information provided is true and correct. I understand that any false information may lead to disqualification.</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Submit Project
                </button>
            </form>
        </div>
    </div>

    <script>
        // File upload name display
        document.getElementById('synopsis')?.addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });
        document.getElementById('report')?.addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });
        document.getElementById('presentation')?.addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });
        document.getElementById('code_files')?.addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });
        document.getElementById('output_images')?.addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });
    </script>
</body>
</html>