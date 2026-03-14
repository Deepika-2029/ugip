<?php
// project.php
require_once 'includes/config.php';

$pageTitle = "Student Projects - " . SITE_NAME;
$extraCSS = ['project.css'];
$extraJS = ['project.js'];

// Get projects from database
$projects = [];
$sql = "SELECT p.*, d.name as department_name, s.name as student_name 
        FROM projects p 
        LEFT JOIN departments d ON p.department_id = d.id 
        LEFT JOIN students s ON p.student_id = s.id 
        WHERE p.status = 'approved' 
        ORDER BY p.id DESC";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $projects[] = $row;
    }
}

include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo SITE_NAME; ?> - Student Projects showcase">
    <title><?php echo $pageTitle; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS Files -->
    <link rel="stylesheet" href="assets/css/project.css">
    
    <style>
        body {
            background: #f6f8fb;
            font-family: 'Poppins', sans-serif;
        }
        main {
            min-height: 100vh;
            padding: 40px 0;
        }
        .project-card {
            border-radius: 15px;
            border: none;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            height: 100%;
            background: white;
            display: flex;
            flex-direction: column;
        }
        .project-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .view-details-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            margin-top: auto;
        }
        .view-details-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .register-btn {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 500;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        .register-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        }
    </style>
</head>
<body>

<!-- Main Content -->
<main>
    <!-- STUDENT PROJECTS SECTION -->
    <section class="container py-4">
        <!-- Heading with Register Button -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-5">
            <div>
                <h1 class="fw-bold display-5">Student Projects</h1>
                <p class="text-muted fs-5">Click on View Details to see complete project information</p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="forms/project/project_form.php" class="btn btn-primary btn-lg register-btn">
                    <i class="bi bi-plus-circle me-2"></i>Register New Project
                </a>
            </div>
        </div>

        <!-- Projects Container -->
        <div class="row g-4" id="projectContainer">
            <?php if (!empty($projects)): ?>
                <?php foreach ($projects as $project): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <?php if ($project['image_path']): ?>
                        <img src="<?php echo $project['image_path']; ?>" class="project-img" alt="<?php echo $project['project_title']; ?>">
                        <?php else: ?>
                        <img src="assets/images/project-placeholder.jpg" class="project-img" alt="Project Image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $project['project_title']; ?></h5>
                            <p class="card-text text-muted small">
                                <i class="bi bi-person"></i> <?php echo $project['student_name']; ?> |
                                <i class="bi bi-building"></i> <?php echo $project['department_name']; ?>
                            </p>
                            <p class="card-text"><?php echo truncateText($project['description'], 100); ?></p>
                            <?php if ($project['technologies']): ?>
                            <div class="mb-2">
                                <strong>Tech:</strong> <?php echo $project['technologies']; ?>
                            </div>
                            <?php endif; ?>
                            <button class="view-details-btn view-project" data-id="<?php echo $project['id']; ?>">
                                <i class="bi bi-eye"></i> View Details
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-folder-x display-1 text-muted"></i>
                    <h3 class="mt-3">No projects found</h3>
                    <p class="text-muted">Be the first to register your project!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<!-- Project Details Modal -->
<div class="modal fade" id="projectModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Project Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Dynamic content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = new bootstrap.Modal(document.getElementById('projectModal'));
    const modalBody = document.getElementById('modalBody');
    
    document.querySelectorAll('.view-project').forEach(btn => {
        btn.addEventListener('click', function() {
            const projectId = this.dataset.id;
            // Here you would typically fetch project details via AJAX
            // For now, show a placeholder
            modalBody.innerHTML = `
                <div class="text-center p-4">
                    <i class="bi bi-info-circle display-1 text-primary"></i>
                    <h4 class="mt-3">Project Details</h4>
                    <p>Complete project details will be displayed here.</p>
                    <p class="text-muted">Project ID: ${projectId}</p>
                </div>
            `;
            modal.show();
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>