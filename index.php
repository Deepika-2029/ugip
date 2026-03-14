<?php
// ✅ Database connection - sabse pehle
$conn = mysqli_connect("localhost", "root", "", "college_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ✅ Agar tables exist nahi karte to create karo (admin panel ke liye)
$create_departments = "CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$create_events = "CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    event_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$create_notices = "CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

mysqli_query($conn, $create_departments);
mysqli_query($conn, $create_events);
mysqli_query($conn, $create_notices);

// ✅ Header include karo (aapke existing structure ke according)
include 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Uttarakhand Government Institute of Polytechnic, Nainital (UGIP) – Premier technical education institute in Uttarakhand offering diploma courses in Engineering, IT, and Pharmacy." />
    <meta name="keywords" content="polytechnic college, technical education, engineering, nainital, uttarakhand, diploma courses" />
    <meta name="author" content="Uttarakhand Government Institute of Polytechnic, Nainital (UGIP)" />
    <title>UGIP Nainital – Government Polytechnic, Uttarakhand</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Local Styles -->
    <link rel="stylesheet" href="assets/css/nav.css">
    <link rel="stylesheet" href="assets/css/index.css" />
    <style>
        /* Thoda extra styling for dynamic content */
        .department-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #eee;
        }
        .department-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
        }
        .event-card {
            border-left: 4px solid #667eea;
            transition: transform 0.3s ease;
        }
        .event-card:hover {
            transform: translateX(5px);
        }
        .notice-item {
            transition: background-color 0.3s ease;
        }
        .notice-item:hover {
            background-color: #f8f9fa;
        }
        .section-title {
            position: relative;
            padding-bottom: 15px;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body>

<!-- Main Section starts -->
<main class="index-page">
    <!-- Hero Section - Same as before -->
    <section class="hero-section position-relative">
        <div class="hero-overlay"></div>
        <!-- Carousel -->
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <!-- Indicators -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="5"></button>
            </div>
            <!-- Slides -->
            <div class="carousel-inner">
                <?php
                $hero_images = [
                    'clg pic.jpg' => 'College Image 1',
                    'clgimg.JPG' => 'College Image 2',
                    'freshers.jpg' => 'Freshers',
                    'back clg1.JPG' => 'Back View',
                    'digital library.JPG' => 'Digital Library',
                    'freshers2.jpg' => 'Freshers 2'
                ];
                
                $active = 'active';
                foreach ($hero_images as $image => $alt):
                ?>
                <div class="carousel-item <?php echo $active; ?>">
                    <img src="assets/images/<?php echo htmlspecialchars($image); ?>" class="d-block w-100 hero-image" alt="<?php echo htmlspecialchars($alt); ?>">
                </div>
                <?php 
                $active = '';
                endforeach; 
                ?>
            </div>
            <!-- Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <div class="container hero-content text-center text-white">
            <h1 class="mb-3">Uttarakhand Government Institute of Polytechnic, Nainital (UGIP)</h1>
            <p class="lead mb-4 fade-up-text">Empowering minds, building futures through technical education excellence since 1956</p>
            <div class="d-flex flex-wrap justify-content-center gap-3 fade-up-text">
                <a href="https://www.ubterjeep.co.in/" class="btn btn-primary btn-lg" target="_blank">
                    <i class="bi bi-pencil-square me-2 bi-animate"></i> Apply Now
                </a>
                <a href="about.php" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-info-circle me-2 bi-animate"></i> Learn More
                </a>
            </div>
        </div>
    </section>

    <!-- Main Content with Three Columns -->
    <div class="three-column-layout">
        <!-- LEFT SIDEBAR (Sticky Officials) - Same as before -->
        <aside class="left-sidebar-container">
            <div class="left-sidebar">
                <section class="officials-section p-3">
                    <h2 class="section-title text-center mb-4">Key Officials</h2>
                    <div class="officials-list">
                        <?php
                        $officials = [
                            [
                                'image' => 'officials/cm.jpg',
                                'name' => 'Shri Pushkar Singh Dhami',
                                'title' => 'Hon\'ble Chief Minister, Uttarakhand'
                            ],
                            [
                                'image' => 'officials/minister.jpg',
                                'name' => 'Shri Subodh Uniyal',
                                'title' => 'Hon\'ble Minister Technical Education'
                            ],
                            [
                                'image' => 'officials/secretary.jpg',
                                'name' => 'Dr. Ranjit Kumar Sinha',
                                'title' => 'Secretary Technical Education'
                            ],
                            [
                                'image' => 'officials/director.jpg',
                                'name' => 'Desh Raj',
                                'title' => 'Director Technical Education'
                            ],
                            [
                                'image' => 'principalpics.jpg',
                                'name' => 'Mr. A.K.S. Gaur',
                                'title' => 'Principal, UGIP Nainital'
                            ]
                        ];
                        
                        foreach ($officials as $official):
                        ?>
                        <div class="official-card d-flex align-items-center p-2 mb-2 rounded hover-shadow">
                            <div class="official-image me-3">
                                <img src="assets/images/<?php echo htmlspecialchars($official['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($official['name']); ?>" 
                                     class="rounded-circle" width="50" height="50"
                                     onerror="this.src='assets/images/placeholder.jpg'">
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($official['name']); ?></h6>
                                <small class="text-muted"><?php echo htmlspecialchars($official['title']); ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
        </aside>

        <!-- MIDDLE COLUMN (Main Content) - DYNAMIC DATA FROM DATABASE -->
        <main class="main-content">
            <!-- Welcome Section - Same as before -->
            <section class="welcome-section py-5">
                <div class="container">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1200">
                            <div class="welcome-content d-flex flex-column">
                                <h2 class="section-title text-center mb-3">Welcome to UGIP</h2>
                                <p class="lead" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1200">
                                    Uttarakhand Government Institute of Polytechnic, Nainital (UGIP) is a premier technical education institute in Uttarakhand, established in 1956. We are committed to providing quality education and producing skilled professionals who contribute to nation-building.
                                </p>
                                <p data-aos="fade-up" data-aos-delay="400" data-aos-duration="1200">
                                    Our institute offers diploma programs in various engineering disciplines and pharmacy, with state-of-the-art infrastructure, experienced faculty, and industry-relevant curriculum.
                                </p>
                                <div class="mt-4 d-flex flex-column gap-3" data-aos="fade-up" data-aos-delay="600" data-aos-duration="1200">
                                    <a href="about.php" class="btn btn-primary">
                                        <i class="bi bi-info-circle me-1 bi-animate"></i> Read More
                                    </a>
                                    <a href="gallery.php" class="btn btn-outline-secondary">
                                        <i class="bi bi-images me-1 bi-animate"></i> View Gallery
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1200">
                            <div class="welcome-image text-center">
                                <img src="assets/images/clgimg.JPG" alt="UGIP Campus" class="img-fluid rounded shadow">
                            </div>
                        </div>
                    </div>
                </div> 
            </section>

            <!-- DEPARTMENTS SECTION - DYNAMIC FROM DATABASE -->
            <section class="departments-section mb-5">
                <h2 class="section-title text-center mb-3" data-aos="fade-up" data-aos-duration="1000">Our Departments</h2>
                <p class="text-center mb-5" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                    Explore our diverse range of technical diploma programs designed to shape the engineers of tomorrow
                </p>
                <div class="row g-4">
                    <?php
                    // ✅ Database se departments fetch karo
                    $dept_query = mysqli_query($conn, "SELECT * FROM departments ORDER BY name");
                    
                    if ($dept_query && mysqli_num_rows($dept_query) > 0) {
                        $delay = 100;
                        while ($dept = mysqli_fetch_assoc($dept_query)) {
                            // Department ke naam ke according icon decide karo
                            $icon = 'bi-building';
                            $color = 'text-primary';
                            
                            $dept_name_lower = strtolower($dept['name']);
                            
                            if (strpos($dept_name_lower, 'electronics') !== false) {
                                $icon = 'bi-cpu-fill';
                                $color = 'text-primary';
                            } elseif (strpos($dept_name_lower, 'electrical') !== false) {
                                $icon = 'bi-lightning-charge-fill';
                                $color = 'text-warning';
                            } elseif (strpos($dept_name_lower, 'mechanical') !== false) {
                                $icon = 'bi-gear-fill';
                                $color = 'text-secondary';
                            } elseif (strpos($dept_name_lower, 'civil') !== false) {
                                $icon = 'bi-house-gear-fill';
                                $color = 'text-success';
                            } elseif (strpos($dept_name_lower, 'information') !== false || strpos($dept_name_lower, 'it') !== false) {
                                $icon = 'bi-laptop-fill';
                                $color = 'text-info';
                            } elseif (strpos($dept_name_lower, 'pharmacy') !== false) {
                                $icon = 'bi-prescription2';
                                $color = 'text-danger';
                            }
                            ?>
                            <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="<?php echo $delay; ?>" data-aos-duration="1200">
                                <div class="department-card text-center p-4 shadow-sm rounded hover-animate h-100">
                                    <i class="bi <?php echo $icon; ?> department-icon mb-3 bi-pulse" style="font-size: 3rem; <?php echo $color; ?>"></i>
                                    <h3><?php echo htmlspecialchars($dept['name']); ?></h3>
                                    <p>Department of <?php echo htmlspecialchars($dept['name']); ?> offers quality technical education with experienced faculty and modern facilities.</p>
                                    <a href="department.php?id=<?php echo $dept['id']; ?>" class="btn btn-outline-primary mt-3">
                                        <i class="bi bi-arrow-right me-1 bi-animate"></i> Explore More
                                    </a>
                                </div>
                            </div>
                            <?php
                            $delay += 100;
                        }
                    } else {
                        echo '<div class="col-12 text-center py-5">
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-2"></i> No departments added yet. Please check back later.
                                </div>
                              </div>';
                    }
                    ?>
                </div>
            </section>

            <!-- Features Section - Same as before -->
            <section class="features-section py-5">
                <div class="container">
                    <h2 class="section-title text-center fw-bold mb-3" data-aos="fade-up" data-aos-duration="1000">Why Choose UGIP?</h2>
                    <p class="text-center mb-5" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                        Discover the advantages of studying at one of Uttarakhand's premier polytechnic institutes
                    </p>
                    <div class="row g-4">
                        <?php
                        $features = [
                            [
                                'icon' => 'bi-award-fill',
                                'color' => 'text-primary',
                                'title' => 'Quality Education',
                                'desc' => 'Industry-relevant curriculum designed to meet current technological demands and enhance employability.'
                            ],
                            [
                                'icon' => 'bi-building',
                                'color' => 'text-success',
                                'title' => 'Modern Infrastructure',
                                'desc' => 'Well-equipped laboratories, workshops, library, and smart classrooms for effective learning.'
                            ],
                            [
                                'icon' => 'bi-person-check-fill',
                                'color' => 'text-warning',
                                'title' => 'Experienced Faculty',
                                'desc' => 'Highly qualified and dedicated teaching staff with industry and academic experience.'
                            ],
                            [
                                'icon' => 'bi-briefcase-fill',
                                'color' => 'text-danger',
                                'title' => 'Placement Opportunities',
                                'desc' => 'Strong industry connections and placement support for promising career opportunities.'
                            ],
                            [
                                'icon' => 'bi-tree-fill',
                                'color' => 'text-success',
                                'title' => 'Beautiful Campus',
                                'desc' => 'Located in the serene surroundings of Nainital, providing an ideal environment for learning.'
                            ],
                            [
                                'icon' => 'bi-people-fill',
                                'color' => 'text-info',
                                'title' => 'Student Support',
                                'desc' => 'Comprehensive support services including counseling, scholarships, and extracurricular activities.'
                            ]
                        ];
                        
                        $animations = ['flip-left', 'flip-up', 'flip-right', 'zoom-in', 'zoom-in-up', 'zoom-in-down'];
                        $i = 0;
                        foreach ($features as $feature):
                        ?>
                        <div class="col-md-6 col-lg-4" data-aos="<?php echo $animations[$i]; ?>" data-aos-delay="<?php echo $i * 150; ?>" data-aos-duration="1200">
                            <div class="feature-card text-center p-4 shadow-sm rounded h-100 hover-animate">
                                <i class="bi <?php echo $feature['icon']; ?> feature-icon <?php echo $feature['color']; ?> mb-3 bi-bounce" style="font-size: 2.5rem;"></i>
                                <h3 class="h5 fw-bold"><?php echo htmlspecialchars($feature['title']); ?></h3>
                                <p class="text-muted"><?php echo htmlspecialchars($feature['desc']); ?></p>
                            </div>
                        </div>
                        <?php 
                        $i++;
                        endforeach; 
                        ?>
                    </div>
                </div>
            </section>

            <!-- Principal's Message - Same as before -->
            <section class="principal-section py-5">
                <div class="container">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-5 text-center" data-aos="fade-right">
                            <div class="principal-image">
                                <img src="assets/images/principalpics.jpg" alt="Principal" 
                                     class="img-fluid rounded shadow-lg mb-3"
                                     onerror="this.src='assets/images/placeholder.jpg'">
                                <h4 class="principal-name fw-bold">Mr. A.K.S. Gaur</h4>
                                <p class="text-muted">Principal, UGIP Nainital</p>
                            </div>
                        </div>
                        <div class="col-lg-7" data-aos="fade-left">
                            <div class="principal-content">
                                <h2 class="section-title text-start mb-3">Principal's Message</h2>
                                <p class="lead">
                                    Welcome to <strong>Uttarakhand Government Institute of Polytechnic, Nainital (UGIP)</strong>, where we transform lives through technical education.
                                </p>
                                <p>
                                    Since our establishment in 1956, we have been committed to providing quality education 
                                    that equips students with the skills and knowledge needed to excel in their chosen fields. 
                                    Our institute boasts state-of-the-art facilities, experienced faculty, and a curriculum 
                                    designed to meet industry demands.
                                </p>
                                <p>
                                    We believe in holistic development, encouraging our students to participate in 
                                    extracurricular activities, technical festivals, and community service. 
                                    Our alumni have made significant contributions across various industries, both nationally and internationally.
                                </p>
                                <p>
                                    I invite you to explore our programs and discover how <strong>UGIP</strong> 
                                    can help you build a successful career in engineering or pharmacy.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- EVENTS SECTION - DYNAMIC FROM DATABASE -->
            <section class="events-section py-5">
                <div class="container">
                    <h2 class="section-title text-center fw-bold mb-3" data-aos="fade-up">
                        <i class="bi bi-calendar-event-fill text-primary me-2"></i> Upcoming Events
                    </h2>
                    <p class="text-center mb-5" data-aos="fade-up" data-aos-delay="100">
                        Don't miss the latest workshops, seminars, and cultural fests at UGIP.
                    </p>
                    <div class="row g-4" id="eventsGrid">
                        <?php
                        // ✅ Database se events fetch karo (upcoming events)
                        $event_query = mysqli_query($conn, "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3");
                        
                        if ($event_query && mysqli_num_rows($event_query) > 0) {
                            while ($event = mysqli_fetch_assoc($event_query)) {
                                ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="event-card p-3 shadow-sm rounded h-100">
                                        <h4><?php echo htmlspecialchars($event['title']); ?></h4>
                                        <p class="text-muted">
                                            <i class="bi bi-calendar me-2"></i><?php echo date('d M Y', strtotime($event['event_date'])); ?>
                                        </p>
                                        <p><?php echo htmlspecialchars(substr($event['description'], 0, 100)) . '...'; ?></p>
                                        <a href="event.php?id=<?php echo $event['id']; ?>" class="btn btn-outline-primary btn-sm">Read More</a>
                                    </div>
                                </div>
                                <?php 
                            }
                        } else {
                            // Agar koi event nahi hai to static events dikhao
                            $static_events = [
                                [
                                    'title' => 'TechFest 2025',
                                    'date' => '2025-04-15',
                                    'desc' => 'Annual technical festival with competitions and exhibitions.'
                                ],
                                [
                                    'title' => 'Career Counselling Session',
                                    'date' => '2025-03-25',
                                    'desc' => 'Guidance for higher studies and career opportunities.'
                                ],
                                [
                                    'title' => 'Alumni Meet 2025',
                                    'date' => '2025-05-10',
                                    'desc' => 'Reconnect with old friends and network with alumni.'
                                ]
                            ];
                            
                            foreach ($static_events as $event):
                            ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="event-card p-3 shadow-sm rounded h-100">
                                    <h4><?php echo $event['title']; ?></h4>
                                    <p class="text-muted">
                                        <i class="bi bi-calendar me-2"></i><?php echo date('d M Y', strtotime($event['date'])); ?>
                                    </p>
                                    <p><?php echo $event['desc']; ?></p>
                                    <a href="events.php" class="btn btn-outline-primary btn-sm">Read More</a>
                                </div>
                            </div>
                            <?php 
                            endforeach;
                        }
                        ?>
                    </div>
                    <div class="text-center mt-4" data-aos="fade-up" data-aos-delay="200">
                        <a href="events.php" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-arrow-right me-1"></i> View All Events
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <!-- RIGHT SIDEBAR (Sticky Notices) - DYNAMIC FROM DATABASE -->
        <aside class="right-sidebar-container">
            <div class="right-sidebar">
                <section class="notice-section p-3">
                    <h2 class="section-title text-center mb-4">
                        <i class="bi bi-megaphone-fill me-2"></i> Latest Notices
                    </h2>
                    <div class="notice-board-wrapper mx-auto">
                        <div id="noticeList" class="list-group list-group-flush">
                            <?php
                            // ✅ Database se notices fetch karo
                            $notice_query = mysqli_query($conn, "SELECT * FROM notices ORDER BY created_at DESC LIMIT 5");
                            
                            if ($notice_query && mysqli_num_rows($notice_query) > 0) {
                                while ($notice = mysqli_fetch_assoc($notice_query)) {
                                    ?>
                                    <div class="notice-item p-2 border-bottom">
                                        <a href="notice.php?id=<?php echo $notice['id']; ?>" class="text-decoration-none">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($notice['title']); ?></h6>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar me-1"></i><?php echo date('d M Y', strtotime($notice['created_at'])); ?>
                                            </small>
                                        </a>
                                    </div>
                                    <?php 
                                }
                            } else {
                                // Static notices agar database empty hai
                                $static_notices = [
                                    ['title' => 'Admission 2025-26: Application Form Released', 'date' => '2025-03-15'],
                                    ['title' => 'Exam Schedule for Even Semester 2024-25', 'date' => '2025-03-10'],
                                    ['title' => 'Industrial Visit to HAL, Lucknow', 'date' => '2025-03-05'],
                                    ['title' => 'Scholarship Application Deadline Extended', 'date' => '2025-02-28'],
                                    ['title' => 'Workshop on Python Programming', 'date' => '2025-02-20']
                                ];
                                
                                foreach ($static_notices as $notice):
                                ?>
                                <div class="notice-item p-2 border-bottom">
                                    <a href="notices.php" class="text-decoration-none">
                                        <h6 class="mb-1"><?php echo $notice['title']; ?></h6>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i><?php echo date('d M Y', strtotime($notice['date'])); ?>
                                        </small>
                                    </a>
                                </div>
                                <?php 
                                endforeach;
                            }
                            ?>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="notices.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            <i class="bi bi-arrow-right"></i> All Notices
                        </a>
                    </div>
                </section>
            </div>
        </aside>
    </div> <!-- /.three-column-layout -->

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </button>
</main>
<!-- Main Section ends -->

<?php include 'includes/footer.php'?>  

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="assets/js/index.js"></script>
<script src="assets/js/nav.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
    
    // Back to top button functionality
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTop.style.display = 'block';
            } else {
                backToTop.style.display = 'none';
            }
        });
        
        backToTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
</script>
</body>
</html>
<?php 
// ✅ Database connection close karo
mysqli_close($conn); 
?>