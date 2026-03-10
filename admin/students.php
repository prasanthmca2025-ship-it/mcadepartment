<?php
require_once 'auth_check.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $roll_no = trim($_POST['roll_no'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = password_hash($_POST['password'] ?? 'student123', PASSWORD_DEFAULT);
        $semester = (int)($_POST['semester'] ?? 1);
        $phone = trim($_POST['phone'] ?? '');
        $stmt = $conn->prepare("INSERT INTO students (roll_no, name, email, password, semester, phone) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssis", $roll_no, $name, $email, $password, $semester, $phone);
        $msg = $stmt->execute() ? 'Student added. Default password: student123' : 'Error (Roll No may exist).';
    } elseif ($action === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM students WHERE id = $id");
        $msg = 'Student deleted.';
    }
}

$students = [];
$r = $conn->query("SELECT * FROM students ORDER BY roll_no");
if ($r) while ($row = $r->fetch_assoc()) $students[] = $row;

$pageTitle = 'Manage Students';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-4">
    <div class="container">
        <h2>Manage Students</h2>
        <?php if ($msg): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Add Student</button>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Roll No</th><th>Name</th><th>Email</th><th>Semester</th><th>Phone</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($s['roll_no']); ?></td>
                        <td><?php echo htmlspecialchars($s['name']); ?></td>
                        <td><?php echo htmlspecialchars($s['email']); ?></td>
                        <td><?php echo $s['semester']; ?></td>
                        <td><?php echo htmlspecialchars($s['phone'] ?? '-'); ?></td>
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
    </div>
</main>

<div class="modal" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-header"><h5 class="modal-title">Add Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Roll No</label><input type="text" name="roll_no" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Password (default: student123)</label><input type="password" name="password" class="form-control" placeholder="student123"></div>
                    <div class="mb-2"><label class="form-label">Semester</label><input type="number" name="semester" class="form-control" value="1" min="1" max="6"></div>
                    <div class="mb-2"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Add</button></div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
