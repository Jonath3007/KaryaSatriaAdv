<?php
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard.php');
    exit();
}

// Get image data
$stmt = $conn->prepare("SELECT image_path FROM images WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$image = $result->fetch_assoc();

if (!$image) {
    header('Location: dashboard.php');
    exit();
}

// Delete from database
$stmt = $conn->prepare("DELETE FROM images WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Delete file if it exists
    if (file_exists('../' . $image['image_path'])) {
        unlink('../' . $image['image_path']);
    }
    header('Location: dashboard.php?success=image_deleted');
} else {
    header('Location: dashboard.php?error=delete_failed');
}
exit();
?>
