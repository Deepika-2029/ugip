<?php
// studentarea.php
require_once 'includes/config.php';

$pageTitle = "Student Area - " . SITE_NAME;
$extraCSS = ['studentarea.css'];
$extraJS = ['studentarea.js'];

include 'includes/header.php';
?>

<!-- Main Content -->
<main>
    <!-- Student Hero Section -->
    <section class="student-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right">
                    <h1 class="display-4 fw-bold">Student Area</h1>
                    <p class="lead">Your one-stop portal for academic resources, campus services, and student support</p>
                    <div class="mt-4">
                        <a href="#quick-links" class="btn btn-light btn-lg me-3">Explore Resources</a>
                        <a href="#student-portal" class="btn btn-outline-light btn-lg">Student Portal</a>
                    </div>
                </div>
                <div class="col-lg-4 text-center" data-aos="fade-left">
                    <i class="bi bi-people-fill" style="font-size: 8rem; opacity: 0.7;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Links Section -->
    <section id="quick-links" class="quick-links-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Student Resources</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="link-card h-100">
                        <h5><i class="bi bi-journal-text me-2"></i> Academic Resources</h5>
                        <ul class="link-list">
                            <li><a href="studymat.php"><i class="bi bi-file-earmark-pdf"></i> Study Materials</a></li>
                            <li><a href="#"><i class="bi bi-calendar-week"></i> Academic Calendar</a></li>
                            <li><a href="#"><i class="bi bi-clock-history"></i> Timetable</a></li>
                            <li><a href="#"><i class="bi bi-journals"></i> Syllabus</a></li>
                            <li><a href="#"><i class="bi bi-pencil-square"></i> Exam Schedule</a></li>
                            <li><a href="#"><i class="bi bi-graph-up"></i> Results</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="link-card h-100">
                        <h5><i class="bi bi-building me-2"></i> Campus Services</h5>
                        <ul class="link-list">
                            <li><a href="library.php"><i class="bi bi-book"></i> Library</a></li>
                            <li><a href="labs.php"><i class="bi bi-cpu"></i> Laboratories</a></li>
                            <li><a href="hostel.php"><i class="bi bi-house-door"></i> Hostel</a></li>
                            <li><a href="#"><i class="bi bi-cup-straw"></i> Canteen</a></li>
                            <li><a href="#"><i class="bi bi-heart-pulse"></i> Medical Facilities</a></li>
                            <li><a href="#"><i class="bi bi-bus-front"></i> Transport</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="link-card h-100">
                        <h5><i class="bi bi-person-badge me-2"></i> Student Support</h5>
                        <ul class="link-list">
                            <li><a href="scholarship.php"><i class="bi bi-award"></i> Scholarships</a></li>
                            <li><a href="#"><i class="bi bi-people"></i> Counseling Services</a></li>
                            <li><a href="placement.php"><i class="bi bi-briefcase"></i> Placement Cell</a></li>
                            <li><a href="forms/grievance/grievance.php"><i class="bi bi-shield-check"></i> Grievance Redressal</a></li>
                            <li><a href="forms/leave_application/index.php"><i class="bi bi-file-earmark-medical"></i> Leave Application</a></li>
                            <li><a href="forms/FAQ/index.php"><i class="bi bi-question-circle"></i> FAQ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Portal Section -->
    <section id="student-portal" class="student-portal-section py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5">Student Portal</h2>
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="portal-card h-100">
                        <div class="portal-icon">
                            <i class="bi bi-cloud-arrow-down"></i>
                        </div>
                        <h4>E-Resources</h4>
                        <p>Access digital library, online journals, and educational materials.</p>
                        <a href="library.php" class="btn btn-primary mt-3">Explore</a>
                    </div>
                </div>
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="portal-card h-100">
                        <div class="portal-icon">
                            <i class="bi bi-chat-left-text"></i>
                        </div>
                        <h4>Feedback</h4>
                        <p>Share your feedback and suggestions for improvement.</p>
                        <a href="forms/feedback/feedback_form.php" class="btn btn-primary mt-3">Submit</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Clubs & Activities Section -->
    <section class="clubs-activities-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Student Clubs & Activities</h2>
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="card resource-card text-center h-100">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="bi bi-heart"></i>
                            </div>
                            <h5 class="card-title">Social Service Club</h5>
                            <p class="card-text">Engage in community service and social awareness activities.</p>
                            <a href="extracurricular.php" class="btn btn-outline-primary mt-3">Join Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="card resource-card text-center h-100">
                        <div class="card-body">
                            <div class="card-icon">
                                <i class="bi bi-controller"></i>
                            </div>
                            <h5 class="card-title">Sports Club</h5>
                            <p class="card-text">Participate in various sports activities and competitions.</p>
                            <a href="extracurricular.php" class="btn btn-outline-primary mt-3">Join Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Services Section -->
    <section class="student-services-section py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5">Student Services</h2>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-item h-100">
                        <div class="service-icon">
                            <i class="bi bi-award"></i>
                        </div>
                        <h5>Scholarships</h5>
                        <p>Information about various scholarships and application process.</p>
                        <a href="scholarship.php" class="btn btn-sm btn-outline-primary mt-3">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-item h-100">
                        <div class="service-icon">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <h5>Placement Cell</h5>
                        <p>Career guidance, training, and placement opportunities.</p>
                        <a href="placement.php" class="btn btn-sm btn-outline-primary mt-3">Explore</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-item h-100">
                        <div class="service-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5>Grievance Redressal</h5>
                        <p>Submit your grievances and track their resolution status.</p>
                        <a href="forms/grievance/grievance.php" class="btn btn-sm btn-outline-primary mt-3">Submit Grievance</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Important Contacts Section -->
    <section class="important-contacts-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Important Contacts</h2>
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Academic Contacts</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Principal Office
                                    <span class="badge bg-primary rounded-pill">+91-5942-236644</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Academic Office
                                    <span class="badge bg-primary rounded-pill">+91-5942-236645</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Examination Cell
                                    <span class="badge bg-primary rounded-pill">+91-5942-236646</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Library
                                    <span class="badge bg-primary rounded-pill">+91-5942-236647</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Support Services</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Hostel Warden
                                    <span class="badge bg-success rounded-pill">+91-9876543210</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Medical Center
                                    <span class="badge bg-success rounded-pill">+91-9876543211</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Placement Cell
                                    <span class="badge bg-success rounded-pill">+91-9997226725</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    IT Support
                                    <span class="badge bg-success rounded-pill">+91-9876543212</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Back to Top Button -->
    <button id="back-to-top" class="back-to-top" title="Back to Top">
        <i class="bi bi-arrow-up"></i>
    </button>
</main>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Back to top button functionality
    const backToTop = document.getElementById('back-to-top');
    
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });
        
        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>