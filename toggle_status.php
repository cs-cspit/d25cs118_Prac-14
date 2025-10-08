<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Access denied");
}

if (!empty($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $cur = $db->query("SELECT status FROM users WHERE id=$id")->fetch_assoc()['status'];
    $next = ($cur === "active") ? "inactive" : "active";
    $q = $db->prepare("UPDATE users SET status=? WHERE id=?");
    $q->bind_param("si", $next, $id);
    $q->execute();
}
header("Location: dashboard.php?msg=Status+updated");
exit;
?>
