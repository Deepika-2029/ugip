<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'leave_system';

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
    
    // Personal Information
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $father_name = mysqli_real_escape_string($conn, $_POST['father_name'] ?? '');
    $mother_name = mysqli_real_escape_string($conn, $_POST['mother_name'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $alternate_phone = mysqli_real_escape_string($conn, $_POST['alternate_phone'] ?? '');
    $dob = $_POST['dob'] ?? null;
    $gender = $_POST['gender'] ?? '';
    
    // College Details
    $college_name = mysqli_real_escape_string($conn, $_POST['college_name']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $branch = mysqli_real_escape_string($conn, $_POST['branch'] ?? '');
    $semester = !empty($_POST['semester']) ? (int)$_POST['semester'] : null;
    $roll_number = mysqli_real_escape_string($conn, $_POST['roll_number']);
    $enrollment_number = mysqli_real_escape_string($conn, $_POST['enrollment_number'] ?? '');
    $batch_year = mysqli_real_escape_string($conn, $_POST['batch_year'] ?? '');
    
    // Leave Details
    $leave_type = mysqli_real_escape_string($conn, $_POST['leave_type']);
    $leave_subject = mysqli_real_escape_string($conn, $_POST['leave_subject']);
    $leave_reason = mysqli_real_escape_string($conn, $_POST['leave_reason']);
    
    // Leave Duration
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $half_day = $_POST['half_day'] ?? 'No';
    $half_day_session = $_POST['half_day_session'] ?? 'Full Day';
    
    // Contact During Leave
    $address_during_leave = mysqli_real_escape_string($conn, $_POST['address_during_leave'] ?? '');
    $contact_during_leave = $_POST['contact_during_leave'] ?? '';
    $emergency_contact_name = mysqli_real_escape_string($conn, $_POST['emergency_contact_name'] ?? '');
    $emergency_contact_phone = $_POST['emergency_contact_phone'] ?? '';
    
    // Parent/Guardian Details
    $parent_name = mysqli_real_escape_string($conn, $_POST['parent_name'] ?? '');
    $parent_phone = $_POST['parent_phone'] ?? '';
    $parent_email = mysqli_real_escape_string($conn, $_POST['parent_email'] ?? '');
    $parent_consent = $_POST['parent_consent'] ?? 'Not Required';
    
    // Academic Year (auto-calculate)
    $current_year = date('Y');
    $next_year = $current_year + 1;
    $academic_year = $current_year . '-' . $next_year;
    
    // File Upload Handling
    $target_dir = "uploads/leaves/";
    
    // Create directory if not exists
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    // Upload Medical Certificate
    $medical_certificate_path = '';
    if (isset($_FILES['medical_certificate']) && $_FILES['medical_certificate']['error'] == 0) {
        $medical_ext = pathinfo($_FILES['medical_certificate']['name'], PATHINFO_EXTENSION);
        $medical_name = time() . '_medical_' . preg_replace('/[^a-zA-Z0-9]/', '_', $student_name) . '.' . $medical_ext;
        $medical_target = $target_dir . $medical_name;
        
        if (move_uploaded_file($_FILES['medical_certificate']['tmp_name'], $medical_target)) {
            $medical_certificate_path = $medical_target;
        }
    }
    
    // Upload Supporting Document
    $supporting_document_path = '';
    if (isset($_FILES['supporting_document']) && $_FILES['supporting_document']['error'] == 0) {
        $support_ext = pathinfo($_FILES['supporting_document']['name'], PATHINFO_EXTENSION);
        $support_name = time() . '_support_' . preg_replace('/[^a-zA-Z0-9]/', '_', $student_name) . '.' . $support_ext;
        $support_target = $target_dir . $support_name;
        
        if (move_uploaded_file($_FILES['supporting_document']['tmp_name'], $support_target)) {
            $supporting_document_path = $support_target;
        }
    }
    
    // Insert into database
    $sql = "INSERT INTO leave_applications (
        student_name, father_name, mother_name, email, phone, alternate_phone,
        dob, gender, college_name, course, branch, semester, roll_number,
        enrollment_number, batch_year, leave_type, leave_subject, leave_reason,
        from_date, to_date, half_day, half_day_session,
        address_during_leave, contact_during_leave,
        emergency_contact_name, emergency_contact_phone,
        parent_name, parent_phone, parent_email, parent_consent,
        medical_certificate_path, supporting_document_path,
        academic_year, ip_address, user_agent
    ) VALUES (
        '$student_name', '$father_name', '$mother_name', '$email', '$phone', '$alternate_phone',
        " . ($dob ? "'$dob'" : "NULL") . ", '$gender', '$college_name', '$course', '$branch', 
        " . ($semester ? $semester : "NULL") . ", '$roll_number', '$enrollment_number', '$batch_year',
        '$leave_type', '$leave_subject', '$leave_reason',
        '$from_date', '$to_date', '$half_day', '$half_day_session',
        '$address_during_leave', '$contact_during_leave',
        '$emergency_contact_name', '$emergency_contact_phone',
        '$parent_name', '$parent_phone', '$parent_email', '$parent_consent',
        '$medical_certificate_path', '$supporting_document_path',
        '$academic_year', '$ip_address', '$user_agent'
    )";
    
    if (mysqli_query($conn, $sql)) {
        $application_id = "LEAVE" . date('Ymd') . str_pad(mysqli_insert_id($conn), 4, '0', STR_PAD_LEFT);
        $success = "Leave application submitted successfully! Your Application ID: " . $application_id;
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
    <title>Leave Application Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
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
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            border-left: 5px solid #667eea;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .section h2 {
            color: #667eea;
            margin-bottom: 25px;
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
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
            color: #667eea;
            margin-right: 5px;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        .date-range {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .date-range input {
            flex: 1;
        }
        .radio-group {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: normal;
            cursor: pointer;
        }
        .radio-group input[type="radio"] {
            width: auto;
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
            padding: 18px 40px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102,126,234,0.3);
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
        .info-box {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            color: #0d47a1;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .total-days {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            display: inline-block;
            font-weight: bold;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                <i class="fas fa-calendar-alt"></i>
                Leave Application Form
            </h1>
            <p>Submit your leave request - Student Leave Management System</p>
            <span class="badge">
                <i class="fas fa-clock"></i> Academic Year <?php echo date('Y') . '-' . (date('Y')+1); ?>
            </span>
        </div>

        <div class="form-container">
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle fa-3x"></i>
                <div>
                    <h3>✅ Application Submitted!</h3>
                    <p><?php echo $success; ?></p>
                    <p><strong>Please save this Application ID for future reference.</strong></p>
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

            <div class="info-box">
                <i class="fas fa-info-circle fa-2x"></i>
                <div>
                    <strong>Important:</strong> Fields marked with * are mandatory. Please ensure all information is correct before submitting.
                </div>
            </div>

            <form method="POST" enctype="multipart/form-data" id="leaveForm">
                <!-- Personal Information -->
                <div class="section">
                    <h2><i class="fas fa-user-graduate"></i> Personal Information</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Full Name *</label>
                            <input type="text" name="student_name" required placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label>Father's Name</label>
                            <input type="text" name="father_name" placeholder="Father's name">
                        </div>
                        <div class="form-group">
                            <label>Mother's Name</label>
                            <input type="text" name="mother_name" placeholder="Mother's name">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email *</label>
                            <input type="email" name="email" required placeholder="your@email.com">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Phone *</label>
                            <input type="tel" name="phone" required placeholder="10 digit mobile number">
                        </div>
                        <div class="form-group">
                            <label>Alternate Phone</label>
                            <input type="tel" name="alternate_phone" placeholder="Alternate contact">
                        </div>
                        <div class="form-group">
                            <label>Date of Birth</label>
                            <input type="date" name="dob">
                        </div>
                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender">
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
                            <label><i class="fas fa-school"></i> College/Institute Name *</label>
                            <input type="text" name="college_name" required placeholder="Enter college name">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-book"></i> Course *</label>
                            <input type="text" name="course" required placeholder="e.g., B.Tech, MCA">
                        </div>
                        <div class="form-group">
                            <label>Branch/Specialization</label>
                            <input type="text" name="branch" placeholder="e.g., Computer Science">
                        </div>
                        <div class="form-group">
                            <label>Current Semester</label>
                            <input type="number" name="semester" placeholder="e.g., 4">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-hashtag"></i> Roll Number *</label>
                            <input type="text" name="roll_number" required placeholder="Your roll number">
                        </div>
                        <div class="form-group">
                            <label>Enrollment Number</label>
                            <input type="text" name="enrollment_number" placeholder="University enrollment number">
                        </div>
                        <div class="form-group">
                            <label>Batch Year</label>
                            <input type="text" name="batch_year" placeholder="e.g., 2022-2026">
                        </div>
                    </div>
                </div>

                <!-- Leave Details -->
                <div class="section">
                    <h2><i class="fas fa-calendar-minus"></i> Leave Details</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Leave Type *</label>
                            <select name="leave_type" required>
                                <option value="">Select Leave Type</option>
                                <option value="Sick Leave">🤒 Sick Leave</option>
                                <option value="Emergency Leave">🚨 Emergency Leave</option>
                                <option value="Personal Leave">👤 Personal Leave</option>
                                <option value="Medical Leave">🏥 Medical Leave</option>
                                <option value="Family Function">🎉 Family Function</option>
                                <option value="Vacation">🏖️ Vacation</option>
                                <option value="Other">🔄 Other</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label><i class="fas fa-heading"></i> Subject *</label>
                            <input type="text" name="leave_subject" required placeholder="Brief subject of leave application">
                        </div>
                        <div class="form-group full-width">
                            <label><i class="fas fa-align-left"></i> Reason for Leave *</label>
                            <textarea name="leave_reason" rows="4" required placeholder="Explain your reason for leave in detail..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Leave Duration -->
                <div class="section">
                    <h2><i class="fas fa-clock"></i> Leave Duration</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label><i class="fas fa-calendar-plus"></i> From Date *</label>
                            <input type="date" name="from_date" id="from_date" required onchange="calculateDays()">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-calendar-check"></i> To Date *</label>
                            <input type="date" name="to_date" id="to_date" required onchange="calculateDays()">
                        </div>
                        <div class="form-group">
                            <label>Half Day?</label>
                            <select name="half_day" id="half_day" onchange="toggleHalfDay()">
                                <option value="No">Full Day</option>
                                <option value="Yes">Half Day</option>
                            </select>
                        </div>
                        <div class="form-group" id="half_day_session_div">
                            <label>Session</label>
                            <select name="half_day_session">
                                <option value="Full Day">Full Day</option>
                                <option value="First Half">First Half</option>
                                <option value="Second Half">Second Half</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Total Days</label>
                            <div class="total-days" id="total_days">0 days</div>
                        </div>
                    </div>
                </div>

                <!-- Contact During Leave -->
                <div class="section">
                    <h2><i class="fas fa-address-card"></i> Contact During Leave</h2>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>Address During Leave</label>
                            <textarea name="address_during_leave" rows="2" placeholder="Where will you be during leave?"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Contact Number During Leave</label>
                            <input type="tel" name="contact_during_leave" placeholder="Number where you can be reached">
                        </div>
                        <div class="form-group">
                            <label>Emergency Contact Name</label>
                            <input type="text" name="emergency_contact_name" placeholder="Emergency contact person">
                        </div>
                        <div class="form-group">
                            <label>Emergency Contact Phone</label>
                            <input type="tel" name="emergency_contact_phone" placeholder="Emergency contact number">
                        </div>
                    </div>
                </div>

                <!-- Parent/Guardian Details -->
                <div class="section">
                    <h2><i class="fas fa-users"></i> Parent/Guardian Details</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Parent/Guardian Name</label>
                            <input type="text" name="parent_name" placeholder="Parent's full name">
                        </div>
                        <div class="form-group">
                            <label>Parent Phone</label>
                            <input type="tel" name="parent_phone" placeholder="Parent's contact number">
                        </div>
                        <div class="form-group">
                            <label>Parent Email</label>
                            <input type="email" name="parent_email" placeholder="parent@email.com">
                        </div>
                        <div class="form-group">
                            <label>Parent Consent</label>
                            <select name="parent_consent">
                                <option value="Not Required">Not Required</option>
                                <option value="Yes">Yes, obtained</option>
                                <option value="No">No, not obtained</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Documents Upload -->
                <div class="section">
                    <h2><i class="fas fa-paperclip"></i> Documents (Optional)</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Medical Certificate</label>
                            <div class="file-upload" onclick="document.getElementById('medical_certificate').click()">
                                <i class="fas fa-file-medical"></i>
                                <p>Click to upload medical certificate</p>
                                <small>PDF, JPG (Max 5MB)</small>
                            </div>
                            <input type="file" id="medical_certificate" name="medical_certificate" accept=".pdf,.jpg,.jpeg,.png" style="display: none;">
                        </div>
                        <div class="form-group">
                            <label>Supporting Document</label>
                            <div class="file-upload" onclick="document.getElementById('supporting_document').click()">
                                <i class="fas fa-file-alt"></i>
                                <p>Click to upload supporting document</p>
                                <small>PDF, DOC, JPG (Max 5MB)</small>
                            </div>
                            <input type="file" id="supporting_document" name="supporting_document" accept=".pdf,.doc,.docx,.jpg,.png" style="display: none;">
                        </div>
                    </div>
                </div>

                <!-- Declaration -->
                <div class="section">
                    <h2><i class="fas fa-check-circle"></i> Declaration</h2>
                    <div class="form-group">
                        <div class="radio-group">
                            <label>
                                <input type="checkbox" required>
                                <span>I hereby declare that all the information provided is true and correct. I understand that any false information may lead to rejection of my leave application.</span>
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Submit Leave Application
                </button>
            </form>
        </div>
    </div>

    <script>
        // Calculate total days
        function calculateDays() {
            const fromDate = document.getElementById('from_date').value;
            const toDate = document.getElementById('to_date').value;
            
            if (fromDate && toDate) {
                const from = new Date(fromDate);
                const to = new Date(toDate);
                const diffTime = Math.abs(to - from);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                
                document.getElementById('total_days').textContent = diffDays + ' day' + (diffDays > 1 ? 's' : '');
            }
        }

        // Toggle half day session
        function toggleHalfDay() {
            const halfDay = document.getElementById('half_day').value;
            const halfDayDiv = document.getElementById('half_day_session_div');
            
            if (halfDay === 'Yes') {
                halfDayDiv.style.display = 'block';
            } else {
                halfDayDiv.style.display = 'none';
            }
        }

        // File upload name display
        document.getElementById('medical_certificate')?.addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });
        
        document.getElementById('supporting_document')?.addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });

        // Form validation
        document.getElementById('leaveForm').addEventListener('submit', function(e) {
            const fromDate = document.getElementById('from_date').value;
            const toDate = document.getElementById('to_date').value;
            
            if (fromDate && toDate) {
                const from = new Date(fromDate);
                const to = new Date(toDate);
                
                if (to < from) {
                    e.preventDefault();
                    alert('To date cannot be before from date');
                }
            }
        });

        // Initialize
        toggleHalfDay();
    </script>
</body>
</html>