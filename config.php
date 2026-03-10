<?php
define('DB_HOST', 'sql200.infinityfree.com');
define('DB_NAME', 'if0_41271455_mca_department');
define('DB_USER', 'if0_41271455');
define('DB_PASS', 'dC6Y5shCE0paMQ'); // Put real password

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', 'https://college.gt.tc/');
define('UPLOAD_PATH', __DIR__ . '/uploads/');
define('UPLOAD_URL', BASE_URL . 'uploads/');
?>