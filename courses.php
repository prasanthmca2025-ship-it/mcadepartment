<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Courses & Syllabus';
$syllabus = [];
if ($conn) {
    $result = $conn->query("SELECT * FROM syllabus ORDER BY semester, subject_name");
    if ($result) {
        while ($row = $result->fetch_assoc()) $syllabus[] = $row;
    }
}
$semesters = [1, 2, 3, 4, 5, 6];
include 'includes/header.php';
?>

<main>
    <section class="hero-section py-4">
        <div class="container">
            <h1 class="text-center">Courses & Syllabus</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2>Course Structure</h2>
            <p>The MCA program is divided into 6 semesters over 3 years. Each semester includes core subjects, electives, and practical lab work.</p>

            <div class="accordion" id="syllabusAccordion">
                <?php foreach ($semesters as $sem): 
                    $semSyllabus = array_filter($syllabus, fn($s) => $s['semester'] == $sem);
                ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?php echo $sem == 1 ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#sem<?php echo $sem; ?>">
                            Semester <?php echo $sem; ?>
                        </button>
                    </h2>
                    <div id="sem<?php echo $sem; ?>" class="accordion-collapse collapse <?php echo $sem == 1 ? 'show' : ''; ?>" data-bs-parent="#syllabusAccordion">
                        <div class="accordion-body">
                            <?php if (empty($semSyllabus)): ?>
                                <table class="table table-striped">
                                    <thead><tr><th>Subject</th><th>Code</th><th>Credits</th><th>Download</th></tr></thead>
                                    <tbody>
                                        <tr><td colspan="4" class="text-muted">Sample syllabus - Admin can update from panel</td></tr>
                                        <tr><td>Programming in C</td><td>MCA101</td><td>4</td><td><a href="#" class="btn btn-sm btn-outline-primary">PDF</a></td></tr>
                                        <tr><td>Data Structures</td><td>MCA102</td><td>4</td><td><a href="#" class="btn btn-sm btn-outline-primary">PDF</a></td></tr>
                                        <tr><td>Database Management</td><td>MCA103</td><td>4</td><td><a href="#" class="btn btn-sm btn-outline-primary">PDF</a></td></tr>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <table class="table table-striped">
                                    <thead><tr><th>Subject</th><th>Code</th><th>Credits</th><th>Download</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($semSyllabus as $sub): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($sub['subject_name']); ?></td>
                                            <td><?php echo htmlspecialchars($sub['course_code'] ?? '-'); ?></td>
                                            <td><?php echo $sub['credits'] ?? '-'; ?></td>
                                            <td>
                                                <?php if (!empty($sub['file_path'])): ?>
                                                <a href="<?php echo UPLOAD_URL . $sub['file_path']; ?>" class="btn btn-sm btn-outline-primary" download><i class="bi bi-download"></i> PDF</a>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <h2>Electives</h2>
            <p>Students can choose from a variety of electives in areas like Cloud Computing, Cybersecurity, Data Science, IoT, and Mobile Development.</p>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
