<?php
// mechanical.php
require_once 'includes/config.php';

$pageTitle = "Mechanical Engineering - " . SITE_NAME;
$extraCSS = ['departments.css', 'faculty&Ostaff.css'];
$extraJS = ['faculty.js', 'departments.js'];

// Get department by slug
$dept = getDepartmentBySlug('mechanical');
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
    <!-- Mechanical Engineering Department Hero Section -->
    <section class="department-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Department of Mechanical Engineering</h1>
                    <p class="lead mb-4">Engineering the future through innovation in manufacturing, thermal systems, and machine design</p>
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
                    <h2 class="section-title text-start mb-4">Welcome to Mechanical Engineering Department</h2>
                    <p class="mb-4">
                        The Department of Mechanical Engineering at <?php echo SITE_NAME; ?> is dedicated to 
                        excellence in mechanical engineering education and research. Established in 1990, our department 
                        has been at the forefront of producing skilled mechanical engineers who contribute significantly 
                        to manufacturing, automotive, energy, and aerospace industries.
                    </p>
                    <p class="mb-4">
                        Our curriculum is designed to meet the evolving demands of the manufacturing industry, 
                        with a focus on machine design, thermal engineering, production technology, and automation. 
                        We offer state-of-the-art laboratories, experienced faculty, and industry collaborations 
                        to ensure our students receive comprehensive education.
                    </p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1581094792910-5a3bc8e7af79?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Mechanical Engineering Workshop" class="img-fluid rounded shadow">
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
                        <i class="bi bi-gear-fill" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        <h3 class="mb-3">Our Vision</h3>
                        <p class="mb-0">
                            To be a center of excellence in Mechanical Engineering education, fostering innovation, 
                            advanced manufacturing technologies, and sustainable engineering practices to produce 
                            globally competent mechanical engineers who can drive industrial growth and technological advancement.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="vision-mission-section text-center h-100">
                        <i class="bi bi-bullseye" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        <h3 class="mb-3">Our Mission</h3>
                        <ul class="outcomes-list text-start">
                            <li>Provide quality education in mechanical engineering through industry-relevant curriculum</li>
                            <li>Foster research in advanced manufacturing, robotics, and sustainable energy systems</li>
                            <li>Develop technical and professional skills to meet global standards</li>
                            <li>Promote innovation in machine design and manufacturing processes</li>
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
                            <h3 class="mb-0 text-white">Diploma in Mechanical Engineering</h3>
                        </div>
                        <div class="card-body">
                            <p class="mb-4">
                                Our 3-year diploma program in Mechanical Engineering is designed to provide students 
                                with a strong foundation in machine design, thermal engineering, manufacturing processes, 
                                and automation. The curriculum covers both theoretical concepts and practical applications, 
                                preparing students for successful careers in the manufacturing and engineering industry.
                            </p>
                            
                            <h4 class="mb-3">Career Opportunities</h4>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary p-2">Design Engineer</span>
                                <span class="badge bg-primary p-2">Production Engineer</span>
                                <span class="badge bg-primary p-2">Quality Control Engineer</span>
                                <span class="badge bg-primary p-2">Maintenance Engineer</span>
                                <span class="badge bg-primary p-2">Thermal Engineer</span>
                                <span class="badge bg-primary p-2">Automation Engineer</span>
                                <span class="badge bg-primary p-2">CAD/CAM Engineer</span>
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
            <p class="text-center mb-5">Our comprehensive 3-year diploma program covers foundational engineering concepts in the first year and specialized mechanical engineering subjects in subsequent years.</p>
            
            <div class="course-highlight">
                <h4><i class="bi bi-info-circle me-2"></i>Program Structure</h4>
                <p class="mb-0">The Diploma in Mechanical Engineering is a 3-year program divided into 6 semesters. The first year (Semesters 1 & 2) covers common engineering fundamentals, while the remaining semesters focus on specialized mechanical engineering subjects.</p>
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
                                        <li class="list-group-item subject-item">Basic Mechanical Engineering</li>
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
                                        <li>Learn basic mechanical concepts, materials, and components</li>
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
                            <span>3rd Semester (Mechanical Engineering)</span>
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
                                            <td><strong>Engineering Mechanics</strong></td>
                                            <td>Analyze forces in mechanical systems, understand equilibrium, friction, and motion principles.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Strength of Materials</strong></td>
                                            <td>Understand stress-strain relationships, bending, torsion, and deflection in mechanical components.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Thermal Engineering - I</strong></td>
                                            <td>Comprehend thermodynamics laws, heat transfer modes, and basic power cycles.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Manufacturing Processes - I</strong></td>
                                            <td>Understand casting, welding, forming, and machining processes and their applications.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Machine Drawing</strong></td>
                                            <td>Create and interpret engineering drawings, understand tolerances and fits.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Workshop Practice - I</strong></td>
                                            <td>Gain hands-on experience in fitting, carpentry, smithy, and welding operations.</td>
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
                            <span>4th Semester (Mechanical Engineering)</span>
                            <span class="semester-badge">Specialization</span>
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Theory of Machines</li>
                                        <li class="list-group-item subject-item">Thermal Engineering - II</li>
                                        <li class="list-group-item subject-item">Manufacturing Processes - II</li>
                                        <li class="list-group-item subject-item">Fluid Mechanics & Machinery</li>
                                        <li class="list-group-item subject-item">Metrology & Instrumentation</li>
                                        <li class="list-group-item subject-item">Workshop Practice - II</li>
                                        <li class="list-group-item subject-item">Industrial Exposure</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Analyze mechanisms, gears, cams, and governors in mechanical systems</li>
                                        <li>Design and analyze IC engines, turbines, and refrigeration systems</li>
                                        <li>Understand advanced manufacturing processes and CNC machining</li>
                                        <li>Design hydraulic and pneumatic systems, pumps, and turbines</li>
                                        <li>Use precision measuring instruments and understand quality control</li>
                                        <li>Gain practical skills in machine operations and maintenance</li>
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
                            <span>5th Semester (Mechanical Engineering)</span>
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
                                            <td><strong>Machine Design</strong></td>
                                            <td>Design mechanical components like shafts, bearings, gears, and springs using design principles.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>CAD/CAM</strong></td>
                                            <td>Use computer-aided design and manufacturing software for product development.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Automation & Robotics</strong></td>
                                            <td>Understand industrial automation, PLC programming, and robotic systems.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Production Management</strong></td>
                                            <td>Plan and control manufacturing operations, inventory management, and quality systems.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Minor Project</strong></td>
                                            <td>Apply knowledge to design and fabricate a mechanical system or component.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Industrial Training</strong></td>
                                            <td>Gain real industry exposure, apply theory in practice, work with manufacturing companies. Build employability skills & professionalism.</td>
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
                            <span>6th Semester (Mechanical Engineering)</span>
                            <span class="semester-badge">Advanced</span>
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Mechatronics</li>
                                        <li class="list-group-item subject-item">Advanced Manufacturing Systems</li>
                                        <li class="list-group-item subject-item">Renewable Energy Systems</li>
                                        <li class="list-group-item subject-item">Automobile Engineering</li>
                                        <li class="list-group-item subject-item">Major Project</li>
                                        <li class="list-group-item subject-item">Employability Skills</li>
                                        <li class="list-group-item subject-item">Industrial Exposure, General Proficiency</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Integrate mechanical systems with electronics and computer control</li>
                                        <li>Understand flexible manufacturing systems and Industry 4.0 concepts</li>
                                        <li>Design and analyze solar, wind, and biomass energy systems</li>
                                        <li>Understand automotive systems, engines, and vehicle dynamics</li>
                                        <li>Undertake major projects addressing real-world industry needs</li>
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
            <p class="text-center mb-4">Our students have developed innovative projects that demonstrate their technical skills and creativity in mechanical engineering.</p>
            
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');"></div>
                        <div class="project-content">
                            <h5>3D Printer Development</h5>
                            <p>Design and fabrication of a custom 3D printer with advanced features and material compatibility.</p>
                            <div class="project-tags">
                                <span class="project-tag">Additive Manufacturing</span>
                                <span class="project-tag">CAD/CAM</span>
                                <span class="project-tag">Automation</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1581094792910-5a3bc8e7af79?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');"></div>
                        <div class="project-content">
                            <h5>Solar Powered Vehicle</h5>
                            <p>Design and construction of an energy-efficient solar-powered vehicle for urban transportation.</p>
                            <div class="project-tags">
                                <span class="project-tag">Renewable Energy</span>
                                <span class="project-tag">Automobile Engineering</span>
                                <span class="project-tag">Sustainable Design</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1581094792929-5fe5eed01aaf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');"></div>
                        <div class="project-content">
                            <h5>Industrial Robot Arm</h5>
                            <p>Development of a 6-axis robotic arm for industrial automation with precision control.</p>
                            <div class="project-tags">
                                <span class="project-tag">Robotics</span>
                                <span class="project-tag">Automation</span>
                                <span class="project-tag">Mechatronics</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1581094792910-5a3bc8e7af79?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');"></div>
                        <div class="project-content">
                            <h5>CNC Machine Upgrade</h5>
                            <p>Retrofitting and upgrading conventional milling machine with CNC controls and automation.</p>
                            <div class="project-tags">
                                <span class="project-tag">CNC</span>
                                <span class="project-tag">Manufacturing</span>
                                <span class="project-tag">Automation</span>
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
                    <div class="timeline-date">1990</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Department Established</h5>
                            <p class="card-text">Mechanical Engineering Department was established with an initial intake of 40 students.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">1996</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Advanced Workshop Setup</h5>
                            <p class="card-text">Established comprehensive mechanical workshop with modern machining equipment.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2003</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Industry Collaboration</h5>
                            <p class="card-text">Signed MoUs with leading automotive and manufacturing companies for student training.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2010</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">CAD/CAM Center</h5>
                            <p class="card-text">Established computer-aided design and manufacturing center with latest software.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2017</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Automation & Robotics Lab</h5>
                            <p class="card-text">Set up advanced automation laboratory with industrial robots and PLC systems.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2023</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Additive Manufacturing</h5>
                            <p class="card-text">Introduced 3D printing and advanced manufacturing technologies in curriculum.</p>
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

    <!-- Mechanical Engineering Department Facilities Section -->
    <section id="mechanical-facilities" class="features-section py-5">
        <div class="container">
            <h2 class="section-title text-center fw-bold mb-3">Mechanical Engineering Department Facilities</h2>
            <p class="text-center mb-5">
                Advanced mechanical workshops and laboratories for thermal, design, and production training.
            </p>

            <div class="row g-4">
                <?php if (!empty($labs)): ?>
                    <?php foreach ($labs as $lab): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-gear-fill feature-icon text-primary mb-3 fs-2"></i>
                            <h4 class="fw-bold"><?php echo $lab['name']; ?></h4>
                            <p class="text-muted"><?php echo $lab['description']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-gear-fill feature-icon text-primary mb-3 fs-2"></i>
                            <h4 class="fw-bold">Workshop & Machine Lab</h4>
                            <p class="text-muted">Lathe, milling, drilling, and fitting workshops for practical training.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-fire feature-icon text-danger mb-3 fs-2"></i>
                            <h4 class="fw-bold">Thermal Engineering Lab</h4>
                            <p class="text-muted">Study of IC engines, heat transfer, and refrigeration systems.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-diagram-3 feature-icon text-info mb-3 fs-2"></i>
                            <h4 class="fw-bold">CAD/CAM Lab</h4>
                            <p class="text-muted">Design and analysis using AutoCAD, SolidWorks, and mechanical simulation software.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>