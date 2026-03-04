<?php
// SIMPLE FIX - Reset password & fix services
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/db.php';

echo "<html><head><title>Quick Fix</title></head><body>";
echo "<h1>🔧 Quick Fix Tool</h1>";

// FIX 1: Reset Admin Password
echo "<h2>1. Reset Admin Password</h2>";
$new_password = 'admin123';
$password_hash = password_hash($new_password, PASSWORD_DEFAULT);

// Delete old admin
$conn->query("DELETE FROM admin_users WHERE username = 'admin'");

// Insert new admin
$stmt = $conn->prepare("INSERT INTO admin_users (username, password, email) VALUES (?, ?, ?)");
$username = 'admin';
$email = 'admin@karyasatria.com';
$stmt->bind_param("sss", $username, $password_hash, $email);

if ($stmt->execute()) {
    echo "<p style='color: green;'>✅ Admin user berhasil di-reset!</p>";
    echo "<p><strong>Username:</strong> admin</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
} else {
    echo "<p style='color: red;'>❌ Gagal: " . $conn->error . "</p>";
}

// FIX 2: Fix Service Icons (ganti fa-xxx jadi emoji atau text sederhana)
echo "<hr><h2>2. Fix Service Icons</h2>";

$icon_fixes = [
    ['name' => 'Brand Strategy', 'icon' => '🎯'],
    ['name' => 'Digital Marketing', 'icon' => '📱'],
    ['name' => 'Social Media Management', 'icon' => '📢'],
    ['name' => 'Content Creation', 'icon' => '✍️'],
    ['name' => 'SEO Optimization', 'icon' => '🔍'],
    ['name' => 'Graphic Design', 'icon' => '🎨'],
    ['name' => 'Video Production', 'icon' => '🎥'],
    ['name' => 'Event Marketing', 'icon' => '🎪'],
    ['name' => 'Public Relations', 'icon' => '📰'],
    ['name' => 'Market Research', 'icon' => '📊']
];

$updated = 0;
foreach ($icon_fixes as $fix) {
    $stmt = $conn->prepare("UPDATE services SET service_icon = ? WHERE service_name = ?");
    $stmt->bind_param("ss", $fix['icon'], $fix['name']);
    if ($stmt->execute()) {
        $updated++;
    }
}

echo "<p style='color: green;'>✅ Berhasil update $updated service icons!</p>";
echo "<p>Icon text (fa-bullseye dll) sudah diganti dengan emoji! 🎉</p>";

// VERIFICATION
echo "<hr><h2>3. Verification</h2>";

// Check admin
$result = $conn->query("SELECT * FROM admin_users WHERE username = 'admin'");
if ($result && $result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<p>✅ Admin user: " . $admin['username'] . "</p>";
    
    // Test password
    if (password_verify('admin123', $admin['password'])) {
        echo "<p style='color: green; font-weight: bold;'>✅ Password 'admin123' VERIFIED!</p>";
    } else {
        echo "<p style='color: red;'>❌ Password verification failed</p>";
    }
}

// Check services
$services = $conn->query("SELECT service_name, service_icon FROM services LIMIT 5");
echo "<p><strong>Sample Services:</strong></p>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Service</th><th>Icon</th></tr>";
while ($row = $services->fetch_assoc()) {
    echo "<tr><td>" . htmlspecialchars($row['service_name']) . "</td><td style='font-size:24px;'>" . $row['service_icon'] . "</td></tr>";
}
echo "</table>";

echo "<hr>";
echo "<h2>🎉 SELESAI!</h2>";
echo "<p><strong>Sekarang coba:</strong></p>";
echo "<p>1. <a href='../admin/login.php' target='_blank'>Login Admin</a> (admin / admin123)</p>";
echo "<p>2. <a href='../index.php' target='_blank'>Lihat Website</a> (services icon sudah emoji)</p>";

echo "</body></html>";
?>
