<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Home';
$announcements = [];
if ($conn) {
    $result = $conn->query("SELECT * FROM announcements WHERE is_active=1 ORDER BY created_at DESC LIMIT 5");
    if ($result) {
        while ($row = $result->fetch_assoc()) $announcements[] = $row;
    }
}
include 'includes/header.php';
?>

<main>
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">Welcome to MCA Department</h1>
            <p class="lead mb-4">Excellence in Computer Applications Education</p>
            <a href="about.php" class="btn btn-light btn-lg">Learn More</a>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="mb-4">Message from HOD</h2>
                    <div class="card p-4">
                        <p class="lead">Welcome to the Master of Computer Applications (MCA) Department. Our program is designed to equip students with cutting-edge knowledge in software development, data science, and emerging technologies.</p>
                        <p>We focus on industry-relevant curriculum, hands-on projects, and placement opportunities. Our faculty and infrastructure ensure a holistic learning experience.</p>
                        <a href="about.php" class="btn btn-primary">Read More</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <h2 class="mb-4">Quick Links</h2>
                    <div class="d-grid gap-2">
                        <a href="courses.php" class="btn btn-outline-primary"><i class="bi bi-book me-2"></i>Syllabus</a>
                        <a href="resources.php" class="btn btn-outline-primary"><i class="bi bi-folder me-2"></i>Resources</a>
                        <a href="placement.php" class="btn btn-outline-primary"><i class="bi bi-briefcase me-2"></i>Results & Placements</a>
                        <a href="contact.php" class="btn btn-outline-primary"><i class="bi bi-telephone me-2"></i>Contact</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Vision & Mission</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><i class="bi bi-eye me-2"></i>Vision</h5>
                            <p class="card-text">To be a center of excellence in Computer Applications, producing skilled professionals who contribute to the IT industry and society.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><i class="bi bi-bullseye me-2"></i>Mission</h5>
                            <p class="card-text">To provide quality education through industry-aligned curriculum, research opportunities, and ethical values for holistic development.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">Latest Announcements</h2>
            <?php if (empty($announcements)): ?>
                <div class="alert alert-info">No announcements at the moment.</div>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($announcements as $a): ?>
                    <div class="list-group-item announcement-item">
                        <h6><?php echo htmlspecialchars($a['title']); ?></h6>
                        <p class="mb-0 text-muted small"><?php echo date('d M Y', strtotime($a['created_at'])); ?></p>
                        <p class="mb-0 mt-1"><?php echo nl2br(htmlspecialchars(substr($a['content'], 0, 150))); ?>...</p>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Department Highlights</h2>
            <div class="row g-4 text-center">
                <div class="col-md-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <i class="bi bi-people display-4 text-primary"></i>
                            <h4 class="mt-2">Expert Faculty</h4>
                            <p class="text-muted">Experienced professors & industry experts</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <i class="bi bi-laptop display-4 text-primary"></i>
                            <h4 class="mt-2">Modern Labs</h4>
                            <p class="text-muted">Well-equipped computer laboratories</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <i class="bi bi-briefcase display-4 text-primary"></i>
                            <h4 class="mt-2">Placements</h4>
                            <p class="text-muted">Strong industry connections</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <i class="bi bi-award display-4 text-primary"></i>
                            <h4 class="mt-2">Achievements</h4>
                            <p class="text-muted">Recognition & awards</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
