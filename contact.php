<?php
// contact.php
require_once 'includes/config.php';

$pageTitle = "Contact Us - " . SITE_NAME;
$extraCSS = ['contact.css'];
$extraJS = ['contact.js', 'bot.js'];

// Get settings
$settings = getSettings();

include 'includes/header.php';
?>

<!-- Main Section starts -->
<main>
    <!-- Hero Section - Matching About Page -->
    <section class="contact-hero">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4 fw-bold mb-4">Contact Us</h1>
                    <p class="lead mb-0">Get in touch with <?php echo SITE_NAME; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Information Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title text-center">Get In Touch</h2>
                    <p class="lead">We're here to help and answer any questions you might have</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="contact-info-card h-100">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Our Location</h4>
                        <p><?php echo SITE_NAME; ?><br>Mallital, Nainital<br>Uttarakhand, India - 263002</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="contact-info-card h-100">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h4>Phone Number</h4>
                        <p>+91 5942 236 644</p>
                        <p>+91 94129 12345</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="contact-info-card h-100">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email Address</h4>
                        <p>principal@ugipnainital.ac.in</p>
                        <p>info@ugipnainital.ac.in</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Media Section -->
    <section class="social-media-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="text-white mb-3">Connect With Us</h2>
                    <p class="lead text-white">Follow us on social media for updates and announcements</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4 col-sm-6">
                    <div class="social-media-card facebook-card">
                        <div class="social-icon">
                            <i class="fab fa-facebook"></i>
                        </div>
                        <h4>Facebook</h4>
                        <p>Follow our Facebook page for regular updates, events, and news from the institute.</p>
                        <a href="<?php echo $settings['facebook_url'] ?? 'https://www.facebook.com/share/1KJ6XJQ46p/'; ?>" class="social-btn">Follow Us</a>
                    </div>
                </div>
                
                <div class="col-md-4 col-sm-6">
                    <div class="social-media-card twitter-card">
                        <div class="social-icon">
                            <i class="fab fa-twitter"></i>
                        </div>
                        <h4>Twitter</h4>
                        <p>Get quick updates, announcements, and engage with us on Twitter.</p>
                        <a href="<?php echo $settings['twitter_url'] ?? 'https://x.com/GNainital88287/status/1970092379228065815'; ?>" class="social-btn">Follow Us</a>
                    </div>
                </div>
                
                <div class="col-md-4 col-sm-6">
                    <div class="social-media-card instagram-card">
                        <div class="social-icon">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <h4>Instagram</h4>
                        <p>See campus life, events, and student activities through our Instagram feed.</p>
                        <a href="<?php echo $settings['instagram_url'] ?? 'https://www.instagram.com/gpnainital_1975/'; ?>" class="social-btn">Follow Us</a>
                    </div>
                </div>
                
                <div class="col-md-4 col-sm-6">
                    <div class="social-media-card linkedin-card">
                        <div class="social-icon">
                            <i class="fab fa-linkedin"></i>
                        </div>
                        <h4>LinkedIn</h4>
                        <p>Connect with our alumni network and stay updated with professional opportunities.</p>
                        <a href="<?php echo $settings['linkedin_url'] ?? 'http://www.linkedin.com/in/goverment-polytechnic-nainital-07b032385'; ?>" class="social-btn">Follow Us</a>
                    </div>
                </div>
                
                <div class="col-md-4 col-sm-6">
                    <div class="social-media-card youtube-card">
                        <div class="social-icon">
                            <i class="fab fa-youtube"></i>
                        </div>
                        <h4>YouTube</h4>
                        <p>Watch our events, seminars, and campus activities on our YouTube channel.</p>
                        <a href="<?php echo $settings['youtube_url'] ?? 'https://youtube.com/@govermentpolytechnicnainital?si=LpetDWfnjCnWO7Wh'; ?>" class="social-btn">Subscribe</a>
                    </div>
                </div>
                
                <div class="col-md-4 col-sm-6">
                    <div class="social-media-card whatsapp-card">
                        <div class="social-icon">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <h4>WhatsApp</h4>
                        <p>Join our WhatsApp group for quick alerts and important announcements.</p>
                        <a href="<?php echo $settings['whatsapp_url'] ?? '#'; ?>" class="social-btn">Join Group</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card contact-form h-100">
                        <div class="card-body p-4">
                            <h3 class="section-title mb-4">Send Us a Message</h3>
                            <form id="contactForm" action="#" method="POST">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="firstName" class="form-label">First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="firstName" name="first_name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="lastName" name="last_name" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone">
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                    <select class="form-select" id="subject" name="subject" required>
                                        <option value="" selected disabled>Select a subject</option>
                                        <option value="admission">Admission Inquiry</option>
                                        <option value="course">Course Information</option>
                                        <option value="placement">Placement</option>
                                        <option value="general">General Inquiry</option>
                                        <option value="feedback">Feedback</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary px-4 py-2">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section - Placed between contact form and footer -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title text-center">Our Location</h2>
                    <p class="lead">Find us easily with the map and directions below</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3453.658560915724!2d79.45681531511478!3d29.389881981883463!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39a00a5a0a5a5a5a%3A0x5a5a5a5a5a5a5a5a!2sUTTARAKHAND%20GOVERNMENT%20INSTITUTE%20OF%20POLYTECHNIC%20%2C%20NAINITAL(UGIP)!5e0!3m2!1sen!2sin!4v1634567890123!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" title="<?php echo SITE_NAME; ?> Location"></iframe>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="mb-3">How to Reach</h4>
                            
                            <div class="travel-direction">
                                <h5><i class="fas fa-bus me-2"></i> By Bus</h5>
                                <p class="mb-0">Nainital is well connected by bus services from major cities. The college is located in Tallital, near the bus stand.</p>
                            </div>
                            
                            <div class="travel-direction">
                                <h5><i class="fas fa-train me-2"></i> By Train</h5>
                                <p class="mb-0">The nearest railway station is Kathgodam (KGM), which is about 35 km from Nainital. From there, you can take a taxi or bus.</p>
                            </div>
                            
                            <div class="travel-direction">
                                <h5><i class="fas fa-plane me-2"></i> By Air</h5>
                                <p class="mb-0">The nearest airport is Pantnagar Airport (PGH), approximately 65 km from Nainital. Taxis are available from the airport.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </button>
</main>
<!-- main Section ends -->

<?php include 'includes/footer.php'; ?>