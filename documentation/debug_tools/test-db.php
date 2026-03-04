<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Database Connection - Karya Satria</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 800px;
            width: 100%;
        }
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .test-section {
            margin-bottom: 25px;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #ddd;
        }
        .test-section.success {
            background: #d4edda;
            border-left-color: #28a745;
        }
        .test-section.error {
            background: #f8d7da;
            border-left-color: #dc3545;
        }
        .test-section.info {
            background: #d1ecf1;
            border-left-color: #17a2b8;
        }
        .test-title {
            font-weight: bold;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .icon {
            font-size: 24px;
        }
        .test-result {
            font-size: 14px;
            line-height: 1.6;
        }
        .config-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #5568d3;
        }
        .instruction {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .instruction h3 {
            color: #856404;
            margin-bottom: 10px;
        }
        .instruction ol {
            margin-left: 20px;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Database Connection Test</h1>
        <p class="subtitle">Testing koneksi database untuk Karya Satria Website</p>

        <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        // Konfigurasi database (same as includes/db.php)
        define('DB_HOST', 'localhost');
        define('DB_USER', 'root');
        define('DB_PASS', '');
        define('DB_NAME', 'karya_satria');

        $root = dirname(__DIR__);
        $all_tests_passed = true;
        ?>

        <!-- Instruksi jika database belum ada -->
        <div class="instruction">
            <h3>📋 Jika Belum Import Database:</h3>
            <ol>
                <li>Buka phpMyAdmin: <a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a></li>
                <li>Klik tab <strong>"Import"</strong></li>
                <li>Klik <strong>"Choose File"</strong> → Pilih file <code>database.sql</code></li>
                <li>Scroll ke bawah, klik <strong>"Go"</strong></li>
                <li>Tunggu sampai selesai, lalu refresh halaman ini</li>
            </ol>
        </div>

        <!-- Test 1: Database Connection -->
        <div class="test-section <?php
            $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if ($conn->connect_error) {
                echo 'error';
                $all_tests_passed = false;
            } else {
                echo 'success';
                $conn->set_charset("utf8");
            }
        ?>">
            <div class="test-title">
                <span class="icon"><?php echo $conn->connect_error ? '❌' : '✅'; ?></span>
                <span>Test 1: Koneksi Database</span>
            </div>
            <div class="test-result">
                <?php
                if ($conn->connect_error) {
                    echo "<strong>GAGAL!</strong><br>";
                    echo "Error: " . $conn->connect_error . "<br>";
                    echo "<br><strong>Solusi:</strong><br>";
                    echo "1. Pastikan XAMPP MySQL sudah running<br>";
                    echo "2. Import file <code>database.sql</code> ke phpMyAdmin<br>";
                    echo "3. Cek kredensial database di bawah ini:<br>";
                    echo "<div class='config-box'>";
                    echo "DB_HOST: " . DB_HOST . "<br>";
                    echo "DB_USER: " . DB_USER . "<br>";
                    echo "DB_PASS: " . (DB_PASS ? '[ada password]' : '[kosong]') . "<br>";
                    echo "DB_NAME: " . DB_NAME;
                    echo "</div>";
                } else {
                    echo "<strong>BERHASIL!</strong><br>";
                    echo "Koneksi ke database <code>" . DB_NAME . "</code> sukses!<br>";
                    echo "MySQL Version: " . $conn->server_info;
                }
                ?>
            </div>
        </div>

        <?php if (!$conn->connect_error): ?>
            
            <!-- Test 2: Check Tables -->
            <div class="test-section <?php
                $tables_exist = 0;
                $required_tables = ['admin_users', 'content_sections', 'services', 'portfolio_items', 'images'];
                
                foreach ($required_tables as $table) {
                    $result = $conn->query("SHOW TABLES LIKE '$table'");
                    if ($result && $result->num_rows > 0) {
                        $tables_exist++;
                    }
                }
                
                echo ($tables_exist == count($required_tables)) ? 'success' : 'error';
                if ($tables_exist != count($required_tables)) $all_tests_passed = false;
            ?>">
                <div class="test-title">
                    <span class="icon"><?php echo ($tables_exist == count($required_tables)) ? '✅' : '❌'; ?></span>
                    <span>Test 2: Tabel Database</span>
                </div>
                <div class="test-result">
                    <strong>Tabel ditemukan: <?php echo $tables_exist; ?> / <?php echo count($required_tables); ?></strong><br>
                    <?php
                    foreach ($required_tables as $table) {
                        $result = $conn->query("SHOW TABLES LIKE '$table'");
                        $exists = ($result && $result->num_rows > 0);
                        echo ($exists ? '✅' : '❌') . " $table<br>";
                    }
                    
                    if ($tables_exist != count($required_tables)) {
                        echo "<br><strong>Solusi:</strong> Import ulang file <code>database.sql</code>";
                    }
                    ?>
                </div>
            </div>

            <!-- Test 3: Check Data -->
            <div class="test-section info">
                <div class="test-title">
                    <span class="icon">📊</span>
                    <span>Test 3: Jumlah Data</span>
                </div>
                <div class="test-result">
                    <table>
                        <thead>
                            <tr>
                                <th>Tabel</th>
                                <th>Jumlah Record</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $data_checks = [
                                'admin_users' => 1,
                                'content_sections' => 7,
                                'services' => 10,
                                'portfolio_items' => 8
                            ];
                            
                            foreach ($data_checks as $table => $expected) {
                                $result = $conn->query("SELECT COUNT(*) as count FROM $table");
                                if ($result) {
                                    $row = $result->fetch_assoc();
                                    $count = $row['count'];
                                    $status = ($count >= $expected) ? '✅' : '⚠️';
                                    echo "<tr>";
                                    echo "<td>$table</td>";
                                    echo "<td>$count</td>";
                                    echo "<td>$status</td>";
                                    echo "</tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Test 4: Admin Login Check -->
            <div class="test-section <?php
                $admin_result = $conn->query("SELECT * FROM admin_users WHERE username = 'admin'");
                echo ($admin_result && $admin_result->num_rows > 0) ? 'success' : 'error';
                if (!$admin_result || $admin_result->num_rows == 0) $all_tests_passed = false;
            ?>">
                <div class="test-title">
                    <span class="icon"><?php echo ($admin_result && $admin_result->num_rows > 0) ? '✅' : '❌'; ?></span>
                    <span>Test 4: Admin User</span>
                </div>
                <div class="test-result">
                    <?php
                    if ($admin_result && $admin_result->num_rows > 0) {
                        $admin = $admin_result->fetch_assoc();
                        echo "<strong>BERHASIL!</strong><br>";
                        echo "Username: <code>admin</code><br>";
                        echo "Email: <code>" . htmlspecialchars($admin['email']) . "</code><br>";
                        echo "Password (hash): <code>" . substr($admin['password'], 0, 20) . "...</code><br>";
                        echo "<br><strong>Default Login:</strong><br>";
                        echo "Username: <code>admin</code><br>";
                        echo "Password: <code>admin123</code>";
                    } else {
                        echo "<strong>GAGAL!</strong><br>";
                        echo "Admin user tidak ditemukan.<br>";
                        echo "<strong>Solusi:</strong> Import ulang file <code>database.sql</code>";
                    }
                    ?>
                </div>
            </div>

            <!-- Test 5: File Structure -->
            <div class="test-section <?php
                $files_ok = true;
                $required_files = [
                    'index.php',
                    'includes/db.php',
                    'admin/login.php',
                    'admin/dashboard.php',
                    'assets/style.css',
                    'assets/script.js'
                ];
                
                foreach ($required_files as $file) {
                    if (!file_exists($root . '/' . $file)) {
                        $files_ok = false;
                        break;
                    }
                }
                
                echo $files_ok ? 'success' : 'error';
                if (!$files_ok) $all_tests_passed = false;
            ?>">
                <div class="test-title">
                    <span class="icon"><?php echo $files_ok ? '✅' : '❌'; ?></span>
                    <span>Test 5: Struktur File</span>
                </div>
                <div class="test-result">
                    <?php
                    foreach ($required_files as $file) {
                        $exists = file_exists($root . '/' . $file);
                        echo ($exists ? '✅' : '❌') . " $file<br>";
                    }
                    ?>
                </div>
            </div>

        <?php endif; ?>

        <!-- Final Result -->
        <div class="test-section <?php echo $all_tests_passed ? 'success' : 'error'; ?>">
            <div class="test-title">
                <span class="icon"><?php echo $all_tests_passed ? '🎉' : '⚠️'; ?></span>
                <span>Hasil Akhir</span>
            </div>
            <div class="test-result">
                <?php
                if ($all_tests_passed) {
                    echo "<strong style='color: #28a745; font-size: 18px;'>SEMUA TEST BERHASIL! ✅</strong><br><br>";
                    echo "Website siap digunakan!<br>";
                    echo "<a href='../index.php' class='btn'>Buka Website</a> ";
                    echo "<a href='../admin/login.php' class='btn' style='background: #dc3545;'>Login Admin</a>";
                } else {
                    echo "<strong style='color: #dc3545; font-size: 18px;'>ADA MASALAH! ❌</strong><br><br>";
                    echo "Lihat pesan error di atas dan ikuti solusinya.<br>";
                    echo "Jika masih error, silakan import ulang <code>database.sql</code> ke phpMyAdmin.";
                }
                ?>
            </div>
        </div>

        <hr style="margin: 30px 0; border: none; border-top: 1px solid #ddd;">
        
        <div style="text-align: center; color: #666; font-size: 12px;">
            <p><strong>Tips:</strong></p>
            <p>Refresh halaman ini (F5) setelah import database untuk melihat perubahan</p>
            <p>File test ini bisa dihapus setelah website berjalan normal</p>
        </div>
    </div>
</body>
</html>
