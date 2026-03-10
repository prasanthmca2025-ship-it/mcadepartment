<?php
/**
 * MCA Department Website - Installation Script
 * Run this once to create database and default admin.
 * Delete this file after installation for security.
 */

$host = 'localhost';
$user = 'root';
$pass = '';

// Connect without database
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Run schema from database.sql (creates DB and tables)
$sql = file_get_contents(__DIR__ . '/database.sql');
$conn->multi_query($sql);
while ($conn->more_results() && $conn->next_result()) {}
$conn->select_db("mca_department");

// Create admin with password: admin123
$password = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO admins (username, password, email) VALUES ('admin', ?, 'admin@mca.edu') ON DUPLICATE KEY UPDATE password = ?");
$stmt->bind_param("ss", $password, $password);
$stmt->execute();

// Create uploads directory
if (!is_dir(__DIR__ . '/uploads')) {
    mkdir(__DIR__ . '/uploads', 0755, true);
}

echo "<h2>Installation Complete!</h2>";
echo "<p>Database created. Default admin: <strong>admin</strong> / <strong>admin123</strong></p>";
echo "<p><a href='index.php'>Go to Website</a> | <a href='admin/login.php'>Admin Login</a></p>";
echo "<p style='color:red;'><strong>Important:</strong> Delete install.php after setup for security.</p>";
