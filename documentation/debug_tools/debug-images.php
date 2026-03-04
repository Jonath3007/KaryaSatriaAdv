<?php
// FIX IMAGE PATHS - Debug & Fix
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/db.php';

echo "<html><head><title>Fix Image Paths</title></head><body style='font-family: Arial; padding: 20px;'>";
echo "<h1>🔧 Image Path Fixer</h1>";

// Check images in database
echo "<h2>1. Images in Database:</h2>";
$images = $conn->query("SELECT * FROM images");
if ($images->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Section</th><th>Image Path</th><th>Status</th><th>Preview</th></tr>";
    
    while ($img = $images->fetch_assoc()) {
        $full_path = 'd:/XAMPP/htdocs/ks/' . str_replace(SITE_URL . '/', '', $img['image_path']);
        $file_exists = file_exists($full_path);
        
        echo "<tr>";
        echo "<td>" . $img['id'] . "</td>";
        echo "<td>" . htmlspecialchars($img['section_name']) . "</td>";
        echo "<td><code>" . htmlspecialchars($img['image_path']) . "</code></td>";
        echo "<td>" . ($file_exists ? '✅ Exists' : '❌ Not Found') . "</td>";
        echo "<td>";
        if ($file_exists) {
            echo "<img src='" . htmlspecialchars($img['image_path']) . "' style='max-width: 100px; max-height: 100px;'>";
        } else {
            echo "N/A";
        }
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>⚠️ No images in database.</p>";
}

// Check filesystem
echo "<hr><h2>2. Files in /uploads folder:</h2>";
$uploads_dir = 'd:/XAMPP/htdocs/ks/uploads';
if (is_dir($uploads_dir)) {
    $files = scandir($uploads_dir);
    $image_files = array_filter($files, function($file) use ($uploads_dir) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']) && is_file($uploads_dir . '/' . $file);
    });
    
    if (count($image_files) > 0) {
        echo "<ul>";
        foreach ($image_files as $file) {
           $web_path = SITE_URL . '/uploads/' . $file;
            echo "<li>";
            echo "<strong>$file</strong> → ";
            echo "<code>$web_path</code> ";
            echo "<img src='$web_path' style='max-width: 100px; max-height: 100px; vertical-align: middle;'>";
            echo "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>⚠️ No image files in uploads folder.</p>";
    }
} else {
    echo "<p>❌ Uploads folder tidak ditemukan!</p>";
}

// Fix Solution
echo "<hr><h2>3. Auto-Fix</h2>";
echo "<p>Pastikan:</p>";
echo "<ul>";
echo "<li>✅ SITE_URL di includes/db.php: <code>" . SITE_URL . "</code></li>";
echo "<li>✅ UPLOAD_PATH: <code>" . UPLOAD_PATH . "</code></li>";
echo "<li>✅ UPLOAD_URL: <code>" . UPLOAD_URL . "</code></li>";
echo "</ul>";

echo "<hr>";
echo "<h2>4. Test Image Display in Hero Background</h2>";
$hero_bg = $conn->query("SELECT * FROM images WHERE section_name = 'hero' OR section_name = 'Hero Background' LIMIT 1");
if ($hero_bg && $hero_bg->num_rows > 0) {
    $bg = $hero_bg->fetch_assoc();
    echo "<p>✅ Hero background found:</p>";
    echo "<p><code>" . htmlspecialchars($bg['image_path']) . "</code></p>";
    echo "<div style='width: 100%; height: 300px; background-image: url(" . htmlspecialchars($bg['image_path']) . "); background-size: cover; background-position: center; border: 2px solid #ccc;'>";
    echo "<div style='padding: 50px; background: rgba(0,0,0,0.5); color: white; text-align: center;'>";
    echo "<h1>Test Hero Background</h1>";
    echo "<p>Jika gambar muncul di sini, berarti path OK!</p>";
    echo "</div></div>";
} else {
    echo "<p>⚠️ No hero background in database.</p>";
    echo "<p>Upload gambar dengan section 'Hero Background' di dashboard!</p>";
}

echo "<hr>";
echo "<p><a href='../admin/dashboard.php'>← Back to Dashboard</a> | ";
echo "<a href='../admin/dashboard2.php'>New Dashboard</a> | ";
echo "<a href='../index.php'>View Website</a></p>";

echo "</body></html>";
?>
