<?php
require_once 'auth_check.php';

if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0755, true);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $semester = (int)$_POST['semester'];
        $subject = trim($_POST['subject_name'] ?? '');
        $code = trim($_POST['course_code'] ?? '');
        $credits = (int)($_POST['credits'] ?? 0);
        $filepath = '';
        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            $filename = 'syl_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['file']['tmp_name'], UPLOAD_PATH . $filename)) $filepath = $filename;
        }
        $stmt = $conn->prepare("INSERT INTO syllabus (semester, subject_name, course_code, credits, file_path) VALUES (?,?,?,?,?)");
        $stmt->bind_param("issis", $semester, $subject, $code, $credits, $filepath);
        $msg = $stmt->execute() ? 'Syllabus added.' : 'Error.';
    } elseif ($action === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM syllabus WHERE id = $id");
        $msg = 'Deleted.';
    }
}

$syllabus = [];
$r = $conn->query("SELECT * FROM syllabus ORDER BY semester, subject_name");
if ($r) while ($row = $r->fetch_assoc()) $syllabus[] = $row;

$pageTitle = 'Update Syllabus';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-4">
    <div class="container">
        <h2>Update Syllabus</h2>
        <?php if ($msg): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Add Subject</button>

        <table class="table table-striped">
            <thead><tr><th>Semester</th><th>Subject</th><th>Code</th><th>Credits</th><th>PDF</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($syllabus as $s): ?>
                <tr>
                    <td><?php echo $s['semester']; ?></td>
                    <td><?php echo htmlspecialchars($s['subject_name']); ?></td>
                    <td><?php echo htmlspecialchars($s['course_code'] ?? '-'); ?></td>
                    <td><?php echo $s['credits'] ?? '-'; ?></td>
                    <td><?php echo $s['file_path'] ? '<a href="'.UPLOAD_URL.$s['file_path'].'" download>PDF</a>' : '-'; ?></td>
                    <td>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?');">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<div class="modal" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <div class="modal-header"><h5 class="modal-title">Add Subject</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Semester</label><select name="semester" class="form-select"><?php for($i=1;$i<=6;$i++): ?><option value="<?php echo $i; ?>"><?php echo $i; ?></option><?php endfor; ?></select></div>
                    <div class="mb-2"><label class="form-label">Subject Name</label><input type="text" name="subject_name" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Course Code</label><input type="text" name="course_code" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Credits</label><input type="number" name="credits" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">PDF (optional)</label><input type="file" name="file" class="form-control" accept=".pdf"></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Add</button></div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
