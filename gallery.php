<?php
// gallery.php
require_once 'includes/config.php';

$pageTitle = "Gallery - " . SITE_NAME;
$extraCSS = ['gallery.css'];
$extraJS = ['gallery.js'];

// Get gallery images
$images = getGalleryImages();

include 'includes/header.php';
?>

<!-- Main Section starts -->
<main>
    <!-- Gallery Hero Section -->
    <section class="gallery-hero position-relative py-5" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/images/gallery-hero.jpg') center/cover;">
        <div class="container text-center text-white py-5">
            <h1 class="display-4 fw-bold mb-3" data-aos="fade-up">Our Gallery</h1>
            <p class="lead mb-4" data-aos="fade-up" data-aos-delay="200">Explore the vibrant life at <?php echo SITE_NAME; ?> through our collection of photos and videos</p>
            <div class="d-flex flex-wrap justify-content-center gap-3" data-aos="fade-up" data-aos-delay="400">
                <a href="#photo-gallery" class="btn btn-primary btn-lg">
                    <i class="bi bi-images me-2"></i> View Photos
                </a>
                <a href="#video-gallery" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-play-circle me-2"></i> Watch Videos
                </a>
            </div>
        </div>
    </section>

    <!-- Photo Gallery Section -->
    <section class="gallery-section section-padding" id="photo-gallery">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title" data-aos="fade-up">Photo Gallery</h2>
                    <p class="lead" data-aos="fade-up" data-aos-delay="200">Capturing moments from campus life, events, and achievements</p>
                </div>
            </div>

            <!-- Gallery Filter -->
            <div class="row">
                <div class="col-12">
                    <div class="gallery-filter text-center" data-aos="fade-up">
                        <button class="filter-btn active" data-filter="all">All</button>
                        <button class="filter-btn" data-filter="campus">Campus</button>
                        <button class="filter-btn" data-filter="events">Events</button>
                        <button class="filter-btn" data-filter="academics">Academics</button>
                        <button class="filter-btn" data-filter="sports">Sports</button>
                        <button class="filter-btn" data-filter="workshops">Workshops</button>
                        <button class="filter-btn" data-filter="placement">Placements</button>
                        <button class="filter-btn" data-filter="alumni">Alumni</button>
                    </div>
                </div>
            </div>

            <!-- Gallery Grid -->
            <div class="row" id="gallery-grid">
                <?php if (!empty($images)): ?>
                    <?php foreach ($images as $image): ?>
                    <div class="col-lg-4 col-md-6 gallery-item" data-category="<?php echo $image['category']; ?>">
                        <div class="gallery-img-container">
                            <img src="<?php echo $image['image_path']; ?>" alt="<?php echo $image['title']; ?>" class="gallery-img">
                            <div class="gallery-overlay">
                                <a href="<?php echo $image['image_path']; ?>" data-lightbox="gallery" data-title="<?php echo $image['title']; ?>" class="gallery-icon">
                                    <i class="bi bi-zoom-in"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title"><?php echo $image['title']; ?></h5>
                            <div class="gallery-category"><?php echo ucfirst($image['category']); ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default gallery images if none in database -->
                    <div class="col-lg-4 col-md-6 gallery-item" data-category="campus">
                        <div class="gallery-img-container">
                            <img src="assets/images/clgimg.JPG" alt="UGIP Main Building" class="gallery-img">
                            <div class="gallery-overlay">
                                <a href="assets/images/frontclg.JPG" data-lightbox="gallery" data-title="UGIP Main Building" class="gallery-icon">
                                    <i class="bi bi-zoom-in"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title">Main Building</h5>
                            <div class="gallery-category">Campus</div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 gallery-item" data-category="campus">
                        <div class="gallery-img-container">
                            <img src="assets/images/library1.JPG" alt="UGIP Library" class="gallery-img">
                            <div class="gallery-overlay">
                                <a href="assets/images/library2.JPG" data-lightbox="gallery" data-title="UGIP Library" class="gallery-icon">
                                    <i class="bi bi-zoom-in"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title">Central Library</h5>
                            <div class="gallery-category">Campus</div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 gallery-item" data-category="campus">
                        <div class="gallery-img-container">
                            <img src="assets/images/HOSTEL.jpg" alt="UGIP Hostel" class="gallery-img">
                            <div class="gallery-overlay">
                                <a href="assets/images/hostel2.jpeg" data-lightbox="gallery" data-title="UGIP Hostel" class="gallery-icon">
                                    <i class="bi bi-zoom-in"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title">Boys Hostel</h5>
                            <div class="gallery-category">Campus</div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 gallery-item" data-category="events">
                        <div class="gallery-img-container">
                            <img src="assets/images/mechanicalworkshop.JPG" alt="Workshop" class="gallery-img">
                            <div class="gallery-overlay">
                                <a href="assets/images/workshop.JPG" data-lightbox="gallery" data-title="Workshop" class="gallery-icon">
                                    <i class="bi bi-zoom-in"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title">Workshop</h5>
                            <div class="gallery-category">Events</div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 gallery-item" data-category="events">
                        <div class="gallery-img-container">
                            <img src="assets/images/freshers2.jpg" alt="Freshers Party" class="gallery-img">
                            <div class="gallery-overlay">
                                <a href="assets/images/freshers.jpg" data-lightbox="gallery" data-title="Freshers Party" class="gallery-icon">
                                    <i class="bi bi-zoom-in"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title">Freshers Welcome</h5>
                            <div class="gallery-category">Events</div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 gallery-item" data-category="academics">
                        <div class="gallery-img-container">
                            <img src="assets/images/interative room.JPG" alt="Classroom" class="gallery-img">
                            <div class="gallery-overlay">
                                <a href="assets/images/it lab 14.jpg" data-lightbox="gallery" data-title="Classroom" class="gallery-icon">
                                    <i class="bi bi-zoom-in"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title">IT Classroom</h5>
                            <div class="gallery-category">Academics</div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 gallery-item" data-category="academics">
                        <div class="gallery-img-container">
                            <img src="assets/images/electroniclab.jpg" alt="Electronics Lab" class="gallery-img">
                            <div class="gallery-overlay">
                                <a href="assets/images/electroniclab.jpg" data-lightbox="gallery" data-title="Electronics Lab" class="gallery-icon">
                                    <i class="bi bi-zoom-in"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title">Electronics Lab</h5>
                            <div class="gallery-category">Academics</div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Load More Button -->
            <div class="load-more-container">
                <button class="btn btn-outline-primary" id="loadMoreBtn">Load More Photos</button>
            </div>
        </div>
    </section>

    <!-- Video Gallery Section -->
    <section class="gallery-section section-padding" id="video-gallery" style="background-color: var(--bg-primary);">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title" data-aos="fade-up">Video Gallery</h2>
                    <p class="lead" data-aos="fade-up" data-aos-delay="200">
                        Watch highlights from our campus events, achievements, and student activities
                    </p>
                </div>
            </div>

            <div class="row">
                <!-- Video 1 -->
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up">
                    <div class="gallery-item">
                        <div class="gallery-img-container position-relative">
                            <a href="https://youtu.be/KnKzyMUmBQI?si=A4QilqhhpNg7_bym" target="_blank">
                                <img src="assets/images/volleyball court.JPG" alt="Volleyball Match" class="gallery-img">
                            </a>
                            <div class="video-icon">
                                <i class="bi bi-play-fill"></i>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title">Inter-College Volleyball Match</h5>
                            <div class="gallery-category">Sports</div>
                        </div>
                    </div>
                </div>

                <!-- Video 2 -->
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="gallery-item">
                        <div class="gallery-img-container position-relative">
                            <a href="https://youtu.be/glRuRsfjS7I?si=-PvXc6lZzHTyFfob" target="_blank">
                                <img src="assets/images/seminar pic 2.jpg" alt="Placement" class="gallery-img">
                            </a>
                            <div class="video-icon">
                                <i class="bi bi-play-fill"></i>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title">Campus Placement Highlights</h5>
                            <div class="gallery-category">Placements</div>
                        </div>
                    </div>
                </div>

                <!-- Video 3 -->
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="gallery-item">
                        <div class="gallery-img-container position-relative">
                            <a href="https://youtu.be/_1eIbQdk6dQ?si=L-G3AxQ8IXIjnzVz" target="_blank">
                                <img src="assets/images/CULTURAL.jpg" alt="Cultural" class="gallery-img">
                            </a>
                            <div class="video-icon">
                                <i class="bi bi-play-fill"></i>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title">Cultural Dance Performance</h5>
                            <div class="gallery-category">Cultural</div>
                        </div>
                    </div>
                </div>

                <!-- Video 4 -->
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="gallery-item">
                        <div class="gallery-img-container position-relative">
                            <a href="https://www.facebook.com/ddnewsuttarakhand/videos/795412586192146/" target="_blank">
                                <img src="assets/images/seminar pic 3.jpg" alt="DD News" class="gallery-img">
                            </a>
                            <div class="video-icon">
                                <i class="bi bi-play-fill"></i>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h5 class="gallery-title">DD News Uttarakhand Coverage</h5>
                            <div class="gallery-category">Media</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Back to Top Button -->
    <div class="back-to-top" id="backToTop">
        <i class="bi bi-arrow-up"></i>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            
            galleryItems.forEach(item => {
                if (filter === 'all' || item.dataset.category === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>