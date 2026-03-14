<?php
// notice.php
require_once 'includes/config.php';

$pageTitle = "Notice Board - " . SITE_NAME;
$extraCSS = ['notice.css'];
// $extraJS = ['notice.js'];  // इसको हटा दें

// Get all notices from database
$notices = getNotices(100); // Get all notices

// Get unique categories
$categories = [];
foreach ($notices as $notice) {
    if (!in_array($notice['category'], $categories)) {
        $categories[] = $notice['category'];
    }
}

$total_notices = count($notices);
$new_notices = count(array_filter($notices, function($n) { return $n['is_new']; }));

include 'includes/header.php';
?>

<!-- Hero Section for Notices -->
<section class="hero-section py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">College Notice Board</h1>
                <p class="lead mb-4">Stay updated with all important announcements, circulars, and official notifications from <?php echo SITE_NAME; ?>. Check regularly for the latest updates.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#noticesGrid" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-bell me-2"></i> View Notices
                    </a>
                    <a href="#filterButtons" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-filter me-2"></i> Filter Notices
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-3">
    <!-- Header -->
    <div class="header-section">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    <div class="logo-circle me-3">UG</div>
                    <div>
                        <h1 class="h4 fw-bold mb-1">College Notice Board</h1>
                        <p class="text-muted mb-0">Stay updated with all important announcements</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="stats-card">
                            <div class="stat-number"><?php echo $total_notices; ?></div>
                            <div class="stat-label">Total Notices</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stats-card">
                            <div class="stat-number text-danger"><?php echo $new_notices; ?></div>
                            <div class="stat-label">New Notices</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
            <h6 class="mb-0 fw-semibold text-dark"><i class="bi bi-filter me-2"></i>Filter by Category</h6>
            <span class="text-muted small"><?php echo count($categories); ?> categories available</span>
        </div>
        <div class="d-flex flex-wrap" id="filterButtons">
            <button type="button" class="filter-btn active" data-category="all">All</button>
            <?php foreach ($categories as $category): ?>
            <button type="button" class="filter-btn" data-category="<?php echo $category; ?>"><?php echo ucfirst($category); ?></button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Notices Grid -->
    <div class="row g-3" id="noticesGrid">
        <?php if (!empty($notices)): ?>
            <?php foreach ($notices as $notice): 
                $date = strtotime($notice['date']);
                $month = date('M', $date);
                $day = date('d', $date);
                $year = date('Y', $date);
            ?>
            <div class="col-12 col-md-6 col-lg-4 notice-item" data-category="<?php echo $notice['category']; ?>">
                <div class="notice-card">
                    <?php if($notice['is_new']): ?>
                        <div class="new-badge">NEW</div>
                    <?php endif; ?>
                    
                    <div class="badges-container">
                        <span class="category-tag category-<?php echo strtolower($notice['category']); ?>">
                            <?php echo strtoupper($notice['category']); ?>
                        </span>
                        <?php if($notice['has_document']): ?>
                            <div class="document-badge <?php 
                                echo $notice['document_type'] == 'pdf' ? 'pdf-badge' : 
                                    (in_array($notice['document_type'], ['doc', 'docx']) ? 'doc-badge' : 'other-badge'); 
                            ?>" data-id="<?php echo $notice['id']; ?>">
                                <i class="bi bi-file-<?php 
                                    echo $notice['document_type'] == 'pdf' ? 'pdf' : 
                                        (in_array($notice['document_type'], ['doc', 'docx']) ? 'word' : 'earmark'); 
                                ?>-fill"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-body">
                        <h6 class="card-title <?php echo $notice['has_document'] ? 'has-document' : ''; ?>" 
                            data-id="<?php echo $notice['id']; ?>">
                            <?php echo htmlspecialchars($notice['title']); ?>
                        </h6>
                    </div>
                    
                    <div class="card-footer">
                        <div class="publisher">
                            <i class="bi bi-person-circle me-1"></i>
                            <strong><?php echo $notice['published_by']; ?></strong>
                        </div>
                        <div class="date-compact">
                            <span class="month"><?php echo $month; ?></span>
                            <span class="day"><?php echo $day; ?></span>
                            <span class="year"><?php echo $year; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No notices available at the moment.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <nav aria-label="Notice pagination" class="mt-4">
        <ul class="pagination justify-content-center" id="pagination">
            <li class="page-item disabled">
                <a class="page-link" href="#" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item">
                <a class="page-link" href="#" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- No Results -->
    <div id="noResults" class="text-center py-5" style="display: none;">
        <i class="bi bi-exclamation-circle display-1 text-muted"></i>
        <h3 class="mt-3">No notices found</h3>
        <p class="text-muted">Try adjusting your filter criteria</p>
    </div>

    <!-- Back to Home Button -->
    <div class="text-center mt-5">
        <a href="index.php" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left me-2"></i>Back to Home
        </a>
    </div>
</div>

<!-- Simple JavaScript for Filtering -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const noticeItems = document.querySelectorAll('.notice-item');
    const noResults = document.getElementById('noResults');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const category = this.dataset.category;
            let visibleCount = 0;
            
            noticeItems.forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            if (noResults) {
                noResults.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        });
    });
});
</script>

<!-- Back to Top Button -->
<button id="backToTop" class="back-to-top">
    <i class="bi bi-arrow-up"></i>
</button>

<?php include 'includes/footer.php'; ?>