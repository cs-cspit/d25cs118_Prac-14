<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Access denied");
}

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['add'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validate username & password
    if (!preg_match('/^[A-Za-z ]{3,}$/', $username)) {
        header("Location: dashboard.php?msg=Invalid+username");
        exit;
    }

    if (strlen($password) < 4) {
        header("Location: dashboard.php?msg=Password+too+short");
        exit;
    }

    // Check if username already exists
    $check = $db->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        header("Location: dashboard.php?msg=Username+already+exists");
        exit;
    }

    // Hash password and insert user
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $query = $db->prepare("INSERT INTO users (username, password, status) VALUES (?, ?, 'active')");
    $query->bind_param("ss", $username, $hashed);
    $query->execute();

    header("Location: dashboard.php?msg=User+added+successfully");
    exit;
}
?>
