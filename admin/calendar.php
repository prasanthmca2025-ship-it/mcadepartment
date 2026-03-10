<?php
require_once 'auth_check.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $date = $_POST['event_date'] ?? '';
        $type = $_POST['event_type'] ?? 'other';
        $desc = trim($_POST['description'] ?? '');
        $stmt = $conn->prepare("INSERT INTO calendar_events (title, event_date, event_type, description) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $title, $date, $type, $desc);
        $msg = $stmt->execute() ? 'Event added.' : 'Error.';
    } elseif ($action === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM calendar_events WHERE id = $id");
        $msg = 'Event deleted.';
    }
}

$events = [];
$r = $conn->query("SELECT * FROM calendar_events ORDER BY event_date");
if ($r) while ($row = $r->fetch_assoc()) $events[] = $row;

$pageTitle = 'Academic Calendar';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-4">
    <div class="container">
        <h2>Academic Calendar</h2>
        <?php if ($msg): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Add Event</button>

        <table class="table table-striped">
            <thead><tr><th>Event</th><th>Date</th><th>Type</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($events as $e): ?>
                <tr>
                    <td><?php echo htmlspecialchars($e['title']); ?></td>
                    <td><?php echo date('d M Y', strtotime($e['event_date'])); ?></td>
                    <td><?php echo ucfirst(str_replace('_',' ',$e['event_type'])); ?></td>
                    <td><?php echo htmlspecialchars(substr($e['description'] ?? '', 0, 50)); ?></td>
                    <td>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $e['id']; ?>">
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
                <div class="modal-header"><h5 class="modal-title">Add Event</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Date</label><input type="date" name="event_date" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Type</label>
                        <select name="event_type" class="form-select">
                            <option value="semester_start">Semester Start</option>
                            <option value="exam">Exam</option>
                            <option value="holiday">Holiday</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Add</button></div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
