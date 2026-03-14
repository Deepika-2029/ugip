<?php
// labs.php
require_once 'includes/config.php';

$pageTitle = "Laboratories - " . SITE_NAME;
$extraCSS = ['labs.css'];
$extraJS = ['labs.js'];

// Get all laboratories
$laboratories = getLaboratories();

include 'includes/header.php';
?>

<main>
    <!-- Labs Hero Section -->
    <section class="labs-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Our Laboratories</h1>
                    <p class="lead mb-4">State-of-the-art labs equipped with modern instruments for hands-on learning and research</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Labs Overview Section -->
    <section class="py-5" style="background-color: var(--bg-secondary);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title text-center mb-4">Well-Equipped Laboratories</h2>
                    <p class="mb-4">
                        At <?php echo SITE_NAME; ?>, we have well-equipped laboratories for all departments. 
                        Our labs provide students with practical exposure and hands-on experience using modern equipment and industry-standard tools.
                    </p>
                    <p class="mb-4">
                        Each lab is managed by experienced faculty and technical staff, ensuring a safe and conducive learning environment. 
                        Students get the opportunity to work on real-world projects and experiments that complement their theoretical knowledge.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="text-center">
                            <h3 class="text-primary fw-bold"><?php echo count($laboratories) ?: '15+'; ?></h3>
                            <p class="mb-0">Laboratories</p>
                        </div>
                        <div class="text-center">
                            <h3 class="text-primary fw-bold">6</h3>
                            <p class="mb-0">Departments</p>
                        </div>
                        <div class="text-center">
                            <h3 class="text-primary fw-bold">500+</h3>
                            <p class="mb-0">Equipment</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Laboratory" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <h2 class="section-title">Explore Our Laboratories</h2>
        
        <!-- Department Filter Buttons -->
        <div class="filter-buttons mb-4">
            <button class="filter-btn active" data-filter="all">
                <i class="bi bi-people-fill"></i> All Labs
            </button>
            <?php
            $departments = getDepartments();
            foreach ($departments as $dept):
            ?>
            <button class="filter-btn" data-filter="<?php echo $dept['id']; ?>">
                <i class="bi <?php echo $dept['icon'] ?? 'bi-building'; ?>"></i> <?php echo $dept['name']; ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Lab Cards Container -->
        <div class="row" id="labContainer">
            <?php if (!empty($laboratories)): ?>
                <?php foreach ($laboratories as $lab): ?>
                <div class="col-md-6 col-lg-4 mb-4 lab-card" data-department="<?php echo $lab['department_id']; ?>">
                    <div class="card h-100 shadow-sm">
                        <?php if ($lab['image_path']): ?>
                        <img src="<?php echo $lab['image_path']; ?>" class="card-img-top" alt="<?php echo $lab['name']; ?>" style="height: 200px; object-fit: cover;">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $lab['name']; ?></h5>
                            <p class="card-text"><?php echo $lab['description']; ?></p>
                            <p class="small"><strong>Incharge:</strong> <?php echo $lab['incharge_name']; ?></p>
                            <p class="small"><strong>Equipment:</strong> <?php echo truncateText($lab['equipment'] ?? 'Various equipment', 100); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default labs if none in database -->
                <div class="col-md-6 col-lg-4 mb-4 lab-card" data-department="1">
                    <div class="card h-100 shadow-sm">
                        <img src="assets/images/it lab 1.jpg" class="card-img-top" alt="IT Lab" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">Computer Science Lab</h5>
                            <p class="card-text">Advanced computing facility with latest hardware and software for programming and research.</p>
                            <p class="small"><strong>Incharge:</strong> Dr. Rajesh Kumar</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4 lab-card" data-department="2">
                    <div class="card h-100 shadow-sm">
                        <img src="assets/images/electroniclab.jpg" class="card-img-top" alt="Electronics Lab" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">Electronics Lab</h5>
                            <p class="card-text">Well-equipped lab for analog and digital electronics experiments and circuit design.</p>
                            <p class="small"><strong>Incharge:</strong> Dr. Priya Sharma</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4 lab-card" data-department="3">
                    <div class="card h-100 shadow-sm">
                        <img src="assets/images/mechanicalworkshop.JPG" class="card-img-top" alt="Mechanical Lab" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">Mechanical Workshop</h5>
                            <p class="card-text">Complete workshop with lathe machines, milling, drilling, and welding equipment.</p>
                            <p class="small"><strong>Incharge:</strong> Mr. Amit Patel</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </button>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const labCards = document.querySelectorAll('.lab-card');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            
            labCards.forEach(card => {
                if (filter === 'all' || card.dataset.department === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>