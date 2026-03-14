<?php
// acadmicbody.php
require_once 'includes/config.php';

$pageTitle = "Academic Body";
$extraCSS = ['acadmicbody.css'];
$extraJS = ['acadmicbody.js'];

include 'includes/header.php';
?>

<main>
    <!-- HERO SECTION -->
    <section class="academic-hero d-flex align-items-center">
        <div class="container text-center">
            <h1 class="hero-title">Academic Body & Advisory Council</h1>
            <p class="hero-sub"><?php echo SITE_NAME; ?></p>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="academic-content py-5">
        <div class="container">
            <div class="content-box animate-fade">
                <h2 class="section-title text-center">
                    Academic Excellence at UGIP
                    <span class="title-line"></span>
                </h2>

                <p>
                    <?php echo SITE_NAME; ?> is a technology-oriented institution rooted in strong academic
                    values where education is viewed as a holistic process. The institute promotes an environment
                    that nurtures intellectual growth, professional competence, and ethical responsibility.
                    Students are shaped in the UGIP culture from their very first day on campus, preparing them to
                    face real-world challenges with confidence and discipline.
                </p>

                <p>
                    The academic curriculum followed at UGIP is carefully monitored and continuously refined to
                    ensure maximum effectiveness of technical education. The syllabus is designed to remain
                    industry-relevant, career-oriented, and aligned with evolving technological advancements.
                    This ensures that students gain not only theoretical knowledge but also practical and
                    professional readiness.
                </p>

                <p>
                    The Academic Body and Advisory Council work collaboratively to review, monitor, and enhance
                    the academic framework of the institution. Their collective responsibility is to maintain
                    quality education standards and ensure alignment with national and industry requirements.
                </p>

                <p>
                    These bodies consist of experienced academicians, subject experts, industry professionals,
                    and distinguished educationists. Through their guidance and strategic direction, <?php echo SITE_NAME; ?>
                    maintains a strong foundation for delivering quality technical education
                    and shaping skilled professionals for the future.
                </p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>