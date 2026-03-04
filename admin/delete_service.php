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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("DELETE FROM services WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header('Location: dashboard.php?success=service_deleted');
    } else {
        header('Location: dashboard.php?error=delete_failed');
    }
    exit();
}

// Get service data for confirmation
$stmt = $conn->prepare("SELECT service_name FROM services WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();

if (!$service) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Service - Karya Satria Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .delete-container {
            max-width: 500px;
            margin: 100px auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .delete-container h2 {
            color: #dc3545;
            margin-bottom: 1rem;
        }
        .warning {
            color: #856404;
            background: #fff3cd;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 2rem;
            border: 1px solid #ffeaa7;
        }
        .service-name {
            font-weight: bold;
            color: #ff0000;
        }
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        .btn-danger {
            padding: 0.75rem 1.5rem;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-secondary {
            padding: 0.75rem 1.5rem;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-secondary:hover {
            background: #545b62;
        }
    </style>
</head>
<body>
    <div class="delete-container">
        <h2>Delete Service</h2>
        <div class="warning">
            <p>Are you sure you want to delete the service "<span class="service-name"><?php echo htmlspecialchars($service['service_name']); ?></span>"?</p>
            <p>This action cannot be undone.</p>
        </div>
        <form method="POST">
            <div class="form-actions">
                <button type="submit" class="btn-danger">Yes, Delete Service</button>
                <a href="dashboard.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
