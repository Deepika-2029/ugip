<?php
// civil.php
require_once 'includes/config.php';

$pageTitle = "Civil Engineering - " . SITE_NAME;
$extraCSS = ['departments.css', 'faculty&Ostaff.css'];
$extraJS = ['faculty.js', 'departments.js', 'bot.js'];

// Get department by slug
$dept = getDepartmentBySlug('civil');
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
    <!-- Civil Engineering Department Hero Section -->
    <section class="department-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Department of Civil Engineering</h1>
                    <p class="lead mb-4">Building the future through innovation in infrastructure, construction, and sustainable development</p>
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
                    <h2 class="section-title text-start mb-4">Welcome to Civil Engineering Department</h2>
                    <p class="mb-4">
                        The Department of Civil Engineering at <?php echo SITE_NAME; ?> is dedicated to 
                        excellence in civil engineering education and research. Established in 1992, our department 
                        has been at the forefront of producing skilled civil engineers who contribute significantly 
                        to infrastructure development, construction industry, and sustainable urban planning.
                    </p>
                    <p class="mb-4">
                        Our curriculum is designed to meet the evolving demands of the construction industry, 
                        with a focus on structural engineering, transportation, environmental engineering, 
                        and geotechnical engineering. We offer state-of-the-art laboratories, experienced faculty, 
                        and industry collaborations to ensure our students receive comprehensive education.
                    </p>
                    <p>
                        Join us to build a solid foundation for your career in civil engineering and make a 
                        lasting impact on society through innovative infrastructure solutions.
                    </p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80" alt="Civil Engineering Construction" class="img-fluid rounded shadow">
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
                        <i class="bi bi-building" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        <h3 class="mb-3">Our Vision</h3>
                        <p class="mb-0">
                            To be a center of excellence in Civil Engineering education, fostering innovation, 
                            sustainable infrastructure development, and ethical values to produce globally competent 
                            civil engineers who can contribute to nation-building and environmental conservation.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="vision-mission-section text-center h-100">
                        <i class="bi bi-bullseye" style="font-size: 3rem; color: var(--secondary-color);"></i>
                        <h3 class="mb-3">Our Mission</h3>
                        <ul class="outcomes-list text-start">
                            <li>Provide quality education in civil engineering through industry-relevant curriculum</li>
                            <li>Foster research in sustainable construction, smart infrastructure, and environmental protection</li>
                            <li>Develop technical and professional skills to meet global standards</li>
                            <li>Promote ethical values and innovation in infrastructure development</li>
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
                            <h3 class="mb-0 text-white">Diploma in Civil Engineering</h3>
                        </div>
                        <div class="card-body">
                            <p class="mb-4">
                                Our 3-year diploma program in Civil Engineering is designed to provide students 
                                with a strong foundation in structural analysis, construction technology, 
                                surveying, and environmental engineering. The curriculum covers both theoretical 
                                concepts and practical applications, preparing students for successful careers 
                                in the construction and infrastructure industry.
                            </p>
                            
                            <h4 class="mb-3">Career Opportunities</h4>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary p-2">Site Engineer</span>
                                <span class="badge bg-primary p-2">Structural Designer</span>
                                <span class="badge bg-primary p-2">Project Manager</span>
                                <span class="badge bg-primary p-2">Quantity Surveyor</span>
                                <span class="badge bg-primary p-2">Transportation Engineer</span>
                                <span class="badge bg-primary p-2">Environmental Engineer</span>
                                <span class="badge bg-primary p-2">Construction Supervisor</span>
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
            <p class="text-center mb-5">Our comprehensive 3-year diploma program covers foundational engineering concepts in the first year and specialized civil engineering subjects in subsequent years.</p>
            
            <div class="course-highlight">
                <h4><i class="bi bi-info-circle me-2"></i>Program Structure</h4>
                <p class="mb-0">The Diploma in Civil Engineering is a 3-year program divided into 6 semesters. The first year (Semesters 1 & 2) covers common engineering fundamentals, while the remaining semesters focus on specialized civil engineering subjects.</p>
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
                                        <li class="list-group-item subject-item">Basic Civil Engineering</li>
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
                                        <li>Learn basic civil engineering concepts, materials, and components</li>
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
                            <span>3rd Semester (Civil Engineering)</span>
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
                                            <td><strong>Surveying - I</strong></td>
                                            <td>Understand principles of surveying, use surveying instruments, perform linear and angular measurements, and prepare survey maps.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Building Materials & Construction</strong></td>
                                            <td>Identify construction materials, understand their properties, and learn various construction techniques and practices.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Mechanics of Structures</strong></td>
                                            <td>Analyze forces in determinate structures, understand stress-strain relationships, and calculate bending moments and shear forces.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Fluid Mechanics</strong></td>
                                            <td>Understand fluid properties, fluid statics, fluid dynamics, flow measurements, and applications in civil engineering.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Engineering Geology</strong></td>
                                            <td>Identify rocks and minerals, understand geological formations, and assess geological factors in construction projects.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Surveying Practice - I</strong></td>
                                            <td>Gain hands-on experience in chain surveying, compass surveying, leveling, and preparation of survey drawings.</td>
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
                            <span>4th Semester (Civil Engineering)</span>
                            <span class="semester-badge">Specialization</span>
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Surveying - II</li>
                                        <li class="list-group-item subject-item">Concrete Technology</li>
                                        <li class="list-group-item subject-item">Structural Analysis</li>
                                        <li class="list-group-item subject-item">Geotechnical Engineering</li>
                                        <li class="list-group-item subject-item">Hydraulics & Hydraulic Machines</li>
                                        <li class="list-group-item subject-item">Building Planning & Drawing</li>
                                        <li class="list-group-item subject-item">Industrial Exposure</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Perform advanced surveying techniques including theodolite and tacheometric surveying</li>
                                        <li>Design concrete mixes, test concrete properties, and understand quality control</li>
                                        <li>Analyze indeterminate structures using various methods</li>
                                        <li>Understand soil properties, classification, and foundation design principles</li>
                                        <li>Design hydraulic structures and understand pump operations</li>
                                        <li>Prepare building plans, elevations, and sections as per standards</li>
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
                            <span>5th Semester (Civil Engineering)</span>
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
                                            <td><strong>Design of Structures</strong></td>
                                            <td>Design steel and concrete structural elements as per relevant codes and standards.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Transportation Engineering</strong></td>
                                            <td>Design highway geometrics, understand pavement design, and plan transportation systems.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Environmental Engineering</strong></td>
                                            <td>Design water supply systems, wastewater treatment plants, and solid waste management systems.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Estimation & Costing</strong></td>
                                            <td>Prepare detailed estimates, specifications, and tender documents for civil engineering projects.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Minor Project</strong></td>
                                            <td>Apply knowledge to design and implement a civil engineering project, from concept to detailed planning.</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Industrial Training</strong></td>
                                            <td>Gain real industry exposure, apply theory in practice, work with construction companies. Build employability skills & professionalism.</td>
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
                            <span>6th Semester (Civil Engineering)</span>
                            <span class="semester-badge">Advanced</span>
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Subjects:</h5>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item subject-item">Construction Management</li>
                                        <li class="list-group-item subject-item">Irrigation Engineering</li>
                                        <li class="list-group-item subject-item">Advanced Construction Techniques</li>
                                        <li class="list-group-item subject-item">Earthquake Engineering</li>
                                        <li class="list-group-item subject-item">Major Project</li>
                                        <li class="list-group-item subject-item">Employability Skills</li>
                                        <li class="list-group-item subject-item">Industrial Exposure, General Proficiency</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5>Learning Outcomes:</h5>
                                    <ul class="outcomes-list">
                                        <li>Plan and manage construction projects using modern management techniques</li>
                                        <li>Design irrigation systems, canals, and hydraulic structures</li>
                                        <li>Understand modern construction methods, prefabrication, and advanced equipment</li>
                                        <li>Design earthquake-resistant structures and understand seismic codes</li>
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
            <p class="text-center mb-4">Our students have developed innovative projects that demonstrate their technical skills and creativity in civil engineering.</p>
            
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');"></div>
                        <div class="project-content">
                            <h5>Low-Cost Housing Design</h5>
                            <p>Sustainable and affordable housing design using locally available materials and energy-efficient techniques.</p>
                            <div class="project-tags">
                                <span class="project-tag">Sustainable Design</span>
                                <span class="project-tag">Affordable Housing</span>
                                <span class="project-tag">Green Building</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80');"></div>
                        <div class="project-content">
                            <h5>Bridge Design & Analysis</h5>
                            <p>Structural design and analysis of a pedestrian bridge using modern software and construction techniques.</p>
                            <div class="project-tags">
                                <span class="project-tag">Structural Design</span>
                                <span class="project-tag">Bridge Engineering</span>
                                <span class="project-tag">Analysis</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1519996529937-47d6c5b89033?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1774&q=80');"></div>
                        <div class="project-content">
                            <h5>Water Treatment Plant Design</h5>
                            <p>Design of a community water treatment plant with sustainable filtration and purification systems.</p>
                            <div class="project-tags">
                                <span class="project-tag">Environmental Engineering</span>
                                <span class="project-tag">Water Treatment</span>
                                <span class="project-tag">Sustainable Design</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('https://images.unsplash.com/photo-1479839672679-a46483c0e7c8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1710&q=80');"></div>
                        <div class="project-content">
                            <h5>Smart Campus Infrastructure</h5>
                            <p>Planning and design of smart infrastructure systems for educational campuses with IoT integration.</p>
                            <div class="project-tags">
                                <span class="project-tag">Smart Infrastructure</span>
                                <span class="project-tag">Campus Planning</span>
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
                    <div class="timeline-date">1992</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Department Established</h5>
                            <p class="card-text">Civil Engineering Department was established with an initial intake of 35 students.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">1998</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Materials Testing Lab</h5>
                            <p class="card-text">Established advanced materials testing laboratory with universal testing machine.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2005</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Industry Collaboration</h5>
                            <p class="card-text">Signed MoUs with leading construction companies for student internships and training programs.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2012</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Surveying Equipment Upgrade</h5>
                            <p class="card-text">Acquired modern surveying equipment including total stations and GPS systems.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2018</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">CAD & BIM Center</h5>
                            <p class="card-text">Established computer-aided design and building information modeling center.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">2023</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Sustainable Engineering Focus</h5>
                            <p class="card-text">Introduced green building technologies and sustainable construction practices in curriculum.</p>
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
                    <p class="text-muted text-center">No faculty members found.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Civil Engineering Department Facilities Section -->
    <section id="civil-facilities" class="features-section py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center fw-bold mb-3">Civil Engineering Department Facilities</h2>
            <p class="text-center mb-5">
                Well-equipped laboratories and field facilities for structural, environmental, and construction training.
            </p>

            <div class="row g-4">
                <?php if (!empty($labs)): ?>
                    <?php foreach ($labs as $lab): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-building feature-icon text-primary mb-3 fs-2"></i>
                            <h4 class="fw-bold"><?php echo $lab['name']; ?></h4>
                            <p class="text-muted"><?php echo $lab['description']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default labs if none in database -->
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-building feature-icon text-primary mb-3 fs-2"></i>
                            <h4 class="fw-bold">Structural Engineering Lab</h4>
                            <p class="text-muted">Testing of building materials, load analysis, and design simulations.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-droplet-half feature-icon text-info mb-3 fs-2"></i>
                            <h4 class="fw-bold">Fluid Mechanics & Hydraulics Lab</h4>
                            <p class="text-muted">Practical experiments on fluid flow, water systems, and hydraulic machinery.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-globe feature-icon text-success mb-3 fs-2"></i>
                            <h4 class="fw-bold">Surveying Lab</h4>
                            <p class="text-muted">Modern survey instruments like total stations and GPS for field projects.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-tree feature-icon text-success mb-3 fs-2"></i>
                            <h4 class="fw-bold">Environmental Engineering Lab</h4>
                            <p class="text-muted">Testing and analysis of water, soil, and air quality for sustainable design.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card text-center p-4 shadow-sm rounded h-100">
                            <i class="bi bi-rulers feature-icon text-warning mb-3 fs-2"></i>
                            <h4 class="fw-bold">Construction Practice Lab</h4>
                            <p class="text-muted">Hands-on experience in building materials, mix design, and construction methods.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Back to Top Button -->
    <div class="back-to-top" id="backToTop">
        <i class="bi bi-arrow-up"></i>
    </div>
</main>

<?php include 'includes/footer.php'; ?>