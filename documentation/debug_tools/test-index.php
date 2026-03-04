<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Index - Karya Satria</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        h1 { color: #333; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test Index.php</h1>
        
        <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        echo "<h2>Loading includes/db.php...</h2>";
        require_once '../includes/db.php';
        echo "<p class='success'>✅ db.php loaded successfully!</p>";
        
        echo "<h2>Fetching content from database...</h2>";
        
        // Test fetching content exactly like original index.php
        $content = [];
        $sections = ['hero_title', 'hero_subtitle', 'about_title'];
        
        foreach ($sections as $section) {
            $stmt = $conn->prepare("SELECT section_title, section_content FROM content_sections WHERE section_name = ?");
            $stmt->bind_param("s", $section);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            
            if ($row) {
                $content[$section] = strpos($section, 'content') !== false ? $row['section_content'] : $row['section_title'];
                echo "<p class='success'>✅ $section: " . htmlspecialchars($content[$section]) . "</p>";
            } else {
                echo "<p class='error'>❌ $section: NOT FOUND</p>";
            }
        }
        
        echo "<hr>";
        echo "<h2>✅ Jika sampai sini tanpa error, berarti database connection OK!</h2>";
        echo "<p>Masalahnya mungkin di file index.php yang asli.</p>";
        echo "<p><a href='../index.php'>Coba buka index.php asli</a></p>";
        echo "<p><a href='simple-test.php'>Lihat simple test</a></p>";
        ?>
    </div>
</body>
</html>
