<?php
// includes/header.php
// ✅ db_connection.php ki jagah config.php include karo
require_once __DIR__ . '/config.php';

// Page title
$pageTitle = isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME;

// Extra CSS
$extraCSS = isset($extraCSS) ? $extraCSS : [];

// Extra JS
$extraJS = isset($extraJS) ? $extraJS : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="UTTARAKHAND GOVERNMENT INSTITUTE OF POLYTECHNIC , NAINITAL(UGIP) - Premier technical education institute in Uttarakhand offering courses in Engineering, IT, and Pharmacy">
  <meta name="keywords" content="polytechnic college, technical education, engineering, nainital, uttarakhand, diploma courses">
  <meta name="author" content="UTTARAKHAND GOVERNMENT INSTITUTE OF POLYTECHNIC , NAINITAL(UGIP)">
  
  <title>UGIP Nainital - <?php echo isset($pageTitle) ? $pageTitle : 'Government Polytechnic Nainital'; ?></title>
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <!-- AOS Animation Library -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/nav.css">
  <?php if(isset($extraCSS)): ?>
    <?php foreach($extraCSS as $css): ?>
      <link rel="stylesheet" href="assets/css/<?php echo $css; ?>">
    <?php endforeach; ?>
  <?php endif; ?>
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
      background: #f8f9fa;
    }
    
    :root {
      --primary-color: #0d6efd;
      --secondary-color: #6c757d;
      --success-color: #198754;
      --bg-light: #f8f9fa;
      --bg-dark: #212529;
      --text-light: #6c757d;
      --text-dark: #343a40;
      --border-color: #dee2e6;
      --shadow-sm: 0 2px 4px rgba(0,0,0,0.1);
      --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
      --shadow-lg: 0 10px 15px rgba(0,0,0,0.1);
      --transition: all 0.3s ease;
    }
    
    .section-title {
      font-size: 2.5rem;
      font-weight: 600;
      color: var(--text-dark);
      margin-bottom: 2rem;
      position: relative;
      padding-bottom: 1rem;
    }
    
    .section-title:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: var(--primary-color);
    }
    
    .section-title.text-start:after {
      left: 0;
      transform: none;
    }
    
    .btn {
      padding: 10px 25px;
      border-radius: 5px;
      font-weight: 500;
      transition: var(--transition);
    }
    
    .btn:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }
    
    .hover-animate {
      transition: var(--transition);
    }
    
    .hover-animate:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }
    
    .back-to-top {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 50px;
      height: 50px;
      background: var(--primary-color);
      color: white;
      border: none;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      opacity: 0;
      visibility: hidden;
      transition: var(--transition);
      z-index: 1000;
      border: 2px solid white;
      box-shadow: var(--shadow-md);
    }
    
    .back-to-top.visible {
      opacity: 1;
      visibility: visible;
    }
    
    .back-to-top:hover {
      background: var(--text-dark);
      transform: translateY(-3px);
    }

    /* Admin Button Styles */
    .admin-btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 50px;
      font-weight: 500;
      font-size: 0.9rem;
      transition: all 0.3s;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    
    .admin-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
      color: white;
    }
    
    .admin-btn i {
      font-size: 1.1rem;
    }
    
    /* Mobile Admin Button */
    .mobile-admin-btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 50px;
      font-weight: 500;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin: 10px 0;
    }
    
    .mobile-admin-btn:hover {
      color: white;
    }
  </style>
