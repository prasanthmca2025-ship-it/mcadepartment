    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="bi bi-mortarboard-fill me-2"></i>MCA Department</h5>
                    <p class="text-muted">Excellence in Computer Applications Education</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo BASE_URL; ?>courses.php" class="text-muted text-decoration-none">Syllabus</a></li>
                        <li><a href="<?php echo BASE_URL; ?>resources.php" class="text-muted text-decoration-none">Resources</a></li>
                        <li><a href="<?php echo BASE_URL; ?>placement.php" class="text-muted text-decoration-none">Placements</a></li>
                        <li><a href="<?php echo BASE_URL; ?>contact.php" class="text-muted text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact</h5>
                    <p class="text-muted mb-0"><i class="bi bi-envelope me-2"></i>mca@college.edu</p>
                    <p class="text-muted mb-0"><i class="bi bi-telephone me-2"></i>+91 1234567890</p>
                </div>
            </div>
            <hr class="border-secondary">
            <p class="text-center text-muted mb-0">&copy; <?php echo date('Y'); ?> MCA Department. All rights reserved.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
    <?php if (isset($extraScripts)) echo $extraScripts; ?>
</body>
</html>
