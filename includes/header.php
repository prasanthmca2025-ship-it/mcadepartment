<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?>MCA Department</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo BASE_URL; ?>index.php">
                <i class="bi bi-mortarboard-fill me-2"></i>MCA Department
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>faculty.php">Faculty</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>courses.php">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>calendar.php">Calendar</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>resources.php">Resources</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>placement.php">Placement</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>gallery.php">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>student/login.php"><i class="bi bi-person-circle"></i> Student</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>admin/login.php"><i class="bi bi-gear"></i> Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>
