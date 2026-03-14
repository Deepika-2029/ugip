<?php
// extracurricular.php
require_once 'includes/config.php';

$pageTitle = "Extra Curricular Activities - " . SITE_NAME;
$extraCSS = ['extracurricular.css'];
$extraJS = ['extracurricular.js'];

include 'includes/header.php';
?>

<main>
    <!-- Activities Hero Section -->
    <section class="activity-hero">
        <div class="container">
            <h1 class="display-4 fw-bold" data-aos="fade-up">Extra Curricular Activities</h1>
            <p class="lead" data-aos="fade-up" data-aos-delay="200">Beyond academics: Discover a world of opportunities for holistic development</p>
            <p data-aos="fade-up" data-aos-delay="400">At UGIP, we believe in nurturing well-rounded individuals through diverse extracurricular programs</p>
        </div>
    </section>

    <!-- Activity Counter Section -->
    <section class="counter-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6 counter-item" data-aos="zoom-in">
                    <div class="counter-number" data-count="15">20+</div>
                    <div class="counter-label">Activities</div>
                </div>
                <div class="col-md-3 col-6 counter-item" data-aos="zoom-in" data-aos-delay="100">
                    <div class="counter-number" data-count="500">100+</div>
                    <div class="counter-label">Active Participants</div>
                </div>
                <div class="col-md-3 col-6 counter-item" data-aos="zoom-in" data-aos-delay="200">
                    <div class="counter-number" data-count="25">15+</div>
                    <div class="counter-label">Events This Year</div>
                </div>
                <div class="col-md-3 col-6 counter-item" data-aos="zoom-in" data-aos-delay="300">
                    <div class="counter-number" data-count="10">10</div>
                    <div class="counter-label">Awards Won</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Activities Page Content -->
    <section class="activities-page py-5">
        <div class="container">
            <!-- Introduction -->
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title">Why Extracurricular Activities Matter</h2>
                    <p class="lead">At <?php echo SITE_NAME; ?>, we encourage students to participate in various activities that complement their academic journey and help develop essential life skills.</p>
                </div>
            </div>

            <!-- Activity Filter -->
            <div class="activity-filter">
                <button class="filter-btn active" data-filter="all">All Activities</button>
                <button class="filter-btn" data-filter="sports">Sports</button>
                <button class="filter-btn" data-filter="ncc">NCC</button>
                <button class="filter-btn" data-filter="nss">NSS</button>
                <button class="filter-btn" data-filter="technical">Technical</button>
                <button class="filter-btn" data-filter="cultural">Cultural</button>
                <button class="filter-btn" data-filter="literary">Literary</button>
            </div>

            <!-- Activities Grid -->
            <div class="row" id="activitiesGrid">
                <!-- Sports -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="sports" data-aos="fade-up">
                    <div class="activity-card">
                        <div class="activity-img-container">
                            <img src="assets/images/sports.jpg" alt="Sports" class="img-fluid">
                        </div>
                        <div class="activity-content">
                            <i class="bi bi-trophy-fill activity-icon"></i>
                            <h3 class="activity-title">Sports & Athletics</h3>
                            <p class="activity-desc">Develop teamwork, discipline, and physical fitness through various sports activities.</p>
                            <ul class="activity-features">
                                <li>Annual Sports Tournament</li>
                                <li>Cricket, Football, Basketball</li>
                                <li>Indoor Games: Chess, Carrom</li>
                                <li>Inter-college Competitions</li>
                            </ul>
                            <button class="btn btn-outline-primary learn-more-btn" data-activity="sports">Learn More</button>
                        </div>
                    </div>
                </div>

                <!-- NCC -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="ncc" data-aos="fade-up" data-aos-delay="100">
                    <div class="activity-card">
                        <div class="activity-img-container">
                            <img src="assets/images/ncc.jpg" alt="NCC" class="img-fluid">
                        </div>
                        <div class="activity-content">
                            <i class="bi bi-star-fill activity-icon"></i>
                            <h3 class="activity-title">NCC</h3>
                            <p class="activity-desc">National Cadet Corps develops character, comradeship and leadership qualities.</p>
                            <ul class="activity-features">
                                <li>Discipline & Leadership Training</li>
                                <li>Annual Camps & Parades</li>
                                <li>Social Service Activities</li>
                                <li>Republic Day Participation</li>
                            </ul>
                            <button class="btn btn-outline-primary learn-more-btn" data-activity="ncc">Learn More</button>
                        </div>
                    </div>
                </div>

                <!-- NSS -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="nss" data-aos="fade-up" data-aos-delay="200">
                    <div class="activity-card">
                        <div class="activity-img-container">
                            <img src="assets/images/nss.jpg" alt="NSS" class="img-fluid">
                        </div>
                        <div class="activity-content">
                            <i class="bi bi-people-fill activity-icon"></i>
                            <h3 class="activity-title">NSS</h3>
                            <p class="activity-desc">National Service Scheme promotes social consciousness and community service.</p>
                            <ul class="activity-features">
                                <li>Community Service Projects</li>
                                <li>Blood Donation Camps</li>
                                <li>Environmental Conservation</li>
                                <li>Village Adoption Programs</li>
                            </ul>
                            <button class="btn btn-outline-primary learn-more-btn" data-activity="nss">Learn More</button>
                        </div>
                    </div>
                </div>

                <!-- Technical Clubs -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="technical" data-aos="fade-up">
                    <div class="activity-card">
                        <div class="activity-img-container">
                            <img src="assets/images/technical.jpg" alt="Technical" class="img-fluid">
                        </div>
                        <div class="activity-content">
                            <i class="bi bi-cpu-fill activity-icon"></i>
                            <h3 class="activity-title">Technical Clubs</h3>
                            <p class="activity-desc">Enhance your technical skills through department-specific clubs and activities.</p>
                            <ul class="activity-features">
                                <li>Robotics Club</li>
                                <li>Coding & Programming Club</li>
                                <li>Electronics Projects</li>
                                <li>Technical Workshops</li>
                            </ul>
                            <button class="btn btn-outline-primary learn-more-btn" data-activity="technical">Learn More</button>
                        </div>
                    </div>
                </div>

                <!-- Cultural Events -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="cultural" data-aos="fade-up" data-aos-delay="100">
                    <div class="activity-card">
                        <div class="activity-img-container">
                            <img src="assets/images/cultural.jpg" alt="Cultural" class="img-fluid">
                        </div>
                        <div class="activity-content">
                            <i class="bi bi-music-note-beamed activity-icon"></i>
                            <h3 class="activity-title">Cultural Events</h3>
                            <p class="activity-desc">Celebrate diversity and showcase talents through various cultural activities.</p>
                            <ul class="activity-features">
                                <li>Annual Cultural Festival</li>
                                <li>Music & Dance Competitions</li>
                                <li>Drama & Theatre Club</li>
                                <li>Art & Photography Exhibitions</li>
                            </ul>
                            <button class="btn btn-outline-primary learn-more-btn" data-activity="cultural">Learn More</button>
                        </div>
                    </div>
                </div>

                <!-- Literary Activities -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="literary" data-aos="fade-up" data-aos-delay="200">
                    <div class="activity-card">
                        <div class="activity-img-container">
                            <img src="assets/images/literary.jpg" alt="Literary" class="img-fluid">
                        </div>
                        <div class="activity-content">
                            <i class="bi bi-journal-text activity-icon"></i>
                            <h3 class="activity-title">Literary Activities</h3>
                            <p class="activity-desc">Develop communication skills and creative expression through literary events.</p>
                            <ul class="activity-features">
                                <li>Debate & Elocution Competitions</li>
                                <li>Creative Writing Workshops</li>
                                <li>College Magazine Publication</li>
                                <li>Book Reading Sessions</li>
                            </ul>
                            <button class="btn btn-outline-primary learn-more-btn" data-activity="literary">Learn More</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Activity Detail Modal -->
    <div class="activity-modal" id="activityModal">
        <div class="activity-modal-content">
            <div class="activity-modal-header">
                <h2 class="activity-modal-title">
                    <i class="bi bi-trophy-fill activity-modal-icon" id="modalIcon"></i>
                    <span id="modalTitle">Sports & Athletics</span>
                </h2>
                <button class="activity-modal-close" id="modalClose">&times;</button>
            </div>
            <div class="activity-modal-body">
                <p class="activity-modal-description" id="modalDescription">
                    Our sports facilities include a cricket ground, football field, basketball court, and indoor games facilities. We encourage students to participate in various sports activities for physical fitness and team building.
                </p>
                
                <div class="activity-modal-features">
                    <h5>Key Features:</h5>
                    <ul id="modalFeatures">
                        <li>Annual Sports Tournament</li>
                        <li>Cricket, Football, Basketball</li>
                        <li>Indoor Games: Chess, Carrom</li>
                        <li>Inter-college Competitions</li>
                    </ul>
                </div>
                
                <div class="activity-modal-features">
                    <h5>Additional Information:</h5>
                    <div id="modalAdditionalInfo">
                        <p>Our sports program is designed to develop physical fitness, teamwork, and sportsmanship. We have dedicated coaches for each sport and regular practice sessions.</p>
                        <p>Students who excel in sports have opportunities to represent the college at state and national level competitions.</p>
                    </div>
                </div>
                
                <div class="activity-modal-actions">
                    <a href="#" class="btn btn-primary" id="modalRegisterBtn">Register Now</a>
                    <a href="#" class="btn btn-outline-primary activity-modal-download" id="modalDownloadBtn">
                        <i class="bi bi-download"></i> Download Brochure (PDF)
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <div class="back-to-top" id="backToTop">
        <i class="bi bi-arrow-up"></i>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const activityItems = document.querySelectorAll('.activity-item');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            
            activityItems.forEach(item => {
                if (filter === 'all' || item.dataset.category === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // Modal functionality
    const modal = document.getElementById('activityModal');
    const closeBtn = document.getElementById('modalClose');
    const learnMoreBtns = document.querySelectorAll('.learn-more-btn');
    
    learnMoreBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const activity = this.dataset.activity;
            // Set modal content based on activity
            document.getElementById('modalTitle').textContent = activity.charAt(0).toUpperCase() + activity.slice(1);
            modal.style.display = 'flex';
        });
    });
    
    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });
    
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>