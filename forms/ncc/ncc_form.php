<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'ncc_system';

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
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $pincode = $_POST['pincode'];
    
    // Educational Details
    $college_name = mysqli_real_escape_string($conn, $_POST['college_name']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $semester = $_POST['semester'];
    $roll_number = mysqli_real_escape_string($conn, $_POST['roll_number']);
    $year_of_study = $_POST['year_of_study'];
    
    // NCC Details
    $ncc_directorate = mysqli_real_escape_string($conn, $_POST['ncc_directorate']);
    $ncc_unit = mysqli_real_escape_string($conn, $_POST['ncc_unit']);
    $ncc_battalion = mysqli_real_escape_string($conn, $_POST['ncc_battalion']);
    $ncc_regiment = mysqli_real_escape_string($conn, $_POST['ncc_regiment']);
    $previous_experience = $_POST['previous_experience'];
    $experience_details = mysqli_real_escape_string($conn, $_POST['experience_details']);
    
    // Medical Details
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $medical_issues = $_POST['medical_issues'];
    $medical_details = mysqli_real_escape_string($conn, $_POST['medical_details']);
    
    // File Upload Handling
    $target_dir = "uploads/ncc/";
    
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
    $sql = "INSERT INTO ncc_registrations (
        name, father_name, mother_name, email, phone, alternate_phone,
        dob, age, gender, blood_group, address, city, state, pincode,
        college_name, course, semester, roll_number, year_of_study,
        ncc_directorate, ncc_unit, ncc_battalion, ncc_regiment,
        previous_experience, experience_details,
        height, weight, medical_issues, medical_details,
        photo_path, signature_path, id_proof_path
    ) VALUES (
        '$name', '$father_name', '$mother_name', '$email', '$phone', '$alternate_phone',
        '$dob', '$age', '$gender', '$blood_group', '$address', '$city', '$state', '$pincode',
        '$college_name', '$course', '$semester', '$roll_number', '$year_of_study',
        '$ncc_directorate', '$ncc_unit', '$ncc_battalion', '$ncc_regiment',
        '$previous_experience', '$experience_details',
        '$height', '$weight', '$medical_issues', '$medical_details',
        '$photo_path', '$signature_path', '$id_proof_path'
    )";
    
    if (mysqli_query($conn, $sql)) {
        $success = "NCC Registration Successful! Your Application ID: NCC" . date('Y') . str_pad(mysqli_insert_id($conn), 5, '0', STR_PAD_LEFT);
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Page title for header
$pageTitle = "NCC Registration";
?>


<style>
    /* NCC Form Specific Styles */
    .ncc-container {
        max-width: 1200px;
        margin: 30px auto;
        padding: 0 20px;
    }
    .ncc-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .ncc-header {
        background: linear-gradient(135deg, #013220, #006400);
        color: white;
        padding: 30px;
        text-align: center;
    }
    .ncc-header h2 {
        font-size: 32px;
        margin-bottom: 10px;
    }
    .ncc-header h2 i {
        margin-right: 15px;
    }
    .ncc-header p {
        opacity: 0.9;
        font-size: 16px;
    }
    .ncc-body {
        padding: 40px;
    }
    .section {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        border-left: 5px solid #006400;
    }
    .section h3 {
        color: #006400;
        margin-bottom: 20px;
        font-size: 20px;
    }
    .section h3 i {
        margin-right: 10px;
    }
    .form-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    .form-group {
        margin-bottom: 15px;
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
        color: #006400;
        margin-right: 5px;
    }
    input, select, textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }
    input:focus, select:focus, textarea:focus {
        outline: none;
        border-color: #006400;
        box-shadow: 0 0 0 3px rgba(0,100,0,0.1);
    }
    .file-upload {
        border: 2px dashed #006400;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        background: #f8f9fa;
        cursor: pointer;
    }
    .file-upload:hover {
        background: #e8f5e9;
    }
    .file-upload i {
        font-size: 30px;
        color: #006400;
        margin-bottom: 10px;
    }
    .btn-submit {
        background: linear-gradient(135deg, #013220, #006400);
        color: white;
        border: none;
        padding: 18px 40px;
        font-size: 18px;
        font-weight: bold;
        border-radius: 10px;
        cursor: pointer;
        width: 100%;
        transition: 0.3s;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(0,100,0,0.3);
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
        color: #006400;
        border: 2px solid #006400;
    }
    .alert-error {
        background: #ffebee;
        color: #c62828;
        border: 2px solid #c62828;
    }
    .badge {
        background: #FFD700;
        color: #013220;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 14px;
        display: inline-block;
        margin-top: 10px;
    }
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        .form-group.full-width {
            grid-column: span 1;
        }
        .ncc-body {
            padding: 20px;
        }
    }
</style>

<div class="ncc-container">
    <div class="ncc-card">
        <div class="ncc-header">
            <h2><i class="fas fa-shield-alt"></i> NCC Registration Form <?php echo date('Y'); ?></h2>
            <p>"Unity and Discipline" - Join the Elite Force</p>
            <span class="badge"><i class="fas fa-clock"></i> Last Date: 31 March <?php echo date('Y'); ?></span>
        </div>

        <div class="ncc-body">
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle fa-2x"></i>
                <div>
                    <strong>🎉 Registration Successful!</strong><br>
                    <?php echo $success; ?><br>
                    <small>Please note your Application ID for future reference.</small>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle fa-2x"></i>
                <div>
                    <strong>Error!</strong><br>
                    <?php echo $error; ?>
                </div>
            </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <!-- Personal Details Section -->
                <div class="section">
                    <h3><i class="fas fa-user"></i> Personal Details</h3>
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
                            <label><i class="fas fa-phone"></i> Alternate Number</label>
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
                    </div>
                </div>

                <!-- Address Section -->
                <div class="section">
                    <h3><i class="fas fa-map-marker-alt"></i> Address Details</h3>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label><i class="fas fa-address-card"></i> Address *</label>
                            <textarea name="address" rows="3" required placeholder="Enter your full address"></textarea>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-city"></i> City *</label>
                            <input type="text" name="city" required placeholder="City">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-map"></i> State *</label>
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
                    <h3><i class="fas fa-graduation-cap"></i> Educational Details</h3>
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
                            <label><i class="fas fa-layer-group"></i> Semester/Year</label>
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

                <!-- NCC Details -->
                <div class="section">
                    <h3><i class="fas fa-shield-alt"></i> NCC Details</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>NCC Directorate</label>
                            <input type="text" name="ncc_directorate" placeholder="e.g., UP, MP">
                        </div>
                        <div class="form-group">
                            <label>NCC Unit</label>
                            <input type="text" name="ncc_unit" placeholder="Unit name">
                        </div>
                        <div class="form-group">
                            <label>NCC Battalion</label>
                            <input type="text" name="ncc_battalion" placeholder="Battalion">
                        </div>
                        <div class="form-group">
                            <label>NCC Regiment</label>
                            <input type="text" name="ncc_regiment" placeholder="Regiment">
                        </div>
                        <div class="form-group">
                            <label>Previous Experience?</label>
                            <select name="previous_experience">
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Experience Details</label>
                            <textarea name="experience_details" rows="3" placeholder="If yes, please provide details"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Medical & Physical -->
                <div class="section">
                    <h3><i class="fas fa-heartbeat"></i> Medical & Physical Details</h3>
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
                            <textarea name="medical_details" rows="3" placeholder="If yes, please provide details"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Documents Upload -->
                <div class="section">
                    <h3><i class="fas fa-file"></i> Documents Upload</h3>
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
                    <h3><i class="fas fa-check-circle"></i> Declaration</h3>
                    <div style="background: #fff; padding: 20px; border-radius: 10px;">
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" required>
                            <span>I hereby declare that all the information provided is true and correct to the best of my knowledge. I understand that any false information may lead to disqualification.</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Submit NCC Application
                </button>
            </form>
        </div>
    </div>
</div>