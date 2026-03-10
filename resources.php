<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Student Resources';
$resources = [];
if ($conn) {
    $result = $conn->query("SELECT * FROM resources WHERE is_public=1 ORDER BY category, semester, title");
    if ($result) {
        while ($row = $result->fetch_assoc()) $resources[] = $row;
    }
}
$categories = ['notes' => 'Notes', 'question_papers' => 'Question Papers', 'lab_manuals' => 'Lab Manuals', 'placement' => 'Placement Materials', 'project_ideas' => 'Project Ideas', 'internship' => 'Internship'];
include 'includes/header.php';
?>

<main>
    <section class="hero-section py-4">
        <div class="container">
            <h1 class="text-center">Student Resources</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <p class="lead">Download notes, question papers, lab manuals, and more. <a href="student/login.php">Login</a> for additional resources.</p>

            <?php if (empty($resources)): ?>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card resource-item">
                            <div class="card-body">
                                <h5><i class="bi bi-file-text text-primary me-2"></i>Notes</h5>
                                <p class="text-muted">Subject notes will be uploaded by faculty. Login to access.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card resource-item">
                            <div class="card-body">
                                <h5><i class="bi bi-file-earmark-pdf text-danger me-2"></i>Question Papers</h5>
                                <p class="text-muted">Previous year question papers. Admin can upload.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card resource-item">
                            <div class="card-body">
                                <h5><i class="bi bi-journal-code text-success me-2"></i>Lab Manuals</h5>
                                <p class="text-muted">Lab experiment manuals for practical sessions.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card resource-item">
                            <div class="card-body">
                                <h5><i class="bi bi-briefcase text-info me-2"></i>Placement Materials</h5>
                                <p class="text-muted">Aptitude, technical prep materials.</p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($categories as $catKey => $catName): 
                    $catResources = array_filter($resources, fn($r) => $r['category'] == $catKey);
                    if (empty($catResources)) continue;
                ?>
                <h4 class="mt-4"><?php echo $catName; ?></h4>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Title</th><th>Semester</th><th>Description</th><th>Download</th></tr></thead>
                        <tbody>
                            <?php foreach ($catResources as $r): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($r['title']); ?></td>
                                <td><?php echo $r['semester'] ? "Sem {$r['semester']}" : '-'; ?></td>
                                <td><?php echo htmlspecialchars(substr($r['description'] ?? '', 0, 50)); ?>...</td>
                                <td><a href="<?php echo UPLOAD_URL . $r['file_path']; ?>" class="btn btn-sm btn-primary btn-download" download><i class="bi bi-download"></i></a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
