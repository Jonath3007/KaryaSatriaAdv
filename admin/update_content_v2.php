<?php
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section_name = $_POST['section_name'];
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';

    $stmt = $conn->prepare("UPDATE content_sections SET section_title = ?, section_content = ? WHERE section_name = ?");
    $stmt->bind_param("sss", $title, $content, $section_name);
    
    if ($stmt->execute()) {
        header('Location: dashboard.php?success=1#content');
    } else {
        header('Location: dashboard.php?error=' . urlencode($conn->error) . '#content');
    }
}
?>
