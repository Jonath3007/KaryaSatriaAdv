<?php
/**
 * DEBUG FILE - Cari Tau Error yang Sebenarnya
 * Buka: http://localhost/ks/debug.php
 */

// Aktifkan SEMUA error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Define root path
$root = dirname(__DIR__);

echo "<!DOCTYPE html>";
echo "<html><head><title>Debug - Karya Satria</title>";
echo "<style>
    body { font-family: Arial; padding: 20px; background: #f5f5f5; }
    .box { background: white; padding: 20px; margin: 10px 0; border-radius: 5px; border-left: 4px solid #666; }
    .success { border-left-color: #28a745; background: #d4edda; }
    .error { border-left-color: #dc3545; background: #f8d7da; }
    .warning { border-left-color: #ffc107; background: #fff3cd; }
    h1 { color: #333; }
    h3 { margin: 0 0 10px 0; }
    code { background: #f8f9fa; padding: 2px 6px; border-radius: 3px; }
    pre { background: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
</style></head><body>";

echo "<h1>🔍 Debug Information</h1>";

// Test 1: PHP Version
echo "<div class='box success'>";
echo "<h3>✅ PHP Version</h3>";
echo "Version: " . phpversion() . "<br>";
echo "Required: 7.0+";
echo "</div>";

// Test 2: Check if files exist
echo "<div class='box'>";
echo "<h3>📁 File Check</h3>";
$files = [
    'index.php',
    'includes/db.php',
    'admin/login.php',
    'assets/style.css',
    'assets/script.js'
];
foreach ($files as $file) {
    $exists = file_exists($root . '/' . $file);
    echo ($exists ? '✅' : '❌') . " $file<br>";
}
echo "</div>";

// Test 3: Try to include db.php
echo "<div class='box'>";
echo "<h3>🔌 Database Connection Test</h3>";
try {
    if (file_exists($root . '/includes/db.php')) {
        ob_start();
        require_once $root . '/includes/db.php';
        $output = ob_get_clean();
        
        if ($output) {
            echo "<div class='error'><strong>Warning:</strong> db.php menghasilkan output:<pre>" . htmlspecialchars($output) . "</pre></div>";
        }
        
        if (isset($conn)) {
            echo "✅ includes/db.php berhasil di-load<br>";
            echo "✅ Variable \$conn ada<br>";
            echo "✅ Database: " . htmlspecialchars($conn->server_info) . "<br>";
        } else {
            echo "❌ includes/db.php di-load tapi \$conn tidak ada<br>";
        }
    } else {
        echo "❌ File includes/db.php TIDAK DITEMUKAN!<br>";
    }
} catch (Exception $e) {
    echo "<div class='error'>";
    echo "❌ <strong>ERROR saat load db.php:</strong><br>";
    echo htmlspecialchars($e->getMessage());
    echo "</div>";
}
echo "</div>";

// Test 4: Check database tables
if (isset($conn) && !$conn->connect_error) {
    echo "<div class='box success'>";
    echo "<h3>📊 Database Tables</h3>";
    $result = $conn->query("SHOW TABLES");
    if ($result) {
        echo "Tabel ditemukan: " . $result->num_rows . "<br><br>";
        while ($row = $result->fetch_array()) {
            echo "✅ " . $row[0] . "<br>";
        }
    }
    echo "</div>";
}

// Test 5: Try to load index.php (tanpa execute)
echo "<div class='box'>";
echo "<h3>📄 index.php Syntax Check</h3>";
try {
    $index_content = file_get_contents($root . '/index.php');
    if ($index_content === false) {
        echo "❌ Tidak bisa baca index.php<br>";
    } else {
        echo "✅ index.php bisa dibaca (" . strlen($index_content) . " bytes)<br>";
        
        // Check syntax
        $result = exec('php -l ' . escapeshellarg($root . '/index.php') . ' 2>&1', $output, $return_var);
        if ($return_var === 0) {
            echo "✅ Syntax index.php OK<br>";
        } else {
            echo "<div class='error'>";
            echo "❌ <strong>Syntax Error di index.php:</strong><br>";
            echo "<pre>" . htmlspecialchars(implode("\n", $output)) . "</pre>";
            echo "</div>";
        }
    }
} catch (Exception $e) {
    echo "❌ Error: " . htmlspecialchars($e->getMessage());
}
echo "</div>";

// Test 6: Session check
echo "<div class='box'>";
echo "<h3>🔐 Session Check</h3>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "✅ Session sudah aktif<br>";
} else if (session_status() === PHP_SESSION_NONE) {
    echo "⚠️ Session belum start<br>";
} else {
    echo "❌ Session disabled<br>";
}
echo "Session save path: " . session_save_path() . "<br>";
echo "</div>";

// Test 7: Error log location
echo "<div class='box warning'>";
echo "<h3>📝 Error Log Location</h3>";
echo "PHP Error Log: <code>" . ini_get('error_log') . "</code><br>";
echo "Display Errors: " . (ini_get('display_errors') ? 'ON' : 'OFF') . "<br>";
echo "Log Errors: " . (ini_get('log_errors') ? 'ON' : 'OFF') . "<br>";
echo "</div>";

// Test 8: Permissions
echo "<div class='box'>";
echo "<h3>🔒 File Permissions</h3>";
$check_perms = ['uploads/', 'includes/', 'index.php'];
foreach ($check_perms as $path) {
    if (file_exists($root . '/' . $path)) {
        $perms = substr(sprintf('%o', fileperms($root . '/' . $path)), -4);
        echo "📁 $path: $perms<br>";
    }
}
echo "</div>";

// Final recommendation
echo "<div class='box warning'>";
echo "<h3>💡 Langkah Selanjutnya</h3>";
echo "<ol>";
echo "<li>Cek semua bagian di atas, cari yang ❌ merah</li>";
echo "<li>Jika ada error di <code>db.php</code> atau <code>index.php</code>, screenshot dan kirim ke saya</li>";
echo "<li>Cek file error log Apache di: <code>C:\\xampp\\apache\\logs\\error.log</code></li>";
echo "<li>Jika masih bingung, screenshot SEMUA halaman ini dan kirim!</li>";
echo "</ol>";
echo "</div>";

echo "</body></html>";
?>
