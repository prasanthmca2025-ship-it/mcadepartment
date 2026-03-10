<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Contact';
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $success = true;
        // In production: save to DB or send email
    }
}
include 'includes/header.php';
?>

<main>
    <section class="hero-section py-4">
        <div class="container">
            <h1 class="text-center">Contact Us</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <h3>Get in Touch</h3>
                    <div class="mb-4">
                        <h5><i class="bi bi-geo-alt text-primary me-2"></i>Address</h5>
                        <p>MCA Department, College Name<br>City, State - 123456</p>
                    </div>
                    <div class="mb-4">
                        <h5><i class="bi bi-envelope text-primary me-2"></i>Email</h5>
                        <p>mca@college.edu</p>
                    </div>
                    <div class="mb-4">
                        <h5><i class="bi bi-telephone text-primary me-2"></i>Phone</h5>
                        <p>+91 1234567890</p>
                    </div>
                    <div class="mb-4">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3891.930943609843!2d77.8700387!3d12.717927999999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae70c830f1125f%3A0x55d856c47cfec47a!2sAdhiyamaan%20College%20of%20Engineering!5e0!3m2!1sen!2sin!4v1772286688606!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h3>Contact Form</h3>
                    <?php if ($success): ?>
                        <div class="alert alert-success">Thank you! Your message has been sent. We will get back to you soon.</div>
                    <?php elseif ($error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Name *</label>
                            <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
