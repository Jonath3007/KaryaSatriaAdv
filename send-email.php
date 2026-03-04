<?php
/**
 * PT Karya Satria Advertising - Contact Form Submission (PHPMailer + Brevo)
 * Deskripsi: Menangani pengiriman email dari landing page ke email perusahaan.
 * Gunakan composer install untuk menginstal PHPMailer: "phpmailer/phpmailer"
 */

// Set Timezone ke WIB (Asia/Jakarta)
date_default_timezone_set('Asia/Jakarta');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Autoloader dari Composer
$autoload_path = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoload_path)) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'PHPMailer tidak ditemukan. Silakan jalankan composer install.']);
    exit;
}
require $autoload_path;

// Memuat Konfigurasi Email (Brevo)
$config_path = __DIR__ . '/includes/config-email.php';
if (!file_exists($config_path)) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'File konfigurasi tidak ditemukan.']);
    exit;
}
$emailConfig = require $config_path;

// Pastikan request adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Method.']);
    exit;
}

// 1. Ambil & Sanitasi Input
$name    = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
$email   = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

// 2. Validasi Input Dasar
if (empty($name) || empty($email) || empty($message)) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Semua field (Name, Email, Message) wajib diisi.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Format email tidak valid.']);
    exit;
}

// Tambahan validasi panjang pesan jika diperlukan
if (strlen($message) < 5) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Pesan terlalu pendek.']);
    exit;
}

// 3. Proses Pengiriman dengan PHPMailer
$mail = new PHPMailer(true);

try {
    // Pengaturan Server SMTP
    $mail->isSMTP();
    $mail->Host       = $emailConfig['smtp_host'];
    $mail->SMTPAuth   = $emailConfig['smtp_auth'];
    $mail->Username   = $emailConfig['smtp_user'];
    $mail->Password   = $emailConfig['smtp_pass'];
    $mail->SMTPSecure = $emailConfig['smtp_secure']; // 'tls'
    $mail->Port       = $emailConfig['smtp_port'];   // 587

    // Pengirim & Penerima
    // PENTING: Brevo mewajibkan 'From' harus email yang sudah terverifikasi di dashboard Brevo.
    $mail->setFrom($emailConfig['sender_email'], $emailConfig['sender_name']);
    
    // Ke mana email notifikasi ini dikirim (Biasanya ke email perusahaan)
    $mail->addAddress($emailConfig['recipient_email'], $emailConfig['company_name']);
    
    // Reply-To disetel ke email customer yang mengisi form, supaya kalau di-reply langsung ke mereka
    $mail->addReplyTo($email, $name); 

    // Konten Email
    $mail->isHTML(true);
    $mail->Subject = "New Inquiry from: $name";
    
    // Body Email Modern
    $mailBody = "
    <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
        <h2 style='color: #ff0000;'>Pesan Baru dari Website</h2>
        <p>Anda menerima pesan baru melalui formulir kontak di website Karya Satria Advertising.</p>
        <hr style='border: 0; border-top: 1px solid #eee;'>
        <table style='width: 100%;'>
            <tr>
                <td style='width: 100px; font-weight: bold;'>Nama:</td>
                <td>$name</td>
            </tr>
            <tr>
                <td style='font-weight: bold;'>Email:</td>
                <td><a href='mailto:$email'>$email</a></td>
            </tr>
            <tr>
                <td style='font-weight: bold; vertical-align: top;'>Pesan:</td>
                <td style='padding-top: 5px;'>" . nl2br($message) . "</td>
            </tr>
        </table>
        <hr style='border: 0; border-top: 1px solid #eee;'>
        <p style='font-size: 12px; color: #888;'>Dikirim pada: " . date('Y-m-d H:i:s') . "</p>
    </div>
    ";

    $mail->Body    = $mailBody;
    $mail->AltBody = "Nama: $name\nEmail: $email\nPesan: $message";

    $mail->send();
    
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'message' => 'Terima kasih! Pesan Anda telah berhasil dikirim.']);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => "Gagal mengirim email. Error: {$mail->ErrorInfo}"]);
}
