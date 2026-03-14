<?php
// workshop.php
require_once 'includes/config.php';

$pageTitle = "Workshop Practice - First Year | " . SITE_NAME;
$extraCSS = ['workshop.css'];
$extraJS = ['workshop.js'];

// Get workshops from database
$workshops_sem1 = getWorkshops('1');
$workshops_sem2 = getWorkshops('2');

include 'includes/header.php';
?>

<!-- Main Section -->
<main>
    <!-- Hero Section -->
    <section class="workshop-hero">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Workshop Practice</h1>
            <p class="lead mb-4">First Year Engineering - Hands-on skill development for all engineering disciplines</p>
            <a href="#workshops" class="btn btn-primary btn-lg">Explore Workshop Shops</a>
        </div>
    </section>

    <!-- Workshop Overview Section -->
    <section class="workshop-section" id="overview">
        <div class="container">
            <h2 class="section-title">Workshop Practice Overview</h2>
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="learning-outcomes">
                        <h4 class="mb-4">Course Objectives</h4>
                        <div class="outcome-item">✓ Develop fundamental exposure to basic skills required for all engineering disciplines</div>
                        <div class="outcome-item">✓ Understand industrial working practices in a shorter period of time</div>
                        <div class="outcome-item">✓ Build a foundation for higher studies in engineering programs</div>
                        <div class="outcome-item">✓ Read and interpret job drawings accurately</div>
                        <div class="outcome-item">✓ Identify, select and use various marking, measuring, holding, striking and cutting tools</div>
                        <div class="outcome-item">✓ Operate and control different machines and equipment safely</div>
                        <div class="outcome-item">✓ Produce jobs as per specified dimensions and quality standards</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Buttons -->
    <section class="workshop-section bg-light" id="filters">
        <div class="container">
            <h2 class="section-title">Filter Workshops</h2>
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">All Workshops</button>
                <button class="filter-btn" data-filter="sem1">First Semester</button>
                <button class="filter-btn" data-filter="sem2">Second Semester</button>
            </div>
        </div>
    </section>

    <!-- Workshop Shops Section -->
    <section class="workshop-section" id="workshops">
        <div class="container">
            <h2 class="section-title">Workshop Shops</h2>
            
            <!-- Loading Animation -->
            <div class="loading" id="loading">
                <div class="spinner"></div>
                <p class="mt-3">Loading workshops...</p>
            </div>
            
            <!-- First Semester Workshops -->
            <div class="mb-5 workshop-container" data-semester="sem1">
                <h3 class="semester-badge sem1">First Semester Workshops</h3>
                <div class="row g-4">
                    <?php if (!empty($workshops_sem1)): ?>
                        <?php foreach ($workshops_sem1 as $workshop): ?>
                        <div class="col-md-6 col-lg-4 workshop-item" data-category="sem1 <?php echo $workshop['category']; ?>">
                            <div class="workshop-card">
                                <div class="workshop-img card-hover-effect">
                                    <img src="<?php echo $workshop['image_path'] ?? 'assets/images/workshop-placeholder.jpg'; ?>" alt="<?php echo $workshop['name']; ?>">
                                </div>
                                <div class="workshop-content">
                                    <span class="workshop-tag sem1">Semester 1</span>
                                    <h4><?php echo $workshop['name']; ?></h4>
                                    <p><?php echo $workshop['description']; ?></p>
                                    <ul class="workshop-details">
                                        <li><i class="bi bi-clock"></i> Duration: <?php echo $workshop['duration']; ?></li>
                                        <li><i class="bi bi-tools"></i> Tools: <?php echo $workshop['tools']; ?></li>
                                        <li><i class="bi bi-geo-alt"></i> <?php echo $workshop['location']; ?></li>
                                    </ul>
                                    <div class="workshop-actions">
                                        <button class="btn btn-sm btn-outline-primary view-details" data-workshop="<?php echo $workshop['id']; ?>">Learn More</button>
                                        <button class="btn btn-sm btn-primary view-gallery" data-workshop="<?php echo $workshop['id']; ?>">View Gallery</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Default workshops if none in database -->
                        <div class="col-md-6 col-lg-4 workshop-item" data-category="sem1 metal">
                            <div class="workshop-card">
                                <div class="workshop-img card-hover-effect">
                                    <img src="assets/images/fittingworkshop.JPG" alt="Fitting Shop">
                                </div>
                                <div class="workshop-content">
                                    <span class="workshop-tag sem1">Semester 1</span>
                                    <h4>Fitting Shop</h4>
                                    <p>Learn metalworking skills including marking, sawing, filing, drilling and tapping operations.</p>
                                    <ul class="workshop-details">
                                        <li><i class="bi bi-clock"></i> Duration: 40 periods</li>
                                        <li><i class="bi bi-tools"></i> Tools: Files, hammers, vices, drills</li>
                                        <li><i class="bi bi-geo-alt"></i> Workshop Block A</li>
                                    </ul>
                                    <div class="workshop-actions">
                                        <button class="btn btn-sm btn-outline-primary view-details" data-workshop="fitting">Learn More</button>
                                        <button class="btn btn-sm btn-primary view-gallery" data-workshop="fitting">View Gallery</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4 workshop-item" data-category="sem1 wood">
                            <div class="workshop-card">
                                <div class="workshop-img card-hover-effect">
                                    <img src="assets/images/workshop.JPG" alt="Carpentry Shop">
                                </div>
                                <div class="workshop-content">
                                    <span class="workshop-tag sem1">Semester 1</span>
                                    <h4>Carpentry Shop</h4>
                                    <p>Develop woodworking skills including sawing, planning, chiseling and various joint making.</p>
                                    <ul class="workshop-details">
                                        <li><i class="bi bi-clock"></i> Duration: 40 periods</li>
                                        <li><i class="bi bi-tools"></i> Tools: Saws, chisels, planes, hammers</li>
                                        <li><i class="bi bi-geo-alt"></i> Workshop Block B</li>
                                    </ul>
                                    <div class="workshop-actions">
                                        <button class="btn btn-sm btn-outline-primary view-details" data-workshop="carpentry">Learn More</button>
                                        <button class="btn btn-sm btn-primary view-gallery" data-workshop="carpentry">View Gallery</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4 workshop-item" data-category="sem1 electrical">
                            <div class="workshop-card">
                                <div class="workshop-img card-hover-effect">
                                    <img src="assets/images/electrical .jpg" alt="Electrical Shop">
                                </div>
                                <div class="workshop-content">
                                    <span class="workshop-tag sem1">Semester 1</span>
                                    <h4>Electrical Shop</h4>
                                    <p>Learn basic electrical wiring, safety measures, and working with common electrical appliances.</p>
                                    <ul class="workshop-details">
                                        <li><i class="bi bi-clock"></i> Duration: 28 periods</li>
                                        <li><i class="bi bi-tools"></i> Tools: Multimeter, pliers, screwdrivers</li>
                                        <li><i class="bi bi-geo-alt"></i> Electrical Lab</li>
                                    </ul>
                                    <div class="workshop-actions">
                                        <button class="btn btn-sm btn-outline-primary view-details" data-workshop="electrical">Learn More</button>
                                        <button class="btn btn-sm btn-primary view-gallery" data-workshop="electrical">View Gallery</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Second Semester Workshops -->
            <div class="mb-5 workshop-container" data-semester="sem2">
                <h3 class="semester-badge sem2">Second Semester Workshops</h3>
                <div class="row g-4">
                    <?php if (!empty($workshops_sem2)): ?>
                        <?php foreach ($workshops_sem2 as $workshop): ?>
                        <div class="col-md-6 col-lg-4 workshop-item" data-category="sem2 <?php echo $workshop['category']; ?>">
                            <div class="workshop-card">
                                <div class="workshop-img card-hover-effect">
                                    <img src="<?php echo $workshop['image_path'] ?? 'assets/images/workshop-placeholder.jpg'; ?>" alt="<?php echo $workshop['name']; ?>">
                                </div>
                                <div class="workshop-content">
                                    <span class="workshop-tag sem2">Semester 2</span>
                                    <h4><?php echo $workshop['name']; ?></h4>
                                    <p><?php echo $workshop['description']; ?></p>
                                    <ul class="workshop-details">
                                        <li><i class="bi bi-clock"></i> Duration: <?php echo $workshop['duration']; ?></li>
                                        <li><i class="bi bi-tools"></i> Tools: <?php echo $workshop['tools']; ?></li>
                                        <li><i class="bi bi-geo-alt"></i> <?php echo $workshop['location']; ?></li>
                                    </ul>
                                    <div class="workshop-actions">
                                        <button class="btn btn-sm btn-outline-primary view-details" data-workshop="<?php echo $workshop['id']; ?>">Learn More</button>
                                        <button class="btn btn-sm btn-primary view-gallery" data-workshop="<?php echo $workshop['id']; ?>">View Gallery</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Default workshops if none in database -->
                        <div class="col-md-6 col-lg-4 workshop-item" data-category="sem2 metal">
                            <div class="workshop-card">
                                <div class="workshop-img card-hover-effect">
                                    <img src="assets/images/sheetmetal.jpeg" alt="Sheet Metal Shop">
                                </div>
                                <div class="workshop-content">
                                    <span class="workshop-tag sem2">Semester 2</span>
                                    <h4>Sheet Metal Shop</h4>
                                    <p>Learn to work with metal sheets including cutting, bending, and joining operations.</p>
                                    <ul class="workshop-details">
                                        <li><i class="bi bi-clock"></i> Duration: 30 periods</li>
                                        <li><i class="bi bi-tools"></i> Tools: Snips, punches, mallets</li>
                                        <li><i class="bi bi-geo-alt"></i> Workshop Block C</li>
                                    </ul>
                                    <div class="workshop-actions">
                                        <button class="btn btn-sm btn-outline-primary view-details" data-workshop="sheet-metal">Learn More</button>
                                        <button class="btn btn-sm btn-primary view-gallery" data-workshop="sheet-metal">View Gallery</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4 workshop-item" data-category="sem2 metal">
                            <div class="workshop-card">
                                <div class="workshop-img card-hover-effect">
                                    <img src="assets/images/welding.JPG" alt="Welding Shop">
                                </div>
                                <div class="workshop-content">
                                    <span class="workshop-tag sem2">Semester 2</span>
                                    <h4>Welding Shop</h4>
                                    <p>Learn various welding techniques including arc welding and gas welding with safety precautions.</p>
                                    <ul class="workshop-details">
                                        <li><i class="bi bi-clock"></i> Duration: 30 periods</li>
                                        <li><i class="bi bi-tools"></i> Tools: Welding machines, electrodes</li>
                                        <li><i class="bi bi-geo-alt"></i> Workshop Block D</li>
                                    </ul>
                                    <div class="workshop-actions">
                                        <button class="btn btn-sm btn-outline-primary view-details" data-workshop="welding">Learn More</button>
                                        <button class="btn btn-sm btn-primary view-gallery" data-workshop="welding">View Gallery</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4 workshop-item" data-category="sem2 metal">
                            <div class="workshop-card">
                                <div class="workshop-img card-hover-effect">
                                    <img src="assets/images/smity.jpeg" alt="Black Smithy Shop">
                                </div>
                                <div class="workshop-content">
                                    <span class="workshop-tag sem2">Semester 2</span>
                                    <h4>Smithy Shop</h4>
                                    <p>Learn traditional forging techniques including heating, hammering, and shaping metal.</p>
                                    <ul class="workshop-details">
                                        <li><i class="bi bi-clock"></i> Duration: 25 periods</li>
                                        <li><i class="bi bi-tools"></i> Tools: Anvils, hammers, tongs</li>
                                        <li><i class="bi bi-geo-alt"></i> Workshop Block E</li>
                                    </ul>
                                    <div class="workshop-actions">
                                        <button class="btn btn-sm btn-outline-primary view-details" data-workshop="smithy">Learn More</button>
                                        <button class="btn btn-sm btn-primary view-gallery" data-workshop="smithy">View Gallery</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-4 workshop-item" data-category="sem2 electrical">
                            <div class="workshop-card">
                                <div class="workshop-img card-hover-effect">
                                    <img src="assets/images/electroniclab.jpg" alt="Electronic Shop">
                                </div>
                                <div class="workshop-content">
                                    <span class="workshop-tag sem2">Semester 2</span>
                                    <h4>Electronic Shop</h4>
                                    <p>Learn electronic component identification, soldering techniques, and circuit assembly.</p>
                                    <ul class="workshop-details">
                                        <li><i class="bi bi-clock"></i> Duration: 20 periods</li>
                                        <li><i class="bi bi-tools"></i> Tools: Soldering iron, multimeter, pliers</li>
                                        <li><i class="bi bi-geo-alt"></i> Electronics Lab</li>
                                    </ul>
                                    <div class="workshop-actions">
                                        <button class="btn btn-sm btn-outline-primary view-details" data-workshop="electronic">Learn More</button>
                                        <button class="btn btn-sm btn-primary view-gallery" data-workshop="electronic">View Gallery</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-4 workshop-item" data-category="sem2">
                            <div class="workshop-card">
                                <div class="workshop-img card-hover-effect">
                                    <img src="assets/images/plastic moulding.JPG" alt="Plastic Moulding">
                                </div>
                                <div class="workshop-content">
                                    <span class="workshop-tag sem2">Semester 2</span>
                                    <h4>Plastic Moulding</h4>
                                    <p>Learn about plastic materials and production techniques using bench moulding machines.</p>
                                    <ul class="workshop-details">
                                        <li><i class="bi bi-clock"></i> Duration: 15 periods</li>
                                        <li><i class="bi bi-tools"></i> Tools: Bench moulding machine</li>
                                        <li><i class="bi bi-geo-alt"></i> Workshop Block F</li>
                                    </ul>
                                    <div class="workshop-actions">
                                        <button class="btn btn-sm btn-outline-primary view-details" data-workshop="plastic">Learn More</button>
                                        <button class="btn btn-sm btn-primary view-gallery" data-workshop="plastic">View Gallery</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Workshop Features Section -->
    <section class="workshop-section">
        <div class="container">
            <h2 class="section-title">Why Workshop Practice is Important</h2>
            <div class="row">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="workshop-feature">
                        <i class="bi bi-tools"></i>
                        <h4>Hands-on Experience</h4>
                        <p>Gain practical skills that complement theoretical knowledge and prepare you for real-world engineering challenges.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="workshop-feature">
                        <i class="bi bi-shield-check"></i>
                        <h4>Safety Awareness</h4>
                        <p>Learn essential safety protocols and develop a safety-first mindset crucial for any engineering environment.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="workshop-feature">
                        <i class="bi bi-lightbulb"></i>
                        <h4>Problem Solving</h4>
                        <p>Develop critical thinking and problem-solving abilities by working through practical engineering challenges.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Workshop Details Modal -->
    <div class="modal fade workshop-modal" id="workshopDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="workshopDetailsModalLabel">Workshop Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="workshopDetailsContent">
                    <!-- Content will be dynamically inserted here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <div class="back-to-top" id="backToTop">
        <i class="bi bi-arrow-up"></i>
    </div>
