<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Academic Calendar';
$events = [];
if ($conn) {
    $result = $conn->query("SELECT * FROM calendar_events ORDER BY event_date");
    if ($result) {
        while ($row = $result->fetch_assoc()) $events[] = $row;
    }
}
include 'includes/header.php';
?>

<main>
    <section class="hero-section py-4">
        <div class="container">
            <h1 class="text-center">Academic Calendar</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <?php if (empty($events)): ?>
                <div class="card">
                    <div class="card-body">
                        <h5>Sample Academic Schedule</h5>
                        <p class="text-muted">Admin can update calendar from the admin panel.</p>
                        <table class="table">
                            <thead><tr><th>Event</th><th>Date</th><th>Type</th></tr></thead>
                            <tbody>
                                <tr><td>Semester 1 Commencement</td><td>July 2024</td><td><span class="badge bg-primary">Semester Start</span></td></tr>
                                <tr><td>Mid-Term Examinations</td><td>September 2024</td><td><span class="badge bg-warning">Exam</span></td></tr>
                                <tr><td>Gandhi Jayanti</td><td>Oct 2, 2024</td><td><span class="badge bg-success">Holiday</span></td></tr>
                                <tr><td>End Semester Exams</td><td>November 2024</td><td><span class="badge bg-warning">Exam</span></td></tr>
                                <tr><td>Semester 2 Commencement</td><td>December 2024</td><td><span class="badge bg-primary">Semester Start</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <table class="table table-striped">
                    <thead><tr><th>Event</th><th>Date</th><th>Type</th><th>Description</th></tr></thead>
                    <tbody>
                        <?php foreach ($events as $e): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($e['title']); ?></td>
                            <td><?php echo date('d M Y', strtotime($e['event_date'])); ?></td>
                            <td>
                                <?php
                                $badges = ['semester_start' => 'primary', 'exam' => 'warning', 'holiday' => 'success', 'other' => 'secondary'];
                                $type = $e['event_type'] ?? 'other';
                                ?>
                                <span class="badge bg-<?php echo $badges[$type] ?? 'secondary'; ?>"><?php echo ucfirst(str_replace('_', ' ', $type)); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($e['description'] ?? '-'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
