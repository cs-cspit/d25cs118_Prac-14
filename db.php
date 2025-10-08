<?php
$db = new mysqli('localhost', 'root', '');
$dbname = 'project_admin_dashboard';

$db->query("CREATE DATABASE IF NOT EXISTS $dbname");
$db->select_db($dbname);

$db->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(32) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)");

$result = $db->query("SHOW COLUMNS FROM users LIKE 'status'");
if ($result->num_rows === 0) {
    $db->query("ALTER TABLE users ADD COLUMN status ENUM('active','inactive') NOT NULL DEFAULT 'active'");
}
?>