</main>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
    
    document.addEventListener('DOMContentLoaded', function() {
        // Hide loading indicator after page load
        const loading = document.getElementById('loading');
        if (loading) {
            setTimeout(() => {
                loading.style.display = 'none';
            }, 500);
        }
        
        // Filter functionality
        const filterBtns = document.querySelectorAll('.filter-btn');
        const workshopContainers = document.querySelectorAll('.workshop-container');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const filter = this.dataset.filter;
                
                workshopContainers.forEach(container => {
                    if (filter === 'all' || container.dataset.semester === filter) {
                        container.style.display = 'block';
                    } else {
                        container.style.display = 'none';
                    }
                });
            });
        });
        
        // View details buttons
        const viewDetailsBtns = document.querySelectorAll('.view-details');
        const modal = new bootstrap.Modal(document.getElementById('workshopDetailsModal'));
        const modalBody = document.getElementById('workshopDetailsContent');
        
        viewDetailsBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const workshop = this.dataset.workshop;
                const card = this.closest('.workshop-card');
                const title = card.querySelector('h4').textContent;
                const desc = card.querySelector('p').textContent;
                const details = card.querySelectorAll('.workshop-details li');
                
                let detailsHtml = '<ul class="list-group list-group-flush">';
                details.forEach(detail => {
                    detailsHtml += `<li class="list-group-item">${detail.innerHTML}</li>`;
                });
                detailsHtml += '</ul>';
                
                modalBody.innerHTML = `
                    <h4>${title}</h4>
                    <p>${desc}</p>
                    ${detailsHtml}
                    <p class="mt-3"><strong>Additional Information:</strong> This workshop provides hands-on training essential for all engineering students. Students will learn safety procedures, tool handling, and basic manufacturing processes.</p>
                `;
                modal.show();
            });
        });
        
        // View gallery buttons (simplified)
        const viewGalleryBtns = document.querySelectorAll('.view-gallery');
        viewGalleryBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                alert('Gallery feature coming soon!');
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>