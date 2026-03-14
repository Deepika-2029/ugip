<?php
// lifeatugip.php
require_once 'includes/config.php';

$pageTitle = "Life at UGIP - " . SITE_NAME;
$extraCSS = ['lifeatugip.css'];
$extraJS = ['lifeatugip.js'];

include 'includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-12" data-aos="fade-up">
                    <h1>Life at UGIP</h1>
                    <p>Experience the vibrant campus life at Uttarakhand's premier technical education institute</p>
                    <div class="hero-buttons">
                        <a href="#campus-overview" class="hero-btn hero-btn-primary">
                            <i class="fas fa-university me-2"></i> Explore Campus
                        </a>
                        <a href="#activities" class="hero-btn hero-btn-outline">
                            <i class="fas fa-users me-2"></i> Student Activities
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Life at UGIP Page Content -->
    <section id="campus-overview" class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-md-6 mb-4" data-aos="fade-right">
                    <div class="text-content-section">
                        <h3>Our Campus Philosophy</h3>
                        <p>At <?php echo SITE_NAME; ?>, we believe that education extends beyond the classroom. Our campus offers a vibrant and inclusive environment where students can explore their interests, develop new skills, and create lifelong memories.</p>
                        <p>From technical clubs and cultural events to sports competitions and community service initiatives, there's always something happening on campus. Our beautiful location in the hills of Nainital provides the perfect backdrop for a holistic educational experience.</p>
                    </div>
                </div>
                <div class="col-md-6 mb-4" data-aos="fade-left" data-aos-delay="200">
                    <div class="static-gallery">
                        <img src="assets/images/back clg1.JPG" alt="Student Activities" class="img-fluid">
                        <div class="gallery-overlay">
                            <h4>Student Activities</h4>
                            <p>Engaging extracurricular programs</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="section-title text-start mb-4" data-aos="fade-up">Campus at a Glance</h2>
                    <div class="d-flex flex-wrap justify-content-between stats-container" data-aos="fade-up" data-aos-delay="100">
                        <div class="text-center">
                            <h3>750+</h3>
                            <p>Students</p>
                        </div>
                        <div class="text-center">
                            <h3>70+</h3>
                            <p>Faculty & Staff</p>
                        </div>
                        <div class="text-center">
                            <h3>25+</h3>
                            <p>Laboratories</p>
                        </div>
                        <div class="text-center">
                            <h3>50+</h3>
                            <p>Acres Campus</p>
                        </div>
                        <div class="text-center">
                            <h3>6</h3>
                            <p>Departments</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="day-in-life" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title" data-aos="fade-up">A Day in the Life of a UGIP Student</h2>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6" data-aos="fade-right">
                    <div class="day-in-life-card">
                        <div class="day-time">8:00 AM - 10:00 AM</div>
                        <h4>Morning Theory Classes</h4>
                        <p>Start your day with core engineering subjects taught by experienced faculty members in well-equipped classrooms.</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left" data-aos-delay="100">
                    <div class="day-in-life-card">
                        <div class="day-time">10:00 AM - 1:00 PM</div>
                        <h4>Practical Laboratory Sessions</h4>
                        <p>Hands-on learning in state-of-the-art laboratories to apply theoretical knowledge and develop technical skills.</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-right" data-aos-delay="200">
                    <div class="day-in-life-card">
                        <div class="day-time">1:00 PM - 2:00 PM</div>
                        <h4>Lunch Break</h4>
                        <p>Enjoy nutritious meals at the campus cafeteria while socializing with peers from diverse backgrounds.</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left" data-aos-delay="300">
                    <div class="day-in-life-card">
                        <div class="day-time">2:00 PM - 4:00 PM</div>
                        <h4>Project Work & Self-Study</h4>
                        <p>Work on academic projects, research assignments, or utilize the library resources for self-study.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="campus-video" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title" data-aos="fade-up">Virtual Campus Tour</h2>
                    <p class="lead" data-aos="fade-up" data-aos-delay="100">Take a virtual tour of our beautiful campus and facilities</p>
                </div>
            </div>
            <video controls poster="assets/images/video-poster.jpg" style="width:100%; height:100%;">
                <source src="assets/video/gpn v.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
    </section>

    <section id="activities" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title" data-aos="fade-up">Student Activities & Clubs</h2>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="activity-card">
                        <div class="activity-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <h3>Technical Clubs</h3>
                        <p>Participate in coding competitions, robotics workshops, and technical seminars to enhance your skills.</p>
                        <a href="extracurricular.php" class="life-btn-outline">Learn More</a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="activity-card">
                        <div class="activity-icon">
                            <i class="fas fa-paint-brush"></i>
                        </div>
                        <h3>Cultural Activities</h3>
                        <p>Express your creativity through dance, music, drama, and art in various cultural events and festivals.</p>
                        <a href="extracurricular.php" class="life-btn-outline">Learn More</a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="activity-card">
                        <div class="activity-icon">
                            <i class="fas fa-running"></i>
                        </div>
                        <h3>Sports & Fitness</h3>
                        <p>Stay active with various sports facilities including cricket, football, basketball, and indoor games.</p>
                        <a href="extracurricular.php" class="life-btn-outline">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="annual-events" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title" data-aos="fade-up">Annual Events & Festivals</h2>
                </div>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="event-timeline" data-aos="fade-up">
                        <div class="event-item">
                            <h3>TechFest</h3>
                            <span class="text-muted">March</span>
                            <p>Annual technical festival showcasing student projects, innovation challenges, and expert talks from industry leaders.</p>
                        </div>
                        <div class="event-item">
                            <h3>Cultural Fest</h3>
                            <span class="text-muted">October</span>
                            <p>Three-day extravaganza featuring music, dance, drama competitions, and performances by professional artists.</p>
                        </div>
                        <div class="event-item">
                            <h3>Sports Week</h3>
                            <span class="text-muted">December</span>
                            <p>Inter-departmental sports competitions with various athletic events and team sports tournaments.</p>
                        </div>
                        <div class="event-item">
                            <h3>Alumni Meet</h3>
                            <span class="text-muted">January</span>
                            <p>Annual gathering of UGIP alumni featuring networking sessions, career guidance, and knowledge sharing.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title" data-aos="fade-up">Campus Gallery</h2>
                    <p class="lead" data-aos="fade-up" data-aos-delay="100">Explore our campus through these captivating images</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="gallery-item">
                        <img src="assets/images/clg pic.jpg" alt="Campus Building" class="img-fluid">
                        <div class="gallery-overlay">
                            <h4>Main Building</h4>
                            <p>Architectural marvel with modern facilities</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="gallery-item">
                        <img src="assets/images/digital library.JPG" alt="Library" class="img-fluid">
                        <div class="gallery-overlay">
                            <h4>Central Library</h4>
                            <p>Extensive collection of books and digital resources</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="gallery-item">
                        <img src="assets/images/it lab 1.jpg" alt="Laboratory" class="img-fluid">
                        <div class="gallery-overlay">
                            <h4>Computer Lab</h4>
                            <p>State-of-the-art computing facilities</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <a href="gallery.php" class="life-btn-primary">View Full Gallery</a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>