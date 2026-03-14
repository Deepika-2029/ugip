<?php
// studymat.php
require_once 'includes/config.php';

$pageTitle = "Study Materials - " . SITE_NAME;
$extraCSS = ['studymat.css'];
$extraJS = ['studymat.js'];

// Get study materials
$materials = getStudyMaterials();

include 'includes/header.php';
?>

<!-- Main Content -->
<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">Study Materials & Syllabus</h1>
                    <p class="lead mb-0">Access syllabus and study resources for all departments and semesters</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="department-icon">
                        <i class="bi bi-journal-text" style="font-size: 4rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search and Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="search-box">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search for subjects, courses, or materials..." id="searchInput">
                    <button class="btn btn-primary" type="button" id="searchButton">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            
            <div class="filter-scroll-container mb-3">
                <div class="filter-scroll-content">
                    <button class="btn btn-outline-primary filter-btn active" data-filter="all">All Departments</button>
                    <?php
                    $departments = getDepartments();
                    foreach ($departments as $dept):
                    ?>
                    <button class="btn btn-outline-primary filter-btn" data-filter="<?php echo $dept['id']; ?>"><?php echo $dept['name']; ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="filter-scroll-container mb-3">
                <div class="filter-scroll-content">
                    <button class="btn btn-outline-secondary semester-filter-btn active" data-semester="all">All Semesters</button>
                    <?php for($i=1; $i<=6; $i++): ?>
                    <button class="btn btn-outline-secondary semester-filter-btn" data-semester="<?php echo $i; ?>">Semester <?php echo $i; ?></button>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Syllabus Content -->
    <section class="py-5">
        <div class="container">
            <div class="loading-indicator" id="loadingIndicator">
                <div class="loading-spinner"></div>
                <p>Loading study materials...</p>
            </div>
            
            <div id="materialsContainer">
                <?php if (!empty($materials)): ?>
                    <div class="row g-4">
                        <?php foreach ($materials as $material): ?>
                        <div class="col-md-6 col-lg-4 material-item" 
                             data-department="<?php echo $material['department_id']; ?>" 
                             data-semester="<?php echo $material['semester']; ?>"
                             data-title="<?php echo strtolower($material['title']); ?>">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $material['title']; ?></h5>
                                    <p class="card-text text-muted small">
                                        <i class="bi bi-book"></i> <?php echo $material['subject']; ?> |
                                        <i class="bi bi-mortarboard"></i> Semester <?php echo $material['semester']; ?>
                                    </p>
                                    <p class="card-text"><?php echo truncateText($material['description'], 100); ?></p>
                                    <?php if ($material['file_path']): ?>
                                    <a href="uploads/<?php echo $material['file_path']; ?>" class="btn btn-sm btn-primary" target="_blank">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <!-- Default materials if none in database -->
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4 material-item" data-department="1" data-semester="3" data-title="data structures">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">Data Structures</h5>
                                    <p class="card-text text-muted small">
                                        <i class="bi bi-book"></i> Computer Science |
                                        <i class="bi bi-mortarboard"></i> Semester 3
                                    </p>
                                    <p class="card-text">Complete notes on arrays, linked lists, stacks, queues, trees, and graphs with examples.</p>
                                    <a href="#" class="btn btn-sm btn-primary" target="_blank">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 material-item" data-department="2" data-semester="3" data-title="electronic devices">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">Electronic Devices</h5>
                                    <p class="card-text text-muted small">
                                        <i class="bi bi-book"></i> Electronics |
                                        <i class="bi bi-mortarboard"></i> Semester 3
                                    </p>
                                    <p class="card-text">Comprehensive study material on diodes, transistors, amplifiers, and oscillators.</p>
                                    <a href="#" class="btn btn-sm btn-primary" target="_blank">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 material-item" data-department="3" data-semester="4" data-title="thermodynamics">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">Thermodynamics</h5>
                                    <p class="card-text text-muted small">
                                        <i class="bi bi-book"></i> Mechanical |
                                        <i class="bi bi-mortarboard"></i> Semester 4
                                    </p>
                                    <p class="card-text">Detailed notes on laws of thermodynamics, heat engines, and refrigeration cycles.</p>
                                    <a href="#" class="btn btn-sm btn-primary" target="_blank">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div id="noResults" class="no-results text-center py-5" style="display: none;">
                <i class="bi bi-search display-1 text-muted"></i>
                <h3 class="mt-3">No materials found</h3>
                <p class="text-muted">Try adjusting your search or filter criteria</p>
            </div>
        </div>
    </section>
    
    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </button>
</main>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Back to top button functionality
    const backToTop = document.getElementById('backToTop');
    
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });
        
        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // Filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const semesterBtns = document.querySelectorAll('.semester-filter-btn');
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchButton');
    const materialItems = document.querySelectorAll('.material-item');
    const noResults = document.getElementById('noResults');
    const loadingIndicator = document.getElementById('loadingIndicator');
    
    let currentDepartment = 'all';
    let currentSemester = 'all';
    let currentSearch = '';
    
    // Hide loading indicator after page load
    setTimeout(() => {
        if (loadingIndicator) {
            loadingIndicator.style.display = 'none';
        }
    }, 500);
    
    function filterMaterials() {
        let visibleCount = 0;
        
        materialItems.forEach(item => {
            const deptMatch = currentDepartment === 'all' || item.dataset.department === currentDepartment;
            const semMatch = currentSemester === 'all' || item.dataset.semester === currentSemester;
            const searchMatch = currentSearch === '' || item.dataset.title.includes(currentSearch.toLowerCase());
            
            if (deptMatch && semMatch && searchMatch) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        
        if (noResults) {
            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentDepartment = this.dataset.filter;
            filterMaterials();
        });
    });
    
    semesterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            semesterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentSemester = this.dataset.semester;
            filterMaterials();
        });
    });
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            currentSearch = this.value;
            filterMaterials();
        });
    }
    
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            currentSearch = searchInput.value;
            filterMaterials();
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>