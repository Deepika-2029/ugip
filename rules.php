<?php
// rules.php
require_once 'includes/config.php';

$pageTitle = "Rules & Regulations - " . SITE_NAME;
$extraCSS = ['rules.css'];
$extraJS = ['rules.js'];

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="rules-hero">
    <h1 data-aos="fade-down">Rules & Regulations</h1>
    <p data-aos="fade-up"><?php echo SITE_NAME; ?></p>
</section>

<!-- Rules Section -->
<section class="container py-5">
    <div class="rules-box">
        <div class="text-center mb-5">
            <h2 class="section-title fw-bold">Institute Rules & Regulations</h2>
            <p class="text-muted">Students must follow academic discipline, library policies and campus guidelines.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="zoom-in">
                <div class="rule-card text-center">
                    <i class="bi bi-person-check-fill rule-icon"></i>
                    <h5 class="fw-bold">Attendance Requirement</h5>
                    <p>Minimum 75% attendance is compulsory to appear in semester exams conducted by UBTE.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="rule-card text-center">
                    <i class="bi bi-shield-check rule-icon"></i>
                    <h5 class="fw-bold">Discipline & Conduct</h5>
                    <p>Students must maintain discipline and respect teachers, staff and classmates.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="rule-card text-center">
                    <i class="bi bi-book rule-icon"></i>
                    <h5 class="fw-bold">Library Rules</h5>
                    <p>Students may issue books for limited time and must maintain silence.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="zoom-in">
                <div class="rule-card text-center">
                    <i class="bi bi-x-octagon rule-icon"></i>
                    <h5 class="fw-bold">Anti-Ragging Policy</h5>
                    <p>Ragging in any form is strictly prohibited and punishable offense.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="rule-card text-center">
                    <i class="bi bi-building rule-icon"></i>
                    <h5 class="fw-bold">Campus Property</h5>
                    <p>Damage to institute property will result in penalty or disciplinary action.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="rule-card text-center">
                    <i class="bi bi-journal-check rule-icon"></i>
                    <h5 class="fw-bold">Examination Rules</h5>
                    <p>Students must follow UBTE Roorkee examination system and internal assessments.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>