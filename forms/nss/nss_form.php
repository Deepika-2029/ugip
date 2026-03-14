<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'nss_system';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Personal Details
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $father_name = mysqli_real_escape_string($conn, $_POST['father_name']);
    $mother_name = mysqli_real_escape_string($conn, $_POST['mother_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $alternate_phone = mysqli_real_escape_string($conn, $_POST['alternate_phone']);
    $dob = $_POST['dob'];
    
    // Calculate age from DOB
    $birthDate = new DateTime($dob);
    $today = new DateTime('today');
    $age = $birthDate->diff($today)->y;
    
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $aadhar_number = $_POST['aadhar_number'];
    
    // Address Details
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $pincode = $_POST['pincode'];
    
    // Educational Details
    $college_name = mysqli_real_escape_string($conn, $_POST['college_name']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $semester = $_POST['semester'];
    $roll_number = mysqli_real_escape_string($conn, $_POST['roll_number']);
    $year_of_study = $_POST['year_of_study'];
    
    // NSS Details
    $nss_unit = mysqli_real_escape_string($conn, $_POST['nss_unit']);
    $previous_experience = $_POST['previous_experience'];
    $experience_details = mysqli_real_escape_string($conn, $_POST['experience_details']);
    $interests = mysqli_real_escape_string($conn, $_POST['interests']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    
    // Medical & Physical
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $medical_issues = $_POST['medical_issues'];
    $medical_details = mysqli_real_escape_string($conn, $_POST['medical_details']);
    $emergency_contact_name = mysqli_real_escape_string($conn, $_POST['emergency_contact_name']);
    $emergency_contact_phone = $_POST['emergency_contact_phone'];
    
    // Social Activities
    $availability = $_POST['availability'];
    $preferred_activities = mysqli_real_escape_string($conn, $_POST['preferred_activities']);
    $special_talents = mysqli_real_escape_string($conn, $_POST['special_talents']);
    
    // File Upload Handling
    $target_dir = "uploads/nss/";
    
    // Create directory if not exists
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    // Upload Photo
    $photo_path = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo_ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo_name = time() . '_photo_' . preg_replace('/[^a-zA-Z0-9]/', '_', $name) . '.' . $photo_ext;
        $photo_target = $target_dir . $photo_name;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $photo_target)) {
            $photo_path = $photo_target;
        }
    }
    
    // Upload Signature
    $signature_path = '';
    if (isset($_FILES['signature']) && $_FILES['signature']['error'] == 0) {
        $sig_ext = pathinfo($_FILES['signature']['name'], PATHINFO_EXTENSION);
        $sig_name = time() . '_sig_' . preg_replace('/[^a-zA-Z0-9]/', '_', $name) . '.' . $sig_ext;
        $sig_target = $target_dir . $sig_name;
        
        if (move_uploaded_file($_FILES['signature']['tmp_name'], $sig_target)) {
            $signature_path = $sig_target;
        }
    }
    
    // Upload ID Proof
    $id_proof_path = '';
    if (isset($_FILES['id_proof']) && $_FILES['id_proof']['error'] == 0) {
        $id_ext = pathinfo($_FILES['id_proof']['name'], PATHINFO_EXTENSION);
        $id_name = time() . '_id_' . preg_replace('/[^a-zA-Z0-9]/', '_', $name) . '.' . $id_ext;
        $id_target = $target_dir . $id_name;
        
        if (move_uploaded_file($_FILES['id_proof']['tmp_name'], $id_target)) {
            $id_proof_path = $id_target;
        }
    }
    
    // Insert into database
    $sql = "INSERT INTO nss_registrations (
        name, father_name, mother_name, email, phone, alternate_phone,
        dob, age, gender, blood_group, aadhar_number,
        address, city, district, state, pincode,
        college_name, course, semester, roll_number, year_of_study,
        nss_unit, previous_experience, experience_details, interests, skills,
        height, weight, medical_issues, medical_details,
        emergency_contact_name, emergency_contact_phone,
        photo_path, signature_path, id_proof_path,
        availability, preferred_activities, special_talents
    ) VALUES (
        '$name', '$father_name', '$mother_name', '$email', '$phone', '$alternate_phone',
        '$dob', '$age', '$gender', '$blood_group', '$aadhar_number',
        '$address', '$city', '$district', '$state', '$pincode',
        '$college_name', '$course', '$semester', '$roll_number', '$year_of_study',
        '$nss_unit', '$previous_experience', '$experience_details', '$interests', '$skills',
        '$height', '$weight', '$medical_issues', '$medical_details',
        '$emergency_contact_name', '$emergency_contact_phone',
        '$photo_path', '$signature_path', '$id_proof_path',
        '$availability', '$preferred_activities', '$special_talents'
    )";
    
    if (mysqli_query($conn, $sql)) {
        $success = "NSS Registration Successful! Your Application ID: NSS" . date('Y') . str_pad(mysqli_insert_id($conn), 5, '0', STR_PAD_LEFT);
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Page title for header
$pageTitle = "NSS Registration Form";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NSS Registration Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FF9933, #138808);
            min-height: 100vh;
            padding: 30px;
        }
        .container {
            max-width: 1300px;
            margin: 0 auto;
            background: white;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #FF9933, #138808);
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
            margin-bottom: 15px;
        }
        .header .motto {
            font-size: 24px;
            font-weight: bold;
            color: #FFD700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .badge {
            background: #FFD700;
            color: #138808;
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
            border-left: 5px solid #138808;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .section:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .section h2 {
            color: #138808;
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
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        label i {
            color: #FF9933;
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
            border-color: #138808;
            box-shadow: 0 0 0 3px rgba(19,136,8,0.1);
        }
        .file-upload {
            border: 2px dashed #FF9933;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            background: #fff9f0;
            cursor: pointer;
            transition: all 0.3s;
        }
        .file-upload:hover {
            background: #fff3e0;
            border-color: #138808;
        }
        .file-upload i {
            font-size: 40px;
            color: #FF9933;
            margin-bottom: 10px;
        }
        .radio-group {
            display: flex;
            gap: 30px;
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
        .btn-submit {
            background: linear-gradient(135deg, #FF9933, #138808);
            color: white;
            border: none;
            padding: 20px 50px;
            font-size: 20px;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255,153,51,0.4);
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
            background: #e8f5e9;
            color: #138808;
            border: 2px solid #138808;
        }
        .alert-error {
            background: #ffebee;
            color: #c62828;
            border: 2px solid #c62828;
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
                <i class="fas fa-hands-helping"></i>
                National Service Scheme (NSS)
            </h1>
            <p>"NOT ME BUT YOU"</p>
            <div class="motto">Education Through Community Service</div>
            <span class="badge">
                <i class="fas fa-calendar-alt"></i> Registration <?php echo date('Y'); ?>
            </span>
        </div>

        <div class="form-container">
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle fa-3x"></i>
                <div>
                    <h3>🎉 Registration Successful!</h3>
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

            <div class="info-text">
                <i class="fas fa-info-circle"></i>
                Fields marked with * are mandatory. All information provided will be kept confidential.
            </div>

            <form method="POST" enctype="multipart/form-data">
                <!-- Personal Details Section -->
                <div class="section">
                    <h2><i class="fas fa-user-circle"></i> Personal Details</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Full Name *</label>
                            <input type="text" name="name" required placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Father's Name *</label>
                            <input type="text" name="father_name" required placeholder="Father's name">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Mother's Name *</label>
                            <input type="text" name="mother_name" required placeholder="Mother's name">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email *</label>
                            <input type="email" name="email" required placeholder="your@email.com">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Mobile Number *</label>
                            <input type="tel" name="phone" required placeholder="10 digit mobile number" pattern="[0-9]{10}">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-phone-alt"></i> Alternate Number</label>
                            <input type="tel" name="alternate_phone" placeholder="Alternate contact">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-calendar"></i> Date of Birth *</label>
                            <input type="date" name="dob" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-venus-mars"></i> Gender *</label>
                            <select name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-tint"></i> Blood Group</label>
                            <select name="blood_group">
                                <option value="">Select Blood Group</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-id-card"></i> Aadhar Number</label>
                            <input type="text" name="aadhar_number" placeholder="12 digit Aadhar number" pattern="[0-9]{12}">
                        </div>
                    </div>
                </div>

                <!-- Address Section -->
                <div class="section">
                    <h2><i class="fas fa-map-marker-alt"></i> Address Details</h2>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label><i class="fas fa-home"></i> Address *</label>
                            <textarea name="address" rows="3" required placeholder="Enter your full address"></textarea>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-city"></i> City/Town *</label>
                            <input type="text" name="city" required placeholder="City">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-map"></i> District *</label>
                            <input type="text" name="district" required placeholder="District">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-globe"></i> State *</label>
                            <input type="text" name="state" required placeholder="State">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-mail-bulk"></i> Pincode *</label>
                            <input type="text" name="pincode" required placeholder="6 digit pincode" pattern="[0-9]{6}">
                        </div>
                    </div>
                </div>

                <!-- Educational Details -->
                <div class="section">
                    <h2><i class="fas fa-graduation-cap"></i> Educational Details</h2>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label><i class="fas fa-university"></i> College/Institute Name *</label>
                            <input type="text" name="college_name" required placeholder="Enter college name">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-book"></i> Course *</label>
                            <input type="text" name="course" required placeholder="e.g., B.Sc, BA, B.Com">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-layer-group"></i> Current Semester</label>
                            <input type="number" name="semester" placeholder="Current semester">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-hashtag"></i> Roll Number</label>
                            <input type="text" name="roll_number" placeholder="College roll number">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-calendar-alt"></i> Year of Study *</label>
                            <select name="year_of_study" required>
                                <option value="">Select Year</option>
                                <option value="1">1st Year</option>
                                <option value="2">2nd Year</option>
                                <option value="3">3rd Year</option>
                                <option value="4">4th Year</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- NSS Details -->
                <div class="section">
                    <h2><i class="fas fa-hands-helping"></i> NSS Details</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>NSS Unit</label>
                            <input type="text" name="nss_unit" placeholder="e.g., Unit 1, Unit 2">
                        </div>
                        <div class="form-group">
                            <label>Previous NSS Experience?</label>
                            <select name="previous_experience">
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Areas of Interest</label>
                            <input type="text" name="interests" placeholder="e.g., Teaching, Healthcare, Environment">
                        </div>
                        <div class="form-group full-width">
                            <label>Experience Details</label>
                            <textarea name="experience_details" rows="3" placeholder="If you have previous NSS experience, please provide details"></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label>Skills</label>
                            <textarea name="skills" rows="3" placeholder="List your skills (e.g., First aid, Teaching, Photography, etc.)"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Medical & Emergency -->
                <div class="section">
                    <h2><i class="fas fa-heartbeat"></i> Medical & Emergency Contact</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Height (cm)</label>
                            <input type="number" name="height" step="0.01" placeholder="e.g., 170.5">
                        </div>
                        <div class="form-group">
                            <label>Weight (kg)</label>
                            <input type="number" name="weight" step="0.01" placeholder="e.g., 65.5">
                        </div>
                        <div class="form-group">
                            <label>Any Medical Issues?</label>
                            <select name="medical_issues">
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Medical Details</label>
                            <textarea name="medical_details" rows="2" placeholder="If yes, please provide details"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Emergency Contact Name *</label>
                            <input type="text" name="emergency_contact_name" required placeholder="Name of person to contact in emergency">
                        </div>
                        <div class="form-group">
                            <label>Emergency Contact Phone *</label>
                            <input type="tel" name="emergency_contact_phone" required placeholder="Emergency contact number" pattern="[0-9]{10}">
                        </div>
                    </div>
                </div>

                <!-- Availability & Activities -->
                <div class="section">
                    <h2><i class="fas fa-clock"></i> Availability & Interests</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Availability for NSS Activities</label>
                            <select name="availability">
                                <option value="Both">Both Weekdays & Weekends</option>
                                <option value="Weekdays">Weekdays Only</option>
                                <option value="Weekends">Weekends Only</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Preferred Activities</label>
                            <input type="text" name="preferred_activities" placeholder="e.g., Blood donation, Tree plantation">
                        </div>
                        <div class="form-group">
                            <label>Special Talents</label>
                            <input type="text" name="special_talents" placeholder="e.g., Singing, Dancing, Sports">
                        </div>
                    </div>
                </div>

                <!-- Documents Upload -->
                <div class="section">
                    <h2><i class="fas fa-file"></i> Documents Upload</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Passport Size Photo</label>
                            <div class="file-upload" onclick="document.getElementById('photo').click()">
                                <i class="fas fa-camera"></i>
                                <p>Click to upload photo</p>
                                <small>JPG, PNG (Max 2MB)</small>
                            </div>
                            <input type="file" id="photo" name="photo" accept="image/*" style="display: none;">
                        </div>
                        <div class="form-group">
                            <label>Signature</label>
                            <div class="file-upload" onclick="document.getElementById('signature').click()">
                                <i class="fas fa-pen"></i>
                                <p>Click to upload signature</p>
                                <small>JPG, PNG (Max 1MB)</small>
                            </div>
                            <input type="file" id="signature" name="signature" accept="image/*" style="display: none;">
                        </div>
                        <div class="form-group">
                            <label>ID Proof (Aadhar/Voter)</label>
                            <div class="file-upload" onclick="document.getElementById('id_proof').click()">
                                <i class="fas fa-id-card"></i>
                                <p>Click to upload ID proof</p>
                                <small>PDF, JPG (Max 5MB)</small>
                            </div>
                            <input type="file" id="id_proof" name="id_proof" accept=".pdf,image/*" style="display: none;">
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
                                <span>I hereby declare that all the information provided is true and correct to the best of my knowledge. I understand that any false information may lead to disqualification. I agree to abide by the rules and regulations of NSS and commit to serving the community with dedication.</span>
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Submit NSS Application
                </button>
            </form>
        </div>
    </div>

    <script>
        // File upload name display
        document.getElementById('photo').addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });
        document.getElementById('signature').addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });
        document.getElementById('id_proof').addEventListener('change', function(e) {
            if (this.files[0]) {
                this.previousElementSibling.innerHTML = '<i class="fas fa-check-circle"></i> ' + this.files[0].name;
            }
        });
    </script>
</body>
</html>