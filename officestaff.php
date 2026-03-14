<?php
// officestaff.php
require_once 'includes/config.php';

$pageTitle = "Office Staff - " . SITE_NAME;
$extraCSS = ['faculty&Ostaff.css'];
$extraJS = ['officestaff.js'];

// Get office staff data
$staff = getOfficeStaff();

include 'includes/header.php';
?>

<!-- main Section starts -->
<main>
    <!-- Page Header -->
    <section class="page-header py-5 text-center" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/images/staff-bg.jpg') center/cover no-repeat;">
        <div class="container">
            <h1 class="display-4 fw-bold text-white mb-3">Other Staff Members</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                    <li class="breadcrumb-item active text-light" aria-current="page">Other Staff</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Office Staff Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title mb-5">Our Office Staff</h2>
            
            <!-- Filter Buttons -->
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">All Staff</button>
                <button class="filter-btn" data-filter="administrative">Administrative</button>
                <button class="filter-btn" data-filter="account">Account</button>
                <button class="filter-btn" data-filter="technical">Technical</button>
                <button class="filter-btn" data-filter="support">Support</button>
            </div>
            
            <!-- Office Staff Cards Container -->
            <div class="row" id="staffContainer">
                <?php if (!empty($staff)): ?>
                    <?php foreach ($staff as $member): ?>
                    <div class="col-md-6 col-lg-4 col-xl-3 staff-card" data-category="<?php echo $member['category']; ?>">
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
                                <button class="btn btn-primary btn-sm view-details" data-id="<?php echo $member['id']; ?>">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default staff if none in database -->
                    <div class="col-md-6 col-lg-4 col-xl-3 staff-card" data-category="administrative">
                        <div class="card h-100 text-center">
                            <img src="assets/images/placeholder.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Staff">
                            <div class="card-body">
                                <h5 class="card-title">Mr. Rakesh Kumar</h5>
                                <p class="card-text text-muted">Office Superintendent</p>
                                <p class="small">M.Com, 20 years experience</p>
                                <button class="btn btn-primary btn-sm view-details">View Details</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3 staff-card" data-category="account">
                        <div class="card h-100 text-center">
                            <img src="assets/images/placeholder.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Staff">
                            <div class="card-body">
                                <h5 class="card-title">Mrs. Sunita Sharma</h5>
                                <p class="card-text text-muted">Account Officer</p>
                                <p class="small">M.Com, 12 years experience</p>
                                <button class="btn btn-primary btn-sm view-details">View Details</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3 staff-card" data-category="technical">
                        <div class="card h-100 text-center">
                            <img src="assets/images/placeholder.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Staff">
                            <div class="card-body">
                                <h5 class="card-title">Mr. Vikram Singh</h5>
                                <p class="card-text text-muted">Technical Assistant</p>
                                <p class="small">Diploma in Engineering, 8 years experience</p>
                                <button class="btn btn-primary btn-sm view-details">View Details</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3 staff-card" data-category="support">
                        <div class="card h-100 text-center">
                            <img src="assets/images/placeholder.jpg" class="card-img-top rounded-circle mx-auto mt-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Staff">
                            <div class="card-body">
                                <h5 class="card-title">Mr. Mohan Lal</h5>
                                <p class="card-text text-muted">Support Staff</p>
                                <p class="small">10th Pass, 15 years experience</p>
                                <button class="btn btn-primary btn-sm view-details">View Details</button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Staff Detail Modal -->
        <div class="modal fade" id="staffDetailModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Staff Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="staffModalBody">
                        <!-- Dynamic content will be loaded here -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const staffCards = document.querySelectorAll('.staff-card');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            
            staffCards.forEach(card => {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
    
    // View details functionality (simplified)
    const viewButtons = document.querySelectorAll('.view-details');
    const modal = new bootstrap.Modal(document.getElementById('staffDetailModal'));
    const modalBody = document.getElementById('staffModalBody');
    
    viewButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const card = this.closest('.card');
            const name = card.querySelector('.card-title').textContent;
            const designation = card.querySelector('.text-muted').textContent;
            const qualification = card.querySelector('.small').textContent;
            
            modalBody.innerHTML = `
                <div class="text-center">
                    <h4>${name}</h4>
                    <p class="text-muted">${designation}</p>
                    <p>${qualification}</p>
                    <p><strong>Email:</strong> Not available</p>
                    <p><strong>Phone:</strong> Not available</p>
                </div>
            `;
            modal.show();
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>