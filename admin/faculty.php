<?php
require_once 'auth_check.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $qualification = trim($_POST['qualification'] ?? '');
        $experience = trim($_POST['experience'] ?? '');
        $subjects = trim($_POST['subjects'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $stmt = $conn->prepare("INSERT INTO faculty (name, qualification, experience, subjects, email) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $name, $qualification, $experience, $subjects, $email);
        $msg = $stmt->execute() ? 'Faculty added.' : 'Error adding faculty.';
    } elseif ($action === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM faculty WHERE id = $id");
        $msg = 'Faculty deleted.';
    } elseif ($action === 'edit' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $name = trim($_POST['name'] ?? '');
        $qualification = trim($_POST['qualification'] ?? '');
        $experience = trim($_POST['experience'] ?? '');
        $subjects = trim($_POST['subjects'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $stmt = $conn->prepare("UPDATE faculty SET name=?, qualification=?, experience=?, subjects=?, email=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $qualification, $experience, $subjects, $email, $id);
        $msg = $stmt->execute() ? 'Faculty updated.' : 'Error updating.';
    }
}

$faculty = [];
$r = $conn->query("SELECT * FROM faculty ORDER BY display_order, name");
if ($r) while ($row = $r->fetch_assoc()) $faculty[] = $row;

$pageTitle = 'Manage Faculty';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-4">
    <div class="container">
        <h2>Manage Faculty</h2>
        <?php if ($msg): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Add Faculty</button>

        <table class="table table-striped">
            <thead><tr><th>Name</th><th>Qualification</th><th>Experience</th><th>Subjects</th><th>Email</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($faculty as $f): ?>
                <tr>
                    <td><?php echo htmlspecialchars($f['name']); ?></td>
                    <td><?php echo htmlspecialchars($f['qualification'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($f['experience'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($f['subjects'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($f['email'] ?? '-'); ?></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal" 
                            data-id="<?php echo $f['id']; ?>" data-name="<?php echo htmlspecialchars($f['name']); ?>"
                            data-qual="<?php echo htmlspecialchars($f['qualification'] ?? ''); ?>"
                            data-exp="<?php echo htmlspecialchars($f['experience'] ?? ''); ?>"
                            data-subj="<?php echo htmlspecialchars($f['subjects'] ?? ''); ?>"
                            data-email="<?php echo htmlspecialchars($f['email'] ?? ''); ?>">Edit</button>
                        <form method="POST" class="d-inline" onsubmit="return confirm('Delete?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $f['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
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
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-header"><h5 class="modal-title">Add Faculty</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Qualification</label><input type="text" name="qualification" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Experience</label><input type="text" name="experience" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Subjects</label><input type="text" name="subjects" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Add</button></div>
            </form>
        </div>
    </div>
</div>

<div class="modal" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header"><h5 class="modal-title">Edit Faculty</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Name</label><input type="text" name="name" id="editName" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Qualification</label><input type="text" name="qualification" id="editQual" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Experience</label><input type="text" name="experience" id="editExp" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Subjects</label><input type="text" name="subjects" id="editSubj" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" id="editEmail" class="form-control"></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('editModal').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    document.getElementById('editId').value = btn.dataset.id;
    document.getElementById('editName').value = btn.dataset.name;
    document.getElementById('editQual').value = btn.dataset.qual;
    document.getElementById('editExp').value = btn.dataset.exp;
    document.getElementById('editSubj').value = btn.dataset.subj;
    document.getElementById('editEmail').value = btn.dataset.email;
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
