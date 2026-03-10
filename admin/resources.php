<?php
require_once 'auth_check.php';

if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0755, true);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add' && isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $title = trim($_POST['title'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $category = $_POST['category'] ?? 'notes';
        $semester = (int)($_POST['semester'] ?? 0) ?: null;
        $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $filename = 'res_' . time() . '_' . rand(100,999) . '.' . $ext;
        $filepath = UPLOAD_PATH . $filename;
        if (move_uploaded_file($_FILES['file']['tmp_name'], $filepath)) {
            $stmt = $conn->prepare("INSERT INTO resources (title, description, category, file_path, semester) VALUES (?,?,?,?,?)");
            $stmt->bind_param("ssssi", $title, $desc, $category, $filename, $semester);
            $msg = $stmt->execute() ? 'Resource uploaded.' : 'Error saving.';
        } else $msg = 'Upload failed.';
    } elseif ($action === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $r = $conn->query("SELECT file_path FROM resources WHERE id = $id")->fetch_assoc();
        if ($r && file_exists(UPLOAD_PATH . $r['file_path'])) unlink(UPLOAD_PATH . $r['file_path']);
        $conn->query("DELETE FROM resources WHERE id = $id");
        $msg = 'Resource deleted.';
    }
}

$resources = [];
$r = $conn->query("SELECT * FROM resources ORDER BY category, title");
if ($r) while ($row = $r->fetch_assoc()) $resources[] = $row;

$categories = ['notes'=>'Notes','question_papers'=>'Question Papers','lab_manuals'=>'Lab Manuals','placement'=>'Placement','project_ideas'=>'Project Ideas','internship'=>'Internship'];

$pageTitle = 'Upload Resources';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-4">
    <div class="container">
        <h2>Upload Resources</h2>
        <?php if ($msg): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Upload Resource</button>

        <table class="table table-striped">
            <thead><tr><th>Title</th><th>Category</th><th>Semester</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($resources as $res): ?>
                <tr>
                    <td><?php echo htmlspecialchars($res['title']); ?></td>
                    <td><?php echo $categories[$res['category']] ?? $res['category']; ?></td>
                    <td><?php echo $res['semester'] ? "Sem {$res['semester']}" : '-'; ?></td>
                    <td>
                        <a href="<?php echo UPLOAD_URL . $res['file_path']; ?>" class="btn btn-sm btn-outline-primary" download>Download</a>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $res['id']; ?>">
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
                <div class="modal-header"><h5 class="modal-title">Upload Resource</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                    <div class="mb-2"><label class="form-label">Category</label>
                        <select name="category" class="form-select"><?php foreach ($categories as $k=>$v): ?><option value="<?php echo $k; ?>"><?php echo $v; ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="mb-2"><label class="form-label">Semester (optional)</label><input type="number" name="semester" class="form-control" min="1" max="6" placeholder="1-6"></div>
                    <div class="mb-2"><label class="form-label">File</label><input type="file" name="file" class="form-control" required accept=".pdf,.doc,.docx,.zip"></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Upload</button></div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
