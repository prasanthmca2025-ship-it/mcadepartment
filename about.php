<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'About Department';
include 'includes/header.php';
?>

<main>
    <section class="hero-section py-4">
        <div class="container">
            <h1 class="text-center">About MCA Department</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2>About MCA Program</h2>
            <p class="lead">The Master of Computer Applications (MCA) is a three-year postgraduate program that bridges the gap between IT industry requirements and academic curriculum.</p>
            <p>Our program covers advanced topics in programming, database management, software engineering, artificial intelligence, cloud computing, and web technologies. Students gain both theoretical knowledge and practical skills through labs, projects, and internships.</p>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <h2>History</h2>
            <p>The MCA Department was established with a vision to produce skilled IT professionals. Over the years, we have grown from strength to strength, with hundreds of alumni working in leading tech companies worldwide.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">Infrastructure</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5><i class="bi bi-building text-primary me-2"></i>Building</h5>
                            <p>Spacious classrooms with multimedia facilities, air-conditioned environment, and high-speed internet connectivity.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5><i class="bi bi-wifi text-primary me-2"></i>Network</h5>
                            <p>Wi-Fi enabled campus, dedicated servers for development, and secure network infrastructure.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="mb-4">Labs</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5>Programming Lab</h5>
                            <p>Equipped with latest IDEs, compilers for C, C++, Java, Python. 50+ systems.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5>Database Lab</h5>
                            <p>Oracle, MySQL, MongoDB. Hands-on database design and management.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5>Project Lab</h5>
                            <p>Dedicated space for final year projects with high-end systems.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">Achievements</h2>
            <ul class="list-group">
                <li class="list-group-item"><i class="bi bi-trophy text-warning me-2"></i>NAAC Accredited Department</li>
                <li class="list-group-item"><i class="bi bi-trophy text-warning me-2"></i>Industry partnerships with leading IT companies</li>
                <li class="list-group-item"><i class="bi bi-trophy text-warning me-2"></i>Students won hackathons and coding competitions</li>
                <li class="list-group-item"><i class="bi bi-trophy text-warning me-2"></i>90%+ placement record</li>
                <li class="list-group-item"><i class="bi bi-trophy text-warning me-2"></i>Research publications by faculty and students</li>
            </ul>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
