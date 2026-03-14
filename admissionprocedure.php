<?php
// admissionprocedure.php
require_once 'includes/config.php';

$pageTitle = "Admission Procedure";
$extraCSS = ['admissionprocedure.css'];
$extraJS = ['admissionprocedure.js'];

include 'includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right">
                    <h1>Admission Procedure</h1>
                    <p class="lead">Learn about the admission process, eligibility criteria, and important dates for joining <?php echo SITE_NAME; ?>.</p>
                </div>
                <div class="col-lg-4 text-center" data-aos="fade-left">
                    <i class="fas fa-graduation-cap display-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Admission & Entrance Exam Details -->
    <section class="admission-content py-5">
        <div class="container">
            <!-- Section Heading -->
            <div class="row mb-5">
                <div class="col-lg-10 mx-auto text-center">
                    <h2 class="mb-4">Admission Programs & Entrance Exam Details at UGIP</h2>
                    <p class="lead"><?php echo SITE_NAME; ?> offers diploma programs in Engineering (E-Group) and Pharmacy (P-Group) with a streamlined admission process, including UBTER JEEP 2026 entrance examination.</p>
                </div>
            </div>

            <!-- Program Overview -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="program-card">
                        <div class="program-card-header">
                            <h3>Program Overview</h3>
                        </div>
                        <div class="program-card-body">
                            <p>Established in 1958, <?php echo SITE_NAME; ?> is affiliated with UBTER and approved by AICTE. It offers diploma programs to provide practical skills and industry-relevant knowledge.</p>

                            <div class="row mt-4">
                                <!-- Engineering Programs -->
                                <div class="col-md-6">
                                    <div class="program-details">
                                        <h5>Engineering Programs (E-Group)</h5>
                                        <p>Comprehensive diploma programs combining theory and hands-on training:</p>
                                        <ul class="criteria-list">
                                            <li><strong>Civil Engineering</strong> – Infrastructure, construction materials, structural analysis</li>
                                            <li><strong>Mechanical Engineering</strong> – Thermodynamics, machine design, manufacturing processes</li>
                                            <li><strong>Electrical Engineering</strong> – Electrical circuits, power systems, electronics</li>
                                            <li><strong>Electronics Engineering</strong> – Electronic circuits, microprocessors, communication systems</li>
                                            <li><strong>Information Technology</strong> – Programming, networking, software development</li>
                                        </ul>
                                        <p>Duration: 3 years | Intake: 40 per branch | Tuition Fee: ₹8,400/year</p>
                                    </div>
                                </div>

                                <!-- Pharmacy Program -->
                                <div class="col-md-6">
                                    <div class="program-details">
                                        <h5>Pharmacy Program (P-Group)</h5>
                                        <p>Diploma in Pharmacy focuses on pharmaceutical sciences and healthcare:</p>
                                        <ul class="criteria-list">
                                            <li>Pharmacology</li>
                                            <li>Pharmaceutics</li>
                                            <li>Pharmaceutical Chemistry</li>
                                            <li>Pharmacognosy</li>
                                            <li>Hospital & Clinical Pharmacy</li>
                                        </ul>
                                        <p>Duration: 2 years | Intake: 35 students | Tuition Fee: ₹8,400/year</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Admission Process -->
                            <div class="program-details mt-4">
                                <h5>Admission Process</h5>
                                <ul class="criteria-list">
                                    <li><strong>Eligibility:</strong> 10th with Science & Mathematics for Engineering, 12th with Physics, Chemistry & Biology/Mathematics for Pharmacy.</li>
                                    <li><strong>Entrance Exam:</strong> UBTER JEEP.</li>
                                    <li><strong>Application:</strong> Online applications in April, exam in May.</li>
                                    <li><strong>Results:</strong> June, followed by counseling & seat allotment.</li>
                                </ul>
                            </div>

                            <!-- Campus Facilities -->
                            <div class="program-details mt-4">
                                <h5>Campus Facilities</h5>
                                <ul class="criteria-list">
                                    <li>Modern Laboratories</li>
                                    <li>Library with extensive collection</li>
                                    <li>Sports facilities & extracurricular activities</li>
                                    <li>Hostel accommodation for outstation students</li>
                                    <li>Placement assistance & industry collaborations</li>
                                </ul>
                                <p>Official Website: <a href="http://www.ugipnainital.ac.in" target="_blank">www.ugipnainital.ac.in</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Eligibility Criteria -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="program-card">
                        <div class="program-card-header">
                            <h3>Eligibility Criteria</h3>
                        </div>
                        <div class="program-card-body">
                            <table class="comparison-table">
                                <thead>
                                    <tr>
                                        <th>Program Group</th>
                                        <th>Educational Qualification</th>
                                        <th>Minimum Marks</th>
                                        <th>Age Limit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Engineering (E-Group)</td>
                                        <td>10th Pass with Science & Mathematics</td>
                                        <td>35% aggregate</td>
                                        <td>No upper age limit</td>
                                    </tr>
                                    <tr>
                                        <td>Pharmacy (P-Group)</td>
                                        <td>12th Pass with Physics, Chemistry & Biology/Mathematics</td>
                                        <td>45% aggregate (40% for SC/ST)</td>
                                        <td>No upper age limit</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- UBTER JEEP Exam Pattern & Syllabus -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="program-card">
                        <div class="program-card-header">
                            <h3>UBTER JEEP Exam Pattern & Syllabus (2026)</h3>
                        </div>
                        <div class="program-card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="program-details">
                                        <h5>Exam Structure</h5>
                                        <ul class="criteria-list">
                                            <li>Mode: <strong>Offline (Pen & Paper)</strong></li>
                                            <li>Duration: 2 hours (120 minutes)</li>
                                            <li>Total Questions: 100 MCQs</li>
                                            <li>Total Marks: 500 (5 marks per correct answer)</li>
                                            <li>Marking Scheme: +5 for correct answer, <strong>no negative marking</strong></li>
                                            <li>Language: English</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="program-details">
                                        <h5>Subject-wise Distribution / Syllabus</h5>
                                        <ul class="criteria-list">
                                            <li>Mathematics: 50 Questions (~50% weightage)
                                                <ul>
                                                    <li>Algebra, Geometry, Trigonometry, Mensuration</li>
                                                    <li>Statistics & Probability, Sets & Relations</li>
                                                    <li>Linear Equations, Polynomials</li>
                                                </ul>
                                            </li>
                                            <li>Science: 50 Questions (~50% weightage)
                                                <ul>
                                                    <li>Physics (25 Qs): Force, Laws of Motion, Work & Energy, Light & Optics, Electricity & Magnetism, Heat & Temperature</li>
                                                    <li>Chemistry (25 Qs): Matter, Acids/Bases/Salts, Metals & Non-metals, Carbon & Compounds, Periodic Table</li>
                                                </ul>
                                            </li>
                                            <li>For Pharmacy (P-Group): choose Biology or Mathematics along with Physics & Chemistry</li>
                                            <li>Questions based on Class 10 syllabus for Polytechnic & Class 12 concepts for Pharmacy</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="program-details mt-4">
                                <h5>Important Notes</h5>
                                <ul class="criteria-list">
                                    <li>Admit cards available on official UBTER site before exam.</li>
                                    <li>Candidates must carry a valid photo ID with admit card.</li>
                                    <li>No electronic devices allowed in exam hall.</li>
                                    <li>Results expected within a few weeks post-exam.</li>
                                    <li>Question paper is entirely MCQs.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Application Process -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="program-card">
                        <div class="program-card-header">
                            <h3>Application Process</h3>
                        </div>
                        <div class="program-card-body">
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Step 1: Online Registration</h5>
                                        <p>Visit the official UBTER website and register for JEEP 2026. Fill in personal details and create login credentials.</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Step 2: Application Form</h5>
                                        <p>Complete the application form with educational details, program preferences, and upload required documents.</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Step 3: Fee Payment</h5>
                                        <p>Pay the application fee online through net banking, credit/debit card, or UPI.</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Step 4: Admit Card</h5>
                                        <p>Download the admit card from the official website once released.</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Step 5: Entrance Exam</h5>
                                        <p>Appear for the UBTER JEEP exam at the designated center.</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Step 6: Result & Counseling</h5>
                                        <p>Check results online and participate in the counseling process for seat allotment.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Required Documents -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="program-card">
                        <div class="program-card-header">
                            <h3>Required Documents for Admission</h3>
                        </div>
                        <div class="program-card-body">
                            <p>Students must carry original documents along with 2 sets of photocopies.</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="program-card h-100">
                                        <div class="program-card-header">
                                            <h4>Academic Documents</h4>
                                        </div>
                                        <div class="program-card-body">
                                            <ul class="criteria-list">
                                                <li>10th Mark Sheet & Passing Certificate</li>
                                                <li>12th / ITI Mark Sheet & Certificate (as applicable)</li>
                                                <li>Transfer Certificate (T.C.)</li>
                                                <li>Character Certificate</li>
                                                <li>Migration Certificate (if applicable)</li>
                                                <li>JEEP Admit Card & Score Card</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="program-card h-100">
                                        <div class="program-card-header">
                                            <h4>Personal Documents</h4>
                                        </div>
                                        <div class="program-card-body">
                                            <ul class="criteria-list">
                                                <li>Birth Certificate</li>
                                                <li>Aadhaar Card</li>
                                                <li>Caste/Category Certificate (if applicable)</li>
                                                <li>Income Certificate (if applicable)</li>
                                                <li>Domicile Certificate (Uttarakhand Quota)</li>
                                                <li>Medical Fitness Certificate</li>
                                                <li>Passport-size Photos (5-6)</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive mt-4">
                                <table class="scholarship-table table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Document</th>
                                            <th>Description</th>
                                            <th>Mandatory For</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Admit Card</td>
                                            <td>Entrance exam admit card (JEEP / equivalent)</td>
                                            <td>All Applicants</td>
                                        </tr>
                                        <tr>
                                            <td>Seat Allotment Letter</td>
                                            <td>Original letter issued after counseling</td>
                                            <td>All Applicants</td>
                                        </tr>
                                        <tr>
                                            <td>Fee Receipt</td>
                                            <td>Proof of admission / tuition fee payment</td>
                                            <td>All Applicants</td>
                                        </tr>
                                        <tr>
                                            <td>Gap Affidavit</td>
                                            <td>Affidavit for students with a study gap</td>
                                            <td>If Applicable</td>
                                        </tr>
                                        <tr>
                                            <td>Anti-Ragging Affidavit</td>
                                            <td>Self-declaration against ragging</td>
                                            <td>All Applicants</td>
                                        </tr>
                                        <tr>
                                            <td>Envelopes</td>
                                            <td>1 A4 size, 3 envelopes of 11x9 size</td>
                                            <td>All Applicants</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="alert scholarship-alert mt-4">
                                    <h5><i class="bi bi-info-circle-fill text-primary me-2"></i> Important Note</h5>
                                    <p>All documents must be <strong>self-attested</strong>. Originals required at time of admission.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Important Dates -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="program-card">
                        <div class="program-card-header">
                            <h3>Important Dates (2026)</h3>
                        </div>
                        <div class="program-card-body">
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Online Application Start Date</h5>
                                        <p>April 2026</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Last Date for Application Submission</h5>
                                        <p>May 2026</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>JEEP Admit Card Availability</h5>
                                        <p>May 2026</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>JEEP Examination Date</h5>
                                        <p>May 2026</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Result Declaration</h5>
                                        <p>June 2026</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Counselling Process Begins</h5>
                                        <p>June 2026</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Seat Allotment</h5>
                                        <p>June 2026</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Fee Payment Deadline</h5>
                                        <p>July 2026</p>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-content">
                                        <h5>Academic Session Commences</h5>
                                        <p>August 2026</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="row">
                <div class="col-12">
                    <div class="program-card">
                        <div class="program-card-header">
                            <h3>Contact Information</h3>
                        </div>
                        <div class="program-card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="contact-info">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <div>
                                            <h6>Address</h6>
                                            <p><?php echo SITE_NAME; ?><br>Tallital, Nainital - 263002<br>Uttarakhand, India</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="contact-info">
                                        <i class="fas fa-phone-alt"></i>
                                        <div>
                                            <h6>Phone</h6>
                                            <p>+91-5942-236644<br>Admission Helpline: +91-9876543210</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="contact-info">
                                        <i class="fas fa-envelope"></i>
                                        <div>
                                            <h6>Email</h6>
                                            <p>admissions@ugipnainital.ac.in<br>info@ugipnainital.ac.in</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="contact-info">
                                        <i class="fas fa-globe"></i>
                                        <div>
                                            <h6>Website</h6>
                                            <p>www.ugipnainital.ac.in<br>www.ubter.in</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="eligibility-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="text-center mb-5">Frequently Asked Questions</h2>
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="true" aria-controls="faqCollapse1">
                                    What is the minimum age requirement for admission?
                                </button>
                            </h2>
                            <div id="faqCollapse1" class="accordion-collapse collapse show" aria-labelledby="faqHeading1" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    There is no upper age limit for admission to diploma programs at UGIP. However, candidates must have completed the required educational qualifications.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2">
                                    Is there any reservation policy for admission?
                                </button>
                            </h2>
                            <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, UGIP follows the reservation policy of the Uttarakhand government with specific quotas for SC, ST, OBC, and other categories as per state regulations.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3">
                                    Can I apply for multiple programs?
                                </button>
                            </h2>
                            <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, candidates can apply for both Engineering (E-Group) and Pharmacy (P-Group) programs, but they need to appear for the respective entrance exams and meet the eligibility criteria for each.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4">
                                    What is the hostel accommodation facility?
                                </button>
                            </h2>
                            <div id="faqCollapse4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    UGIP provides hostel accommodation for outstation students. Separate hostels are available for boys and girls with basic amenities. Hostel seats are allocated based on merit and distance from the institute.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse5" aria-expanded="false" aria-controls="faqCollapse5">
                                    Is there any scholarship available for students?
                                </button>
                            </h2>
                            <div id="faqCollapse5" class="accordion-collapse collapse" aria-labelledby="faqHeading5" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, various scholarships are available for meritorious and economically disadvantaged students, including state government scholarships, minority scholarships, and other financial aid programs.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </button>
</main>

<?php include 'includes/footer.php'; ?>