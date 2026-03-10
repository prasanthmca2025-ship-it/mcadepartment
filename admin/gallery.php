<?php
require_once 'auth_check.php';

if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0755, true);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add' && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $title = trim($_POST['title'] ?? '');
        $category = $_POST['category'] ?? 'events';
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
            $filename = 'gal_' . time() . '_' . rand(100,999) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_PATH . $filename)) {
                $stmt = $conn->prepare("INSERT INTO gallery (title, image_path, category) VALUES (?,?,?)");
                $stmt->bind_param("sss", $title, $filename, $category);
                $msg = $stmt->execute() ? 'Image uploaded.' : 'Error.';
            } else $msg = 'Upload failed.';
        } else $msg = 'Invalid image format.';
    } elseif ($action === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $g = $conn->query("SELECT image_path FROM gallery WHERE id = $id")->fetch_assoc();
        if ($g && file_exists(UPLOAD_PATH . $g['image_path'])) unlink(UPLOAD_PATH . $g['image_path']);
        $conn->query("DELETE FROM gallery WHERE id = $id");
        $msg = 'Image deleted.';
    }
}

$gallery = [];
$r = $conn->query("SELECT * FROM gallery ORDER BY created_at DESC");
if ($r) while ($row = $r->fetch_assoc()) $gallery[] = $row;

$pageTitle = 'Gallery';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-4">
    <div class="container">
        <h2>Gallery</h2>
        <?php if ($msg): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Upload Image</button>

        <div class="row g-4">
            <?php foreach ($gallery as $g): ?>
            <div class="col-md-4">
                <div class="card">
                    <img src="<?php echo UPLOAD_URL . $g['image_path']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($g['title']); ?>" style="height:200px;object-fit:cover;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span><?php echo htmlspecialchars($g['title'] ?: 'Image'); ?> (<?php echo $g['category']; ?>)</span>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $g['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?');">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<div class="modal" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <div class="modal-header"><h5 class="modal-title">Upload Image</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Title</label><input type="text" name="title" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="events">Events</option>
                            <option value="workshops">Workshops</option>
                            <option value="seminars">Seminars</option>
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label">Image</label><input type="file" name="image" class="form-control" required accept="image/*"></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Upload</button></div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
