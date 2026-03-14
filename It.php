<?php
// It.php
require_once 'includes/config.php';

$pageTitle = "Information Technology Department - " . SITE_NAME;
$extraCSS = ['departments.css', 'faculty&Ostaff.css'];
$extraJS = ['faculty.js', 'departments.js'];

// Get department by slug
$dept = getDepartmentBySlug('it');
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
    <!-- IT Department Hero Section -->
    <section class="department-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/images/it lab 1.jpg');">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Department of Information Technology</h1>
                    <p class="lead mb-4">Shaping the digital future through innovation in software development and IT solutions</p>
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
                    <h2 class="section-title text-start mb-4">Welcome to Information Technology Department</h2>
                    <p class="mb-4">
                        The Department of Information Technology at <?php echo SITE_NAME; ?> is committed to 
                        providing quality education in IT and computer science. Established in 2001, our department 
                        has been at the forefront of producing skilled IT professionals who contribute significantly 
                        to the software industry and digital transformation.
                    </p>
                    <p class="mb-4">
                        Our curriculum is designed to meet the evolving demands of the IT industry, 
                        with a focus on software development, web technologies, and database management. We offer 
                        state-of-the-art computer labs, experienced faculty, and industry collaborations to ensure 
                        our students receive comprehensive education.
                    </p>
                </div>
                <div class="col-lg-6">
                    <img src="assets/images/it lab 1.jpg" alt="IT Department Lab" class="img-fluid rounded shadow">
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
                        <i class="bi bi-eye-fill" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        <h3 class="mb-3">Our Vision</h3>
                        <p class="mb-0">
                            To be a center of excellence in Information Technology education, fostering innovation, 
                            cutting-edge technology, and ethical values to produce globally competent IT professionals 
                            who can contribute to the digital transformation of society.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="vision-mission-section text-center h-100">
                        <i class="bi bi-bullseye" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        <h3 class="mb-3">Our Mission</h3>
                        <ul class="outcomes-list text-start">
                            <li>Provide quality education in IT through industry-relevant curriculum</li>
                            <li>Foster research, innovation, and emerging technology practices</li>
                            <li>Develop technical and professional skills to meet global standards</li>
                            <li>Promote ethical values and innovation in software development</li>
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
                            <h3 class="mb-0 text-white">Diploma in Information Technology</h3>
                        </div>
                        <div class="card-body">
                            <p class="mb-4">
                                Our 3-year diploma program in Information Technology is designed to provide students 
                                with a strong foundation in programming, web development, and database management. 
                                The curriculum covers both theoretical concepts and practical applications, preparing students 
                                for successful careers in the IT industry.
                            </p>
                            
                            <h4 class="mb-3">Career Opportunities</h4>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary p-2">Software Developer</span>
                                <span class="badge bg-primary p-2">Web Developer</span>
                                <span class="badge bg-primary p-2">Database Administrator</span>
                                <span class="badge bg-primary p-2">System Analyst</span>
                                <span class="badge bg-primary p-2">Network Administrator</span>
                                <span class="badge bg-primary p-2">IT Support Specialist</span>
                                <span class="badge bg-primary p-2">Mobile App Developer</span>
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
            <p class="text-center mb-5">Our comprehensive 3-year diploma program covers foundational engineering concepts in the first year and specialized IT subjects in subsequent years.</p>
            
            <div class="course-highlight">
                <h4><i class="bi bi-info-circle me-2"></i>Program Structure</h4>
                <p class="mb-0">The Diploma in Information Technology is a 3-year program divided into 6 semesters. The first year (Semesters 1 & 2) covers common engineering fundamentals, while the remaining semesters focus on specialized IT subjects.</p>
            </div>
            
            <!-- Curriculum Accordion -->
            <div class="accordion curriculum-accordion" id="curriculumAccordion">
                
                <!-- Semester 1 -->
                <div class="accordion-item semester-card">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <span>1st Semester (Common to All Branches)</span>
                            <span class="semester-badge">Foundation</span>
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">English & Communication Skills – I</li>
                                        <li class="list-group-item subject-item">Applied Mathematics – I</li>
                                        <li class="list-group-item subject-item">Applied Physics – I</li>
                                        <li class="list-group-item subject-item">Applied Chemistry – I</li>
                                        <li class="list-group-item subject-item">Computer Fundamentals</li>
                                        <li class="list-group-item subject-item">Engineering Graphics – I</li>
                                        <li class="list-group-item subject-item">General Workshop Practice – I</li>
                                        <li class="list-group-item subject-item">General Proficiency, Industrial Exposure</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Develop communication (listening, speaking, reading, writing) skills</li>
                                        <li>Apply algebra, trigonometry, derivatives to solve engineering problems</li>
                                        <li>Understand fundamentals of physics and chemistry applied in engineering</li>
                                        <li>Gain basics of computer operations and programming</li>
                                        <li>Learn to create engineering drawings</li>
                                        <li>Acquire basic workshop and practical technical skills</li>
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
                            <span>2nd Semester (Common to All Branches)</span>
                            <span class="semester-badge">Foundation</span>
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">English & Communication Skills – II</li>
                                        <li class="list-group-item subject-item">Applied Mathematics – II</li>
                                        <li class="list-group-item subject-item">Applied Physics – II</li>
                                        <li class="list-group-item subject-item">Applied Chemistry – II</li>
                                        <li class="list-group-item subject-item">Environmental Science & Energy Management</li>
                                        <li class="list-group-item subject-item">Engineering Graphics – II</li>
                                        <li class="list-group-item subject-item">General Workshop Practice – II</li>
                                        <li class="list-group-item subject-item">General Proficiency, Industrial Exposure</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Communicate fluently with improved writing, speaking & listening skills</li>
                                        <li>Apply integration, differential equations, coordinate geometry, statistics in engineering problems</li>
                                        <li>Understand laws of physics and chemistry in engineering context</li>
                                        <li>Acquire awareness of environment, energy use, and sustainability</li>
                                        <li>Improve drawing and modeling skills</li>
                                        <li>Apply workshop practices in real-world engineering tasks</li>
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
                            <span>3rd Semester (Information Technology)</span>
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
                                            <td><strong>Programming in C</strong></td>
                                            <td>Write algorithms & flowcharts, use constants/variables, develop programs with loops, arrays, strings, functions, pointers & file handling.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Digital Techniques</strong></td>
                                            <td>Understand semiconductors, number systems, logic gates, Boolean algebra, arithmetic & combinational circuits, flip-flops, counters, registers.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Operating Systems</strong></td>
                                            <td>Explain OS purpose, process scheduling, IPC, deadlocks, memory management, virtual memory, file management.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Internet of Things (IoT)</strong></td>
                                            <td>Understand IoT concepts, protocols, challenges, design domain-specific IoT apps, implement IoT using Python & Arduino.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Data Communication</strong></td>
                                            <td>Explain computer networks, OSI & TCP/IP, physical & data link layer issues, routing, congestion control, transport layer, networking devices.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Office Applications (Practical)</strong></td>
                                            <td>Use word processing, spreadsheets, database, presentations, internet tools, email, e-learning & chatting tools.</td>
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
                            <span>4th Semester (Information Technology)</span>
                            <span class="semester-badge">Specialization</span>
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Data Structures using C</li>
                                        <li class="list-group-item subject-item">Object-Oriented Concepts</li>
                                        <li class="list-group-item subject-item">Internet & Web Technology</li>
                                        <li class="list-group-item subject-item">Relational Database Management Systems (RDBMS)</li>
                                        <li class="list-group-item subject-item">Computer System Organization & Architecture</li>
                                        <li class="list-group-item subject-item">Computer Networks & Security</li>
                                        <li class="list-group-item subject-item">Industrial Exposure</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Apply linear & nonlinear data structures (stacks, queues, linked lists, trees, graphs)</li>
                                        <li>Understand OOP principles (encapsulation, inheritance, polymorphism)</li>
                                        <li>Develop web applications using HTML, CSS, JavaScript, etc.</li>
                                        <li>Design, query, and normalize databases using SQL & MySQL</li>
                                        <li>Understand hardware architecture and system organization</li>
                                        <li>Gain knowledge of networking, protocols, and cybersecurity</li>
                                        <li>Connect theory with real-world industrial practices</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Semester 5 -->
                <div class="accordion-item semester-card">
                    <h2 class="accordion-header" id="headingFive">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                            <span>5th Semester (Information Technology)</span>
                            <span class="semester-badge">Advanced</span>
                        </button>
                    </h2>
                    <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#curriculumAccordion">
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
                                            <td><strong>Software Engineering</strong></td>
                                            <td>Understand SDLC models, requirement analysis, software design, metrics, estimation, maintenance, risk management, testing, software quality & assurance.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Android Application Development</strong></td>
                                            <td>Understand Android OS, architecture & development tools. Build UI layouts, activities, menus, dialogs, databases (SQLite).</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Java Programming</strong></td>
                                            <td>Learn OOP concepts, arrays, strings, classes, inheritance, interfaces, applets, AWT, exception handling, multithreading, JDBC, I/O.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>E-Commerce</strong></td>
                                            <td>Understand e-commerce basics, web architecture, security (SSL, encryption), payment systems (POS, EFT, digital cash), e-services, ERP & e-governance.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Minor Project</strong></td>
                                            <td>Apply knowledge to real-life project (DBMS/OOPS/Web/AI/Networking). Develop software package/application, analyze requirements, design modules, test, document & present.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Industrial Training</strong></td>
                                            <td>Gain real industry exposure, apply theory in practice, work with IT/software/hardware companies. Build employability skills & professionalism.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Semester 6 -->
                <div class="accordion-item semester-card">
                    <h2 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                            <span>6th Semester (Information Technology)</span>
                            <span class="semester-badge">Advanced</span>
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Multimedia Applications</li>
                                        <li class="list-group-item subject-item">.NET Programming (C#)</li>
                                        <li class="list-group-item subject-item">Data Mining & Warehousing</li>
                                        <li class="list-group-item subject-item">Advanced Web Programming (PHP, MySQL, Python)</li>
                                        <li class="list-group-item subject-item">Major Project</li>
                                        <li class="list-group-item subject-item">Employability Skills</li>
                                        <li class="list-group-item subject-item">Industrial Exposure, General Proficiency</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Understand multimedia systems, tools, standards, and applications</li>
                                        <li>Develop software using .NET framework and C#</li>
                                        <li>Apply concepts of OLTP, OLAP, data mining, and warehousing</li>
                                        <li>Build dynamic websites and applications using PHP, MySQL, Python</li>
                                        <li>Undertake major projects addressing real-world community/industry needs</li>
                                        <li>Develop employability skills: communication, teamwork, time management, interview preparation</li>
                                        <li>Gain industrial exposure and workplace ethics</li>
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

    <!-- IT Department Facilities Section -->
    <section id="it-facilities" class="features-section py-5">
        <div class="container">
            <h2 class="section-title text-center fw-bold mb-3">IT Department Facilities</h2>
            <p class="text-center mb-5">
                Advanced digital labs and smart learning resources to develop strong technical and programming skills.
            </p>

            <div class="row g-4">
                <?php if (!empty($labs)): ?>
                    <?php foreach ($labs as $lab): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-pc-display feature-icon text-primary mb-3 fs-2"></i>
                            <h4 class="fw-bold"><?php echo $lab['name']; ?></h4>
                            <p class="text-muted"><?php echo $lab['description']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-pc-display feature-icon text-primary mb-3 fs-2"></i>
                            <h4 class="fw-bold">Modern Computer Labs</h4>
                            <p class="text-muted">Equipped with the latest hardware and software for coding, testing, and simulations.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-cloud-upload-fill feature-icon text-success mb-3 fs-2"></i>
                            <h4 class="fw-bold">Networking & Cloud Setup</h4>
                            <p class="text-muted">Dedicated networking lab for cloud computing, server management, and IoT concepts.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-code-slash feature-icon text-warning mb-3 fs-2"></i>
                            <h4 class="fw-bold">Programming Environment</h4>
                            <p class="text-muted">Hands-on learning in C, C++, Java, Python, and web technologies with real projects.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </button>
</main>

<?php include 'includes/footer.php'; ?>