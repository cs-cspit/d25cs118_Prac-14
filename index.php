<?php
session_start();
$_SESSION['role'] = 'admin';  // simulate login
header("Location: dashboard.php");
exit;
?>
