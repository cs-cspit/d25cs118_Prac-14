<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<h2 class='error'>Access denied: Admins only.</h2>";
    exit;
}

$users = $db->query("SELECT id, username, status FROM users ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
$msg = $_GET['msg'] ?? '';
?>

<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="css/dashboard.css">

<h2>Admin User Management Dashboard</h2>
<div id="admin-card">
    <?php if ($msg): ?>
        <div class="succ"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    
        <h2>Admin User Management Dashboard</h2>

<div id="admin-card">
    <!-- ✅ Add New User Form -->
    <form method="post" action="add_user.php" style="margin-bottom:20px;text-align:center;">
        <input class="upin" type="text" name="username" placeholder="Enter username" required>
        <input class="upin" type="password" name="password" placeholder="Enter password" required>
        <button type="submit" name="add">Add User</button>
    </form>


    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php foreach($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
            <td>
                <span class="status-<?= $user['status'] ?>"><?= ucfirst($user['status']) ?></span>
                <a class="btn" href="toggle_status.php?id=<?= $user['id'] ?>">Toggle</a>
            </td>
            <td>
                <a class="btn" href="delete_user.php?id=<?= $user['id'] ?>" onclick="return confirm('Delete this user?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (count($users) < 1): ?>
        <tr><td colspan="5" style="text-align:center;">No users found.</td></tr>
        <?php endif; ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
