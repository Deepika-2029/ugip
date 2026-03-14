<?php
// admin/index.php - SINGLE LOGIN PAGE
require_once '../includes/config.php';

// Check if already logged in
if (isset($_SESSION['user_id'])) {
    require_once 'includes/auth.php';
    redirectBasedOnRole();
}

// Get college settings
$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            max-width: 450px;
            width: 100%;
            margin: 0 auto;
        }

        /* College Header */
        .college-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .college-logo {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 45px;
            color: #667eea;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 4px solid rgba(255, 255, 255, 0.3);
        }

        .college-header h2 {
            color: white;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .college-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            font-weight: 400;
        }

        /* Login Card */
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h3 {
            color: #333;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .login-header p {
            color: #666;
            font-size: 14px;
        }

        /* Role Selection Tabs */
        .role-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            background: #f0f5ff;
            padding: 5px;
            border-radius: 12px;
        }

        .role-tab {
            flex: 1;
            text-align: center;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
            color: #666;
        }

        .role-tab i {
            display: block;
            font-size: 20px;
            margin-bottom: 5px;
        }

        .role-tab.active {
            background: white;
            color: #667eea;
            box-shadow: 0 4px 10px rgba(102, 126, 234, 0.2);
        }

        .role-tab[data-role="super_admin"].active { color: #667eea; }
        .role-tab[data-role="department_admin"].active { color: #f5576c; }
        .role-tab[data-role="faculty"].active { color: #4facfe; }

        /* Form Groups */
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
            font-weight: 500;
        }

        .form-group .input-icon {
            position: absolute;
            left: 15px;
            top: 42px;
            color: #999;
            font-size: 16px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }

        .form-group input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        /* Role-specific input focus */
        .role-super_admin .form-group input:focus {
            border-color: #667eea;
        }
        .role-department_admin .form-group input:focus {
            border-color: #f5576c;
        }
        .role-faculty .form-group input:focus {
            border-color: #4facfe;
        }

        /* Options Row */
        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 14px;
        }

        .remember-me input {
            width: 16px;
            height: 16px;
            accent-color: #667eea;
        }

        .forgot-link {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* Login Button */
        .login-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .login-btn i {
            font-size: 18px;
        }

        .btn-super_admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .btn-department_admin {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .btn-faculty {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Role Info Box */
        .role-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
        }

        .role-info p {
            margin: 0;
            font-size: 13px;
            color: #666;
        }

        .role-info i {
            margin-right: 5px;
        }

        .info-super_admin { color: #667eea; }
        .info-department_admin { color: #f5576c; }
        .info-faculty { color: #4facfe; }

        /* Error Message */
        .error-message {
            background: #fee;
            color: #c00;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid #c00;
        }

        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
        }

        .login-footer a {
            color: white;
            text-decoration: none;
            font-weight: 600;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        /* Demo Credentials */
        .demo-credentials {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
            color: white;
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .demo-credentials h6 {
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .demo-credentials ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .demo-credentials li {
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .demo-credentials i {
            width: 16px;
        }

        .cred-super_admin i { color: #667eea; }
        .cred-department_admin i { color: #f5576c; }
        .cred-faculty i { color: #4facfe; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <!-- College Header -->
        <div class="college-header">
            <div class="college-logo">
                <i class="fas fa-university"></i>
            </div>
            <h2><?php echo SITE_NAME; ?></h2>
            <p>Empowering Technical Education Since 1956</p>
        </div>

        <!-- Login Card -->
        <div class="login-card">
            <div class="login-header">
                <h3>Admin Login</h3>
                <p>Select your role and login to continue</p>
            </div>

            <!-- Role Selection Tabs -->
            <div class="role-tabs">
                <div class="role-tab active" data-role="super_admin" onclick="switchRole('super_admin')">
                    <i class="fas fa-crown"></i>
                    <span>Super Admin</span>
                </div>
                <div class="role-tab" data-role="department_admin" onclick="switchRole('department_admin')">
                    <i class="fas fa-building"></i>
                    <span>Department</span>
                </div>
                <div class="role-tab" data-role="faculty" onclick="switchRole('faculty')">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span>Faculty</span>
                </div>
            </div>

            <!-- Error Message (if any) -->
            <?php if(isset($_GET['error'])): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?php 
                    if($_GET['error'] == 'invalid') echo "Invalid username or password";
                    elseif($_GET['error'] == 'inactive') echo "Your account is inactive. Contact admin.";
                    else echo "Login failed. Please try again.";
                ?>
            </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form action="login-process.php" method="POST" id="loginForm">
                <input type="hidden" name="role" id="selectedRole" value="super_admin">
                
                <div class="form-group">
                    <label>Username / Email</label>
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="username" placeholder="Enter your username" required autofocus>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>

                <div class="options-row">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                </div>

                <button type="submit" class="login-btn btn-super_admin" id="loginButton">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login as Super Admin</span>
                </button>
            </form>

            <!-- Role Information -->
            <div class="role-info" id="roleInfo">
                <p><i class="fas fa-info-circle info-super_admin"></i> <strong>Super Admin:</strong> Full system access, manage all departments, users & settings</p>
            </div>

            <!-- Demo Credentials (Remove in production) -->
            <div class="demo-credentials">
                <h6><i class="fas fa-key"></i> Demo Credentials</h6>
                <ul>
                    <li class="cred-super_admin"><i class="fas fa-crown"></i> superadmin / admin123</li>
                    <li class="cred-department_admin"><i class="fas fa-building"></i> cse_dept / dept123</li>
                    <li class="cred-faculty"><i class="fas fa-chalkboard-teacher"></i> rajesh.kumar / faculty123</li>
                </ul>
            </div>
        </div>

        <!-- Footer -->
        <div class="login-footer">
            <p>&copy; <?php echo date('Y'); ?> UGIP. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Contact</a></p>
            <p style="margin-top: 10px; font-size: 12px;">Managed by Computer Science Department</p>
        </div>
    </div>

    <!-- JavaScript for Role Switching -->
    <script>
        function switchRole(role) {
            // Update active tab
            document.querySelectorAll('.role-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelector(`.role-tab[data-role="${role}"]`).classList.add('active');

            // Update hidden input
            document.getElementById('selectedRole').value = role;

            // Update login button
            const loginBtn = document.getElementById('loginButton');
            const loginBtnSpan = loginBtn.querySelector('span');
            
            // Remove all role classes
            loginBtn.classList.remove('btn-super_admin', 'btn-department_admin', 'btn-faculty');
            
            // Add appropriate class and update text
            if(role === 'super_admin') {
                loginBtn.classList.add('btn-super_admin');
                loginBtnSpan.textContent = 'Login as Super Admin';
            } else if(role === 'department_admin') {
                loginBtn.classList.add('btn-department_admin');
                loginBtnSpan.textContent = 'Login as Department Admin';
            } else {
                loginBtn.classList.add('btn-faculty');
                loginBtnSpan.textContent = 'Login as Faculty';
            }

            // Update role info
            const roleInfo = document.getElementById('roleInfo');
            if(role === 'super_admin') {
                roleInfo.innerHTML = '<p><i class="fas fa-info-circle info-super_admin"></i> <strong>Super Admin:</strong> Full system access, manage all departments, users & settings</p>';
            } else if(role === 'department_admin') {
                roleInfo.innerHTML = '<p><i class="fas fa-info-circle info-department_admin"></i> <strong>Department Admin:</strong> Manage faculty, students, notices & events for your department</p>';
            } else {
                roleInfo.innerHTML = '<p><i class="fas fa-info-circle info-faculty"></i> <strong>Faculty:</strong> View profile, classes, take attendance, enter marks & check timetable</p>';
            }
        }

        // Form submission with loading effect
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('loginButton');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
            btn.disabled = true;
            
            // Form will submit normally, but button shows loading
            // Remove disabled after 10 seconds in case of error
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 10000);
        });

        // Pre-fill demo credentials (optional - remove in production)
        document.addEventListener('DOMContentLoaded', function() {
            // Uncomment below to auto-fill demo credentials
            // const inputs = document.querySelectorAll('input');
            // inputs[0].value = 'superadmin';
            // inputs[1].value = 'admin123';
        });
    </script>
</body>
</html>