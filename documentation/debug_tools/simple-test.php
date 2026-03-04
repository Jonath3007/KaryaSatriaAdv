<?php
// SIMPLE TEST - No fancy code, just basic check
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Simple Test</title></head><body>";
echo "<h1>Simple Test</h1>";

// Step 1: Check if file exists
echo "<h2>Step 1: Check includes/db.php</h2>";
if (file_exists('../includes/db.php')) {
    echo "✅ includes/db.php EXISTS<br>";
} else {
    echo "❌ includes/db.php NOT FOUND<br>";
    die("STOP HERE - File not found!");
}

// Step 2: Try to include
echo "<h2>Step 2: Include db.php</h2>";
try {
    require_once '../includes/db.php';
    echo "✅ Successfully included db.php<br>";
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "<br>";
    die("STOP HERE - Include failed!");
}

// Step 3: Check connection
echo "<h2>Step 3: Check \$conn variable</h2>";
if (isset($conn)) {
    echo "✅ \$conn variable exists<br>";
    echo "✅ MySQL version: " . $conn->server_info . "<br>";
} else {
    echo "❌ \$conn variable NOT SET<br>";
    die("STOP HERE!");
}

// Step 4: Try simple query
echo "<h2>Step 4: Test Database Query</h2>";
$result = $conn->query("SELECT 1 as test");
if ($result) {
    echo "✅ Simple query works!<br>";
    $row = $result->fetch_assoc();
    echo "✅ Query result: " . $row['test'] . "<br>";
} else {
    echo "❌ Query failed: " . $conn->error . "<br>";
}

// Step 5: Check tables
echo "<h2>Step 5: Check Tables</h2>";
$result = $conn->query("SHOW TABLES");
if ($result) {
    echo "✅ Found " . $result->num_rows . " tables:<br>";
    while ($row = $result->fetch_array()) {
        echo "- " . $row[0] . "<br>";
    }
} else {
    echo "❌ Error: " . $conn->error . "<br>";
}

// Step 6: Test content_sections query (like index.php does)
echo "<h2>Step 6: Test content_sections Query (EXACTLY like index.php)</h2>";
try {
    $stmt = $conn->prepare("SELECT section_title, section_content FROM content_sections WHERE section_name = ?");
    if (!$stmt) {
        echo "❌ Prepare failed: " . $conn->error . "<br>";
    } else {
        $section = 'hero_title';
        $stmt->bind_param("s", $section);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row) {
            echo "✅ Query successful!<br>";
            echo "✅ Result: " . htmlspecialchars($row['section_title']) . "<br>";
        } else {
            echo "❌ No data found for hero_title<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h2>🎉 HASIL:</h2>";
echo "<p>Jika SEMUA di atas ✅, berarti database OK. Masalahnya di index.php</p>";
echo "<p><a href='../index.php'>Coba buka index.php</a></p>";
echo "<p><a href='debug.php'>Lihat debug lengkap</a></p>";

echo "</body></html>";
?>
