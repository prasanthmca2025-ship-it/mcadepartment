<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-4">
    <div class="container">
        <h2 class="mb-4">Admin Dashboard</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <a href="faculty.php" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-people display-4 text-primary"></i>
                            <h5>Manage Faculty</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="resources.php" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-folder display-4 text-success"></i>
                            <h5>Upload Resources</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="announcements.php" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-megaphone display-4 text-warning"></i>
                            <h5>Announcements</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="students.php" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-person-badge display-4 text-info"></i>
                            <h5>Manage Students</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="syllabus.php" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-book display-4 text-secondary"></i>
                            <h5>Update Syllabus</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="calendar.php" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-calendar display-4 text-danger"></i>
                            <h5>Academic Calendar</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="placements.php" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-briefcase display-4 text-primary"></i>
                            <h5>Placements</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="gallery.php" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-images display-4 text-success"></i>
                            <h5>Gallery</h5>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <p class="mt-4"><a href="logout.php" class="btn btn-outline-danger">Logout</a></p>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
