<?php
// pharmacy.php
require_once 'includes/config.php';

$pageTitle = "Pharmacy - " . SITE_NAME;
$extraCSS = ['departments.css', 'faculty&Ostaff.css'];
$extraJS = ['faculty.js', 'departments.js'];

// Get department by slug
$dept = getDepartmentBySlug('pharmacy');
if (!$dept) {
    header('Location: index.php');
    exit;
}

// Get faculty for this department
$faculty = getFaculty($dept['id']);

// Get labs for this department
$labs = getLaboratories($dept['id']);

// Get toppers for this department
$toppers = getToppers($dept['id'], 5);

include 'includes/header.php';
?>

<!-- Main Content -->
<main>
    <!-- Pharmacy Department Hero Section -->
    <section class="department-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Department of Pharmacy</h1>
                    <p class="lead mb-4">Advancing healthcare through pharmaceutical sciences, drug development, and patient care</p>
                    <a href="#programs" class="btn btn-primary btn-lg me-2">Our Programs</a>
                    <a href="#curriculum" class="btn btn-outline-light btn-lg">Curriculum</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Introduction Section -->
    <section class="py-5" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title text-start mb-4">Welcome to Pharmacy Department</h2>
                    <p class="mb-4">
                        The Department of Pharmacy at <?php echo SITE_NAME; ?> is committed to 
                        excellence in pharmaceutical education and research. Established in 2005, our department 
                        has been at the forefront of producing skilled pharmacy professionals who contribute 
                        significantly to healthcare, pharmaceutical industry, and community pharmacy practice.
                    </p>
                    <p class="mb-4">
                        Our curriculum is designed to meet the evolving demands of the pharmaceutical sector, 
                        with a focus on pharmaceutics, pharmacology, pharmaceutical chemistry, and pharmacy practice. 
                        We offer state-of-the-art laboratories, experienced faculty, and industry collaborations 
                        to ensure our students receive comprehensive education.
                    </p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1585435557343-3b092031d5ad?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Pharmacy Laboratory" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Vision & Mission</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="vision-mission-section text-center h-100">
                        <i class="bi bi-capsule" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        <h3 class="mb-3">Our Vision</h3>
                        <p class="mb-0">
                            To be a center of excellence in Pharmacy education, fostering innovation in 
                            pharmaceutical sciences, drug development, and patient care to produce globally 
                            competent pharmacy professionals who can contribute to healthcare advancement 
                            and community wellbeing.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="vision-mission-section text-center h-100">
                        <i class="bi bi-bullseye" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        <h3 class="mb-3">Our Mission</h3>
                        <ul class="outcomes-list text-start">
                            <li>Provide quality education in pharmacy through industry-relevant curriculum</li>
                            <li>Foster research in drug discovery, formulation development, and clinical pharmacy</li>
                            <li>Develop technical and professional skills to meet healthcare standards</li>
                            <li>Promote ethical values and innovation in pharmaceutical practices</li>
                            <li>Establish strong industry-academia collaborations for mutual growth</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="py-5" style="background-color: var(--bg-light);">
        <div class="container">
            <h2 class="section-title text-center mb-5">Our Programs</h2>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header semester-header">
                            <h3 class="mb-0 text-white">Diploma in Pharmacy (D.Pharm)</h3>
                        </div>
                        <div class="card-body">
                            <p class="mb-4">
                                Our 2-year diploma program in Pharmacy is designed to provide students 
                                with a strong foundation in pharmaceutical sciences, drug formulation, 
                                pharmacology, and pharmacy practice. The curriculum covers both theoretical 
                                concepts and practical applications, preparing students for successful careers 
                                in community pharmacy, hospital pharmacy, and pharmaceutical industry.
                            </p>
                            
                            <h4 class="mb-3">Career Opportunities</h4>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary p-2">Community Pharmacist</span>
                                <span class="badge bg-primary p-2">Hospital Pharmacist</span>
                                <span class="badge bg-primary p-2">Drug Inspector</span>
                                <span class="badge bg-primary p-2">Pharmaceutical Analyst</span>
                                <span class="badge bg-primary p-2">Medical Representative</span>
                                <span class="badge bg-primary p-2">Quality Control Officer</span>
                                <span class="badge bg-primary p-2">Production Supervisor</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Detailed Curriculum Section -->
    <section id="curriculum" class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Detailed Curriculum</h2>
            <p class="text-center mb-5">Our comprehensive 2-year diploma program covers fundamental sciences in the first year and specialized pharmacy subjects in the second year.</p>
            
            <div class="course-highlight">
                <h4><i class="bi bi-info-circle me-2"></i>Program Structure</h4>
                <p class="mb-0">The Diploma in Pharmacy (D.Pharm) is a 2-year program divided into 4 semesters. The first year covers fundamental sciences and basic pharmacy concepts, while the second year focuses on advanced pharmaceutical subjects and practical training.</p>
            </div>
            
            <!-- Curriculum Accordion -->
            <div class="accordion curriculum-accordion" id="curriculumAccordion">
                
                <!-- Semester 1 -->
                <div class="accordion-item semester-card">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <span>1st Semester</span>
                            <span class="semester-badge">Foundation</span>
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Pharmaceutics - I</li>
                                        <li class="list-group-item subject-item">Pharmaceutical Chemistry - I</li>
                                        <li class="list-group-item subject-item">Pharmacognosy - I</li>
                                        <li class="list-group-item subject-item">Human Anatomy & Physiology</li>
                                        <li class="list-group-item subject-item">Social Pharmacy</li>
                                        <li class="list-group-item subject-item">Pharmacy Practice - I</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Understand basic principles of drug formulation and dosage forms</li>
                                        <li>Learn fundamentals of pharmaceutical chemistry and drug synthesis</li>
                                        <li>Identify medicinal plants and understand their therapeutic uses</li>
                                        <li>Comprehend human anatomy and physiological systems</li>
                                        <li>Understand social aspects of pharmacy and healthcare</li>
                                        <li>Learn basic pharmacy practice and drug dispensing</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Semester 2 -->
                <div class="accordion-item semester-card">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <span>2nd Semester</span>
                            <span class="semester-badge">Foundation</span>
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Pharmaceutics - II</li>
                                        <li class="list-group-item subject-item">Pharmaceutical Chemistry - II</li>
                                        <li class="list-group-item subject-item">Pharmacology - I</li>
                                        <li class="list-group-item subject-item">Hospital & Clinical Pharmacy</li>
                                        <li class="list-group-item subject-item">Pharmaceutical Jurisprudence</li>
                                        <li class="list-group-item subject-item">Pharmacy Practice - II</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Understand advanced drug formulation techniques and quality control</li>
                                        <li>Learn analytical methods and instrumental techniques in chemistry</li>
                                        <li>Comprehend drug action mechanisms and therapeutic uses</li>
                                        <li>Understand hospital pharmacy operations and clinical practices</li>
                                        <li>Learn pharmaceutical laws, ethics, and regulatory affairs</li>
                                        <li>Develop practical skills in drug dispensing and patient counseling</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Semester 3 -->
                <div class="accordion-item semester-card">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <span>3rd Semester</span>
                            <span class="semester-badge">Specialization</span>
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Subject</th>
                                            <th>Learning Outcomes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><strong>Pharmaceutical Technology</strong></td>
                                            <td>Understand manufacturing processes, equipment, and quality assurance in pharmaceutical industry.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Medicinal Chemistry</strong></td>
                                            <td>Study drug design, synthesis, structure-activity relationships, and drug development process.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Pharmacology - II</strong></td>
                                            <td>Learn advanced pharmacology, toxicology, and clinical uses of drug classes.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Pharmaceutical Analysis</strong></td>
                                            <td>Master analytical techniques, instrumentation, and quality control methods for drugs.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Biopharmaceutics</strong></td>
                                            <td>Understand drug absorption, distribution, metabolism, and excretion (ADME) processes.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Community Pharmacy</strong></td>
                                            <td>Learn pharmacy management, inventory control, and patient care in community settings.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Semester 4 -->
                <div class="accordion-item semester-card">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            <span>4th Semester</span>
                            <span class="semester-badge">Advanced</span>
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Clinical Pharmacy</li>
                                        <li class="list-group-item subject-item">Pharmacotherapeutics</li>
                                        <li class="list-group-item subject-item">Pharmaceutical Biotechnology</li>
                                        <li class="list-group-item subject-item">Novel Drug Delivery Systems</li>
                                        <li class="list-group-item subject-item">Pharmacy Management</li>
                                        <li class="list-group-item subject-item">Hospital Training</li>
                                        <li class="list-group-item subject-item">Project Work</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Apply clinical knowledge in patient care and medication therapy management</li>
                                        <li>Develop treatment plans and monitor drug therapy outcomes</li>
                                        <li>Understand biotechnological products and their pharmaceutical applications</li>
                                        <li>Design and evaluate advanced drug delivery systems</li>
                                        <li>Manage pharmacy operations, inventory, and business aspects</li>
                                        <li>Gain practical experience through hospital training and internships</li>
                                        <li>Complete research project in pharmaceutical sciences</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Faculty Section -->
    <section id="faculty" class="py-5" style="background-color: var(--bg-secondary);">
        <div class="container">
            <h2 class="section-title mb-5">Our Distinguished Faculty</h2>
            
            <div class="row">
                <?php if (!empty($faculty)): ?>
                    <?php foreach ($faculty as $member): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 text-center">
                            <img src="<?php echo $member['profile_pic'] ?? 'assets/images/placeholder.jpg'; ?>" 
                                 class="card-img-top rounded-circle mx-auto mt-3" 
                                 alt="<?php echo $member['name']; ?>"
                                 style="width: 150px; height: 150px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $member['name']; ?></h5>
                                <p class="card-text text-muted"><?php echo $member['designation']; ?></p>
                                <p class="small"><?php echo $member['qualification']; ?></p>
                                <p class="small"><i class="bi bi-briefcase"></i> <?php echo $member['experience']; ?> experience</p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center">No faculty members found.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Pharmacy Department Facilities Section -->
    <section id="pharmacy-facilities" class="features-section py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center fw-bold mb-3">Pharmacy Department Facilities</h2>
            <p class="text-center mb-5">
                Laboratories designed for practical pharmaceutical training and formulation development.
            </p>

            <div class="row g-4">
                <?php if (!empty($labs)): ?>
                    <?php foreach ($labs as $lab): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-prescription feature-icon text-primary mb-3 fs-2"></i>
                            <h4 class="fw-bold"><?php echo $lab['name']; ?></h4>
                            <p class="text-muted"><?php echo $lab['description']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-prescription feature-icon text-primary mb-3 fs-2"></i>
                            <h4 class="fw-bold">Pharmaceutics Lab</h4>
                            <p class="text-muted">Formulation and evaluation of dosage forms and drug delivery systems.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-flask feature-icon text-success mb-3 fs-2"></i>
                            <h4 class="fw-bold">Pharmaceutical Chemistry Lab</h4>
                            <p class="text-muted">Analysis of drugs, synthesis of compounds, and quality control experiments.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-heart-pulse feature-icon text-danger mb-3 fs-2"></i>
                            <h4 class="fw-bold">Pharmacology & Anatomy Lab</h4>
                            <p class="text-muted">Study of drug effects, human anatomy, and physiology through models and experiments.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>