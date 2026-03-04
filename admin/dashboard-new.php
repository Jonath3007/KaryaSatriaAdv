<?php
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}

// Get statistics
$stats = [];
$stats['portfolio'] = $conn->query("SELECT COUNT(*) as count FROM portfolio_items")->fetch_assoc()['count'];
$stats['services'] = $conn->query("SELECT COUNT(*) as count FROM services")->fetch_assoc()['count'];
$stats['images'] = $conn->query("SELECT COUNT(*) as count FROM images")->fetch_assoc()['count'];

// Get current page
$current_page = isset($_GET['page']) ? $_GET['page'] : 'content';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Karya Satria</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <h2>
                    <span class="logo-icon">KS</span>
                    Karya Satria
                </h2>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section-title">Main Menu</div>
                <ul>
                    <li class="nav-item">
                        <a href="?page=content" class="nav-link <?php echo $current_page == 'content' ? 'active' : ''; ?>">
                            <span class="nav-icon">📝</span>
                            Content Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?page=services" class="nav-link <?php echo $current_page == 'services' ? 'active' : ''; ?>">
                            <span class="nav-icon">⚙️</span>
                            Services
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?page=portfolio" class="nav-link <?php echo $current_page == 'portfolio' ? 'active' : ''; ?>">
                            <span class="nav-icon">📁</span>
                            Portfolio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?page=images" class="nav-link <?php echo $current_page == 'images' ? 'active' : ''; ?>">
                            <span class="nav-icon">🖼️</span>
                            Images
                        </a>
                    </li>
                </ul>
                
                <div class="nav-section-title">Actions</div>
                <ul>
                    <li class="nav-item">
                        <a href="../index.php" target="_blank" class="nav-link">
                            <span class="nav-icon">🌐</span>
                            View Website
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?logout=1" class="nav-link">
                            <span class="nav-icon">🚪</span>
                            Logout
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="admin-main">
            <header class="admin-header">
                <div class="header-title">
                    <h1>Dashboard</h1>
                </div>
                <div class="header-actions">
                    <span class="text-muted">Welcome, Admin</span>
                </div>
            </header>

            <div class="admin-content">
                <!-- STATS CARDS -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value"><?php echo $stats['portfolio']; ?></div>
                                <div class="stat-label">Portfolio Items</div>
                            </div>
                            <div class="stat-icon primary">📁</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value"><?php echo $stats['services']; ?></div>
                                <div class="stat-label">Services</div>
                            </div>
                            <div class="stat-icon success">⚙️</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value"><?php echo $stats['images']; ?></div>
                                <div class="stat-label">Uploaded Images</div>
                            </div>
                            <div class="stat-icon warning">🖼️</div>
                        </div>
                    </div>
                </div>

                <!-- ALERTS -->
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">
                        <span>✓</span>
                        <span>Operation completed successfully!</span>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <span>✗</span>
                        <span>An error occurred. Please try again.</span>
                    </div>
                <?php endif; ?>

                <!-- PAGE CONTENT -->
                <?php
                switch ($current_page) {
                    case 'content':
                        include 'pages/content.php';
                        break;
                    case 'services':
                        include 'pages/services.php';
                        break;
                    case 'portfolio':
                        include 'pages/portfolio.php';
                        break;
                    case 'images':
                        include 'pages/images.php';
                        break;
                    default:
                        include 'pages/content.php';
                }
                ?>
            </div>
        </main>
    </div>
</body>
</html>
