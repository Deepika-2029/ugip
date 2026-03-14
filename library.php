<?php
// library.php
require_once 'includes/config.php';

$pageTitle = "Library - " . SITE_NAME;
$extraCSS = ['library.css'];
$extraJS = ['library.js'];

include 'includes/header.php';
?>

<!-- main Section starts -->
<main>
    <!-- Library Hero Section -->
    <section class="library-hero-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold text-white mb-3">UGIP Library</h1>
                    <p class="lead text-white mb-4">A hub of knowledge with extensive collection of books, journals, and digital resources to support academic excellence</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#library-services" class="btn btn-primary btn-lg">
                            <i class="bi bi-book me-2"></i> Explore Resources
                        </a>
                        <a href="#digital-library" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-laptop me-2"></i> Digital Library
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="library-stats-card p-4 rounded shadow">
                        <h3 class="text-primary mb-3">Library at a Glance</h3>
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="stat-number text-primary fw-bold">25,000+</div>
                                <div class="stat-label">Books</div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="stat-number text-primary fw-bold">100+</div>
                                <div class="stat-label">Journals</div>
                            </div>
                            <div class="col-6">
                                <div class="stat-number text-primary fw-bold">500+</div>
                                <div class="stat-label">E-Books</div>
                            </div>
                            <div class="col-6">
                                <div class="stat-number text-primary fw-bold">50+</div>
                                <div class="stat-label">Digital Resources</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Library Services Section -->
    <section id="library-services" class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Library Services & Facilities</h2>
            
            <div class="row g-4">
                <!-- Service 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card text-center p-4 shadow-sm rounded h-100">
                        <div class="service-icon mb-3">
                            <i class="bi bi-book-half text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h3 class="h5 fw-bold">Book Lending</h3>
                        <p class="text-muted">Students can borrow books for a specified period. Faculty members have extended borrowing privileges.</p>
                        <ul class="list-unstyled text-start small mt-3">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Students: 4 books for 15 days</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Faculty: 10 books for 30 days</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Renewal option available</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Service 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card text-center p-4 shadow-sm rounded h-100">
                        <div class="service-icon mb-3">
                            <i class="bi bi-laptop text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h3 class="h5 fw-bold">Digital Resources</h3>
                        <p class="text-muted">Access to e-books, online journals, and databases through our digital library portal.</p>
                        <ul class="list-unstyled text-start small mt-3">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> 24/7 online access</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Remote login facility</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Downloadable content</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Service 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card text-center p-4 shadow-sm rounded h-100">
                        <div class="service-icon mb-3">
                            <i class="bi bi-people text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h3 class="h5 fw-bold">Reading Rooms</h3>
                        <p class="text-muted">Spacious and well-lit reading areas with comfortable seating for individual and group study.</p>
                        <ul class="list-unstyled text-start small mt-3">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Silent study zones</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Group discussion areas</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Wi-Fi enabled</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Service 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card text-center p-4 shadow-sm rounded h-100">
                        <div class="service-icon mb-3">
                            <i class="bi bi-newspaper text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h3 class="h5 fw-bold">Periodical Section</h3>
                        <p class="text-muted">Current issues and back volumes of national and international journals and magazines.</p>
                        <ul class="list-unstyled text-start small mt-3">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Technical journals</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> General magazines</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Daily newspapers</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Digital Library Section - Marked as Upcoming -->
    <section id="digital-library" class="py-5 bg-light upcoming-section">
        <div class="upcoming-badge">UPCOMING</div>
        <div class="container">
            <h2 class="section-title text-center mb-5">Digital Library Resources</h2>
            
            <div class="row align-items-center mb-5">
                <div class="col-lg-6">
                    <h3 class="mb-3">Digital Library - Coming Soon</h3>
                    <p class="lead">We're excited to announce that our comprehensive digital library is currently under development.</p>
                    <p>This upcoming facility will provide 24/7 access to a vast collection of e-resources including e-books, e-journals, databases, and more. Students and faculty will be able to access these resources from anywhere using their institutional login credentials.</p>
                    <div class="mt-4">
                        <a href="#" class="btn btn-outline-secondary disabled">
                            <i class="bi bi-clock me-1"></i> Coming Soon
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="position-relative">
                        <img src="assets/images/digital.jpg" alt="Digital Library" class="img-fluid rounded shadow" style="opacity: 0.7;">
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <i class="bi bi-clock text-warning" style="font-size: 4rem;"></i>
                            <p class="mt-2 fw-bold">Coming Soon</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Library Rules & Timings -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Library Rules & Timings</h2>
            
            <div class="row g-4">
                <!-- Timings -->
                <div class="col-lg-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h3 class="h5 mb-0"><i class="bi bi-clock me-2"></i> Library Timings</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Day</th>
                                        <th>Timing</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Monday - Friday</td>
                                        <td>9:00 AM - 6:00 PM</td>
                                    </tr>
                                    <tr>
                                        <td>Saturday</td>
                                        <td>9:00 AM - 2:00 PM</td>
                                    </tr>
                                    <tr>
                                        <td>Sunday & Holidays</td>
                                        <td>Closed</td>
                                    </tr>
                                    <tr>
                                        <td>Exam Period</td>
                                        <td>Extended hours (8:00 AM - 8:00 PM)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Rules -->
                <div class="col-lg-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <h3 class="h5 mb-0"><i class="bi bi-list-check me-2"></i> Library Rules</h3>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex align-items-start">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <span>All users must carry their identity cards while entering the library.</span>
                                </li>
                                <li class="list-group-item d-flex align-items-start">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <span>Silence must be maintained in the library premises.</span>
                                </li>
                                <li class="list-group-item d-flex align-items-start">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <span>Eating, drinking, and smoking are strictly prohibited inside the library.</span>
                                </li>
                                <li class="list-group-item d-flex align-items-start">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <span>Mobile phones should be switched to silent mode.</span>
                                </li>
                                <li class="list-group-item d-flex align-items-start">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <span>Books should be handled with care; marking or tearing pages is prohibited.</span>
                                </li>
                                <li class="list-group-item d-flex align-items-start">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <span>Reference books and periodicals are for library use only.</span>
                                </li>
                                <li class="list-group-item d-flex align-items-start">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <span>Users will be charged a fine for overdue books as per library rules.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Library Staff Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title mb-5">Our Library Staff</h2>
            
            <!-- Library Staff Cards -->
            <div class="row">
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 text-center">
                        <img src="assets/images/placeholder.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Staff">
                        <div class="card-body">
                            <h5 class="card-title">Mrs. Hema Pant</h5>
                            <p class="card-text text-muted">Librarian</p>
                            <p class="small">M.Lib, 15 years experience</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 text-center">
                        <img src="assets/images/placeholder.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Staff">
                        <div class="card-body">
                            <h5 class="card-title">Mr. Suresh Kumar</h5>
                            <p class="card-text text-muted">Assistant Librarian</p>
                            <p class="small">M.Lib, 8 years experience</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 text-center">
                        <img src="assets/images/placeholder.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Staff">
                        <div class="card-body">
                            <h5 class="card-title">Mrs. Kavita Negi</h5>
                            <p class="card-text text-muted">Library Assistant</p>
                            <p class="small">B.Lib, 5 years experience</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Library Gallery Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Library Gallery</h2>
            
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="assets/images/library2.JPG" data-lightbox="library-gallery" data-title="Main Reading Area">
                        <img src="assets/images/library1.JPG" alt="Library Reading Area" class="img-fluid rounded shadow-sm gallery-img">
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="assets/images/lcollection2.jpg" data-lightbox="library-gallery" data-title="Book Collection">
                        <img src="assets/images/lcollection1.jpg" alt="Library Book Collection" class="img-fluid rounded shadow-sm gallery-img">
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="assets/images/digital2.jpg" data-lightbox="library-gallery" data-title="Digital Section">
                        <img src="assets/images/digital.jpg" alt="Library Digital Section" class="img-fluid rounded shadow-sm gallery-img">
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>