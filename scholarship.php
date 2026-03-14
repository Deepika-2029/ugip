<?php
// scholarship.php
require_once 'includes/config.php';

$pageTitle = "Scholarships - " . SITE_NAME;
$extraCSS = ['scholarship.css'];
$extraJS = ['scholarship.js'];

include 'includes/header.php';
?>

<!-- Main Content -->
<main>
    <!-- Scholarship Hero Section -->
    <section class="scholarship-hero">
        <div class="hero-pattern"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right">
                    <h1 class="display-4 fw-bold mb-3">Scholarships & Financial Aid</h1>
                    <p class="lead mb-4">Empowering deserving students through financial assistance programs to make quality technical education accessible to all.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#available-scholarships" class="btn btn-light btn-lg">Explore Scholarships</a>
                        <a href="#application-process" class="btn btn-outline-light btn-lg">Application Process</a>
                    </div>
                </div>
                <div class="col-lg-4 text-center" data-aos="fade-left">
                    <i class="bi bi-award-fill scholarship-icon"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Scholarship Stats Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-3 col-6" data-aos="fade-up">
                    <div class="stats-card">
                        <div class="stats-number">15+</div>
                        <div class="stats-label">Scholarship Schemes</div>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="stats-card">
                        <div class="stats-number">₹2.5 Cr+</div>
                        <div class="stats-label">Disbursed Annually</div>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="stats-card">
                        <div class="stats-number">65%</div>
                        <div class="stats-label">Students Benefitted</div>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="stats-card">
                        <div class="stats-number">100%</div>
                        <div class="stats-label">SC/ST Coverage</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Available Scholarships Section -->
    <section id="available-scholarships" class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center" data-aos="fade-up">
                    <h2 class="section-title">Available Scholarships</h2>
                    <p class="lead">Explore various scholarship schemes offered for students of <?php echo SITE_NAME; ?></p>
                </div>
            </div>

            <div class="row g-4">
                <!-- Post-Matric Scholarship -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="scholarship-card">
                        <div class="scholarship-card-header position-relative">
                            <span class="badge bg-warning scholarship-badge">Govt. Scheme</span>
                            <h4 class="h5 mb-0">Post-Matric Scholarship</h4>
                        </div>
                        <div class="card-body p-4">
                            <p class="card-text">For SC/ST/OBC students pursuing technical diploma education after matriculation.</p>
                            <div class="mb-3">
                                <strong>Benefits:</strong>
                                <ul class="benefits-list mt-2">
                                    <li><i class="bi bi-check-circle-fill"></i> Full tuition fee waiver</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Maintenance allowance</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Book and equipment grant</li>
                                </ul>
                            </div>
                            <div class="mb-3">
                                <strong>Eligibility:</strong>
                                <ul class="eligibility-list mt-2">
                                    <li><i class="bi bi-person-check"></i> SC/ST/OBC category</li>
                                    <li><i class="bi bi-currency-rupee"></i> Family income below ₹2.5 Lakh</li>
                                    <li><i class="bi bi-person-vcard"></i> Regular student of UGIP</li>
                                </ul>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Deadline: 30 Sep 2024</small>
                                <a href="https://scholarships.gov.in/" target="_blank" class="btn btn-primary btn-sm">Apply on NSP</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Merit Scholarship -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="scholarship-card">
                        <div class="scholarship-card-header position-relative">
                            <span class="badge bg-success scholarship-badge">Merit-based</span>
                            <h4 class="h5 mb-0">Merit Scholarship</h4>
                        </div>
                        <div class="card-body p-4">
                            <p class="card-text">For students with outstanding academic performance in previous examinations.</p>
                            <div class="mb-3">
                                <strong>Benefits:</strong>
                                <ul class="benefits-list mt-2">
                                    <li><i class="bi bi-check-circle-fill"></i> 50% tuition fee waiver</li>
                                    <li><i class="bi bi-check-circle-fill"></i> One-time cash award</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Certificate of merit</li>
                                </ul>
                            </div>
                            <div class="mb-3">
                                <strong>Eligibility:</strong>
                                <ul class="eligibility-list mt-2">
                                    <li><i class="bi bi-graph-up"></i> Minimum 85% in previous exam</li>
                                    <li><i class="bi bi-shield-check"></i> No disciplinary actions</li>
                                    <li><i class="bi bi-calendar-check"></i> Regular attendance</li>
                                </ul>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Deadline: 15 Oct 2024</small>
                                <a href="https://scholarships.gov.in/" target="_blank" class="btn btn-primary btn-sm">Apply Now</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EWS Scholarship -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="scholarship-card">
                        <div class="scholarship-card-header position-relative">
                            <span class="badge bg-info scholarship-badge">Need-based</span>
                            <h4 class="h5 mb-0">EWS Scholarship</h4>
                        </div>
                        <div class="card-body p-4">
                            <p class="card-text">Financial assistance for students from economically weaker sections.</p>
                            <div class="mb-3">
                                <strong>Benefits:</strong>
                                <ul class="benefits-list mt-2">
                                    <li><i class="bi bi-check-circle-fill"></i> Tuition fee waiver</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Hostel fee concession</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Book allowance</li>
                                </ul>
                            </div>
                            <div class="mb-3">
                                <strong>Eligibility:</strong>
                                <ul class="eligibility-list mt-2">
                                    <li><i class="bi bi-currency-rupee"></i> Family income below ₹1 Lakh</li>
                                    <li><i class="bi bi-file-earmark-text"></i> Valid income certificate</li>
                                    <li><i class="bi bi-x-circle"></i> Not availing any other scholarship</li>
                                </ul>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Deadline: 25 Sep 2024</small>
                                <a href="https://scholarships.gov.in/" target="_blank" class="btn btn-primary btn-sm">Apply Online</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Application Process Section -->
    <section id="application-process" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="text-center mb-5" data-aos="fade-up">
                        <h2 class="section-title">Application Process</h2>
                        <p class="lead">Follow these simple steps to apply for scholarships</p>
                    </div>

                    <div class="application-steps" data-aos="fade-up">
                        <div class="step-item">
                            <h4>Step 1: Check Eligibility</h4>
                            <p>Review the eligibility criteria of each scheme to know which scholarships you qualify for.</p>
                        </div>
                        <div class="step-item">
                            <h4>Step 2: Gather Documents</h4>
                            <p>Collect all required documents like income certificate, caste certificate, marksheets, and bank details.</p>
                        </div>
                        <div class="step-item">
                            <h4>Step 3: Register on Portal</h4>
                            <p>Register on <a href="https://scholarships.gov.in" target="_blank">National Scholarship Portal (NSP)</a>.</p>
                        </div>
                        <div class="step-item">
                            <h4>Step 4: Fill Application</h4>
                            <p>Complete the form accurately and upload the necessary documents.</p>
                        </div>
                        <div class="step-item">
                            <h4>Step 5: Submit & Track</h4>
                            <p>Submit the form and note your application ID for future tracking.</p>
                        </div>
                        <div class="step-item">
                            <h4>Step 6: Verification</h4>
                            <p>Your application will be verified by the institute and department authorities.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Important Documents Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="text-center mb-5" data-aos="fade-up">
                        <h2 class="section-title">Required Documents</h2>
                        <p class="lead">Keep these documents ready before applying</p>
                    </div>

                    <div class="alert alert-info" role="alert" data-aos="fade-up">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Note:</strong> All documents must be self-attested. Original documents may be required for verification.
                    </div>

                    <div class="row g-4" data-aos="fade-up">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">Mandatory Documents</h5>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><i class="bi bi-file-earmark-text text-primary me-2"></i> Aadhaar Card</li>
                                    <li class="list-group-item"><i class="bi bi-file-earmark-text text-primary me-2"></i> Bank Passbook</li>
                                    <li class="list-group-item"><i class="bi bi-file-earmark-text text-primary me-2"></i> Income Certificate</li>
                                    <li class="list-group-item"><i class="bi bi-file-earmark-text text-primary me-2"></i> Caste Certificate (if applicable)</li>
                                    <li class="list-group-item"><i class="bi bi-file-earmark-text text-primary me-2"></i> Previous Year Marksheet</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">Additional Documents</h5>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><i class="bi bi-file-earmark-plus text-success me-2"></i> Domicile Certificate</li>
                                    <li class="list-group-item"><i class="bi bi-file-earmark-plus text-success me-2"></i> Passport Size Photos</li>
                                    <li class="list-group-item"><i class="bi bi-file-earmark-plus text-success me-2"></i> Fee Receipt</li>
                                    <li class="list-group-item"><i class="bi bi-file-earmark-plus text-success me-2"></i> Admission Letter</li>
                                    <li class="list-group-item"><i class="bi bi-file-earmark-plus text-success me-2"></i> Self-Declaration Form</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="text-center mb-5" data-aos="fade-up">
                        <h2 class="section-title">Frequently Asked Questions</h2>
                        <p class="lead">Find answers to common scholarship queries</p>
                    </div>

                    <div class="faq-container" data-aos="fade-up">
                        <div class="faq-item">
                            <div class="faq-question">
                                <h5 class="mb-0">Can I apply for multiple scholarships?</h5>
                                <span class="faq-toggle"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <p>Yes, you can apply for multiple scholarships, but you can only receive one scholarship at a time. If you qualify for multiple schemes, you will be awarded the one with the highest benefits.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-question">
                                <h5 class="mb-0">What is the income limit for scholarships?</h5>
                                <span class="faq-toggle"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <p>Income limits vary by scholarship scheme. For most government scholarships, the family income limit is ₹2.5 lakh per annum for SC/ST/OBC categories and ₹1 lakh for EWS category.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-question">
                                <h5 class="mb-0">How will I receive the scholarship amount?</h5>
                                <span class="faq-toggle"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <p>Scholarship amounts are directly transferred to the bank account provided during application through DBT (Direct Benefit Transfer). Ensure your bank account is linked with Aadhaar and active.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-question">
                                <h5 class="mb-0">What if I miss the application deadline?</h5>
                                <span class="faq-toggle"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <p>Late applications are generally not accepted. However, in exceptional cases with valid reasons, you may contact the scholarship cell at the institute for guidance.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-question">
                                <h5 class="mb-0">Do I need to reapply every year?</h5>
                                <span class="faq-toggle"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <p>For most scholarships, renewal is automatic if you maintain the required academic performance and attendance. However, you may need to submit a renewal form annually.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>