<?php
require_once 'auth_check.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $company = trim($_POST['company_name'] ?? '');
        $year = (int)($_POST['year'] ?? date('Y'));
        $placed = (int)($_POST['students_placed'] ?? 0);
        $pkg = trim($_POST['package_range'] ?? '');
        $stmt = $conn->prepare("INSERT INTO placements (company_name, year, students_placed, package_range) VALUES (?,?,?,?)");
        $stmt->bind_param("siis", $company, $year, $placed, $pkg);
        $msg = $stmt->execute() ? 'Company added.' : 'Error.';
    } elseif ($action === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM placements WHERE id = $id");
        $msg = 'Deleted.';
    }
}

$placements = [];
$r = $conn->query("SELECT * FROM placements ORDER BY year DESC");
if ($r) while ($row = $r->fetch_assoc()) $placements[] = $row;

$pageTitle = 'Placements';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-4">
    <div class="container">
        <h2>Placements</h2>
        <?php if ($msg): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Add Company</button>

        <table class="table table-striped">
            <thead><tr><th>Company</th><th>Year</th><th>Students Placed</th><th>Package Range</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($placements as $p): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p['company_name']); ?></td>
                    <td><?php echo $p['year'] ?? '-'; ?></td>
                    <td><?php echo $p['students_placed'] ?? '-'; ?></td>
                    <td><?php echo htmlspecialchars($p['package_range'] ?? '-'); ?></td>
                    <td>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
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
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-header"><h5 class="modal-title">Add Company</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Company Name</label><input type="text" name="company_name" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Year</label><input type="number" name="year" class="form-control" value="<?php echo date('Y'); ?>"></div>
                    <div class="mb-2"><label class="form-label">Students Placed</label><input type="number" name="students_placed" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Package Range</label><input type="text" name="package_range" class="form-control" placeholder="e.g. 3-6 LPA"></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Add</button></div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
