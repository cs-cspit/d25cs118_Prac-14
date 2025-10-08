<?php
include 'db_connect.php'; // your database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $new_username = trim($_POST['new_username']);

    if (!empty($new_username)) {
        $stmt = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
        $stmt->bind_param("si", $new_username, $id);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Username updated successfully!');
                    window.location.href='admin_dashboard.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Failed to update username.');
                    window.location.href='admin_dashboard.php';
                  </script>";
        }

        $stmt->close();
    } else {
        echo "<script>
                alert('Username cannot be empty.');
                window.location.href='admin_dashboard.php';
              </script>";
    }

    $conn->close();
} else {
    header("Location: admin_dashboard.php");
    exit();
}
?>
