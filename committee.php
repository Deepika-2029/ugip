<?php
// committee.php
require_once 'includes/config.php';

$pageTitle = "Committees & Anti‑Ragging Cell – " . SITE_NAME;
$extraCSS = ['committee.css'];
$extraJS = ['committee.js'];

include 'includes/header.php';
?>

<main>
    <!-- HERO SECTION -->
    <section class="anti-hero" aria-label="Committees Hero">
        <div class="container text-center">
            <h1 class="hero-title" data-aos="fade-down">Statutory Committees & Anti‑Ragging Cell</h1>
            <p class="hero-sub" data-aos="fade-up" data-aos-delay="100"><?php echo SITE_NAME; ?> – Complete list of members, 2025–26</p>
        </div>
    </section>

    <!-- COMMITTEE SECTION -->
    <section class="committee-section py-5">
        <div class="container">
            <h2 class="text-center section-title mb-5" data-aos="fade-up">
                <span class="border-bottom pb-2">Institute Level Committees (Official)</span>
            </h2>
            
            <div class="row g-4 align-items-stretch">
                
                <!-- 1. Anti-Ragging Committee -->
                <div class="col-lg-6 d-flex" data-aos="fade-up">
                    <div class="committee-card w-100">
                        <div class="card-top">
                            <div class="card-icon" aria-hidden="true"><i class="bi bi-people-fill"></i></div>
                            <h3 class="h4">Anti-Ragging Committee</h3>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mt-1">Zero tolerance · UGC mandate</span>
                        </div>
                        <ul class="member-list">
                            <li>Mr. A.S. Bisht — HOD Basic Science (Coordinator)</li>
                            <li>Mr. Neeraj Verma — HOD IT</li>
                            <li>Mrs. Pratibha Arya — HOD Pharmacy</li>
                            <li>Mrs. Ruchita Joshi — HOD Mechanical</li>
                            <li>Mr. Navneet Mishra — HOD CSE</li>
                            <li>Mr. Hemwati Nandan Uprety — Workshop Superintendent</li>
                            <li>Mrs. Sawita Pandey — Lecturer Pharmacy</li>
                            <li>Mr. Rajesh Kumar Lohani — Lecturer IT</li>
                            <li>Mr. Kamal Pant — Workshop Instructor</li>
                            <li>Mr. Amit Joshi — ANO Army</li>
                            <li>Mr. Vidyasagar — ANO Navy</li>
                        </ul>
                    </div>
                </div>

                <!-- 2. Internal Complaint Committee (ICC) -->
                <div class="col-lg-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                    <div class="committee-card w-100">
                        <div class="card-top">
                            <div class="card-icon" aria-hidden="true"><i class="bi bi-gender-female"></i></div>
                            <h3 class="h4">Internal Complaint Committee (ICC)</h3>
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 mt-1">POSH Act 2013</span>
                        </div>
                        <ul class="member-list">
                            <li>Mrs. Ranjana Rawat — HOD Electrical (Presiding Officer)</li>
                            <li>Mrs. Ruchita Joshi — HOD Mechanical</li>
                            <li>Mrs. Sawita Pandey — Lecturer Pharmacy</li>
                            <li>Mr. Suresh Singh — Lecturer Electronics</li>
                            <li>Mrs. Hema Pant — Librarian</li>
                            <li>Mr. Sanjay Sharma — CBO (External Member)</li>
                            <li>Babita Gaurh — IT 3rd Year (Student Rep.)</li>
                            <li>Sandeep Joshi — Mechanical 2nd Year (Student Rep.)</li>
                        </ul>
                    </div>
                </div>

                <!-- 3. Grievance Redressal Committee -->
                <div class="col-lg-6 d-flex" data-aos="fade-up" data-aos-delay="200">
                    <div class="committee-card w-100">
                        <div class="card-top">
                            <div class="card-icon" aria-hidden="true"><i class="bi bi-shield-check"></i></div>
                            <h3 class="h4">Grievance Redressal Committee</h3>
                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 mt-1">Student & staff grievances</span>
                        </div>
                        <ul class="member-list">
                            <li>Mr. A.S. Bisht — HOD Basic Science</li>
                            <li>Mrs. Pratibha Arya — HOD Pharmacy</li>
                            <li>Mr. Navneet Mishra — HOD CSE</li>
                            <li>Ms. Kavita Negi — HOD Civil</li>
                            <li>Surender Singh Bisht — IT 2nd Year (Student)</li>
                        </ul>
                    </div>
                </div>

                <!-- 4. SC/ST Committee -->
                <div class="col-lg-6 d-flex" data-aos="fade-up" data-aos-delay="300">
                    <div class="committee-card w-100">
                        <div class="card-top">
                            <div class="card-icon" aria-hidden="true"><i class="bi bi-person-badge"></i></div>
                            <h3 class="h4">SC/ST Committee</h3>
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 mt-1">Equal opportunity cell</span>
                        </div>
                        <ul class="member-list">
                            <li>Mrs. Pratibha Arya — HOD Pharmacy (Chairperson)</li>
                            <li>Mrs. Laxmi Goswami — Lecturer Pharmacy</li>
                            <li>Mrs. Anjali Prasad — Lecturer IT</li>
                            <li>Mrs. Sonal Tamta — Lecturer Mechanical</li>
                            <li>Mr. Vinod Kumar — Instructor Mechanical</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Contact hint -->
            <div class="mt-5 text-center text-muted small" data-aos="fade-up">
                <p><i class="bi bi-envelope-paper me-1"></i> For any grievance related to committees, contact: <strong>committee@ugipnainital.ac.in</strong> (official) | Updated: March 2025</p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>