<?php
// antiragging.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';

$pageTitle = "Anti-Ragging Policy - " . SITE_NAME . " | Zero Tolerance Campus";
$extraCSS = ['antiragging.css'];

include 'includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="anti-hero" style="height:55vh; display:flex; align-items:center; background:linear-gradient(rgba(0,0,0,0.65),rgba(0,0,0,0.65)), url('assets/images/clg pic.jpg') center/cover no-repeat; color:white;">
        <div class="container text-center">
            <h1 class="hero-title" style="font-size:3rem; font-weight:700;" data-aos="fade-down">Anti-Ragging Policy & Committee</h1>
            <p class="hero-sub" style="font-size:1.2rem;" data-aos="fade-up" data-aos-delay="100">Zero Tolerance • Safe Campus • Strict Action</p>
        </div>
    </section>

    <!-- Policy Statement -->
    <section class="anti-main py-5" style="background:#f6f8fb;">
        <div class="container">
            <div class="policy-card text-center" style="max-width:800px; margin:auto; background:white; padding:45px 30px; border-radius:18px; box-shadow:0 15px 40px rgba(0,0,0,0.08);" data-aos="zoom-in">
                <span class="badge bg-danger mb-3 px-3 py-2">ZERO TOLERANCE POLICY</span>
                <h2 class="mb-3 fw-bold">Ragging is a Punishable Offense</h2>
                <p class="lead mb-4">
                   <?php echo SITE_NAME; ?> maintains a <strong>complete zero-tolerance policy</strong> towards ragging in any form. 
                    Strict disciplinary action, including suspension, expulsion, and legal proceedings, will be taken against offenders.
                </p>
                <p>
                    The institute strictly follows <strong>AICTE, UBTE, and Government of India guidelines</strong> to ensure a safe, 
                    respectful, and ragging-free campus environment for all students.
                </p>
            </div>

            <div class="row g-4 mt-3">
                <div class="col-md-4" data-aos="fade-up" data-aos-duration="800">
                    <div class="anti-card h-100" style="background:white; padding:35px 25px; border-radius:18px; text-align:center; border:1px solid #e9ecef; box-shadow:0 10px 25px rgba(0,0,0,0.05);">
                        <div class="card-icon"><i class="bi bi-shield-exclamation fs-1 text-danger"></i></div>
                        <h5>Strict Disciplinary Action</h5>
                        <p>Suspension, expulsion from institute, and fines. Legal complaint filed with police.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                    <div class="anti-card h-100" style="background:white; padding:35px 25px; border-radius:18px; text-align:center; border:1px solid #e9ecef; box-shadow:0 10px 25px rgba(0,0,0,0.05);">
                        <div class="card-icon"><i class="bi bi-people fs-1 text-success"></i></div>
                        <h5>Safe & Inclusive Campus</h5>
                        <p>We promote dignity, equality, and mutual respect among all students and staff.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <div class="anti-card h-100" style="background:white; padding:35px 25px; border-radius:18px; text-align:center; border:1px solid #e9ecef; box-shadow:0 10px 25px rgba(0,0,0,0.05);">
                        <div class="card-icon"><i class="bi bi-megaphone fs-1 text-warning"></i></div>
                        <h5>Confidential Reporting</h5>
                        <p>Students can report incidents anonymously and without fear of retaliation.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Anti-Ragging Committee -->
    <section class="anti-committee py-5 bg-light" style="background:#ffffff;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold">Anti-Ragging Committee 2025</h2>
                <p class="text-muted">Committee constituted as per AICTE/UBTE norms to prevent and address ragging incidents</p>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center" style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 15px 40px rgba(0,0,0,0.08);">
                    <thead style="background:#0d6efd; color:white; font-weight:600;">
                        <tr>
                            <th scope="col">S.No</th>
                            <th scope="col">Name</th>
                            <th scope="col">Designation</th>
                            <th scope="col">Contact</th>
                            <th scope="col">Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td class="fw-bold">Mr. A.S. Bisht</td>
                            <td>HOD Basic Science</td>
                            <td>+91-8057048818</td>
                            <td><span class="badge bg-primary">Chairman</span></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td class="fw-bold">Mr. Neeraj Verma</td>
                            <td>HOD Information Technology</td>
                            <td>+91-9627063046</td>
                            <td><span class="badge bg-secondary">Member</span></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td class="fw-bold">Mrs. Pratibha Arya</td>
                            <td>HOD Pharmacy</td>
                            <td>+91-9639079446</td>
                            <td><span class="badge bg-secondary">Member</span></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td class="fw-bold">Mrs. Ruchita Joshi</td>
                            <td>HOD Mechanical</td>
                            <td>+91-9917958765</td>
                            <td><span class="badge bg-secondary">Member</span></td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td class="fw-bold">Mr. Navneet Mishra</td>
                            <td>HOD Computer Science</td>
                            <td>+91-7351488099</td>
                            <td><span class="badge bg-secondary">Member</span></td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td class="fw-bold">Mr. Hamwati Nandan Upreti</td>
                            <td>Workshop Superintendent</td>
                            <td>+91-8979894701</td>
                            <td><span class="badge bg-secondary">Member</span></td>
                        </tr>
                        <tr>
                            <td>7</td>
                            <td class="fw-bold">Mrs. Sawita Pandey</td>
                            <td>Lecturer Pharmacy</td>
                            <td>+91-941157788</td>
                            <td><span class="badge bg-secondary">Member</span></td>
                        </tr>
                        <tr>
                            <td>8</td>
                            <td class="fw-bold">Mr. Rajesh Kumar Lohani</td>
                            <td>Lecturer IT</td>
                            <td>+91-7060107565</td>
                            <td><span class="badge bg-secondary">Member</span></td>
                        </tr>
                        <tr>
                            <td>9</td>
                            <td class="fw-bold">Mr. Kamal Pant</td>
                            <td>Workshop Instructor</td>
                            <td>+91-9758157788</td>
                            <td><span class="badge bg-secondary">Member</span></td>
                        </tr>
                        <tr>
                            <td>10</td>
                            <td class="fw-bold">Mr. Amit Joshi</td>
                            <td>Workshop Instructor</td>
                            <td>+91-9997888404</td>
                            <td><span class="badge bg-secondary">Member</span></td>
                        </tr>
                        <tr>
                            <td>11</td>
                            <td class="fw-bold">Mr. Vidhyasagar Kumar</td>
                            <td>Workshop Instructor</td>
                            <td>+91-7895098030</td>
                            <td><span class="badge bg-secondary">Member</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Reporting Section -->
    <section class="py-5" style="background:#f8f9fa;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-4">How to Report Ragging?</h2>
                    <div class="d-flex mb-4">
                        <div class="me-3">
                            <span class="badge bg-danger rounded-circle p-3">1</span>
                        </div>
                        <div>
                            <h5>Immediate Reporting</h5>
                            <p class="text-muted">Inform any faculty member, HOD, or directly contact Anti-Ragging Committee members.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="me-3">
                            <span class="badge bg-danger rounded-circle p-3">2</span>
                        </div>
                        <div>
                            <h5>National Helpline</h5>
                            <p class="text-muted">Call 1800-180-5522 or email at helpline@antiragging.in</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="me-3">
                            <span class="badge bg-danger rounded-circle p-3">3</span>
                        </div>
                        <div>
                            <h5>Written Complaint</h5>
                            <p class="text-muted">Submit written complaint to Principal office. Identity will be kept confidential.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-white p-5 rounded-4" style="box-shadow:0 10px 30px rgba(0,0,0,0.05);">
                        <h4 class="fw-bold mb-3">Anti-Ragging Affidavit</h4>
                        <p>As per AICTE and UBTE regulations, every student and parent must submit an anti-ragging affidavit at the time of admission.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Student Undertaking</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Parent/Guardian Undertaking</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary mt-3"><i class="bi bi-download me-2"></i> Download Affidavit Format</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Helpline Section -->
    <section class="py-5 text-white" style="background:#0d6efd;">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <i class="bi bi-telephone-fill display-3 mb-3"></i>
                    <h3 class="mb-2 fw-bold">National Anti-Ragging Helpline</h3>
                    <p class="lead mb-3">24×7 Toll-Free Support for Students</p>
                    <div class="display-5 fw-bold mb-3">
                        <a href="tel:18001805522" class="text-white text-decoration-none">1800-180-5522</a>
                    </div>
                    <p class="small opacity-75">Confidential reporting • Immediate assistance • Anonymity guaranteed</p>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
</script>

<?php include 'includes/footer.php'; ?>