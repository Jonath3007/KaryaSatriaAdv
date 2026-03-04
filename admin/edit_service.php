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

// Get service data
$stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();

if (!$service) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_name = $_POST['service_name'];
    $service_description = $_POST['service_description'];
    $service_icon = $_POST['service_icon'];
    $service_bg_type = $_POST['service_bg_type'];
    $service_image = $service['service_image'];

    if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/services/';
        if (!file_exists($upload_dir)) mkdir($upload_dir, 0755, true);
        
        $file_name = time() . '_' . basename($_FILES['service_image']['name']);
        $target_file = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['service_image']['tmp_name'], $target_file)) {
            $service_image = 'uploads/services/' . $file_name;
        }
    }
    
    $stmt = $conn->prepare("UPDATE services SET service_name = ?, service_description = ?, service_icon = ?, service_bg_type = ?, service_image = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $service_name, $service_description, $service_icon, $service_bg_type, $service_image, $id);
    
    if ($stmt->execute()) {
        header('Location: dashboard.php?success=service_updated#services');
        exit();
    } else {
        $error = 'Failed to update service: ' . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service - Karya Satria Admin</title>
    <link rel="stylesheet" href="admin-style.css?v=<?php echo time(); ?>">
    <style>
        body { background: #f8fafc; }
        .page-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .premium-card {
            background: #ffffff;
            width: 100%;
            max-width: 550px;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            padding: 40px;
            border: 1px solid #e2e8f0;
        }
        .card-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 30px;
            text-align: center;
            letter-spacing: -0.025em;
        }
        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.05em;
            margin-bottom: 10px;
        }
        .modern-input {
            width: 100%;
            padding: 14px 20px;
            border-radius: 12px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            font-size: 0.95rem;
            color: #1e293b;
            font-weight: 500;
            transition: all 0.2s;
        }
        .modern-input:focus {
            outline: none;
            border-color: #ef4444;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.05);
        }
        /* FORCE RESPONSIVE PREVIEWS */
        .preview-container, .logo-preview-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 20px 0 !important;
            padding: 20px !important;
            background: #f8fafc !important;
            border: 2px dashed #cbd5e1 !important;
            border-radius: 16px !important;
            text-align: center !important;
            overflow: hidden !important;
        }
        .logo-preview-img, .preview-img, .current-preview, .preview-container img, .logo-preview-container img {
            max-width: 100% !important;
            max-height: 250px !important;
            width: auto !important;
            height: auto !important;
            display: block !important;
            margin: 0 auto !important;
            border-radius: 8px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
        }

        .action-btns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 35px;
        }
        .btn-premium {
            padding: 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
            text-decoration: none;
            border: none;
        }
        .btn-save {
            background: #ef4444;
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }
        .btn-save:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(239, 68, 68, 0.4);
        }
        .btn-cancel {
            background: #f1f5f9;
            color: #64748b;
        }
        .btn-cancel:hover {
            background: #e2e8f0;
            color: #475569;
        }

        @media (max-width: 480px) {
            .premium-card { padding: 30px 20px; }
            .card-title { font-size: 1.25rem; }
            .action-btns { grid-template-columns: 1fr; }
            .form-group { text-align: center; }
            .form-label { text-align: center; }
            .modern-input { text-align: center; }
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="premium-card">
            <h2 class="card-title">✏️ Edit Service</h2>
            
            <?php if ($error): ?>
                <div style="background: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 0.85rem; text-align: center;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group mb-4">
                    <label class="form-label">Service Name</label>
                    <input type="text" name="service_name" value="<?php echo htmlspecialchars($service['service_name']); ?>" required class="modern-input" placeholder="e.g. Billboard">
                </div>

                <div class="form-group mb-4">
                    <label class="form-label">Service Description</label>
                    <textarea name="service_description" required class="modern-input" style="min-height: 100px;"><?php echo htmlspecialchars($service['service_description']); ?></textarea>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label">Background Color</label>
                    <select name="service_bg_type" required class="modern-input" style="padding: 12px;">
                        <option value="red" <?php if($service['service_bg_type'] == 'red') echo 'selected'; ?>>Red Background</option>
                        <option value="gray" <?php if($service['service_bg_type'] == 'gray') echo 'selected'; ?>>Light Gray Background</option>
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label">Product Image</label>
                    <?php if($service['service_image']): ?>
                        <div class="preview-container">
                            <span class="form-label" style="font-size: 0.65rem;">Current Image</span>
                            <div style="height: 5px;"></div>
                            <img src="../<?php echo $service['service_image']; ?>" class="preview-img">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="service_image" class="modern-input" accept="image/*" style="padding: 10px;">
                    <p style="font-size: 0.7rem; color: #94a3b8; margin-top: 8px;">*Unggah untuk mengganti gambar saat ini.</p>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label">Emoji Icon (Fallback)</label>
                    <input type="text" name="service_icon" value="<?php echo htmlspecialchars($service['service_icon']); ?>" class="modern-input" placeholder="e.g. 🚛">
                </div>

                <div class="action-btns">
                    <button type="submit" class="btn-premium btn-save">Save Changes</button>
                    <a href="dashboard.php#services" class="btn-premium btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
