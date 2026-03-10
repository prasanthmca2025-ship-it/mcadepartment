<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Faculty';
$faculty = [];
if ($conn) {
    $result = $conn->query("SELECT * FROM faculty ORDER BY display_order, name");
    if ($result) {
        while ($row = $result->fetch_assoc()) $faculty[] = $row;
    }
}
include 'includes/header.php';
?>

<main>
    <section class="hero-section py-4">
        <div class="container">
            <h1 class="text-center">Our Faculty</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <?php if (empty($faculty)): ?>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card faculty-card">
                            <img src="https://via.placeholder.com/300x200?text=Faculty" class="card-img-top" alt="Faculty">
                            <div class="card-body">
                                <h5 class="card-title">Dr. John Doe</h5>
                                <p class="text-muted small">M.Tech, Ph.D</p>
                                <p class="small">Experience: 15+ years</p>
                                <p class="small">Subjects: Data Structures, Algorithms</p>
                                <a href="mailto:john@mca.edu" class="btn btn-sm btn-outline-primary"><i class="bi bi-envelope"></i> Email</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card faculty-card">
                            <img src="https://via.placeholder.com/300x200?text=Faculty" class="card-img-top" alt="Faculty">
                            <div class="card-body">
                                <h5 class="card-title">Prof. Jane Smith</h5>
                                <p class="text-muted small">M.C.A, M.Phil</p>
                                <p class="small">Experience: 12 years</p>
                                <p class="small">Subjects: DBMS, Web Technologies</p>
                                <a href="mailto:jane@mca.edu" class="btn btn-sm btn-outline-primary"><i class="bi bi-envelope"></i> Email</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card faculty-card">
                            <img src="https://via.placeholder.com/300x200?text=Faculty" class="card-img-top" alt="Faculty">
                            <div class="card-body">
                                <h5 class="card-title">Dr. Robert Kumar</h5>
                                <p class="text-muted small">Ph.D (Computer Science)</p>
                                <p class="small">Experience: 18 years</p>
                                <p class="small">Subjects: AI, Machine Learning</p>
                                <a href="mailto:robert@mca.edu" class="btn btn-sm btn-outline-primary"><i class="bi bi-envelope"></i> Email</a>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="text-muted">* Sample data. Admin can add faculty from the admin panel.</p>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($faculty as $f): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card faculty-card h-100">
                            <?php if (!empty($f['photo'])): ?>
                                <img src="<?php echo UPLOAD_URL . $f['photo']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($f['name']); ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300x200?text=<?php echo urlencode($f['name'][0]); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($f['name']); ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($f['name']); ?></h5>
                                <p class="text-muted small"><?php echo htmlspecialchars($f['qualification'] ?? 'N/A'); ?></p>
                                <p class="small">Experience: <?php echo htmlspecialchars($f['experience'] ?? 'N/A'); ?></p>
                                <p class="small">Subjects: <?php echo htmlspecialchars($f['subjects'] ?? 'N/A'); ?></p>
                                <?php if (!empty($f['email'])): ?>
                                <a href="mailto:<?php echo htmlspecialchars($f['email']); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-envelope"></i> Email</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
