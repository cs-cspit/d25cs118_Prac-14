<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Access denied");
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = $db->prepare("DELETE FROM users WHERE id=?");
    $query->bind_param("i", $id);
    $query->execute();
}
header("Location: dashboard.php?msg=User+deleted");
exit;
?>
