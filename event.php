<?php
// event.php
require_once 'includes/config.php';

$pageTitle = "Events - " . SITE_NAME;
$extraCSS = ['event.css', 'style.css'];
$extraJS = ['event.js', 'script.js'];

// Get single event if ID provided
if (isset($_GET['id'])) {
    $event = getEventById($_GET['id']);
    if ($event) {
        $pageTitle = $event['title'] . ' - Events';
    }
}

// Get all events
$events = getAllEvents();
$upcoming_events = count(array_filter($events, function($e) { return $e['status'] == 'upcoming'; }));
$featured_events = count(array_filter($events, function($e) { return $e['is_featured']; }));

include 'includes/header.php';
?>

<!-- Main Content -->
<main class="container py-5" id="events">
    <!-- Hero Section -->
    <section class="hero-section py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">Campus Events</h1>
                    <p class="lead mb-4">Discover workshops, seminars, cultural festivals, and technical competitions at <?php echo SITE_NAME; ?>. Stay updated with all campus activities.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#events" class="btn btn-light btn-lg px-4">
                            <i class="bi bi-calendar-event me-2"></i> View Events
                        </a>
                        <a href="#filters" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-filter me-2"></i> Filter Events
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 mt-4 mt-lg-0 text-center">
                    <div class="stats-card p-4 rounded bg-white bg-opacity-25">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="stat-value text-white" id="totalEvents"><?php echo count($events); ?></div>
                                <div class="stat-label text-white">Total</div>
                            </div>
                            <div class="col-4">
                                <div class="stat-value text-white" id="upcomingEvents"><?php echo $upcoming_events; ?></div>
                                <div class="stat-label text-white">Upcoming</div>
                            </div>
                            <div class="col-4">
                                <div class="stat-value text-white" id="featuredEvents"><?php echo $featured_events; ?></div>
                                <div class="stat-label text-white">Featured</div>
                            </div>
                        </div>
                        <div class="mt-3 text-white-50 small">
                            <i class="bi bi-info-circle me-1"></i>
                            Last updated: <span id="lastUpdated"><?php echo date('d M Y'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Filters -->
    <div class="filters-section mb-5" id="filters">
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="filter-group">
                    <label class="filter-label"><i class="bi bi-filter-circle me-1"></i> Status</label>
                    <select id="statusFilter" class="form-select">
                        <option value="all">All Status</option>
                        <option value="upcoming">Upcoming</option>
                        <option value="ongoing">Ongoing</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="filter-group">
                    <label class="filter-label"><i class="bi bi-tag me-1"></i> Type</label>
                    <select id="tagFilter" class="form-select">
                        <option value="all">All Types</option>
                        <option value="Sports">Sports</option>
                        <option value="Academic">Academic</option>
                        <option value="Cultural">Cultural</option>
                        <option value="Workshop">Workshop</option>
                        <option value="Seminar">Seminar</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="filter-group">
                    <label class="filter-label"><i class="bi bi-sort-down me-1"></i> Sort By</label>
                    <select id="sortFilter" class="form-select">
                        <option value="date-desc">Newest First</option>
                        <option value="date-asc">Oldest First</option>
                        <option value="title-asc">Title (A-Z)</option>
                        <option value="featured">Featured First</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="filter-group">
                    <label class="filter-label"><i class="bi bi-search me-1"></i> Search</label>
                    <input type="text" id="searchFilter" class="form-control" placeholder="Search events...">
                </div>
            </div>
        </div>
        <div class="mt-3 d-flex justify-content-between align-items-center">
            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Showing <span id="showingCount"><?php echo count($events); ?></span> events
            </small>
            <button class="btn btn-outline-primary btn-sm" id="resetFilters">
                <i class="bi bi-arrow-clockwise me-1"></i> Reset
            </button>
        </div>
    </div>

    <!-- Loading State -->
    <div id="loadingState" class="text-center py-5" style="display: none;">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="mt-3 text-muted">Loading events...</p>
    </div>

    <!-- Events Container -->
    <div class="row g-4" id="eventsContainer">
        <?php if (!empty($events)): ?>
            <?php foreach ($events as $event): ?>
            <?php 
                // Default values set karo
                $event_id = isset($event['id']) ? $event['id'] : rand(1000, 9999);
                $event_title = isset($event['title']) ? $event['title'] : 'Untitled Event';
                $event_status = isset($event['status']) ? $event['status'] : 'upcoming';
                $event_tag = isset($event['tag']) ? $event['tag'] : (isset($event['category']) ? $event['category'] : 'Academic');
                $event_date = isset($event['event_date']) ? $event['event_date'] : (isset($event['date']) ? $event['date'] : date('Y-m-d'));
                $event_time = isset($event['time']) ? $event['time'] : '10:00 AM';
                $event_venue = isset($event['venue']) ? $event['venue'] : 'TBA';
                $event_description = isset($event['description']) ? $event['description'] : 'No description available.';
                $event_short_desc = isset($event['short_description']) ? $event['short_description'] : substr($event_description, 0, 100) . '...';
                $event_image = isset($event['main_image']) ? $event['main_image'] : (isset($event['image']) ? $event['image'] : 'assets/images/event-placeholder.jpg');
                $event_featured = isset($event['is_featured']) ? $event['is_featured'] : false;
                
                // Format date
                $formatted_date = date('d M Y', strtotime($event_date));
                
                // Status class
                $status_class = '';
                if($event_status == 'upcoming') $status_class = 'bg-success';
                elseif($event_status == 'ongoing') $status_class = 'bg-warning';
                elseif($event_status == 'completed') $status_class = 'bg-secondary';
            ?>
            <div class="col-md-6 col-lg-4 event-item" 
                 data-status="<?php echo $event_status; ?>" 
                 data-tag="<?php echo $event_tag; ?>"
                 data-title="<?php echo strtolower($event_title); ?>">
                <div class="event-card h-100 shadow-sm rounded hover-animate <?php echo $event_featured ? 'featured' : ''; ?>" data-id="<?php echo $event_id; ?>">
                    <div class="card-img-container position-relative">
                        <img src="<?php echo $event_image; ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($event_title); ?>"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='assets/images/event-placeholder.jpg'">
                        <?php if($event_featured): ?>
                            <span class="position-absolute top-0 end-0 m-2 badge bg-warning">Featured</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge <?php echo $status_class; ?>"><?php echo ucfirst($event_status); ?></span>
                            <span class="badge bg-light text-dark"><?php echo $event_tag; ?></span>
                        </div>
                        
                        <h5 class="card-title fw-bold mb-2"><?php echo htmlspecialchars($event_title); ?></h5>
                        
                        <p class="card-text text-muted small">
                            <?php echo htmlspecialchars($event_short_desc); ?>
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small><i class="bi bi-calendar"></i> <?php echo $formatted_date; ?></small>
                            <small><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event_venue); ?></small>
                        </div>
                        
                        <?php if(isset($event['documents']) && count($event['documents']) > 0): ?>
                            <div class="document-icon mt-2 text-end" title="View documents">
                                <i class="bi bi-file-earmark-text"></i>
                                <span class="document-count badge bg-primary"><?php echo count($event['documents']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-footer bg-transparent">
                        <button class="btn btn-outline-primary w-100 view-event" data-id="<?php echo $event_id; ?>">
                            <i class="bi bi-eye me-1"></i> View Details
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-calendar-x display-1 text-muted"></i>
                <h3 class="mt-3">No events found</h3>
                <p class="text-muted">There are no upcoming events at the moment. Please check back later.</p>
                <a href="index.php" class="btn btn-primary mt-3">
                    <i class="bi bi-house me-2"></i> Back to Home
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- No Results -->
    <div id="noResults" class="text-center py-5" style="display: none;">
        <i class="bi bi-calendar-x display-1 text-muted"></i>
        <h3 class="mt-3">No events found</h3>
        <p class="text-muted">Try adjusting your filter criteria</p>
        <button class="btn btn-primary" onclick="resetAllFilters()">
            <i class="bi bi-arrow-clockwise me-2"></i> Reset Filters
        </button>
    </div>

    <!-- Event Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="modal-image-container mb-3">
                                <img id="modalMainImage" class="img-fluid rounded" src="" alt="Event Image">
                            </div>
                            <div class="modal-meta mb-3">
                                <span class="badge bg-primary me-2" id="modalStatus"></span>
                                <span class="badge bg-success me-2" id="modalTag"></span>
                                <span class="badge bg-secondary" id="modalDate"></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h6 class="fw-bold">Description</h6>
                                <p id="modalDescription" class="text-muted"></p>
                            </div>
                            <div class="details-grid mb-4">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Time</small>
                                        <strong id="modalTime"></strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Venue</small>
                                        <strong id="modalVenue"></strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Organizer</small>
                                        <strong id="modalOrganizer"></strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Entry Fee</small>
                                        <strong id="modalFee"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="documents-section" id="documentsSection">
                                <h6 class="fw-bold mb-3"><i class="bi bi-files me-2"></i> Event Documents</h6>
                                <div id="modalDocuments"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="modalActionBtn">Register Now</button>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// Event data for modal
const eventsData = <?php echo json_encode($events); ?>;

document.addEventListener('DOMContentLoaded', function() {
    console.log('Events Data Loaded:', eventsData);
    console.log('Total Events:', eventsData.length);
    
    // ===== FILTER FUNCTIONALITY =====
    const statusFilter = document.getElementById('statusFilter');
    const tagFilter = document.getElementById('tagFilter');
    const searchFilter = document.getElementById('searchFilter');
    const sortFilter = document.getElementById('sortFilter');
    const resetBtn = document.getElementById('resetFilters');
    const eventItems = document.querySelectorAll('.event-item');
    const noResults = document.getElementById('noResults');
    const showingCount = document.getElementById('showingCount');
    const loadingState = document.getElementById('loadingState');
    
    // Hide loading state
    if (loadingState) {
        loadingState.style.display = 'none';
    }
    
    function filterEvents() {
        const status = statusFilter ? statusFilter.value : 'all';
        const tag = tagFilter ? tagFilter.value : 'all';
        const search = searchFilter ? searchFilter.value.toLowerCase() : '';
        
        let visibleCount = 0;
        
        eventItems.forEach(item => {
            const itemStatus = item.dataset.status;
            const itemTag = item.dataset.tag;
            const itemTitle = item.querySelector('.card-title')?.textContent.toLowerCase() || '';
            const itemDesc = item.querySelector('.card-text')?.textContent.toLowerCase() || '';
            
            const statusMatch = status === 'all' || itemStatus === status;
            const tagMatch = tag === 'all' || itemTag === tag;
            const searchMatch = search === '' || itemTitle.includes(search) || itemDesc.includes(search);
            
            if (statusMatch && tagMatch && searchMatch) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        
        if(showingCount) showingCount.textContent = visibleCount;
        if(noResults) noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }
    
    // Sort function
    function sortEvents() {
        const sortBy = sortFilter ? sortFilter.value : 'date-desc';
        const container = document.getElementById('eventsContainer');
        const items = Array.from(eventItems);
        
        items.sort((a, b) => {
            const aDate = a.querySelector('.event-card')?.getAttribute('data-date') || a.querySelector('.bi-calendar')?.nextSibling?.textContent || '';
            const bDate = b.querySelector('.event-card')?.getAttribute('data-date') || b.querySelector('.bi-calendar')?.nextSibling?.textContent || '';
            const aTitle = a.querySelector('.card-title')?.textContent || '';
            const bTitle = b.querySelector('.card-title')?.textContent || '';
            const aFeatured = a.querySelector('.featured') ? 1 : 0;
            const bFeatured = b.querySelector('.featured') ? 1 : 0;
            
            if (sortBy === 'date-desc') {
                return new Date(bDate) - new Date(aDate);
            } else if (sortBy === 'date-asc') {
                return new Date(aDate) - new Date(bDate);
            } else if (sortBy === 'title-asc') {
                return aTitle.localeCompare(bTitle);
            } else if (sortBy === 'featured') {
                return bFeatured - aFeatured;
            }
            return 0;
        });
        
        // Reorder in DOM
        items.forEach(item => container.appendChild(item));
    }
    
    // Add event listeners
    if(statusFilter) statusFilter.addEventListener('change', filterEvents);
    if(tagFilter) tagFilter.addEventListener('change', filterEvents);
    if(searchFilter) searchFilter.addEventListener('input', filterEvents);
    if(sortFilter) sortFilter.addEventListener('change', function() {
        sortEvents();
        filterEvents();
    });
    
    // Reset filters
    if(resetBtn) {
        resetBtn.addEventListener('click', function() {
            if(statusFilter) statusFilter.value = 'all';
            if(tagFilter) tagFilter.value = 'all';
            if(sortFilter) sortFilter.value = 'date-desc';
            if(searchFilter) searchFilter.value = '';
            sortEvents();
            filterEvents();
        });
    }
    
    // Global reset function for no results button
    window.resetAllFilters = function() {
        if(statusFilter) statusFilter.value = 'all';
        if(tagFilter) tagFilter.value = 'all';
        if(sortFilter) sortFilter.value = 'date-desc';
        if(searchFilter) searchFilter.value = '';
        sortEvents();
        filterEvents();
    };
    
    // ===== MODAL FUNCTIONALITY =====
    const viewButtons = document.querySelectorAll('.view-event');
    
    viewButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const id = this.dataset.id;
            const event = eventsData.find(e => e.id == id);
            
            if (event) {
                // Set modal content
                document.getElementById('modalTitle').textContent = event.title || 'Event Details';
                document.getElementById('modalMainImage').src = event.main_image || event.image || 'assets/images/event-placeholder.jpg';
                document.getElementById('modalDescription').textContent = event.description || 'No description available.';
                document.getElementById('modalTime').textContent = event.time || 'TBA';
                document.getElementById('modalVenue').textContent = event.venue || 'TBA';
                document.getElementById('modalOrganizer').textContent = event.organizer || 'TBA';
                document.getElementById('modalFee').textContent = event.entry_fee || 'Free';
                
                // Format date
                if (event.event_date) {
                    const date = new Date(event.event_date);
                    document.getElementById('modalDate').textContent = date.toLocaleDateString('en-US', { 
                        day: 'numeric', month: 'short', year: 'numeric' 
                    });
                } else if (event.date) {
                    const date = new Date(event.date);
                    document.getElementById('modalDate').textContent = date.toLocaleDateString('en-US', { 
                        day: 'numeric', month: 'short', year: 'numeric' 
                    });
                } else {
                    document.getElementById('modalDate').textContent = 'TBA';
                }
                
                // Status badge
                const status = event.status || 'upcoming';
                const statusBadge = document.getElementById('modalStatus');
                statusBadge.textContent = status;
                statusBadge.className = `badge bg-${status === 'upcoming' ? 'primary' : status === 'ongoing' ? 'success' : 'secondary'} me-2`;
                
                // Tag
                document.getElementById('modalTag').textContent = event.tag || event.category || 'Academic';
                
                // Documents
                const documentsSection = document.getElementById('documentsSection');
                const modalDocuments = document.getElementById('modalDocuments');
                
                if (event.documents && event.documents.length > 0) {
                    documentsSection.style.display = 'block';
                    modalDocuments.innerHTML = event.documents.map(doc => `
                        <div class="document-item d-flex justify-content-between align-items-center p-2 border-bottom">
                            <div>
                                <i class="bi bi-file-earmark-text me-2"></i>
                                <span>${doc.name}</span>
                                <small class="text-muted ms-2">(${doc.size})</small>
                            </div>
                            <button class="btn btn-sm btn-outline-primary" onclick="alert('Download: ${doc.name}')">
                                <i class="bi bi-download"></i>
                            </button>
                        </div>
                    `).join('');
                } else {
                    documentsSection.style.display = 'none';
                }
                
                // Action button
                const actionBtn = document.getElementById('modalActionBtn');
                if (event.status === 'upcoming' && event.registration_link) {
                    actionBtn.textContent = 'Register Now';
                    actionBtn.onclick = () => window.open(event.registration_link, '_blank');
                } else if (event.status === 'ongoing') {
                    actionBtn.textContent = 'Join Now';
                    actionBtn.onclick = () => alert(`Event ongoing at: ${event.venue}`);
                } else {
                    actionBtn.textContent = 'Close';
                    actionBtn.onclick = () => bootstrap.Modal.getInstance(document.getElementById('eventModal')).hide();
                }
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('eventModal'));
                modal.show();
            }
        });
    });
    
    // Make entire card clickable (optional)
    document.querySelectorAll('.event-card').forEach(card => {
        card.addEventListener('click', function(e) {
            if (!e.target.closest('.btn-outline-primary') && !e.target.closest('.document-icon')) {
                const viewBtn = this.querySelector('.view-event');
                if (viewBtn) viewBtn.click();
            }
        });
    });
    
    // Initial filter and sort
    filterEvents();
    sortEvents();
});
</script>

<!-- Back to Top Button -->
<button id="backToTop" class="back-to-top">
    <i class="bi bi-arrow-up"></i>
</button>

<?php include 'includes/footer.php'; ?>