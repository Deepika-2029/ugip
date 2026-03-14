<?php
// hostel.php
require_once 'includes/config.php';

$pageTitle = "Hostel Facilities - " . SITE_NAME;
$extraCSS = ['hostel.css'];
$extraJS = ['hostel.js'];

include 'includes/header.php';
?>

<!-- Main Section starts -->
<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                    <li class="breadcrumb-item active text-light" aria-current="page">Hostel Facilities</li>
                </ol>
            </nav>
            <h1 class="display-4 fw-bold">Hostel Facilities</h1>
            <p class="lead">Safe, comfortable and conducive living environment for our students</p>
        </div>
    </section>

    <!-- Hostel Overview -->
    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-4">Comfortable Student Accommodation</h2>
                    <p class="lead"><?php echo SITE_NAME; ?> provides separate hostel facilities for boys and girls with all necessary amenities to ensure a comfortable stay for our students.</p>
                    <p>Our hostels are designed to provide a home-like environment where students can focus on their studies while enjoying a safe and secure living space. We believe that a comfortable living environment is essential for academic success.</p>
                    <div class="d-flex mt-4 flex-wrap">
                        <div class="me-4 mb-3">
                            <h3 class="text-primary">2</h3>
                            <p>Separate Hostels</p>
                        </div>
                        <div class="me-4 mb-3">
                            <h3 class="text-primary">200+</h3>
                            <p>Students Capacity</p>
                        </div>
                        <div class="mb-3">
                            <h3 class="text-primary">24/7</h3>
                            <p>Security & Support</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="assets/images/hostel2.jpeg" alt="Hostel Overview" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Boys Hostel Section -->
    <section class="section-padding boys-hostel bg-light-custom">
        <div class="container">
            <div class="boys-section">
                <h2 class="mb-4"><i class="bi bi-gender-male me-2"></i> Boys Hostel</h2>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card hostel-card">
                        <img src="assets/images/HOSTEL.jpg" class="hostel-img card-img-top" alt="Boys Hostel">
                        <div class="card-body">
                            <h3 class="card-title">Boys Hostel Facilities</h3>
                            <p class="card-text">Our boys hostel provides comfortable accommodation with all necessary facilities to ensure a productive academic environment.</p>
                            <ul class="facility-list">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Spacious rooms with attached bathrooms</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> High-speed internet connectivity</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> 24/7 water and electricity supply</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Common recreation room with TV</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Reading room and study area</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Indoor games facilities</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Laundry facilities</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> 24/7 security surveillance</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card hostel-card">
                        <div class="card-body">
                            <h3 class="card-title">Boys Hostel Rules & Regulations</h3>
                            <p class="card-text">To maintain discipline and ensure safety, all hostel residents are expected to follow these rules:</p>
                            <ul class="rule-list">
                                <li>Strict adherence to hostel timings (10:00 PM gate closing)</li>
                                <li>Visitors are allowed only during specified hours in common areas</li>
                                <li>No smoking, alcohol, or drugs permitted in hostel premises</li>
                                <li>Residents must maintain cleanliness in their rooms and common areas</li>
                                <li>Use of electrical appliances limited to approved devices only</li>
                                <li>Residents must inform warden before going out overnight</li>
                                <li>No loud music or disturbances during study hours (8:00 PM - 10:00 PM)</li>
                                <li>Damage to hostel property will be charged to the resident</li>
                            </ul>
                            
                            <div class="hostel-timings">
                                <h5><i class="bi bi-clock me-2"></i> Hostel Timings</h5>
                                <p class="mb-1">Morning: 5:30 AM (Opening)</p>
                                <p class="mb-0">Night: 10:00 PM (Closing)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Girls Hostel Section -->
    <section class="section-padding girls-hostel">
        <div class="container">
            <div class="girls-section">
                <h2 class="mb-4"><i class="bi bi-gender-female me-2"></i> Girls Hostel</h2>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card hostel-card">
                        <img src="assets/images/hostel2.jpeg" class="hostel-img card-img-top" alt="Girls Hostel">
                        <div class="card-body">
                            <h3 class="card-title">Girls Hostel Facilities</h3>
                            <p class="card-text">Our girls hostel offers a secure and comfortable living environment with special attention to safety and amenities.</p>
                            <ul class="facility-list">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Well-furnished rooms with attached bathrooms</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> High-speed Wi-Fi connectivity</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Round-the-clock water and power supply</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Common room with TV and entertainment facilities</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Dedicated study room with adequate lighting</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Indoor games and recreational facilities</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Laundry service available</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> 24/7 security with female wardens</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card hostel-card">
                        <div class="card-body">
                            <h3 class="card-title">Girls Hostel Rules & Regulations</h3>
                            <p class="card-text">To ensure safety and maintain discipline, all residents must adhere to these rules:</p>
                            <ul class="rule-list">
                                <li>Strict curfew timing of 8:00 PM for all residents</li>
                                <li>Visitors allowed only with prior permission in reception area</li>
                                <li>Complete prohibition of smoking, alcohol, and drugs</li>
                                <li>Residents must maintain cleanliness and hygiene</li>
                                <li>Use of electrical appliances restricted to approved items only</li>
                                <li>Overnight leave requires written permission from parents/guardians</li>
                                <li>Silence must be maintained during study hours (7:00 PM - 9:00 PM)</li>
                                <li>Any damage to property will be charged to the responsible resident</li>
                            </ul>
                            
                            <div class="hostel-timings">
                                <h5><i class="bi bi-clock me-2"></i> Hostel Timings</h5>
                                <p class="mb-1">Morning: 6:00 AM (Opening)</p>
                                <p class="mb-0">Night: 8:00 PM (Closing)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mess Facility Section -->
    <section class="section-padding mess-facility bg-light-custom">
        <div class="container">
            <h2 class="text-center mb-5">Mess & Dining Facilities</h2>
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h3 class="mb-4">Nutritious and Hygienic Food</h3>
                    <p class="lead">Our hostel mess provides balanced, nutritious meals prepared in a clean and hygienic environment.</p>
                    <p>The mess facility operates under strict quality control measures to ensure that students receive wholesome meals that cater to their nutritional needs. We maintain high standards of cleanliness and food safety.</p>
                    <div class="d-flex mt-4 flex-wrap">
                        <div class="me-4 mb-3">
                            <h4 class="text-primary">3</h4>
                            <p>Meals per Day</p>
                        </div>
                        <div class="me-4 mb-3">
                            <h4 class="text-primary">Vegetarian</h4>
                            <p>Food Options</p>
                        </div>
                        <div class="mb-3">
                            <h4 class="text-primary">Hygienic</h4>
                            <p>Kitchen Standards</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="assets/images/mess1.jpg" alt="Mess Facility" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Fee Structure -->
    <section class="section-padding">
        <div class="container">
            <h2 class="text-center mb-5">Hostel Fee Structure</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="pricing-card">
                        <h3>Boys Hostel</h3>
                        <div class="price">Approx ₹6,000/year</div>
                        <p>Inclusive of basic amenities and maintenance</p>
                        <ul class="facility-list">
                            <li><i class="bi bi-check text-success me-2"></i> Accommodation Charges</li>
                            <li><i class="bi bi-check text-success me-2"></i> Water & Electricity</li>
                            <li><i class="bi bi-check text-success me-2"></i> Internet Facility</li>
                            <li><i class="bi bi-check text-success me-2"></i> Maintenance Charges</li>
                            <li><i class="bi bi-check text-success me-2"></i> Mess Facilities</li>
                        </ul>
                        <a href="#" class="btn btn-primary mt-3">Apply for Hostel</a>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="pricing-card">
                        <h3>Girls Hostel</h3>
                        <div class="price">Approx ₹6,000/year</div>
                        <p>Inclusive of basic amenities and maintenance</p>
                        <ul class="facility-list">
                            <li><i class="bi bi-check text-success me-2"></i> Accommodation Charges</li>
                            <li><i class="bi bi-check text-success me-2"></i> Water & Electricity</li>
                            <li><i class="bi bi-check text-success me-2"></i> Internet Facility</li>
                            <li><i class="bi bi-check text-success me-2"></i> Maintenance Charges</li>
                            <li><i class="bi bi-check text-success me-2"></i> Mess Facilities</li>
                        </ul>
                        <a href="#" class="btn btn-primary mt-3">Apply for Hostel</a>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info mt-4">
                <h5><i class="bi bi-info-circle me-2"></i> Additional Information</h5>
                <p class="mb-0">Hostel fees can be paid in two installments. Security deposit of ₹5,000 (refundable) is required at the time of admission. Mess facilities are included in the hostel fees.</p>
            </div>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="section-padding bg-light-custom">
        <div class="container">
            <h2 class="text-center mb-5">Hostel Administration</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="contact-card">
                        <h4 class="mb-3"><i class="bi bi-person-badge me-2"></i> Boys Hostel Warden</h4>
                        <p><strong>Name:</strong> Mr. Kamal Pant</p>
                        <p><strong>Contact:</strong> +91 98765 43210</p>
                        <p><strong>Email:</strong> boyshostel@ugipnainital.ac.in</p>
                        <p><strong>Office Hours:</strong> 9:00 AM - 5:00 PM (Mon-Sat)</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="contact-card">
                        <h4 class="mb-3"><i class="bi bi-person-badge me-2"></i> Girls Hostel Warden</h4>
                        <p><strong>Name:</strong> Mrs. Ruchita Joshi</p>
                        <p><strong>Contact:</strong> +91 98765 43211</p>
                        <p><strong>Email:</strong> girlshostel@ugipnainital.ac.in</p>
                        <p><strong>Office Hours:</strong> 9:00 AM - 5:00 PM (Mon-Sat)</p>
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

<?php include 'includes/footer.php'; ?>