</head>
<body>
  <!-- Header Section Starts from here -->
  <!-- === HEADER – DESKTOP SLIDE‑UP 70px, STICKY TOP, 2‑COL MOBILE GRID === -->
  <header class="site-header">
    <!-- Top Bar (desktop only) -->
    <div class="top-bar d-none d-lg-flex justify-content-between align-items-center">
      <div class="container-fluid">
        <div class="row align-items-center">
          <div class="col-lg-6 d-flex align-items-center flex-wrap gap-3">
            <a href="index.php" class="login-btn btn btn-outline-secondary btn-sm"><i class="bi bi-box-arrow-in-right me-1 bi-animate"></i> Login</a>
            <a href="about.php" class="text-decoration-none"><i class="bi bi-info-circle me-1 bi-animate"></i> About</a>
            <a href="notice.php" class="text-decoration-none"><i class="bi bi-megaphone me-1 bi-animate"></i> Notices</a>
            <a href="event.php" class="text-decoration-none"><i class="bi bi-calendar-event me-1 bi-animate"></i> Events</a>
            <a href="studymat.php" class="text-decoration-none"><i class="bi bi-download me-1 bi-animate"></i> Downloads</a>
          </div>
          <div class="col-lg-6 d-flex justify-content-lg-end align-items-center flex-wrap gap-3">
            <!-- 🔴 ADMIN BUTTON ADDED HERE - DESKTOP -->
            <a href="admin/index.php" class="admin-btn">
              <i class="bi bi-shield-lock"></i> Admin Panel
            </a>
            <a href="gallery.php" class="text-decoration-none"><i class="bi bi-images me-1 bi-animate"></i> Gallery</a>
            <a href="contact.php" class="text-decoration-none"><i class="bi bi-envelope me-1 bi-animate"></i> Contact</a>
            <div class="social-icons d-flex align-items-center gap-2">
              <a href="https://www.facebook.com/share/1KJ6XJQ46p/"><i class="bi bi-facebook bi-animate"></i></a>
              <a href="http://www.linkedin.com/in/goverment-polytechnic-nainital-07b032385"><i class="bi bi-linkedin bi-animate"></i></a>
              <a href="https://x.com/GNainital88287/status/1970092379228065815"><i class="bi bi-twitter-x bi-animate"></i></a>
              <a href="https://youtube.com/@govermentpolytechnicnainital?si=LpetDWfnjCnWO7Wh"><i class="bi bi-youtube bi-animate"></i></a>
              <a href="https://www.instagram.com/gpnainital_1975/"><i class="bi bi-instagram bi-animate"></i></a>
              <a href="https://t.me/govermentpolytechnicnainital"><i class="bi bi-telegram bi-animate"></i></a>
            </div>
            <a href="https://admissions.ubterjeep.co.in/" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square me-1 bi-animate"></i> Apply Now</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
      <div class="container-fluid">
        <!-- Brand Section (two logos) -->
        <div class="d-flex align-items-center navbar-brand-container">
          <a class="navbar-brand text-center" href="index.php">
            <img src="assets/images/UGIPlogo .png" alt="UGIP Logo">
            <div class="brand-text mt-1">UGIP Nainital</div>
          </a>
          <a class="navbar-brand text-center" href="https://aicte.gov.in/">
            <img src="assets/images/AICTE LOGO.png" alt="AICTE Logo">
            <div class="brand-text mt-1">Affiliated By</div>
          </a>
        </div>

        <!-- HAMBURGER BUTTON -->
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
          <span></span><span></span><span></span>
        </button>

        <!-- Collapsible Menu -->
        <div class="collapse navbar-collapse" id="navbarContent">
          <!-- CLOSE BUTTON INSIDE MENU -->
          <button type="button" class="menu-close-btn d-lg-none" aria-label="Close menu">
            <i class="bi bi-x-lg"></i>
          </button>

          <!-- Mobile Top Bar -->
          <div class="d-lg-none mobile-top-bar">
            <div class="mobile-top-links">
              <a href="about.php"><i class="bi bi-info-circle"></i> About</a>
              <a href="notice.php"><i class="bi bi-megaphone"></i> Notices</a>
              <a href="event.php"><i class="bi bi-calendar-event"></i> Events</a>
              <a href="studymat.php"><i class="bi bi-download"></i> Downloads</a>
              <a href="gallery.php"><i class="bi bi-images"></i> Gallery</a>
              <a href="contact.php"><i class="bi bi-envelope"></i> Contact</a>
            </div>
            
            <!-- 🔴 MOBILE ADMIN BUTTON ADDED HERE -->
            <a href="admin/index.php" class="mobile-admin-btn">
              <i class="bi bi-shield-lock"></i> Admin Panel
            </a>
            
            <!-- Social Icons -->
            <div class="social-icons d-flex align-items-center gap-3">
              <a href="https://www.facebook.com/share/1KJ6XJQ46p/"><i class="bi bi-facebook bi-animate"></i></a>
              <a href="http://www.linkedin.com/in/goverment-polytechnic-nainital-07b032385"><i class="bi bi-linkedin bi-animate"></i></a>
              <a href="https://x.com/GNainital88287/status/1970092379228065815"><i class="bi bi-twitter-x bi-animate"></i></a>
              <a href="https://youtube.com/@govermentpolytechnicnainital?si=LpetDWfnjCnWO7Wh"><i class="bi bi-youtube bi-animate"></i></a>
              <a href="https://www.instagram.com/gpnainital_1975/"><i class="bi bi-instagram bi-animate"></i></a>
              <a href="https://t.me/govermentpolytechnicnainital"><i class="bi bi-telegram bi-animate"></i></a>
            </div>
            <a href="index.php" class="login-btn d-block text-center btn btn-outline-primary w-100 mb-3 mt-4">
              <i class="bi bi-box-arrow-in-right me-2"></i> Login
            </a>
          </div>

          <!-- Main Navigation -->
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
            <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php"><i class="bi bi-house-door me-1 bi-animate"></i> Home</a></li>
            
            <!-- Institute Dropdown -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-building me-1 bi-animate"></i> Institute
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="rules.php"><i class="bi bi-file-earmark-text"></i> Rules & Regulations</a></li>
                <li><a class="dropdown-item" href="committee.php"><i class="bi bi-people-fill"></i> Committees</a></li>
                <li><a class="dropdown-item" href="acadmicbody.php"><i class="bi bi-award"></i> Academic Body</a></li>
                <li><a class="dropdown-item" href="officestaff.php"><i class="bi bi-person-workspace"></i> Office Staff</a></li>
                <li><a class="dropdown-item" href="faculty.php"><i class="bi bi-person-video3"></i> Faculty</a></li>
                <li><a class="dropdown-item" href="antiragging.php"><i class="bi bi-shield-lock"></i> Anti-Ragging</a></li>
                <li><a class="dropdown-item" href="https://avb.gpnainital.com/brochure.html"><i class="bi bi-file-pdf-fill"></i> Brochure</a></li>
              </ul>
            </li>
            
            <!-- Departments Dropdown -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-diagram-3 me-1 bi-animate"></i> Departments
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="electronics.php"><i class="bi bi-cpu"></i> Electronics</a></li>
                <li><a class="dropdown-item" href="electrical.php"><i class="bi bi-lightning-charge-fill"></i> Electrical</a></li>
                <li><a class="dropdown-item" href="It.php"><i class="bi bi-laptop"></i> IT</a></li>
                <li><a class="dropdown-item" href="mechanical.php"><i class="bi bi-gear-wide-connected"></i> Mechanical</a></li>
                <li><a class="dropdown-item" href="civil.php"><i class="bi bi-building"></i> Civil</a></li>
                <li><a class="dropdown-item" href="pharmacy.php"><i class="bi bi-capsule"></i> Pharmacy</a></li>
              </ul>
            </li>
            
            <!-- Campus Facilities -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-building-check me-1 bi-animate"></i> Campus Facilities
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="labs.php"><i class="bi bi-flask"></i> Laboratories</a></li>
                <li><a class="dropdown-item" href="library.php"><i class="bi bi-book-half"></i> Library</a></li>
                <li><a class="dropdown-item" href="workshops.php"><i class="bi bi-tools"></i> Workshops</a></li>
                <li><a class="dropdown-item" href="hostel.php"><i class="bi bi-house-heart"></i> Hostel</a></li>
                <li><a class="dropdown-item" href="forms/nss/nss_form.php"><i class="bi bi-heart-fill"></i> NSS</a></li>
                <li><a class="dropdown-item" href="forms/ncc/ncc_form.php"><i class="bi bi-shield-fill"></i> NCC</a></li>
                <li><a class="dropdown-item" href="extracurricular.php"><i class="bi bi-controller"></i> Extra Curricular</a></li>
              </ul>
            </li>
            
            <!-- Student Dropdown -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-mortarboard me-1 bi-animate"></i> Student
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="admissionprocedure.php"><i class="bi bi-pencil-square"></i> Admission</a></li>
                <li><a class="dropdown-item" href="https://admissions.ubterjeep.co.in/"><i class="bi bi-box-arrow-in-right"></i> Apply Now</a></li>
                <li><a class="dropdown-item" href="scholarship.php"><i class="bi bi-cash-stack"></i> Scholarships</a></li>
                <li><a class="dropdown-item" href="project.php"><i class="bi bi-clipboard-data"></i> Projects</a></li>
                <li><a class="dropdown-item" href="studymat.php"><i class="bi bi-journal-bookmark-fill"></i> Study Materials</a></li>
                <li><a class="dropdown-item" href="studentarea.php"><i class="bi bi-people-fill"></i> Student Area</a></li>
                <li><a class="dropdown-item" href="https://ubterex.in/student_login"><i class="bi bi-bar-chart-fill"></i> Results</a></li>
                <li><a class="dropdown-item" href="topper.php"><i class="bi bi-star-fill"></i> Toppers</a></li>
              </ul>
            </li>
            
            <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'placement.php' ? 'active' : ''; ?>" href="placement.php"><i class="bi bi-briefcase me-1 bi-animate"></i> Placements</a></li>
            <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'lifeatugip.php' ? 'active' : ''; ?>" href="lifeatugip.php"><i class="bi bi-emoji-smile me-1 bi-animate"></i> Life at GPN</a></li>
            <li class="nav-item"><a class="nav-link" href="https://alumni.gpnainital.com/"><i class="bi bi-person-badge me-1 bi-animate"></i> Alumni</a></li>
            
            <!-- Mobile Apply Now -->
            <li class="nav-item d-lg-none mt-3 w-100">
              <a href="https://admissions.ubterjeep.co.in/" class="btn btn-primary w-100"><i class="bi bi-pencil-square me-2"></i> Apply Now</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <!-- Main Content Start -->
  <main>