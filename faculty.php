<?php
// faculty.php
require_once 'includes/config.php';

$pageTitle = "Faculty - " . SITE_NAME;
$extraCSS = ['faculty&Ostaff.css'];
$extraJS = ['faculty.js'];

// Get all faculty
$faculty = getFaculty();

include 'includes/header.php';
?>

<!-- main Section starts -->
<main>
    <!-- Faculty Hero Section -->
    <section class="faculty-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Our Faculty</h1>
                    <p class="lead mb-4">Meet our experienced and dedicated faculty members across all departments</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Faculty Overview Section -->
    <section class="py-5" style="background-color: var(--bg-secondary);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title text-center mb-4">Our Distinguished Faculty</h2>
                    <p class="mb-4">
                        At <?php echo SITE_NAME; ?>, we take pride in our team of highly qualified and experienced faculty members. 
                        Our educators are committed to providing quality technical education and mentoring students to become industry-ready professionals.
                    </p>
                    <p class="mb-4">
                        With a perfect blend of academic excellence and industry experience, our faculty members bring real-world insights 
                        into the classroom, ensuring our students receive a comprehensive education that prepares them for successful careers.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="text-center">
                            <h3 class="text-primary fw-bold"><?php echo count($faculty); ?>+</h3>
                            <p class="mb-0">Faculty Members</p>
                        </div>
                        <div class="text-center">
                            <h3 class="text-primary fw-bold">6</h3>
                            <p class="mb-0">Departments</p>
                        </div>
                        <div class="text-center">
                            <h3 class="text-primary fw-bold">15+</h3>
                            <p class="mb-0">Average Experience</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1524178239889-9a31759ed6e3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Faculty Group" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <h2 class="section-title">Our Distinguished Faculty</h2>
        
        <!-- Department Filter Section -->
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">
                <i class="bi bi-people-fill"></i> All Faculty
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

        <!-- Faculty Cards Container -->
        <div class="row" id="facultyContainer">
            <?php foreach ($faculty as $member): ?>
            <div class="col-md-6 col-lg-4 col-xl-3 faculty-card" data-department="<?php echo $member['department_id']; ?>">
                <div class="faculty-card-inner">
                    <div class="faculty-image">
                        <img src="<?php echo $member['profile_pic'] ?? 'assets/images/placeholder.jpg'; ?>" 
                             alt="<?php echo $member['name']; ?>"
                             onerror="this.src='assets/images/placeholder.jpg'">
                    </div>
                    <div class="faculty-info">
                        <h3 class="faculty-name"><?php echo $member['name']; ?></h3>
                        <p class="faculty-designation"><?php echo $member['designation']; ?></p>
                        <p class="faculty-department"><?php echo getDepartmentById($member['department_id'])['name'] ?? 'Department'; ?> Department</p>
                        <div class="faculty-qualification">
                            <i class="bi bi-award"></i> <?php echo $member['qualification']; ?>
                        </div>
                        <div class="faculty-experience">
                            <i class="bi bi-briefcase"></i> Experience: <?php echo $member['experience']; ?>
                        </div>
                        <div class="faculty-specialization">
                            <i class="bi bi-stars"></i> <?php echo $member['specialization']; ?>
                        </div>
                        <div class="faculty-actions">
                            <button class="btn btn-primary btn-sm view-details" data-id="<?php echo $member['id']; ?>">
                                View Details
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Faculty Detail Modal -->
    <div class="faculty-detail-modal" id="facultyDetailModal">
        <div class="faculty-detail-content">
            <button class="faculty-detail-close" id="facultyDetailClose">&times;</button>
            <div class="faculty-detail-body">
                <div class="faculty-detail-image">
                    <div class="faculty-detail-img-container">
                        <img id="facultyDetailMainImage" src="" alt="Faculty Image" class="faculty-detail-main-image">
                    </div>
                </div>
                <div class="faculty-detail-info">
                    <h2 id="facultyDetailName" class="faculty-detail-name"></h2>
                    <p class="faculty-detail-designation" id="facultyDetailDesignation"></p>
                    
                    <div class="faculty-detail-about" id="facultyDetailAbout"></div>
                    
                    <div class="faculty-detail-section">
                        <h6><i class="bi bi-award"></i> Qualifications</h6>
                        <p id="facultyDetailQualification"></p>
                    </div>
                    
                    <div class="faculty-detail-section">
                        <h6><i class="bi bi-briefcase"></i> Experience</h6>
                        <p id="facultyDetailExperience"></p>
                    </div>
                    
                    <div class="faculty-detail-section">
                        <h6><i class="bi bi-stars"></i> Specializations</h6>
                        <p id="facultyDetailSpecialization"></p>
                    </div>
                    
                    <div class="faculty-detail-section">
                        <h6><i class="bi bi-telephone"></i> Contact</h6>
                        <p id="facultyDetailContact"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </button>
</main>

<script>
// Faculty data for modal
const facultyData = <?php echo json_encode($faculty); ?>;

document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const facultyCards = document.querySelectorAll('.faculty-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            
            facultyCards.forEach(card => {
                if (filter === 'all' || card.dataset.department === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
    
    // View details functionality
    const viewButtons = document.querySelectorAll('.view-details');
    const modal = document.getElementById('facultyDetailModal');
    const closeBtn = document.getElementById('facultyDetailClose');
    
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const faculty = facultyData.find(f => f.id == id);
            
            if (faculty) {
                document.getElementById('facultyDetailMainImage').src = faculty.profile_pic || 'assets/images/placeholder.jpg';
                document.getElementById('facultyDetailName').textContent = faculty.name;
                document.getElementById('facultyDetailDesignation').textContent = faculty.designation;
                document.getElementById('facultyDetailAbout').innerHTML = faculty.about || '';
                document.getElementById('facultyDetailQualification').textContent = faculty.qualification;
                document.getElementById('facultyDetailExperience').textContent = faculty.experience;
                document.getElementById('facultyDetailSpecialization').textContent = faculty.specialization;
                document.getElementById('facultyDetailContact').textContent = faculty.phone || 'Not available';
                
                modal.style.display = 'flex';
            }
        });
    });
    
    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });
    
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>