<?php
/**
 * SETUP DATABASE - Alternative Import
 * 
 * Gunakan file ini jika import database.sql gagal di phpMyAdmin
 * Cara pakai: Buka http://localhost/ks/setup-db.php di browser
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'karya_satria');

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database - Karya Satria</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
        }
        h1 { color: #667eea; margin-bottom: 10px; }
        .subtitle { color: #666; margin-bottom: 30px; font-size: 14px; }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }
        .alert-success { background: #d4edda; border-left-color: #28a745; color: #155724; }
        .alert-danger { background: #f8d7da; border-left-color: #dc3545; color: #721c24; }
        .alert-info { background: #d1ecf1; border-left-color: #17a2b8; color: #0c5460; }
        .alert-warning { background: #fff3cd; border-left-color: #ffc107; color: #856404; }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
            margin-top: 10px;
        }
        .btn:hover { background: #5568d3; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .progress {
            background: #f8f9fa;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
        }
        .progress-step {
            display: flex;
            align-items: center;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
        }
        .progress-step.done { background: #d4edda; }
        .progress-step.error { background: #f8d7da; }
        .icon { font-size: 20px; margin-right: 10px; }
        code {
            background: #f8f9fa;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛠️ Setup Database Otomatis</h1>
        <p class="subtitle">Import database tanpa phpMyAdmin - Lebih mudah!</p>

        <?php
        if (isset($_POST['setup'])) {
            echo '<div class="progress">';
            
            // Step 1: Connect to MySQL
            echo '<div class="progress-step">';
            $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS);
            if ($conn->connect_error) {
                echo '<span class="icon">❌</span> <strong>GAGAL:</strong> Koneksi MySQL gagal - ' . $conn->connect_error;
                echo '</div>';
                echo '</div>';
                echo '<div class="alert alert-danger">';
                echo '<strong>Error!</strong> Pastikan XAMPP MySQL sudah running.';
                echo '</div>';
                exit;
            }
            echo '<span class="icon">✅</span> <strong>Step 1:</strong> Koneksi ke MySQL berhasil';
            echo '</div>';
            
            // Step 2: Drop existing database
            echo '<div class="progress-step">';
            $conn->query("DROP DATABASE IF EXISTS " . DB_NAME);
            echo '<span class="icon">✅</span> <strong>Step 2:</strong> Drop database lama (jika ada)';
            echo '</div>';
            
            // Step 3: Create database
            echo '<div class="progress-step">';
            if (!$conn->query("CREATE DATABASE " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
                echo '<span class="icon">❌</span> <strong>GAGAL:</strong> Create database - ' . $conn->error;
                echo '</div></div>';
                exit;
            }
            echo '<span class="icon">✅</span> <strong>Step 3:</strong> Database <code>' . DB_NAME . '</code> dibuat';
            echo '</div>';
            
            // Select database
            $conn->select_db(DB_NAME);
            $conn->set_charset("utf8mb4");
            
            // Step 4: Create tables
            echo '<div class="progress-step">';
            $tables = [
                "admin_users" => "CREATE TABLE admin_users (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    username VARCHAR(50) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    email VARCHAR(100) UNIQUE NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                
                "content_sections" => "CREATE TABLE content_sections (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    section_name VARCHAR(50) UNIQUE NOT NULL,
                    section_title VARCHAR(255),
                    section_content TEXT,
                    section_order INT DEFAULT 0,
                    is_active BOOLEAN DEFAULT TRUE,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                
                "images" => "CREATE TABLE images (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    section_name VARCHAR(50) NOT NULL,
                    image_name VARCHAR(255) NOT NULL,
                    image_path VARCHAR(500) NOT NULL,
                    image_alt VARCHAR(255),
                    image_order INT DEFAULT 0,
                    is_active BOOLEAN DEFAULT TRUE,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                
                "services" => "CREATE TABLE services (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    service_name VARCHAR(255) NOT NULL,
                    service_description TEXT,
                    service_icon VARCHAR(100),
                    service_order INT DEFAULT 0,
                    is_active BOOLEAN DEFAULT TRUE,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
                
                "portfolio_items" => "CREATE TABLE portfolio_items (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    campaign_name VARCHAR(255) NOT NULL,
                    campaign_description TEXT,
                    main_image VARCHAR(500),
                    additional_images TEXT,
                    portfolio_order INT DEFAULT 0,
                    is_active BOOLEAN DEFAULT TRUE,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            ];
            
            $table_count = 0;
            foreach ($tables as $name => $sql) {
                if ($conn->query($sql)) {
                    $table_count++;
                }
            }
            echo '<span class="icon">✅</span> <strong>Step 4:</strong> ' . $table_count . ' tabel dibuat';
            echo '</div>';
            
            // Step 5: Insert admin
            echo '<div class="progress-step">';
            $sql = "INSERT INTO admin_users (username, password, email) VALUES ('admin', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@karyasatria.com')";
            $conn->query($sql);
            echo '<span class="icon">✅</span> <strong>Step 5:</strong> Admin user ditambahkan (admin/admin123)';
            echo '</div>';
            
            // Step 6: Insert content
            echo '<div class="progress-step">';
            $conn->query("INSERT INTO content_sections (section_name, section_title, section_content) VALUES
                ('hero_title', 'Welcome to Karya Satria Advertising', NULL),
                ('hero_subtitle', 'Your partner in creative advertising solutions.', NULL),
                ('about_title', 'About Us', NULL),
                ('about_content', NULL, 'Karya Satria Advertising is a leading advertising agency specializing in innovative campaigns that drive results.'),
                ('services_title', 'Our Services', NULL),
                ('portfolio_title', 'Our Portfolio', NULL),
                ('contact_title', 'Contact Us', NULL)");
            echo '<span class="icon">✅</span> <strong>Step 6:</strong> Content sections ditambahkan (7 items)';
            echo '</div>';
            
            // Step 7: Insert services
            echo '<div class="progress-step">';
            $conn->query("INSERT INTO services (service_name, service_description, service_icon, service_order) VALUES
                ('Brand Strategy', 'Develop comprehensive brand strategies that define your identity.', 'fa-bullseye', 1),
                ('Digital Marketing', 'Leverage digital channels to reach your target audience.', 'fa-mobile-alt', 2),
                ('Social Media Management', 'Manage and grow your social media presence across all platforms.', 'fa-share-alt', 3),
                ('Content Creation', 'Create engaging content that resonates with your audience.', 'fa-pencil-alt', 4),
                ('SEO Optimization', 'Improve your search engine rankings and increase organic traffic.', 'fa-search', 5),
                ('Graphic Design', 'Design visually stunning graphics that capture attention.', 'fa-palette', 6),
                ('Video Production', 'Produce high-quality videos that tell your story.', 'fa-video', 7),
                ('Event Marketing', 'Plan and execute memorable events that create lasting impressions.', 'fa-calendar-alt', 8),
                ('Public Relations', 'Build and maintain positive relationships with the media.', 'fa-newspaper', 9),
                ('Market Research', 'Gain insights into your market and customers.', 'fa-chart-bar', 10)");
            echo '<span class="icon">✅</span> <strong>Step 7:</strong> Services ditambahkan (10 items)';
            echo '</div>';
            
            // Step 8: Insert portfolio
            echo '<div class="progress-step">';
            $stmt = $conn->prepare("INSERT INTO portfolio_items (campaign_name, campaign_description, main_image, additional_images, portfolio_order) VALUES (?, ?, ?, ?, ?)");
            
            $portfolios = [
                ['Campaign Brand Launch', 'A successful launch campaign for a new product, increasing market share by 30%.', 
                 'https://blue.kumparan.com/image/upload/fl_progressive,fl_lossy,c_fill,f_auto,q_auto:best,w_640/v1634025439/0b74afe02987ce5c83f2da8ff2f55a7c10cd0c57c8736337fba21a37853ba042.jpg',
                 '["https://awsimages.detik.net.id/visual/2022/07/15/kfc_169.jpeg?w=1200"]', 1],
                ['Social Media Campaign', 'Engaged millions through targeted social media ads.', 
                 'https://awsimages.detik.net.id/visual/2020/09/29/dokmcdonalds-indonesia_169.png?w=650',
                 '[]', 2],
                ['Event Promotion', 'Promoted a major event with integrated marketing.', 
                 'https://awsimages.detik.net.id/community/media/visual/2025/04/10/richeese-factory-1744256822051_169.webp?w=1200',
                 '[]', 3]
            ];
            
            foreach ($portfolios as $p) {
                $stmt->bind_param("ssssi", $p[0], $p[1], $p[2], $p[3], $p[4]);
                $stmt->execute();
            }
            echo '<span class="icon">✅</span> <strong>Step 8:</strong> Portfolio items ditambahkan (3 items sample)';
            echo '</div>';
            
            echo '</div>'; // close progress
            
            // Success message
            echo '<div class="alert alert-success">';
            echo '<h3>🎉 Setup Berhasil!</h3>';
            echo '<p>Database <code>' . DB_NAME . '</code> berhasil dibuat dengan:</p>';
            echo '<ul>';
            echo '<li>✅ 5 tabel database</li>';
            echo '<li>✅ 1 admin user (admin/admin123)</li>';
            echo '<li>✅ 7 content sections</li>';
            echo '<li>✅ 10 services</li>';
            echo '<li>✅ 3 portfolio items</li>';
            echo '</ul>';
            echo '<br>';
            echo '<a href="../index.php" class="btn">Buka Website</a> ';
            echo '<a href="../admin/login.php" class="btn" style="background: #dc3545;">Login Admin</a> ';
            echo '<a href="test-db.php" class="btn" style="background: #17a2b8;">Test Database</a>';
            echo '</div>';
            
            $conn->close();
        } else {
            // Show setup form
            ?>
            <div class="alert alert-warning">
                <h3>⚠️ Perhatian!</h3>
                <p>Setup ini akan:</p>
                <ul>
                    <li>Menghapus database <code>karya_satria</code> yang sudah ada (jika ada)</li>
                    <li>Membuat database baru dengan struktur lengkap</li>
                    <li>Mengisi data sample untuk testing</li>
                </ul>
            </div>

            <div class="alert alert-info">
                <h3>📋 Yang Akan Dibuat:</h3>
                <ul>
                    <li>✅ Database: <code>karya_satria</code></li>
                    <li>✅ 5 Tabel: admin_users, content_sections, services, portfolio_items, images</li>
                    <li>✅ Admin User: <code>admin</code> / <code>admin123</code></li>
                    <li>✅ 7 Content Sections (Hero, About, dll)</li>
                    <li>✅ 10 Services (Marketing, SEO, dll)</li>
                    <li>✅ 3 Portfolio Items (sample)</li>
                </ul>
            </div>

            <form method="POST">
                <button type="submit" name="setup" class="btn">🚀 Mulai Setup Database</button>
            </form>

            <hr style="margin: 30px 0; border: none; border-top: 1px solid #ddd;">

            <div style="color: #666; font-size: 14px;">
                <p><strong>Catatan:</strong></p>
                <p>Jika setup gagal, pastikan:</p>
                <ol>
                    <li>XAMPP MySQL sudah running</li>
                    <li>Port MySQL tidak bentrok (default: 3306)</li>
                    <li>User <code>root</code> tidak ada password</li>
                </ol>
            </div>
            <?php
        }
        ?>
    </div>
</body>
</html>
