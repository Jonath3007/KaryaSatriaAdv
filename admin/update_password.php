<?php
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = $_SESSION['admin_id'];
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // 1. Basic Validation (Empty Fields)
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        header('Location: dashboard.php?error=Semua field harus diisi!#security');
        exit();
    }

    // 2. Password Length (Min 8 Characters)
    // We treat "8 kata" as 8 characters as per common usage, but we can be strict.
    if (strlen($new_password) < 8) {
        header('Location: dashboard.php?error=Password baru minimal harus 8 karakter!#security');
        exit();
    }

    // 3. Password Complexity (Must contain at least one symbol)
    // Regex for special characters: !@#$%^&*(),.?":{}|<>
    if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $new_password)) {
        header('Location: dashboard.php?error=Password baru harus mengandung minimal satu simbol unik (seperti #, @, $, dll)!#security');
        exit();
    }

    // 4. Confirm Password Match
    if ($new_password !== $confirm_password) {
        header('Location: dashboard.php?error=Konfirmasi password baru tidak cocok!#security');
        exit();
    }

    // 5. Verify Current Password from DB
    $stmt = $conn->prepare("SELECT password FROM admin_users WHERE id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if (!$admin || !password_verify($current_password, $admin['password'])) {
        header('Location: dashboard.php?error=Password lama yang Anda masukkan salah!#security');
        exit();
    }

    // 6. Check if New Password is same as Current Password
    if (password_verify($new_password, $admin['password'])) {
        header('Location: dashboard.php?error=Password baru tidak boleh sama dengan password lama demi keamanan!#security');
        exit();
    }

    // 7. Update Password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $update_stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
    $update_stmt->bind_param("si", $hashed_password, $admin_id);

    if ($update_stmt->execute()) {
        header('Location: dashboard.php?success=Password berhasil diperbarui! Silakan gunakan password baru untuk login berikutnya.#security');
    } else {
        header('Location: dashboard.php?error=Gagal memperbarui password. Silakan coba lagi.#security');
    }
    
    $stmt->close();
    if(isset($update_stmt)) $update_stmt->close();
    exit();
} else {
    header('Location: dashboard.php#security');
    exit();
}

