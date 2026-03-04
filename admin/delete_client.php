<?php
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM clients WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header('Location: dashboard.php?success=1#clients');
    } else {
        header('Location: dashboard.php?error=' . urlencode($conn->error) . '#clients');
    }
} else {
    header('Location: dashboard.php#clients');
}
?>
