<?php
// CHECK ADMIN USER - Untuk debug login issue
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/db.php';

echo "<!DOCTYPE html><html><head><title>Check Admin User</title></head><body>";
echo "<h1>🔍 Check Admin User</h1>";

// Check if admin user exists
$result = $conn->query("SELECT * FROM admin_users WHERE username = 'admin'");

if ($result && $result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<h2>✅ Admin user ditemukan!</h2>";
    echo "<p><strong>Username:</strong> " . htmlspecialchars($admin['username']) . "</p>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($admin['email']) . "</p>";
    echo "<p><strong>Password Hash:</strong> " . substr($admin['password'], 0, 30) . "...</p>";
    echo "<p><strong>Created:</strong> " . $admin['created_at'] . "</p>";
    
    echo "<hr>";
    echo "<h2>🔐 Test Password</h2>";
    
    // Test password
    $test_password = 'admin123';
    if (password_verify($test_password, $admin['password'])) {
        echo "<p style='color: green;'><strong>✅ Password 'admin123' BENAR!</strong></p>";
        echo "<p>Login seharusnya bisa. Masalahnya mungkin di session.</p>";
    } else {
        echo "<p style='color: red;'><strong>❌ Password 'admin123' SALAH!</strong></p>";
        echo "<p>Password hash perlu di-reset.</p>";
        echo "<hr>";
        echo "<h3>🔧 FIX: Update Password</h3>";
        
        // Generate new hash
        $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
        echo "<p>Hash baru: <code>" . $new_hash . "</code></p>";
        
        // Update password
        $stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE username = 'admin'");
        $stmt->bind_param("s", $new_hash);
        if ($stmt->execute()) {
            echo "<p style='color: green;'><strong>✅ Password berhasil di-reset!</strong></p>";
            echo "<p>Silakan coba login lagi dengan: admin / admin123</p>";
        } else {
            echo "<p style='color: red;'>❌ Gagal update: " . $conn->error . "</p>";
        }
    }
} else {
    echo "<h2>❌ Admin user TIDAK ditemukan!</h2>";
    echo "<p>Perlu insert admin user baru.</p>";
    
    echo "<hr>";
    echo "<h3>🔧 FIX: Insert Admin User</h3>";
    
    $username = 'admin';
    $email = 'admin@karyasatria.com';
    $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO admin_users (username, password, email) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password_hash, $email);
    
    if ($stmt->execute()) {
        echo "<p style='color: green;'><strong>✅ Admin user berhasil dibuat!</strong></p>";
        echo "<p>Username: <code>admin</code></p>";
        echo "<p>Password: <code>admin123</code></p>";
    } else {
        echo "<p style='color: red;'>❌ Gagal insert: " . $conn->error . "</p>";
    }
}

echo "<hr>";
echo "<h2>📊 Check Portfolio Items</h2>";
$portfolio_result = $conn->query("SELECT * FROM portfolio_items");
if ($portfolio_result) {
    echo "<p>Jumlah portfolio: <strong>" . $portfolio_result->num_rows . "</strong></p>";
    
    if ($portfolio_result->num_rows > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Campaign Name</th><th>Main Image</th><th>Active</th></tr>";
        while ($row = $portfolio_result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['campaign_name']) . "</td>";
            echo "<td>" . htmlspecialchars(substr($row['main_image'], 0, 50)) . "...</td>";
            echo "<td>" . ($row['is_active'] ? 'Yes' : 'No') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠️ Portfolio kosong. Perlu insert data sample.</p>";
    }
}

echo "<hr>";
echo "<p><a href='../admin/login.php'>Coba Login Admin</a></p>";
echo "<p><a href='../index.php'>Lihat Website</a></p>";

echo "</body></html>";
?>
