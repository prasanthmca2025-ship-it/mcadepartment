<?php
require_once 'auth_check.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $stmt = $conn->prepare("INSERT INTO announcements (title, content) VALUES (?,?)");
        $stmt->bind_param("ss", $title, $content);
        $msg = $stmt->execute() ? 'Announcement added.' : 'Error.';
    } elseif ($action === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM announcements WHERE id = $id");
        $msg = 'Announcement deleted.';
    }
}

$announcements = [];
$r = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
if ($r) while ($row = $r->fetch_assoc()) $announcements[] = $row;

$pageTitle = 'Announcements';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-4">
    <div class="container">
        <h2>Announcements</h2>
        <?php if ($msg): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Add Announcement</button>

        <div class="list-group">
            <?php foreach ($announcements as $a): ?>
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6><?php echo htmlspecialchars($a['title']); ?></h6>
                    <p class="mb-0 small text-muted"><?php echo date('d M Y', strtotime($a['created_at'])); ?></p>
                </div>
                <form method="POST" class="d-inline">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?');">Delete</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<div class="modal" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-header"><h5 class="modal-title">Add Announcement</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Content</label><textarea name="content" class="form-control" rows="4"></textarea></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Add</button></div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
