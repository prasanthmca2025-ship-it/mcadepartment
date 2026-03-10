<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Placements';
$placements = [];
if ($conn) {
    $result = $conn->query("SELECT * FROM placements ORDER BY year DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) $placements[] = $row;
    }
}
include 'includes/header.php';
?>

<main>
    <section class="hero-section py-4">
        <div class="container">
            <h1 class="text-center">Placements</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-4 text-center">
                    <div class="card">
                        <div class="card-body">
                            <div class="placement-stat">90%+</div>
                            <p class="text-muted">Placement Rate</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="card">
                        <div class="card-body">
                            <div class="placement-stat">50+</div>
                            <p class="text-muted">Companies Visited</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="card">
                        <div class="card-body">
                            <div class="placement-stat">₹12 LPA</div>
                            <p class="text-muted">Highest Package</p>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="mb-4">Companies Visited</h2>
            <?php if (empty($placements)): ?>
                <table class="table table-striped">
                    <thead><tr><th>Company</th><th>Year</th><th>Students Placed</th><th>Package Range</th></tr></thead>
                    <tbody>
                        <tr><td>TCS</td><td>2024</td><td>15</td><td>3-6 LPA</td></tr>
                        <tr><td>Infosys</td><td>2024</td><td>12</td><td>3.5-5 LPA</td></tr>
                        <tr><td>Wipro</td><td>2024</td><td>10</td><td>3-4.5 LPA</td></tr>
                        <tr><td>Cognizant</td><td>2024</td><td>8</td><td>4-6 LPA</td></tr>
                    </tbody>
                </table>
                <p class="text-muted">* Sample data. Admin can update from the admin panel.</p>
            <?php else: ?>
                <table class="table table-striped">
                    <thead><tr><th>Company</th><th>Year</th><th>Students Placed</th><th>Package Range</th></tr></thead>
                    <tbody>
                        <?php foreach ($placements as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['company_name']); ?></td>
                            <td><?php echo $p['year'] ?? '-'; ?></td>
                            <td><?php echo $p['students_placed'] ?? '-'; ?></td>
                            <td><?php echo htmlspecialchars($p['package_range'] ?? '-'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <h2>Alumni</h2>
            <p>Our alumni are placed in leading companies like TCS, Infosys, Wipro, Cognizant, Capgemini, and many startups. They work as Software Engineers, Data Analysts, and in various IT roles.</p>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
