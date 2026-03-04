<?php
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section_name = $_POST['section_name'];
    $content = $_POST['content'];

    // Determine if it's title or content
    $field = (strpos($section_name, 'content') !== false) ? 'section_content' : 'section_title';

    $stmt = $conn->prepare("UPDATE content_sections SET $field = ?, updated_at = NOW() WHERE section_name = ?");
    $stmt->bind_param("ss", $content, $section_name);

    if ($stmt->execute()) {
        header('Location: dashboard.php?success=1#content');
    } else {
        header('Location: dashboard.php?error=1#content');
    }
    exit();
}

header('Location: dashboard.php');
exit();
?>
