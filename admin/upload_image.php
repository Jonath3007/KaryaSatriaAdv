<?php
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $section = $_POST['section'];
    $file = $_FILES['image'];

    // Validate file
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowed_types)) {
        header('Location: dashboard.php?error=invalid_type');
        exit();
    }

    // Create upload directory if it doesn't exist
    if (!file_exists('../' . UPLOAD_PATH)) {
        mkdir('../' . UPLOAD_PATH, 0755, true);
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $filepath = '../' . UPLOAD_PATH . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Save to database
        $stmt = $conn->prepare("INSERT INTO images (section_name, image_name, image_path, image_alt) VALUES (?, ?, ?, ?)");
        $image_path = UPLOAD_URL . $filename;
        $image_alt = $section . ' image';
        $stmt->bind_param("ssss", $section, $filename, $image_path, $image_alt);

        if ($stmt->execute()) {
            header('Location: dashboard.php?success=upload#images');
        } else {
            header('Location: dashboard.php?error=db_error#images');
        }
    } else {
        header('Location: dashboard.php?error=upload_failed');
    }
    exit();
}

header('Location: dashboard.php');
exit();
?>
