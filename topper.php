<?php
// topper.php
require_once 'includes/config.php';

$pageTitle = "Toppers List - " . SITE_NAME;
$extraCSS = ['topper.css'];
$extraJS = ['topper.js'];

// Get all toppers grouped by department
$toppersData = getAllToppersGrouped();

include 'includes/header.php';
?>

<div class="page-container">
    <h1 class="section-title text-center mb-5">Academic Toppers</h1>
    <p class="text-center mb-5">Congratulations to our top performers across all departments</p>
    
    <!-- responsive grid for all 6 departments -->
    <div class="department-grid">
        <?php if (!empty($toppersData)): ?>
            <?php foreach ($toppersData as $slug => $data): ?>
            <div class="card">
                <h3 class="branch-title">
                    <i class="bi <?php echo $data['department']['icon'] ?? 'bi-building'; ?>"></i>
                    <?php echo $data['department']['name']; ?>
                </h3>
                <div class="table-responsive">
                    <table class="topper-table">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Name</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['toppers'] as $index => $topper): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo $topper['name']; ?></td>
                                <td><?php echo $topper['percentage']; ?>%</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Default toppers if none in database -->
            <!-- Mechanical Engineering -->
            <div class="card">
                <h3 class="branch-title">🔧 Mechanical Engg.</h3>
                <div class="table-responsive">
                    <table class="topper-table">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Name</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>1</td><td>VIMAL RAJPUT</td><td>85.18%</td></tr>
                            <tr><td>2</td><td>GARVIT KHATI</td><td>83.18%</td></tr>
                            <tr><td>3</td><td>YASH SAINI</td><td>78.36%</td></tr>
                            <tr><td>4</td><td>DHEERESH GUPTA</td><td>77.34%</td></tr>
                            <tr><td>5</td><td>NEERAJ ATWAL</td><td>76.91%</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Electrical Engineering -->
            <div class="card">
                <h3 class="branch-title">⚡ Electrical Engg.</h3>
                <div class="table-responsive">
                    <table class="topper-table">
                        <thead>
                            <tr><th>Rank</th><th>Name</th><th>Percentage</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>1</td><td>DIVYANSHU KUMAR</td><td>88.83%</td></tr>
                            <tr><td>2</td><td>SHIV KUMAR</td><td>88.34%</td></tr>
                            <tr><td>3</td><td>MEENAKSHEE BISHT</td><td>88.17%</td></tr>
                            <tr><td>4</td><td>MOHIT PATHAK</td><td>84.86%</td></tr>
                            <tr><td>5</td><td>PANKAJ LOHANI</td><td>84.62%</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Civil Engineering -->
            <div class="card">
                <h3 class="branch-title">🏗️ Civil Engg.</h3>
                <div class="table-responsive">
                    <table class="topper-table">
                        <thead>
                            <tr><th>Rank</th><th>Name</th><th>Percentage</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>1</td><td>MAYANK KANYAL</td><td>85.94%</td></tr>
                            <tr><td>2</td><td>DHRUV VERMA</td><td>82.38%</td></tr>
                            <tr><td>3</td><td>RAHUL BADHANI</td><td>77.68%</td></tr>
                            <tr><td>4</td><td>KARAN KUMAR</td><td>77.38%</td></tr>
                            <tr><td>5</td><td>RAHUL KUMAR</td><td>77.29%</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pharmacy -->
            <div class="card">
                <h3 class="branch-title">💊 Pharmacy</h3>
                <div class="table-responsive">
                    <table class="topper-table">
                        <thead>
                            <tr><th>Rank</th><th>Name</th><th>Percentage</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>1</td><td>SUNITA GOSWAMI</td><td>87.30%</td></tr>
                            <tr><td>2</td><td>ANJALI</td><td>83.30%</td></tr>
                            <tr><td>3</td><td>POOJA ARYA</td><td>82.30%</td></tr>
                            <tr><td>4</td><td>PRASHANT PATHAK</td><td>81.80%</td></tr>
                            <tr><td>5</td><td>JIYA ARYA</td><td>80.90%</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Information Technology -->
            <div class="card">
                <h3 class="branch-title">💻 I.T</h3>
                <div class="table-responsive">
                    <table class="topper-table">
                        <thead>
                            <tr><th>Rank</th><th>Name</th><th>Percentage</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>1</td><td>ANKIT SINGH NEGI</td><td>90.89%</td></tr>
                            <tr><td>2</td><td>DEEPAK CHANDRA BAHUGUNA</td><td>88.74%</td></tr>
                            <tr><td>3</td><td>GIRISH CHANDRA THUWAL</td><td>87.20%</td></tr>
                            <tr><td>4</td><td>PRANITA BISHT</td><td>85.16%</td></tr>
                            <tr><td>5</td><td>GOPAL PANDEY</td><td>81.28%</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Electronics Engineering -->
            <div class="card">
                <h3 class="branch-title">📡 Electronics Engg.</h3>
                <div class="table-responsive">
                    <table class="topper-table">
                        <thead>
                            <tr><th>Rank</th><th>Name</th><th>Percentage</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>1</td><td>RAJNI NAYAL</td><td>90.02%</td></tr>
                            <tr><td>2</td><td>CHANDNI GAUR</td><td>88.55%</td></tr>
                            <tr><td>3</td><td>ANJALI GOSWAMI</td><td>82.75%</td></tr>
                            <tr><td>4</td><td>VIJAY JALAL</td><td>82.61%</td></tr>
                            <tr><td>5</td><td>SAHIL LATWAL</td><td>80.80%</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div> <!-- end department grid -->
</div>

<?php include 'includes/footer.php'; ?>