<?php
// electrical.php
require_once 'includes/config.php';

$pageTitle = "Electrical Engineering - " . SITE_NAME;
$extraCSS = ['departments.css', 'faculty&Ostaff.css'];
$extraJS = ['faculty.js', 'departments.js'];

// Get department by slug
$dept = getDepartmentBySlug('electrical');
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

    <!-- Electrical Engineering Department Hero Section -->
    <section class="department-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1621905251189-08d45c3c4f1f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Department of Electrical Engineering</h1>
                    <p class="lead mb-4">Powering the future through innovation in electrical systems, renewable energy, and smart grid technologies</p>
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
                    <h2 class="section-title text-start mb-4">Welcome to Electrical Engineering Department</h2>
                    <p class="mb-4">
                        The Department of Electrical Engineering at <?php echo SITE_NAME; ?> is committed to 
                        excellence in electrical engineering education and research. Established in 1995, our department 
                        has been at the forefront of producing skilled electrical engineers who contribute significantly 
                        to power systems, renewable energy, and industrial automation sectors.
                    </p>
                    <p class="mb-4">
                        Our curriculum is designed to meet the evolving demands of the electrical industry, 
                        with a focus on power generation, transmission, distribution, and utilization. We offer 
                        state-of-the-art laboratories, experienced faculty, and industry collaborations to ensure 
                        our students receive comprehensive education.
                    </p>
                    <p class="mb-0">
                        Join us to embark on a journey of innovation, learning, and professional growth in the 
                        dynamic field of electrical engineering.
                    </p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1621905252507-b35492cc74b4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1169&q=80" alt="Electrical Engineering Lab" class="img-fluid rounded shadow">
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
                        <i class="bi bi-lightning-charge-fill" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        <h3 class="mb-3">Our Vision</h3>
                        <p class="mb-0">
                            To be a center of excellence in Electrical Engineering education, fostering innovation, 
                            sustainable energy solutions, and ethical values to produce globally competent electrical engineers 
                            who can contribute to power sector development and technological advancement.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="vision-mission-section text-center h-100">
                        <i class="bi bi-bullseye" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        <h3 class="mb-3">Our Mission</h3>
                        <ul class="outcomes-list text-start">
                            <li>Provide quality education in electrical engineering through industry-relevant curriculum</li>
                            <li>Foster research in power systems, renewable energy, and smart grid technologies</li>
                            <li>Develop technical and professional skills to meet global standards</li>
                            <li>Promote ethical values and innovation in electrical system design</li>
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
                            <h3 class="mb-0 text-white">Diploma in Electrical Engineering</h3>
                        </div>
                        <div class="card-body">
                            <p class="mb-4">
                                Our 3-year diploma program in Electrical Engineering is designed to provide students 
                                with a strong foundation in electrical circuits, power systems, electrical machines, 
                                and control systems. The curriculum covers both theoretical concepts and practical 
                                applications, preparing students for successful careers in the electrical industry.
                            </p>
                            
                            <h4 class="mb-3">Career Opportunities</h4>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary p-2">Power System Engineer</span>
                                <span class="badge bg-primary p-2">Electrical Design Engineer</span>
                                <span class="badge bg-primary p-2">Maintenance Engineer</span>
                                <span class="badge bg-primary p-2">Renewable Energy Engineer</span>
                                <span class="badge bg-primary p-2">Control Systems Engineer</span>
                                <span class="badge bg-primary p-2">Project Engineer</span>
                                <span class="badge bg-primary p-2">Testing & Commissioning Engineer</span>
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
            <p class="text-center mb-5">Our comprehensive 3-year diploma program covers foundational engineering concepts in the first year and specialized electrical subjects in subsequent years.</p>
            
            <div class="course-highlight">
                <h4><i class="bi bi-info-circle me-2"></i>Program Structure</h4>
                <p class="mb-0">The Diploma in Electrical Engineering is a 3-year program divided into 6 semesters. The first year (Semesters 1 & 2) covers common engineering fundamentals, while the remaining semesters focus on specialized electrical subjects.</p>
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
                                        <li class="list-group-item subject-item">Basic Electrical Engineering</li>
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
                                        <li>Learn basic electrical concepts, circuits, and components</li>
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
                            <span>3rd Semester (Electrical Engineering)</span>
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
                                            <td><strong>Electrical Circuits & Networks</strong></td>
                                            <td>Analyze DC and AC circuits using network theorems, understand resonance, coupled circuits, and three-phase systems.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Electrical Measurements & Instrumentation</strong></td>
                                            <td>Understand principles of electrical measurements, operation of various instruments, transducers, and measurement techniques.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Electromagnetic Theory</strong></td>
                                            <td>Comprehend electrostatic fields, magnetostatic fields, electromagnetic induction, and Maxwell's equations.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Basic Electronics</strong></td>
                                            <td>Understand semiconductor devices, diodes, transistors, amplifiers, oscillators, and digital electronics fundamentals.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Electrical Machines - I</strong></td>
                                            <td>Study construction, operation, and characteristics of DC machines, single-phase transformers, and testing methods.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Workshop Practice - I</strong></td>
                                            <td>Gain hands-on experience in electrical wiring, soldering, cable jointing, and basic electrical measurements.</td>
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
                            <span>4th Semester (Electrical Engineering)</span>
                            <span class="semester-badge">Specialization</span>
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Electrical Machines - II</li>
                                        <li class="list-group-item subject-item">Power Systems - I</li>
                                        <li class="list-group-item subject-item">Control Systems</li>
                                        <li class="list-group-item subject-item">Power Electronics</li>
                                        <li class="list-group-item subject-item">Electrical Estimation & Costing</li>
                                        <li class="list-group-item subject-item">Workshop Practice - II</li>
                                        <li class="list-group-item subject-item">Industrial Exposure</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Understand construction, operation, and testing of AC machines and special machines</li>
                                        <li>Analyze power generation, transmission, distribution systems, and protection schemes</li>
                                        <li>Design and analyze control systems for various applications</li>
                                        <li>Design power electronic converters and understand their applications</li>
                                        <li>Prepare electrical estimates and costing for domestic and industrial installations</li>
                                        <li>Gain practical skills in electrical machine testing and maintenance</li>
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
                            <span>5th Semester (Electrical Engineering)</span>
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
                                            <td><strong>Power Systems - II</strong></td>
                                            <td>Analyze power system stability, load flow, economic operation, and understand HVDC transmission systems.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Renewable Energy Systems</strong></td>
                                            <td>Understand solar, wind, biomass, and other renewable energy technologies, their integration with conventional systems.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Electrical Drives & Traction</strong></td>
                                            <td>Study various electrical drives, their control, and applications in industrial processes and electric traction.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Switchgear & Protection</strong></td>
                                            <td>Understand various switchgear equipment, protection relays, and design protection schemes for electrical systems.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Minor Project</strong></td>
                                            <td>Apply knowledge to design and implement an electrical engineering project, from concept to prototype development.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Industrial Training</strong></td>
                                            <td>Gain real industry exposure, apply theory in practice, work with power/electrical companies. Build employability skills & professionalism.</td>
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
                            <span>6th Semester (Electrical Engineering)</span>
                            <span class="semester-badge">Advanced</span>
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Smart Grid Technologies</li>
                                        <li class="list-group-item subject-item">Industrial Automation & PLC</li>
                                        <li class="list-group-item subject-item">Energy Management & Audit</li>
                                        <li class="list-group-item subject-item">Electrical Safety & Standards</li>
                                        <li class="list-group-item subject-item">Major Project</li>
                                        <li class="list-group-item subject-item">Employability Skills</li>
                                        <li class="list-group-item subject-item">Industrial Exposure, General Proficiency</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Understand smart grid components, communication technologies, and modern grid management</li>
                                        <li>Program and implement PLC-based automation systems for industrial applications</li>
                                        <li>Conduct energy audits and implement energy conservation measures</li>
                                        <li>Apply electrical safety standards and practices in electrical installations</li>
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
            <p class="text-center mb-4">Our students have developed innovative projects that demonstrate their technical skills and creativity in electrical engineering.</p>
            
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1621905252507-b35492cc74b4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1169&q=80');"></div>
                        <div class="project-content">
                            <h5>Smart Energy Monitoring System</h5>
                            <p>IoT-based real-time energy monitoring system with mobile app interface and analytics.</p>
                            <div class="project-tags">
                                <span class="project-tag">IoT</span>
                                <span class="project-tag">Energy Monitoring</span>
                                <span class="project-tag">Smart Grid</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1581094792929-5fe5eed01aaf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                        <div class="project-content">
                            <h5>PLC-Based Industrial Automation</h5>
                            <p>Automated control system for industrial processes using programmable logic controllers.</p>
                            <div class="project-tags">
                                <span class="project-tag">PLC</span>
                                <span class="project-tag">Automation</span>
                                <span class="project-tag">Control Systems</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                        <div class="project-content">
                            <h5>Solar Tracking System</h5>
                            <p>Dual-axis solar tracker with maximum power point tracking for improved efficiency.</p>
                            <div class="project-tags">
                                <span class="project-tag">Renewable Energy</span>
                                <span class="project-tag">Solar</span>
                                <span class="project-tag">Embedded Systems</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1581094792910-5a3bc8e7af79?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');"></div>
                        <div class="project-content">
                            <h5>Electric Vehicle Charging Station</h5>
                            <p>Design and implementation of smart EV charging station with load management.</p>
                            <div class="project-tags">
                                <span class="project-tag">EV</span>
                                <span class="project-tag">Power Electronics</span>
                                <span class="project-tag">IoT</span>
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
                    <div class="timeline-date">1995</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Department Established</h5>
                            <p class="card-text">Electrical Engineering Department was established with an initial intake of 40 students.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2000</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Electrical Machines Lab</h5>
                            <p class="card-text">Advanced electrical machines laboratory established with state-of-the-art equipment.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2005</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Power Systems Lab</h5>
                            <p class="card-text">Dedicated power systems laboratory with simulation software and experimental setups.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2010</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Industry Collaboration</h5>
                            <p class="card-text">MoUs signed with leading power sector companies for student training and internships.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2015</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Renewable Energy Focus</h5>
                            <p class="card-text">Introduced renewable energy systems and smart grid technologies in curriculum.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2020</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">PLC & Automation Lab</h5>
                            <p class="card-text">Established industrial automation laboratory with PLCs and SCADA systems.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2024</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Smart Grid Lab</h5>
                            <p class="card-text">Advanced smart grid laboratory with real-time monitoring and control systems.</p>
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
                                <p class="small"><i class="bi bi-stars"></i> <?php echo $member['specialization']; ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 text-center">
                            <img src="assets/images/placeholder.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Faculty">
                            <div class="card-body">
                                <h5 class="card-title">Dr. Rajesh Kumar</h5>
                                <p class="card-text text-muted">Professor & HOD</p>
                                <p class="small">Ph.D. Electrical Engineering</p>
                                <p class="small"><i class="bi bi-briefcase"></i> 18 years experience</p>
                                <p class="small"><i class="bi bi-stars"></i> Power Systems</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 text-center">
                            <img src="assets/images/placeholder.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Faculty">
                            <div class="card-body">
                                <h5 class="card-title">Dr. Priya Sharma</h5>
                                <p class="card-text text-muted">Professor</p>
                                <p class="small">Ph.D. Electrical Machines</p>
                                <p class="small"><i class="bi bi-briefcase"></i> 15 years experience</p>
                                <p class="small"><i class="bi bi-stars"></i> Electrical Machines</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 text-center">
                            <img src="assets/images/placeholder.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Faculty">
                            <div class="card-body">
                                <h5 class="card-title">Mr. Amit Patel</h5>
                                <p class="card-text text-muted">Assistant Professor</p>
                                <p class="small">M.Tech Power Electronics</p>
                                <p class="small"><i class="bi bi-briefcase"></i> 10 years experience</p>
                                <p class="small"><i class="bi bi-stars"></i> Power Electronics</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Electrical Engineering Department Facilities Section -->
    <section id="electrical-facilities" class="features-section py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center fw-bold mb-3">Electrical Engineering Department Facilities</h2>
            <p class="text-center mb-5">
                State-of-the-art laboratories and workshops for comprehensive electrical engineering education.
            </p>

            <div class="row g-4">
                <?php if (!empty($labs)): ?>
                    <?php foreach ($labs as $lab): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-lightning-charge-fill feature-icon text-warning mb-3 fs-2"></i>
                            <h4 class="fw-bold"><?php echo $lab['name']; ?></h4>
                            <p class="text-muted"><?php echo $lab['description']; ?></p>
                            <?php if ($lab['incharge_name']): ?>
                            <p class="small"><strong>Incharge:</strong> <?php echo $lab['incharge_name']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default labs if none in database -->
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-lightning-charge-fill feature-icon text-warning mb-3 fs-2"></i>
                            <h4 class="fw-bold">Electrical Machines Lab</h4>
                            <p class="text-muted">Study of DC/AC motors, transformers, generators, and performance testing equipment.</p>
                            <p class="small"><strong>Incharge:</strong> Dr. Priya Sharma</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-diagram-2 feature-icon text-success mb-3 fs-2"></i>
                            <h4 class="fw-bold">Power Systems Lab</h4>
                            <p class="text-muted">Simulations and experiments on power generation, transmission, distribution, and protection systems.</p>
                            <p class="small"><strong>Incharge:</strong> Dr. Rajesh Kumar</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-cpu-fill feature-icon text-danger mb-3 fs-2"></i>
                            <h4 class="fw-bold">Control Systems Lab</h4>
                            <p class="text-muted">Practical training on control circuits, sensors, PLC programming, and industrial automation.</p>
                            <p class="small"><strong>Incharge:</strong> Mr. Amit Patel</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-sun-fill feature-icon text-warning mb-3 fs-2"></i>
                            <h4 class="fw-bold">Renewable Energy Lab</h4>
                            <p class="text-muted">Solar panels, wind energy simulators, and energy storage systems for green energy research.</p>
                            <p class="small"><strong>Incharge:</strong> Dr. Suresh Kumar</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-plug-fill feature-icon text-primary mb-3 fs-2"></i>
                            <h4 class="fw-bold">Electrical Workshop</h4>
                            <p class="text-muted">Hands-on training in electrical wiring, panel design, and troubleshooting.</p>
                            <p class="small"><strong>Incharge:</strong> Mr. Ramesh Singh</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Toppers Section -->
    <?php if (!empty($toppers)): ?>
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Department Toppers</h2>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Name</th>
                            <th>Percentage</th>
                            <th>Batch</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($toppers as $index => $topper): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo $topper['name']; ?></td>
                            <td><?php echo $topper['percentage']; ?>%</td>
                            <td><?php echo $topper['batch']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Back to Top Button -->
    <div class="back-to-top" id="backToTop">
        <i class="bi bi-arrow-up"></i>
    </div>

</main>
<!-- main Section ends -->

<?php include 'includes/footer.php'; ?>