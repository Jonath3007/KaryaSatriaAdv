<?php
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_name = $_POST['client_name'];
    $client_logo = '';

    if (isset($_FILES['client_logo']) && $_FILES['client_logo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/clients/';
        if (!file_exists($upload_dir)) mkdir($upload_dir, 0755, true);
        
        $file_name = time() . '_' . basename($_FILES['client_logo']['name']);
        $target_file = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['client_logo']['tmp_name'], $target_file)) {
            $client_logo = 'uploads/clients/' . $file_name;
        }
    }

    $stmt = $conn->prepare("INSERT INTO clients (client_name, client_logo) VALUES (?, ?)");
    $stmt->bind_param("ss", $client_name, $client_logo);
    
    if ($stmt->execute()) {
        header('Location: dashboard.php?success=1#clients');
    } else {
        header('Location: dashboard.php?error=' . urlencode($conn->error) . '#clients');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Client - Karya Satria Admin</title>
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
            max-width: 500px;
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
            <h2 class="card-title">Add New Client Logo</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group mb-4">
                    <label class="form-label">Client Name</label>
                    <input type="text" name="client_name" required class="modern-input" placeholder="e.g. Gojek">
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Client Logo (PNG Recommended)</label>
                    <input type="file" name="client_logo" required class="modern-input" accept="image/*" style="padding: 10px;">
                </div>
                <div class="action-btns">
                    <button type="submit" class="btn-premium btn-save">Save Client</button>
                    <a href="dashboard.php#clients" class="btn-premium btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
