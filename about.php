<?php
// about.php
require_once 'includes/config.php';

$pageTitle = "About Us";
$extraCSS = ['about.css'];
$extraJS = ['about.js'];

// Get data from database
$officials = getOfficeStaff(null, 5);
$settings = getSettings();
$departments = getDepartments();

include 'includes/header.php';
?>

<!-- About Hero Section -->
<section class="about-hero py-5 bg-primary text-white">
    <div class="container">
        <h1 class="display-4 fw-bold mb-4">About UGIP, Nainital</h1>
        <p class="lead">Pioneering technical education in Uttarakhand since 1956</p>
    </div>
</section>

<!-- Stats Counter Section -->
<section class="stats-counter py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-3">
                <div class="stat-number h1 text-primary fw-bold">67+</div>
                <div class="stat-label">Years of Excellence</div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="stat-number h1 text-primary fw-bold">6</div>
                <div class="stat-label">Departments</div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="stat-number h1 text-primary fw-bold">1500+</div>
                <div class="stat-label">Students</div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="stat-number h1 text-primary fw-bold">75+</div>
                <div class="stat-label">Faculty Members</div>
            </div>
        </div>
    </div>
</section>

<!-- Welcome Section -->
<section class="welcome-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="section-title text-start">Welcome to UGIP</h2>
                <p class="lead"><?php echo SITE_NAME; ?> is a premier technical education institute in Uttarakhand, established in 1956.</p>
                <p>For over six decades, we have been committed to providing quality education and producing skilled professionals who contribute to nation-building.</p>
                <p>Our institute offers diploma programs in various engineering disciplines and pharmacy, with state-of-the-art infrastructure, experienced faculty, and industry-relevant curriculum. Located in the serene surroundings of Nainital, our campus provides an ideal environment for learning and personal growth.</p>
                <div class="mt-4">
                    <a href="admissionprocedure.php" class="btn btn-primary">Admission Info</a>
                    <a href="#departments" class="btn btn-outline-primary ms-2">Our Departments</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="assets/images/clg pic 2.jpg" alt="UGIP Campus" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission Section -->
<section class="vision-mission py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Our Vision & Mission</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100 text-center p-4">
                    <i class="bi bi-eye-fill display-1 text-primary mb-3"></i>
                    <h3>Our Vision</h3>
                    <p>To be a center of excellence in technical education that nurtures innovation, creativity, and ethical values, producing skilled professionals who contribute to sustainable development and nation-building.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100 text-center p-4">
                    <i class="bi bi-bullseye display-1 text-primary mb-3"></i>
                    <h3>Our Mission</h3>
                    <p>To provide quality technical education through innovative teaching methods, industry collaboration, and research-oriented approach, fostering holistic development of students and preparing them for global challenges.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="core-values py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">Our Core Values</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 text-center p-4">
                    <i class="bi bi-award-fill display-4 text-warning mb-3"></i>
                    <h4>Excellence</h4>
                    <p>Striving for the highest standards in education, research, and innovation.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 text-center p-4">
                    <i class="bi bi-people-fill display-4 text-info mb-3"></i>
                    <h4>Integrity</h4>
                    <p>Upholding ethical values and transparency in all our endeavors.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 text-center p-4">
                    <i class="bi bi-lightbulb-fill display-4 text-success mb-3"></i>
                    <h4>Innovation</h4>
                    <p>Encouraging creative thinking and problem-solving approaches.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Principal's Message -->
<section class="principal-section py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 text-center mb-4 mb-md-0">
                <img src="assets/images/principalpics.jpg" alt="Principal" class="img-fluid rounded-circle shadow" style="width: 250px; height: 250px; object-fit: cover;">
                <h4 class="mt-3"><?php echo $settings['principal_name'] ?? 'Mr. A.K.S. Gaur'; ?></h4>
                <p class="text-muted">Principal, UGIP Nainital</p>
            </div>
            <div class="col-md-8">
                <h2 class="section-title text-start">Principal's Message</h2>
                <p class="lead">Welcome to <strong>UGIP Nainital</strong>, where we transform lives through technical education.</p>
                <p>Since our establishment in 1956, we have been committed to providing quality education that equips students with the skills and knowledge needed to excel in their chosen fields. Our institute boasts state-of-the-art facilities, experienced faculty, and a curriculum designed to meet industry demands.</p>
                <p>We believe in holistic development, encouraging our students to participate in extracurricular activities, technical festivals, and community service. Our alumni have made significant contributions across various industries, both nationally and internationally.</p>
                <p>I invite you to explore our programs and discover how <strong>UGIP</strong> can help you build a successful career in engineering or pharmacy.</p>
            </div>
        </div>
    </div>
</section>

<!-- History Timeline -->
<section class="history-section py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">Our History</h2>
        <div class="timeline">
            <div class="timeline-item">
                <h3 class="text-primary">1956</h3>
                <h5>Establishment</h5>
                <p>UGIP was established with a vision to provide quality technical education in the Kumaon region.</p>
            </div>
            <div class="timeline-item">
                <h3 class="text-primary">1960s</h3>
                <h5>Expansion</h5>
                <p>New engineering departments were introduced to meet growing demand.</p>
            </div>
            <div class="timeline-item">
                <h3 class="text-primary">1980s</h3>
                <h5>Infrastructure Development</h5>
                <p>Major expansion of campus infrastructure including labs and hostels.</p>
            </div>
            <div class="timeline-item">
                <h3 class="text-primary">2000s</h3>
                <h5>Modernization</h5>
                <p>Introduction of modern computer labs and accreditation by AICTE.</p>
            </div>
            <div class="timeline-item">
                <h3 class="text-primary">2026</h3>
                <h5>Rebranding to UGIP</h5>
                <p>The institute was officially renamed to UTTARAKHAND GOVERNMENT INSTITUTE OF POLYTECHNIC , NAINITAL(UGIP).</p>
            </div>
        </div>
    </div>
</section>

<!-- Departments Section -->
<section id="departments" class="departments-section py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Our Departments</h2>
        <div class="row g-4">
            <?php foreach ($departments as $dept): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 text-center p-4">
                    <i class="bi <?php echo $dept['icon'] ?? 'bi-building'; ?> display-3 text-primary mb-3"></i>
                    <h3><?php echo $dept['name']; ?></h3>
                    <p><?php echo truncateText($dept['description'] ?? 'Department description', 100); ?></p>
                    <a href="<?php echo $dept['slug'] ?? '#'; ?>.php" class="btn btn-outline-primary mt-3">Explore More</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Back to Top Button -->
<button id="backToTop" class="back-to-top">
    <i class="bi bi-arrow-up"></i>
</button>

<?php include 'includes/footer.php'; ?>