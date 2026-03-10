<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Gallery';
$gallery = [];
if ($conn) {
    $result = $conn->query("SELECT * FROM gallery ORDER BY created_at DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) $gallery[] = $row;
    }
}
include 'includes/header.php';
?>

<main>
    <section class="hero-section py-4">
        <div class="container">
            <h1 class="text-center">Gallery</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <ul class="nav nav-pills mb-4">
                <li class="nav-item"><a class="nav-link active" href="#">All</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Workshops</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Seminars</a></li>
            </ul>

            <?php if (empty($gallery)): ?>
                <div class="row g-4">
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                    <div class="col-md-4">
                        <div class="card gallery-item">
                            <img src="https://via.placeholder.com/400x300?text=Event+<?php echo $i; ?>" class="card-img-top" alt="Gallery">
                            <div class="card-body">
                                <p class="card-text text-muted">Sample event / workshop image</p>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
                <p class="text-muted mt-3">* Admin can upload images from the admin panel.</p>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($gallery as $g): ?>
                    <div class="col-md-4">
                        <div class="card gallery-item">
                            <img src="<?php echo UPLOAD_URL . $g['image_path']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($g['title'] ?? 'Gallery'); ?>">
                            <div class="card-body">
                                <p class="card-text"><?php echo htmlspecialchars($g['title'] ?? ''); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
