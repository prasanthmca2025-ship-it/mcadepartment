<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$studentId = $_SESSION['student_id'];
$student = $conn->query("SELECT * FROM students WHERE id = $studentId")->fetch_assoc();

// Resources
$resources = [];
$r = $conn->query("SELECT * FROM resources WHERE is_public=1 ORDER BY category");
if ($r) while ($row = $r->fetch_assoc()) $resources[] = $row;

// Attendance (sample)
$attendance = [];
$a = $conn->query("SELECT * FROM attendance WHERE student_id = $studentId ORDER BY date DESC LIMIT 10");
if ($a) while ($row = $a->fetch_assoc()) $attendance[] = $row;

// Internal marks
$marks = [];
$m = $conn->query("SELECT * FROM internal_marks WHERE student_id = $studentId ORDER BY semester");
if ($m) while ($row = $m->fetch_assoc()) $marks[] = $row;

$pageTitle = 'Student Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?></h5>
                        <p class="text-muted small">Roll: <?php echo htmlspecialchars($_SESSION['student_roll']); ?></p>
                        <hr>
                        <nav class="nav flex-column sidebar-nav">
                            <a class="nav-link active" href="#resources"><i class="bi bi-folder me-2"></i>Resources</a>
                            <a class="nav-link" href="#attendance"><i class="bi bi-calendar-check me-2"></i>Attendance</a>
                            <a class="nav-link" href="#marks"><i class="bi bi-award me-2"></i>Internal Marks</a>
                            <a class="nav-link" href="profile.php"><i class="bi bi-person me-2"></i>Update Profile</a>
                            <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div id="resources" class="mb-4">
                    <h4>Download Materials</h4>
                    <?php if (empty($resources)): ?>
                        <p class="text-muted">No resources available. Check back later.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead><tr><th>Title</th><th>Category</th><th>Download</th></tr></thead>
                                <tbody>
                                    <?php foreach ($resources as $r): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($r['title']); ?></td>
                                        <td><?php echo ucfirst(str_replace('_', ' ', $r['category'])); ?></td>
                                        <td><a href="<?php echo UPLOAD_URL . $r['file_path']; ?>" class="btn btn-sm btn-primary" download><i class="bi bi-download"></i></a></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <div id="attendance" class="mb-4">
                    <h4>Attendance</h4>
                    <?php if (empty($attendance)): ?>
                        <p class="text-muted">No attendance records yet.</p>
                    <?php else: ?>
                        <table class="table">
                            <thead><tr><th>Date</th><th>Subject</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php foreach ($attendance as $at): ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($at['date'])); ?></td>
                                    <td><?php echo htmlspecialchars($at['subject']); ?></td>
                                    <td><span class="badge bg-<?php echo $at['status'] === 'present' ? 'success' : 'danger'; ?>"><?php echo ucfirst($at['status']); ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <div id="marks" class="mb-4">
                    <h4>Internal Marks</h4>
                    <?php if (empty($marks)): ?>
                        <p class="text-muted">No marks uploaded yet.</p>
                    <?php else: ?>
                        <table class="table">
                            <thead><tr><th>Subject</th><th>Exam</th><th>Marks</th><th>Semester</th></tr></thead>
                            <tbody>
                                <?php foreach ($marks as $mk): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($mk['subject']); ?></td>
                                    <td><?php echo htmlspecialchars($mk['exam_type']); ?></td>
                                    <td><?php echo $mk['marks']; ?></td>
                                    <td><?php echo $mk['semester']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
