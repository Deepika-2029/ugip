<?php
// placement.php
require_once 'includes/config.php';

$pageTitle = "Placement - " . SITE_NAME;
$extraCSS = ['placement.css'];
$extraJS = ['placement.js'];

include 'includes/header.php';
?>

<!-- Main Section starts -->
<main>
    <!-- Placement Hero Section -->
    <section class="placement-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Career Opportunities at UGIP</h1>
                    <p class="lead mb-4">Connecting Talent with Industry Leaders Since 1956</p>
                    <a href="#statistics" class="btn btn-primary btn-lg me-2">Placement Stats</a>
                    <a href="#recruiters" class="btn btn-outline-light btn-lg">Our Recruiters</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Placement Statistics Section -->
    <section id="statistics" class="py-5">
        <div class="container">
            <h2 class="section-title mb-5">Placement Statistics</h2>
            <div class="row">
                <div class="col-md-3 mb-4" data-aos="fade-up">
                    <div class="card stat-card">
                        <div class="stat-number">85%</div>
                        <h4>Placement Rate</h4>
                        <p>Average placement rate over the last 5 years</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card stat-card">
                        <div class="stat-number">50+</div>
                        <h4>Recruiting Companies</h4>
                        <p>Active recruiters from various sectors</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card stat-card">
                        <div class="stat-number">₹8.0L</div>
                        <h4>Highest Package</h4>
                        <p>Highest annual package offered</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card stat-card">
                        <div class="stat-number">₹1.8L</div>
                        <h4>Average Package</h4>
                        <p>Average annual package across all departments</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Placement Process Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title mb-5">Our Placement Process</h2>
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="timeline">
                        <!-- Step 1 -->
                        <div class="timeline-item" data-aos="fade-right">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <h3>Step 1: Registration & Profile Creation</h3>
                                <p>Students register with the placement cell and create their professional profiles including academic records, skills, and achievements.</p>
                            </div>
                        </div>
                        
                        <!-- Step 2 -->
                        <div class="timeline-item" data-aos="fade-left">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <h3>Step 2: Pre-Placement Training</h3>
                                <p>Comprehensive training sessions including resume writing, aptitude tests, group discussions, and interview techniques.</p>
                            </div>
                        </div>
                        
                        <!-- Step 3 -->
                        <div class="timeline-item" data-aos="fade-right">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <h3>Step 3: Company Registration</h3>
                                <p>Companies register with the placement cell and provide job descriptions, eligibility criteria, and selection process details.</p>
                            </div>
                        </div>
                        
                        <!-- Step 4 -->
                        <div class="timeline-item" data-aos="fade-left">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <h3>Step 4: Pre-Placement Talks</h3>
                                <p>Company representatives conduct sessions to introduce their organization, roles, and growth opportunities to students.</p>
                            </div>
                        </div>
                        
                        <!-- Step 5 -->
                        <div class="timeline-item" data-aos="fade-right">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <h3>Step 5: Selection Process</h3>
                                <p>Companies conduct written tests, group discussions, technical interviews, and HR interviews as per their selection criteria.</p>
                            </div>
                        </div>
                        
                        <!-- Step 6 -->
                        <div class="timeline-item" data-aos="fade-left">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <h3>Step 6: Offer Letters</h3>
                                <p>Selected students receive offer letters with details of compensation, job role, and joining date.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recruiters Section -->
    <section id="recruiters" class="py-5" style="background-color: var(--bg-secondary);">
        <div class="container">
            <h2 class="section-title mb-5">Our Top Recruiters</h2>
            <div class="row">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-5">
                        
                        <!-- Recruiter Logos -->
                        <a href="https://www.thoughtworks.com/en-in" target="_blank">
                            <img src="https://freshershunt.in/wp-content/uploads/2022/11/ThoughtWorks-1024x768.webp" alt="ThoughtWorks" class="recruiter-logo" style="max-height: 80px;">
                        </a>

                        <a href="https://www.adityabirla.com/" target="_blank">
                            <img src="https://www.reviewsxp.com/blog/wp-content/uploads/2018/06/Aditya-Birla-Group-1.jpg" alt="Aditya Birla Group" class="recruiter-logo" style="max-height: 80px;">
                        </a>

                        <a href="https://www.bajajauto.com/" target="_blank">
                            <img src="https://tds-images.thedailystar.net/sites/default/files/styles/big_202/public/feature/images/2021/02/25/bajaj-auto.jpg?itok=L_3cV69f&timestamp=1614192933" alt="Bajaj Auto Ltd." class="recruiter-logo" style="max-height: 80px;">
                        </a>

                        <a href="https://www.marutisuzuki.com/" target="_blank">
                            <img src="https://www.drivespark.com/img/2018/06/maruti-suzuki-production-reaches-20-million-units-in-india3-1528097776.jpg" alt="Suzuki" class="recruiter-logo" style="max-height: 80px;">
                        </a>

                        <a href="https://www.wipro.com/" target="_blank">
                            <img src="https://media.gettyimages.com/id/160952788/photo/the-wipro-ltd-logo-is-displayed-on-the-side-of-the-companys-offices-in-bangalore-india-on.jpg?s=612x612&w=gi&k=20&c=gO7diG-mOwsd8sKrNAe5CR9RdX6pZaU5gvpMr0h7wug=" alt="Wipro" class="recruiter-logo" style="max-height: 80px;">
                        </a>

                        <a href="https://www.mahindra.com/" target="_blank">
                            <img src="https://s3service.hitbullseye.com/s3fs-public/company-profile_12.jpg?null" alt="Mahindra" class="recruiter-logo" style="max-height: 80px;">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Placement Cell Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title mb-5">Placement Cell</h2>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Our Placement Team</h3>
                            <p>The Placement Cell at <?php echo SITE_NAME; ?> is dedicated to bridging the gap between academia and industry. Our team works tirelessly to ensure our students are well-prepared for their professional careers.</p>
                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <span class="badge bg-primary">Industry Partnerships</span>
                                <span class="badge bg-primary">Career Counseling</span>
                                <span class="badge bg-primary">Skill Development</span>
                                <span class="badge bg-primary">Mock Interviews</span>
                                <span class="badge bg-primary">Resume Building</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Contact Placement Cell</h3>
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="bi bi-person-fill text-primary me-2"></i>
                                    <strong>Placement Officer:</strong> Dr. Laxmi Goswami
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-envelope-fill text-primary me-2"></i>
                                    <strong>Email:</strong> placement@ugipnainital.ac.in
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-telephone-fill text-primary me-2"></i>
                                    <strong>Phone:</strong> +91-9997226725
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-clock-fill text-primary me-2"></i>
                                    <strong>Office Hours:</strong> Mon-Fri, 9:00 AM - 5:00 PM
                                </li>
                                <li>
                                    <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                                    <strong>Location:</strong> Placement Cell, Admin Block, UGIP Campus
                                </li>
                            </ul>
                            <a href="contact.php" class="btn btn-primary mt-3">Get in Touch</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Success Stories -->
    <section class="py-5" style="background-color: var(--bg-secondary);">
        <div class="container">
            <h2 class="section-title mb-5">Student Success Stories</h2>
            <div class="row">
                <div class="col-md-4 mb-4" data-aos="fade-up">
                    <div class="card h-100 success-story-card">
                        <div class="card-body text-center">
                            <img src="assets/images/placeholder.jpg" alt="Alumni" class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                            <h4>Deepak Bahuguna</h4>
                            <h6 class="text-primary">Information Technology, 2024-2026</h6>
                            <p class="card-text">"The placement training at UGIP prepared me thoroughly for interviews. I received multiple offers and joined ThoughtWorks."</p>
                            <div class="mt-3">
                                <span class="badge bg-success">Placed at: ThoughtWorks</span>
                                <span class="badge bg-info">Package: ₹8 LPA</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>