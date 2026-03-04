<?php
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}

// Get stats
$portfolio_count = $conn->query("SELECT COUNT(*) as count FROM portfolio_items")->fetch_assoc()['count'];
$services_count = $conn->query("SELECT COUNT(*) as count FROM services")->fetch_assoc()['count'];
$images_count = $conn->query("SELECT COUNT(*) as count FROM images")->fetch_assoc()['count'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Karya Satria</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-wrapper">
        <!--SIDEBAR -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <h2>
                    <span class="logo-icon">KS</span>
                    Karya Satria
                </h2>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section-title">Dashboard</div>
                <ul>
                    <li class="nav-item">
                        <a href="dashboard2.php" class="nav-link active">
                            <span class="nav-icon">📊</span>
                            Overview
                        </a>
                    </li>
                </ul>
                
                <div class="nav-section-title">Management</div>
                <ul>
                    <li class="nav-item">
                        <a href="dashboard.php#content" class="nav-link">
                            <span class="nav-icon">📝</span>
                            Content
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="dashboard.php#services" class="nav-link">
                            <span class="nav-icon">⚙️</span>
                            Services
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="dashboard.php#portfolio" class="nav-link">
                            <span class="nav-icon">📁</span>
                            Portfolio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="dashboard.php#images" class="nav-link">
                            <span class="nav-icon">🖼️</span>
                            Images
                        </a>
                    </li>
                </ul>
                
                <div class="nav-section-title">Settings</div>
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

        <!-- MAIN -->
        <main class="admin-main">
            <header class="admin-header">
                <div class="header-title">
                    <h1>Dashboard Overview</h1>
                </div>
                <div class="header-actions">
                    <a href="../index.php" target="_blank" class="btn btn-primary btn-sm">
                        View Site
                    </a>
                </div>
            </header>

            <div class="admin-content">
                <!-- STATS -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value"><?php echo $portfolio_count; ?></div>
                                <div class="stat-label">Portfolio Items</div>
                            </div>
                            <div class="stat-icon primary">📁</div>
                        </div>
                        <a href="dashboard.php#portfolio" class="btn btn-sm btn-primary mt-2" style="width: 100%;">Manage</a>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value"><?php echo $services_count; ?></div>
                                <div class="stat-label">Services</div>
                            </div>
                            <div class="stat-icon success">⚙️</div>
                        </div>
                        <a href="dashboard.php#services" class="btn btn-sm btn-success mt-2" style="width: 100%;">Manage</a>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-value"><?php echo $images_count; ?></div>
                                <div class="stat-label">Uploaded Images</div>
                            </div>
                            <div class="stat-icon warning">🖼️</div>
                        </div>
                        <a href="dashboard.php#images" class="btn btn-sm btn-warning mt-2" style="width: 100%; background: #f59e0b; color:white;">Manage</a>
                    </div>
                </div>

                <!-- QUICK ACTIONS -->
                <div class="section">
                    <div class="section-header">
                        <h2 class="section-title">Quick Actions</h2>
                    </div>
                    <div class="section-body">
                        <div class="d-flex gap-2" style="flex-wrap: wrap;">
                            <a href="add_portfolio.php" class="btn btn-primary">➕ Add Portfolio</a>
                            <a href="add_service.php" class="btn btn-success">➕ Add Service</a>
                            <a href="dashboard.php#images" class="btn btn-secondary">📤 Upload Image</a>
                            <a href="dashboard.php#content" class="btn btn-secondary">✏️ Edit Content</a>
                        </div>
                    </div>
                </div>

                <!-- RECENT PORTFOLIO -->
                <div class="section">
                    <div class="section-header">
                        <h2 class="section-title">Recent Portfolio Items</h2>
                        <a href="dashboard.php#portfolio" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="section-body">
                        <div class="table-container">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Campaign Name</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $portfolio = $conn->query("SELECT * FROM portfolio_items ORDER BY created_at DESC LIMIT 5");
                                    while ($item = $portfolio->fetch_assoc()):
                                    ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($item['campaign_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars(substr($item['campaign_description'], 0, 60)) . '...'; ?></td>
                                        <td>
                                            <?php if ($item['is_active']): ?>
                                                <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="table-actions">
                                                <a href="edit_portfolio.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                                <a href="delete_portfolio.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this item?')">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- RECENT IMAGES -->
                <div class="section">
                    <div class="section-header">
                        <h2 class="section-title">Recently Uploaded Images</h2>
                        <a href="dashboard.php#images" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="section-body">
                        <div class="image-grid">
                            <?php
                            $images = $conn->query("SELECT * FROM images ORDER BY created_at DESC LIMIT 6");
                            while ($img = $images->fetch_assoc()):
                            ?>
                            <div class="image-item">
                                <img src="<?php echo htmlspecialchars($img['image_path']); ?>" alt="<?php echo htmlspecialchars($img['image_alt']); ?>">
                                <div class="image-overlay">
                                    <a href="delete_image.php?id=<?php echo $img['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
