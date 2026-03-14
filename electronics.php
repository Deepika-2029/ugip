<?php
// electronics.php
require_once 'includes/config.php';

$pageTitle = "Electronics Engineering - " . SITE_NAME;
$extraCSS = ['departments.css', 'faculty&Ostaff.css'];
$extraJS = ['faculty.js', 'departments.js'];

// Get department by slug
$dept = getDepartmentBySlug('electronics');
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

    <!-- Electronics Department Hero Section -->
    <section class="department-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1518709268805-4e9042af2176?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Department of Electronics Engineering</h1>
                    <p class="lead mb-4">Designing the future through innovation in electronics, embedded systems, and communication technologies</p>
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
                    <h2 class="section-title text-start mb-4">Welcome to Electronics Engineering Department</h2>
                    <p class="mb-4">
                        The Department of Electronics Engineering at <?php echo SITE_NAME; ?> is dedicated to 
                        providing excellence in electronics education and research. Established in 1998, our department 
                        has been instrumental in producing skilled electronics engineers who contribute significantly 
                        to various industries including telecommunications, embedded systems, and VLSI design.
                    </p>
                    <p class="mb-4">
                        Our curriculum is designed to meet the evolving demands of the electronics industry, 
                        with a focus on analog and digital electronics, communication systems, and embedded systems. 
                        We offer state-of-the-art laboratories, experienced faculty, and industry collaborations 
                        to ensure our students receive comprehensive education.
                    </p>
                    <p class="mb-0">
                        Join us to embark on a journey of innovation and technological advancement in the field of 
                        electronics engineering.  
                    </p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1152&q=80" alt="Electronics Engineering Lab" class="img-fluid rounded shadow">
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
                            To be a center of excellence in Electronics Engineering education, fostering innovation, 
                            cutting-edge technology, and ethical values to produce globally competent electronics engineers 
                            who can contribute to technological advancement and societal development.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="vision-mission-section text-center h-100">
                        <i class="bi bi-bullseye" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        <h3 class="mb-3">Our Mission</h3>
                        <ul class="outcomes-list text-start">
                            <li>Provide quality education in electronics through industry-relevant curriculum</li>
                            <li>Foster research, innovation, and emerging technology practices</li>
                            <li>Develop technical and professional skills to meet global standards</li>
                            <li>Promote ethical values and innovation in electronics design</li>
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
                            <h3 class="mb-0 text-white">Diploma in Electronics Engineering</h3>
                        </div>
                        <div class="card-body">
                            <p class="mb-4">
                                Our 3-year diploma program in Electronics Engineering is designed to provide students 
                                with a strong foundation in analog and digital electronics, communication systems, 
                                and embedded systems. The curriculum covers both theoretical concepts and practical 
                                applications, preparing students for successful careers in the electronics industry.
                            </p>
                            
                            <h4 class="mb-3">Career Opportunities</h4>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary p-2">Electronics Design Engineer</span>
                                <span class="badge bg-primary p-2">Embedded Systems Engineer</span>
                                <span class="badge bg-primary p-2">VLSI Design Engineer</span>
                                <span class="badge bg-primary p-2">Communication Engineer</span>
                                <span class="badge bg-primary p-2">Instrumentation Engineer</span>
                                <span class="badge bg-primary p-2">PCB Design Engineer</span>
                                <span class="badge bg-primary p-2">Service Engineer</span>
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
            <p class="text-center mb-5">Our comprehensive 3-year diploma program covers foundational engineering concepts in the first year and specialized electronics subjects in subsequent years.</p>
            
            <div class="course-highlight">
                <h4><i class="bi bi-info-circle me-2"></i>Program Structure</h4>
                <p class="mb-0">The Diploma in Electronics Engineering is a 3-year program divided into 6 semesters. The first year (Semesters 1 & 2) covers common engineering fundamentals, while the remaining semesters focus on specialized electronics subjects.</p>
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
                                        <li class="list-group-item subject-item">Engineering Graphics – I</li>
                                        <li class="list-group-item subject-item">Basic Electronics</li>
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
                                        <li>Learn basic electronic components and circuits</li>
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
                            <span>3rd Semester (Electronics Engineering)</span>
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
                                            <td><strong>Electronic Devices & Circuits</strong></td>
                                            <td>Understand semiconductor physics, diodes, transistors, amplifiers, oscillators, and power supplies. Analyze and design basic electronic circuits.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Digital Electronics</strong></td>
                                            <td>Comprehend number systems, logic gates, Boolean algebra, combinational and sequential circuits, counters, registers, and memory devices.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Electrical Technology</strong></td>
                                            <td>Understand basic electrical circuits, AC fundamentals, transformers, motors, and electrical measurements. Apply electrical principles to electronic systems.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Network Analysis & Filters</strong></td>
                                            <td>Analyze electrical networks using various theorems, understand transient response, and design passive and active filters.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Electronic Instrumentation</strong></td>
                                            <td>Learn about electronic measuring instruments, transducers, signal conditioning, and data acquisition systems.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Workshop Practice - I</strong></td>
                                            <td>Gain hands-on experience in PCB design, soldering, component testing, and basic electronic circuit assembly.</td>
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
                            <span>4th Semester (Electronics Engineering)</span>
                            <span class="semester-badge">Specialization</span>
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Analog Integrated Circuits</li>
                                        <li class="list-group-item subject-item">Microprocessors & Microcontrollers</li>
                                        <li class="list-group-item subject-item">Communication Engineering</li>
                                        <li class="list-group-item subject-item">Control Systems</li>
                                        <li class="list-group-item subject-item">Power Electronics</li>
                                        <li class="list-group-item subject-item">Workshop Practice - II</li>
                                        <li class="list-group-item subject-item">Industrial Exposure</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Design and analyze operational amplifier circuits and applications</li>
                                        <li>Program and interface microprocessors and microcontrollers for various applications</li>
                                        <li>Understand analog and digital communication systems, modulation techniques</li>
                                        <li>Analyze and design control systems for various applications</li>
                                        <li>Design power electronic circuits for conversion and control of electrical power</li>
                                        <li>Gain practical skills in electronic circuit design and troubleshooting</li>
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
                            <span>5th Semester (Electronics Engineering)</span>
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
                                            <td><strong>VLSI Design</strong></td>
                                            <td>Understand VLSI technology, CMOS circuits, layout design, and fabrication processes. Use EDA tools for IC design.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Embedded Systems</strong></td>
                                            <td>Design and develop embedded systems using microcontrollers, understand real-time operating systems, and interface various peripherals.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Digital Signal Processing</strong></td>
                                            <td>Understand discrete-time signals and systems, Z-transform, DFT, FFT, digital filters, and DSP applications.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Advanced Communication Systems</strong></td>
                                            <td>Study microwave engineering, satellite communication, optical communication, and wireless communication systems.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Minor Project</strong></td>
                                            <td>Apply knowledge to design and implement an electronics-based project, from concept to prototype development.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Industrial Training</strong></td>
                                            <td>Gain real industry exposure, apply theory in practice, work with electronics/embedded systems companies. Build employability skills & professionalism.</td>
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
                            <span>6th Semester (Electronics Engineering)</span>
                            <span class="semester-badge">Advanced</span>
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Internet of Things (IoT)</li>
                                        <li class="list-group-item subject-item">Robotics & Automation</li>
                                        <li class="list-group-item subject-item">Medical Electronics</li>
                                        <li class="list-group-item subject-item">Consumer Electronics</li>
                                        <li class="list-group-item subject-item">Major Project</li>
                                        <li class="list-group-item subject-item">Employability Skills</li>
                                        <li class="list-group-item subject-item">Industrial Exposure, General Proficiency</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Design and implement IoT systems with sensors, connectivity, and cloud integration</li>
                                        <li>Understand robotics fundamentals, automation systems, and industrial applications</li>
                                        <li>Comprehend medical electronic instruments, bio-signals, and diagnostic equipment</li>
                                        <li>Analyze and troubleshoot consumer electronic products and systems</li>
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

    <!-- Student Projects Showcase -->
    <section class="py-5" style="background-color: var(--bg-light);">
        <div class="container">
            <h2 class="section-title text-center mb-5">Student Projects Showcase</h2>
            <p class="text-center mb-4">Our students have developed innovative projects that demonstrate their technical skills and creativity in electronics engineering.</p>
            
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                        <div class="project-content">
                            <h5>Smart Home Automation</h5>
                            <p>IoT-based home automation system with remote control via mobile app and voice commands.</p>
                            <div class="project-tags">
                                <span class="project-tag">IoT</span>
                                <span class="project-tag">Embedded Systems</span>
                                <span class="project-tag">Automation</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1152&q=80');"></div>
                        <div class="project-content">
                            <h5>Health Monitoring System</h5>
                            <p>Wearable device for real-time health parameter monitoring with cloud data storage.</p>
                            <div class="project-tags">
                                <span class="project-tag">Medical Electronics</span>
                                <span class="project-tag">Embedded Systems</span>
                                <span class="project-tag">IoT</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1621905252507-b35492cc74b4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1169&q=80');"></div>
                        <div class="project-content">
                            <h5>Autonomous Robot</h5>
                            <p>Line-following robot with obstacle avoidance and remote monitoring capabilities.</p>
                            <div class="project-tags">
                                <span class="project-tag">Robotics</span>
                                <span class="project-tag">Automation</span>
                                <span class="project-tag">Microcontrollers</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1169&q=80');"></div>
                        <div class="project-content">
                            <h5>Solar Tracking System</h5>
                            <p>Dual-axis solar tracker with maximum power point tracking for improved efficiency.</p>
                            <div class="project-tags">
                                <span class="project-tag">Power Electronics</span>
                                <span class="project-tag">Renewable Energy</span>
                                <span class="project-tag">Control Systems</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Department Timeline Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Department Timeline & Achievements</h2>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-date">1998</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Department Established</h5>
                            <p class="card-text">Electronics Engineering Department was established with an initial intake of 40 students.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2003</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Electronics Lab Expansion</h5>
                            <p class="card-text">New electronics laboratories established with latest test and measurement equipment.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2008</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Industry Collaboration</h5>
                            <p class="card-text">Signed MoUs with leading electronics companies for student internships and training programs.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2014</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Embedded Systems Focus</h5>
                            <p class="card-text">Introduced advanced embedded systems and microcontroller programming in curriculum.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2019</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">IoT & Robotics Lab</h5>
                            <p class="card-text">Established IoT and robotics laboratory with industry partnerships.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2024</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">VLSI Design</h5>
                            <p class="card-text">Integrated VLSI design and semiconductor technology into electronics curriculum.</p>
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
            
            <!-- Faculty Cards Container -->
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

    <!-- Electronics Department Facilities Section -->
    <section id="electronics-facilities" class="features-section py-5">
        <div class="container">
            <h2 class="section-title text-center fw-bold mb-3">Electronics Engineering Department Facilities</h2>
            <p class="text-center mb-5">
                Specialized labs for circuit design, communication systems, and embedded applications.
            </p>

            <div class="row g-4">
                <?php if (!empty($labs)): ?>
                    <?php foreach ($labs as $lab): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-cpu feature-icon text-primary mb-3 fs-2"></i>
                            <h4 class="fw-bold"><?php echo $lab['name']; ?></h4>
                            <p class="text-muted"><?php echo $lab['description']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default labs if none in database -->
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-cpu feature-icon text-primary mb-3 fs-2"></i>
                            <h4 class="fw-bold">Electronics Devices Lab</h4>
                            <p class="text-muted">Hands-on practice with diodes, transistors, and basic circuit design.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-broadcast feature-icon text-info mb-3 fs-2"></i>
                            <h4 class="fw-bold">Communication Systems Lab</h4>
                            <p class="text-muted">Training on analog, digital, and wireless communication systems.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-motherboard feature-icon text-success mb-3 fs-2"></i>
                            <h4 class="fw-bold">Microprocessor & Embedded Lab</h4>
                            <p class="text-muted">Programming microcontrollers and embedded systems with real-world hardware.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>