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

// Ensure required content sections exist
$required_sections = [
    'hero_title', 'hero_subtitle',
    'feature_1_val', 'feature_1_desc',
    'feature_2_val', 'feature_2_desc',
    'feature_3_val', 'feature_3_desc',
    'we_provide_title',
    'portfolio_title', 'portfolio_desc',
    'discuss_title', 'discuss_desc',
    'clients_title'
];

$stmt = $conn->prepare("INSERT IGNORE INTO content_sections (section_name, section_title, section_content) VALUES (?, '', '')");
foreach ($required_sections as $sec) {
    $stmt->bind_param("s", $sec);
    $stmt->execute();
}

// Get Statistics
$stats = [];
$stats['portfolio'] = $conn->query("SELECT COUNT(*) as count FROM portfolio_items")->fetch_assoc()['count'];
$stats['services'] = $conn->query("SELECT COUNT(*) as count FROM services")->fetch_assoc()['count'];
$stats['clients'] = $conn->query("SELECT COUNT(*) as count FROM clients")->fetch_assoc()['count'];
// removed images stat
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Karya Satria</title>
    <link rel="stylesheet" href="admin-style.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Global & Layout Enhancements */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f1f5f9;
        }

        .admin-sidebar {
            background: #111827 !important; /* Deeper Navy */
            border-right: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-brand {
            background: #fff !important;
            padding: 1.25rem !important;
            margin-bottom: 1.5rem !important;
            border: none !important;
            border-bottom: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        .nav-link {
            border-radius: 12px;
            margin: 4px 12px;
            padding: 12px 16px !important;
            font-weight: 500;
            color: #94a3b8 !important;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link:hover {
            color: #fff !important;
            background: rgba(255,255,255,0.05) !important;
        }

        .nav-link.active {
            color: #fff !important;
            background: #ef4444 !important;
            box-shadow: none !important;
        }

        .nav-link.active::before { display: none; }

        .admin-header {
            background: rgba(255,255,255,0.8) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 1.25rem 2.5rem !important;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        #page-title {
            font-weight: 800;
            color: #0f172a;
            font-size: 1.25rem;
            text-transform: capitalize;
            letter-spacing: -0.02em;
        }

        .admin-badge {
            background: #fff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        /* Premium Security Section Overhaul */
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-security-container {
            padding-top: 2rem;
            padding-bottom: 4rem;
        }

        .security-card {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 32px !important;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05) !important;
            transition: transform 0.3s ease;
        }

        .modern-input {
            background: #f8fafc !important;
            border: 2px solid #f1f5f9 !important;
            padding: 16px 50px 16px 55px !important;
            font-size: 0.95rem !important;
            font-weight: 500 !important;
            border-radius: 16px !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            width: 100%;
        }

        .modern-input:focus {
            background: #ffffff !important;
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1) !important;
            outline: none;
        }

        .input-icon-left {
            position: absolute;
            left: 22px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.25rem;
            opacity: 0.8;
            pointer-events: none;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-modern-wrapper {
            position: relative;
            width: 100%;
        }

        .password-toggle-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 8px;
            cursor: pointer;
            color: #94a3b8;
            transition: all 0.2s;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
            border-radius: 50%;
        }

        .password-toggle-btn:hover { 
            color: #ef4444; 
            background: rgba(0,0,0,0.03);
        }

        .security-divider {
            margin: 45px 0;
            display: flex;
            align-items: center;
            text-align: center;
        }

        .password-analysis {
            background: #ffffff !important;
            border: 2px solid #f1f5f9 !important;
            padding: 1.75rem !important;
            border-radius: 20px;
        }

        .strength-segment {
            height: 8px !important;
            border-radius: 10px !important;
            transition: all 0.3s;
        }

        .premium-submit-btn {
            width: 100%;
            padding: 20px !important;
            border-radius: 20px !important;
            font-size: 1rem !important;
            font-weight: 800;
            letter-spacing: 0.025em !important;
            text-transform: uppercase !important;
            background: #ef4444 !important;
            color: white;
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 8px 16px -4px rgba(239, 68, 68, 0.45) !important;
        }

        .premium-submit-btn:hover {
            background: #dc2626 !important;
            transform: translateY(-3px) !important;
            box-shadow: 0 12px 20px -4px rgba(239, 68, 68, 0.5) !important;
        }

        .btn-shine {
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: all 0.6s;
            pointer-events: none;
        }

        .premium-submit-btn:hover .btn-shine { left: 100%; }

        .checklist-item.active { color: #10b981 !important; }

        .checklist-item.active .status-indicator {
            background: #10b981 !important;
            border-color: #10b981 !important;
            color: white;
        }

        .checklist-item.active .status-indicator::after { content: '✓'; }

        .status-indicator {
            margin-right: 10px;
            width: 18px;
            height: 18px;
            background: #fff;
            border: 2px solid #e2e8f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.6rem;
        }

        #section-security .security-card:hover { transform: translateY(-3px); }

        .premium-swal-popup {
            border-radius: 24px !important;
            padding: 2rem !important;
        }

        #section-security .security-card {
            overflow: visible !important;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(4px);
            z-index: 990;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        /* RESPONSIVE DESIGN - MOBILE & TABLET */
        @media (max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                width: 280px !important;
            }
            .admin-sidebar.active {
                transform: translateX(0);
            }
            .admin-main {
                margin-left: 0 !important;
            }
            #sidebar-toggle {
                display: block !important;
            }
            .sidebar-overlay.active {
                display: block !important;
                opacity: 1;
                pointer-events: auto;
            }
            .admin-header {
                padding: 1rem 1.5rem !important;
            }
            .welcome-text {
                display: none;
            }
            .admin-card-grid {
                grid-template-columns: 1fr !important;
            }
            .stats-grid {
                grid-template-columns: 1fr !important;
            }
            .section-security-container {
                padding: 1rem !important;
            }
            .security-card .card-body {
                padding: 2rem 1.5rem !important;
            }
            .security-header h2 {
                font-size: 1.75rem !important;
            }
            .checklist-grid {
                grid-template-columns: 1fr !important;
                gap: 10px !important;
            }
            .modern-input {
                padding: 14px 45px 14px 20px !important; /* Adjusted for no left icon */
            }
            .admin-content {
                padding: 1rem !important;
            }
            .table-container {
                overflow-x: visible !important;
            }
            .admin-table thead {
                display: none;
            }
            .admin-table, .admin-table tbody, .admin-table tr, .admin-table td {
                display: block;
                width: 100%;
            }
            .admin-table tr {
                margin-bottom: 1.25rem;
                background: #fff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                padding: 1.25rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            }
            .admin-table td {
                padding: 0.6rem 0 !important;
                border: none !important;
                display: flex;
                flex-direction: column;
                gap: 4px;
                text-align: center !important;
                align-items: center !important;
            }
            .admin-table td::before {
                content: attr(data-label);
                font-size: 0.65rem;
                font-weight: 800;
                text-transform: uppercase;
                color: #94a3b8;
                letter-spacing: 0.05em;
                margin-bottom: 2px;
            }
            .admin-table td:last-child {
                border-top: 1px solid #f1f5f9 !important;
                margin-top: 0.5rem;
                padding-top: 1rem !important;
                flex-direction: row;
                justify-content: center;
                gap: 10px;
            }
            .admin-table td:last-child::before {
                display: none;
            }
            .admin-table td strong {
                font-size: 1.05rem;
                color: #0f172a;
            }
        }

        @media (max-width: 576px) {
            .header-title h1 {
                font-size: 1rem !important;
            }
            .premium-submit-btn {
                padding: 15px !important;
                font-size: 0.9rem !important;
            }
            .security-divider {
                margin: 25px 0 !important;
            }
        }
    </style>

</head>
<body>
    <!-- Overlay for mobile sidebar -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <div class="admin-wrapper">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <button class="mobile-close-btn" onclick="toggleSidebar()">✕</button>
            <div class="sidebar-brand">
                <h2>
                    <img src="../assets/logoks.png" alt="Karya Satria" style="max-height: 45px; vertical-align: middle;">
                    <!-- Text hidden as per request to replace text with logo -->
                </h2>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section-title">Main Menu</div>
                <ul>
                    <li class="nav-item">
                        <a href="#overview" class="nav-link active" onclick="showSection('overview'); if(window.innerWidth<=768) toggleSidebar();">
                            <span class="nav-icon">📊</span>
                            Overview
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#content" class="nav-link" onclick="showSection('content'); if(window.innerWidth<=768) toggleSidebar();">
                            <span class="nav-icon">📝</span>
                            Section Content
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#services" class="nav-link" onclick="showSection('services'); if(window.innerWidth<=768) toggleSidebar();">
                            <span class="nav-icon">⚙️</span>
                            Services
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#portfolio" class="nav-link" onclick="showSection('portfolio'); if(window.innerWidth<=768) toggleSidebar();">
                            <span class="nav-icon">📁</span>
                            Portfolio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#clients" class="nav-link" onclick="showSection('clients'); if(window.innerWidth<=768) toggleSidebar();">
                            <span class="nav-icon">🤝</span>
                            Clients Logo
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
                        <a href="#security" class="nav-link" onclick="showSection('security'); if(window.innerWidth<=768) toggleSidebar();">
                            <span class="nav-icon">🔒</span>
                            Account Security
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" onclick="confirmLogout(event)" class="nav-link">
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
                <div class="d-flex align-items-center">
                    <button id="sidebar-toggle" onclick="toggleSidebar()" style="display: none; background: none; border: none; font-size: 1.5rem; cursor: pointer; margin-right: 1rem;">☰</button>
                    <div class="header-title">
                        <h1 id="page-title" style="letter-spacing: -0.02em;">Dashboard Overview</h1>
                    </div>
                </div>
                <div class="header-actions">
                    <div class="admin-badge" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 6px 14px; border-radius: 20px; display: flex; align-items: center; gap: 8px;">
                        <span style="width: 8px; height: 8px; background: #10b981; border-radius: 50%;"></span>
                        <span class="welcome-text" style="font-size: 0.85rem; font-weight: 600; color: #475569;">Administrator</span>
                    </div>
                </div>
            </header>

            <div class="admin-content">
                
                <!-- Flash Messages using SweetAlert2 -->
                <script>
                    window.addEventListener('DOMContentLoaded', () => {
                        const urlParams = new URLSearchParams(window.location.search);
                        if (urlParams.has('success')) {
                                Swal.fire({
                                icon: 'success',
                                title: '<span style="color: #10b981">Berhasil!</span>',
                                text: urlParams.get('success'),
                                timer: 4000,
                                showConfirmButton: false,
                                timerProgressBar: true,
                                background: '#ffffff',
                                iconColor: '#10b981',
                                customClass: {
                                    popup: 'premium-swal-popup'
                                }
                            });
                            // Clean up URL
                            window.history.replaceState({}, document.title, window.location.pathname + window.location.hash);
                        } else if (urlParams.has('error')) {
                            Swal.fire({
                                icon: 'error',
                                title: '<span style="color: #ef4444">Terjadi Kesalahan</span>',
                                text: urlParams.get('error'),
                                confirmButtonColor: '#ef4444',
                                background: '#ffffff',
                                iconColor: '#ef4444',
                                customClass: {
                                    popup: 'premium-swal-popup'
                                }
                            });
                            // Clean up URL
                            window.history.replaceState({}, document.title, window.location.pathname + window.location.hash);
                        }
                    });
                </script>


                <!-- OVERVIEW SECTION -->
                <div id="section-overview" class="content-section-wrapper">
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
                                    <div class="stat-value"><?php echo $stats['clients']; ?></div>
                                    <div class="stat-label">Clients</div>
                                </div>
                                <div class="stat-icon info" style="background: #0ea5e9; color: white;">🤝</div>
                            </div>
                        </div>
                    </div>

                    <div class="section mt-4">
                        <div class="section-header">
                            <h2 class="section-title">Quick Actions</h2>
                        </div>
                        <div class="section-body d-flex gap-2">
                            <button onclick="addPortfolio()" class="btn btn-primary">➕ Add Portfolio</button>
                            <button onclick="addService()" class="btn btn-success">➕ Add Service</button>
                            <button onclick="addClient()" class="btn btn-info" style="background: #0ea5e9; color: white;">➕ Add Client Logo</button>
                        </div>
                    </div>
                </div>

                <!-- CONTENT MANAGEMENT SECTION -->
                <div id="section-content" class="content-section-wrapper" style="display: none;">
                    <div class="section">
                        <div class="section-header">
                            <h2 class="section-title">Edit Section Content</h2>
                        </div>
                        <div class="section-body">
                            <div class="admin-card-grid">
                            <?php
                            $content_sections_data = [
                                ['id' => 'hero_title', 'label' => 'Hero: Main Title', 'has_title' => true, 'has_content' => true],
                                ['id' => 'hero_subtitle', 'label' => 'Hero: Subtitle', 'has_title' => true, 'has_content' => false],
                                
                                ['id' => 'feature_1_val', 'label' => 'Feature 1: Value', 'has_title' => true, 'has_content' => true],
                                ['id' => 'feature_1_desc', 'label' => 'Feature 1: Description', 'has_title' => false, 'has_content' => true],
                                
                                ['id' => 'feature_2_val', 'label' => 'Feature 2: Value', 'has_title' => true, 'has_content' => true],
                                ['id' => 'feature_2_desc', 'label' => 'Feature 2: Description', 'has_title' => false, 'has_content' => true],
                                
                                ['id' => 'feature_3_val', 'label' => 'Feature 3: Value', 'has_title' => true, 'has_content' => true],
                                ['id' => 'feature_3_desc', 'label' => 'Feature 3: Description', 'has_title' => false, 'has_content' => true],
                                
                                ['id' => 'we_provide_title', 'label' => 'Services Section Heading', 'has_title' => true, 'has_content' => false],
                                
                                ['id' => 'portfolio_title', 'label' => 'Portfolio Section Heading', 'has_title' => true, 'has_content' => false],
                                ['id' => 'portfolio_desc', 'label' => 'Portfolio Description', 'has_title' => false, 'has_content' => true],

                                ['id' => 'discuss_title', 'label' => 'Discuss Section Heading', 'has_title' => true, 'has_content' => false],
                                ['id' => 'discuss_desc', 'label' => 'Discuss Subtitle', 'has_title' => false, 'has_content' => true],
                                
                                ['id' => 'clients_title', 'label' => 'Clients Section Heading', 'has_title' => true, 'has_content' => false],
                            ];

                            foreach ($content_sections_data as $sec) {
                                $section = $sec['id'];
                                $stmt = $conn->prepare("SELECT section_title, section_content FROM content_sections WHERE section_name = ?");
                                $stmt->bind_param("s", $section);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                $data = $result->fetch_assoc();
                                ?>
                                <div class="section-card">
                                    <form class="admin-form" method="POST" action="update_content_v2.php">
                                        <input type="hidden" name="section_name" value="<?php echo $section; ?>">
                                        <div class="form-group">
                                            <label class="form-label" style="font-weight: 600; color: var(--primary-color);">
                                                <?php echo $sec['label']; ?>
                                            </label>
                                            
                                            <?php if ($sec['has_title']): ?>
                                            <input type="text" name="title" class="form-control mb-2" placeholder="Title/Heading" value="<?php echo htmlspecialchars($data['section_title'] ?? ''); ?>">
                                            <?php endif; ?>
                                            
                                            <?php if ($sec['has_content']): ?>
                                            <textarea name="content" class="form-control" placeholder="Content/Description" style="min-height: 80px;"><?php echo htmlspecialchars($data['section_content'] ?? ''); ?></textarea>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-right mt-2">
                                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                        </div>
                                    </form>
                                </div>
                            <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SERVICES MANAGEMENT SECTION -->
                <div id="section-services" class="content-section-wrapper" style="display: none;">
                    <div class="section">
                        <div class="section-header">
                            <h2 class="section-title">Services</h2>
                            <button onclick="addService()" class="btn btn-primary btn-sm">Add New Service</button>
                        </div>
                        <div class="section-body">
                            <div class="table-container">
                                <table class="admin-table">
                                    <thead>
                                        <tr>
                                            <th>Style</th>
                                            <th>Image/Icon</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th width="150">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $result = $conn->query("SELECT * FROM services ORDER BY service_order");
                                        while ($service = $result->fetch_assoc()):
                                        ?>
                                        <tr>
                                            <td data-label="Style">
                                                <span class="badge" style="background: <?php echo ($service['service_bg_type'] == 'red' ? 'red' : '#e9eff5'); ?>; color: <?php echo ($service['service_bg_type'] == 'red' ? 'white' : 'black'); ?>; padding: 5px 10px; border-radius: 4px;">
                                                    <?php echo strtoupper($service['service_bg_type']); ?>
                                                </span>
                                            </td>
                                            <td data-label="Image/Icon">
                                                <?php if($service['service_image']): ?>
                                                    <img src="../<?php echo $service['service_image']; ?>" style="width: 50px; height: 50px; object-fit: contain;">
                                                <?php else: ?>
                                                    <span style="font-size: 24px;"><?php echo $service['service_icon']; ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td data-label="Name"><strong><?php echo htmlspecialchars($service['service_name']); ?></strong></td>
                                            <td data-label="Description"><?php echo htmlspecialchars(substr($service['service_description'], 0, 80)); ?></td>
                                            <td data-label="Actions">
                                                <div class="table-actions">
                                                    <button onclick="editService(<?php echo $service['id']; ?>)" class="btn btn-primary btn-sm">Edit</button>
                                                    <button onclick="deleteService(<?php echo $service['id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PORTFOLIO MANAGEMENT SECTION -->
                <div id="section-portfolio" class="content-section-wrapper" style="display: none;">
                    <div class="section">
                        <div class="section-header">
                            <h2 class="section-title">Portfolio Items</h2>
                            <button onclick="addPortfolio()" class="btn btn-success btn-sm">Add New Portfolio</button>
                        </div>
                        <div class="section-body">
                            <div class="table-container">
                                <table class="admin-table">
                                    <thead>
                                        <tr>
                                            <th>Preview</th>
                                            <th>Campaign Name</th>
                                            <th width="150">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $result = $conn->query("SELECT * FROM portfolio_items ORDER BY id DESC");
                                        while ($item = $result->fetch_assoc()):
                                        ?>
                                        <tr>
                                            <td data-label="Preview">
                                                <img src="../<?php echo htmlspecialchars($item['main_image']); ?>" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px;">
                                            </td>
                                            <td data-label="Campaign Name"><strong><?php echo htmlspecialchars($item['campaign_name']); ?></strong></td>
                                            <td data-label="Actions">
                                                <div class="table-actions">
                                                    <button onclick="editPortfolio(<?php echo $item['id']; ?>)" class="btn btn-primary btn-sm">Edit</button>
                                                    <button onclick="deletePortfolio(<?php echo $item['id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CLIENTS MANAGEMENT SECTION -->
                <div id="section-clients" class="content-section-wrapper" style="display: none;">
                    <div class="section">
                        <div class="section-header">
                            <h2 class="section-title">Client Logos</h2>
                            <button onclick="addClient()" class="btn btn-primary btn-sm">Add New Client</button>
                        </div>
                        <div class="section-body">
                            <div class="table-container">
                                <table class="admin-table">
                                    <thead>
                                        <tr>
                                            <th>Logo</th>
                                            <th>Client Name</th>
                                            <th width="150">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $result = $conn->query("SELECT * FROM clients ORDER BY client_order");
                                        while ($client = $result->fetch_assoc()):
                                        ?>
                                        <tr>
                                            <td data-label="Logo">
                                                <img src="../<?php echo htmlspecialchars($client['client_logo']); ?>" style="height: 40px; background: #f0f0f0; padding: 5px; max-width: 120px; object-fit: contain;">
                                            </td>
                                            <td data-label="Client Name"><strong><?php echo htmlspecialchars($client['client_name']); ?></strong></td>
                                            <td data-label="Actions">
                                                <div class="table-actions">
                                                    <button onclick="editClient(<?php echo $client['id']; ?>)" class="btn btn-primary btn-sm">Edit</button>
                                                    <button onclick="deleteClient(<?php echo $client['id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ACCOUNT SECURITY SECTION -->
                <div id="section-security" class="content-section-wrapper" style="display: none;">
                    <div class="section-security-container" style="max-width: 800px; margin: 0 auto; animation: slideUp 0.5s ease-out;">
                        <div class="security-header text-center mb-5">
                            <div class="security-badge mb-3" style="display: inline-block; background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 6px 16px; border-radius: 20px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">
                                System Security
                            </div>
                            <h2 style="font-size: 2.25rem; font-weight: 800; color: #0f172a; margin-bottom: 12px; letter-spacing: -0.025em;">Update Password</h2>
                            <p style="color: #64748b; font-size: 1.1rem; max-width: 500px; margin: 0 auto;">Keep your account safe with a strong, unique password that's easy for you to remember but hard for others to guess.</p>
                        </div>

                        <div class="security-card" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.4); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08); transition: transform 0.3s ease; margin-top: 20px;">
                            <div class="card-body" style="padding: 4rem 5rem;">
                                <form action="update_password.php" method="POST" id="changePasswordForm">
                                    <div class="form-group mb-5 text-center" style="margin-top: 15px;">
                                        <label class="form-label mb-1" style="font-weight: 800; color: #1e293b; font-size: 1rem; display: block;">Current Password</label>
                                        <span style="font-size: 0.75rem; color: #94a3b8; font-weight: 600; display: block; margin-bottom: 15px;">Verification required</span>
                                        <div class="input-modern-wrapper">
                                            <input type="password" name="current_password" class="form-control modern-input" required placeholder="Enter your current password" style="padding-left: 25px !important;">
                                            <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility(this)">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="security-divider" style="display: flex; align-items: center; text-align: center; margin: 40px 0;">
                                        <div style="flex: 1; height: 1px; background: linear-gradient(to right, transparent, #e2e8f0);"></div>
                                        <div style="margin: 0 15px; color: #cbd5e1; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">New Credentials</div>
                                        <div style="flex: 1; height: 1px; background: linear-gradient(to left, transparent, #e2e8f0);"></div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4 text-center">
                                            <div class="form-group">
                                                <label class="form-label mb-1" style="font-weight: 800; color: #1e293b; font-size: 1rem; display: block;">New Password</label>
                                                <button type="button" onclick="generateStrongPassword()" style="background: none; border: none; color: #ef4444; font-size: 0.7rem; font-weight: 800; cursor: pointer; text-decoration: underline; margin-bottom: 15px; white-space: nowrap; display: inline-block;">✨ Suggest Strong</button>
                                                <div class="input-modern-wrapper">
                                                    <input type="password" id="new_password" name="new_password" class="form-control modern-input" required placeholder="Generate strong pass" style="padding-left: 25px !important;">
                                                    <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility(this)">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-4 text-center">
                                            <div class="form-group">
                                                <label class="form-label mb-1" style="font-weight: 800; color: #1e293b; font-size: 1rem; display: block;">Confirm New Password</label>
                                                <span style="font-size: 0.75rem; color: #94a3b8; font-weight: 600; display: block; margin-bottom: 15px;">Safety first</span>
                                                <div class="input-modern-wrapper">
                                                    <input type="password" id="confirm_password" name="confirm_password" class="form-control modern-input" required placeholder="Repeat for safety" style="padding-left: 25px !important;">
                                                    <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility(this)">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="password-analysis p-5 mb-5" style="background: #f8fafc; border-radius: 24px; border: 1px solid #f1f5f9;">
                                        <div class="d-flex justify-content-center align-items-center mb-5" style="gap: 20px; padding-bottom: 10px;">
                                            <h4 style="font-size: 0.9rem; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 0;">Security Analysis</h4>
                                            <div id="strength-label" style="font-size: 0.8rem; font-weight: 800; padding: 8px 16px; border-radius: 12px; background: #fee2e2; color: #ef4444; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.1);">Weak</div>
                                        </div>
                                        
                                        <div class="strength-meter-box mb-5" style="margin-top: 10px;">
                                            <div class="d-flex gap-2" id="strength-segments">
                                                <div class="strength-segment" style="flex:1; height: 10px; border-radius: 20px; background: #e2e8f0; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);"></div>
                                                <div class="strength-segment" style="flex:1; height: 10px; border-radius: 20px; background: #e2e8f0; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);"></div>
                                                <div class="strength-segment" style="flex:1; height: 10px; border-radius: 20px; background: #e2e8f0; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);"></div>
                                                <div class="strength-segment" style="flex:1; height: 10px; border-radius: 20px; background: #e2e8f0; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);"></div>
                                            </div>
                                        </div>
                                        
                                        <div style="height: 15px;"></div>

                                        <div class="checklist-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 20px; margin-top: 15px;">
                                            <div id="req-length" class="checklist-item" style="display: flex; align-items: center; font-size: 0.8rem; color: #94a3b8; font-weight: 500;">
                                                <span class="status-indicator" style="margin-right: 10px; width: 18px; height: 18px; background: #fff; border: 2px solid #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.6rem;"></span>
                                                At least 8 characters
                                            </div>
                                            <div id="req-symbol" class="checklist-item" style="display: flex; align-items: center; font-size: 0.8rem; color: #94a3b8; font-weight: 500;">
                                                <span class="status-indicator" style="margin-right: 10px; width: 18px; height: 18px; background: #fff; border: 2px solid #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.6rem;"></span>
                                                One special character (#, @, $)
                                            </div>
                                            <div id="req-match" class="checklist-item" style="display: flex; align-items: center; font-size: 0.8rem; color: #94a3b8; font-weight: 500;">
                                                <span class="status-indicator" style="margin-right: 10px; width: 18px; height: 18px; background: #fff; border: 2px solid #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.6rem;"></span>
                                                Passwords match
                                            </div>
                                        </div>
                                    </div>

                                    <div class="action-btn-wrapper">
                                        <button type="submit" class="premium-submit-btn">
                                            <span>UPDATE PASSWORD!</span>
                                            <div class="btn-shine"></div>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="security-footer text-center" style="margin-top: 80px; padding-bottom: 40px;">
                            <p style="color: #94a3b8; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; gap: 10px;">
                                <span style="background: #e2e8f0; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">🛡️</span> 
                                Data protected by industrial-grade encryption
                            </p>
                        </div>
                    </div>
                </div>


            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.admin-sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            sidebar.classList.toggle('active');
            
            if (overlay) {
                overlay.classList.toggle('active');
            }
        }

        function toggleSidebar() {
            const sidebar = document.querySelector('.admin-sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        function showSection(sectionId) {
            document.querySelectorAll('.content-section-wrapper').forEach(el => el.style.display = 'none');
            const target = document.getElementById('section-' + sectionId);
            if(target) target.style.display = 'block';
            
            document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
            // Find the link with href=#sectionId
            const link = document.querySelector(`.nav-link[href="#${sectionId}"]`);
            if(link) link.classList.add('active');

            const titles = {
                'overview': 'Dashboard Overview',
                'content': 'Section Content',
                'services': 'Services Management',
                'portfolio': 'Portfolio Management',
                'clients': 'Client Logos Management',
                'security': 'Account Security'
            };
            if(titles[sectionId]) document.getElementById('page-title').innerText = titles[sectionId];
        }

        function addService() { window.location.href = 'add_service.php'; }
        function editService(id) { window.location.href = `edit_service.php?id=${id}`; }
        function deleteService(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to delete this service?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `delete_service.php?id=${id}`;
                }
            })
        }

        function addPortfolio() { window.location.href = 'add_portfolio.php'; }
        function editPortfolio(id) { window.location.href = `edit_portfolio.php?id=${id}`; }
        function deletePortfolio(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to delete this portfolio item?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `delete_portfolio.php?id=${id}`;
                }
            })
        }

        function addClient() { window.location.href = 'add_client.php'; }
        function editClient(id) { window.location.href = `edit_client.php?id=${id}`; }
        function deleteClient(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to delete this client logo?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `delete_client.php?id=${id}`;
                }
            })
        }

        // Confirm Logout Function
        function confirmLogout(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Logout Confirmation',
                text: "Are you sure you want to logout?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Logout',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '?logout=1';
                }
            })
        }
        
        // Auto-hide flash messages logic removed as SweetAlert2 is now used.


        // Toggle Password Visibility
        function togglePasswordVisibility(el) {
            const input = el.parentElement.querySelector('input');
            const eyeOpenIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
            const eyeSlashedIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;

            if (input.type === 'password') {
                input.type = 'text';
                el.innerHTML = eyeSlashedIcon;
            } else {
                input.type = 'password';
                el.innerHTML = eyeOpenIcon;
            }
        }

        // Real-time Password Validation
        const newPassInput = document.getElementById('new_password');
        const confirmPassInput = document.getElementById('confirm_password');
        const strengthSegments = document.querySelectorAll('.strength-segment');
        const strengthLabel = document.getElementById('strength-label');
        
        const reqLength = document.getElementById('req-length');
        const reqSymbol = document.getElementById('req-symbol');
        const reqMatch = document.getElementById('req-match');

        function updateValidation() {
            if (!newPassInput) return;
            const val = newPassInput.value;
            const confirmVal = confirmPassInput ? confirmPassInput.value : '';
            let strength = 0;

            // Length Check
            if (val.length >= 8) {
                reqLength.classList.add('active');
                strength += 1;
            } else {
                reqLength.classList.remove('active');
            }

            // Symbol Check
            const symbolRegex = /[!@#$%^&*(),.?":{}|<>]/;
            if (symbolRegex.test(val)) {
                reqSymbol.classList.add('active');
                strength += 1;
            } else {
                reqSymbol.classList.remove('active');
            }

            // Match Check
            if (confirmVal && val === confirmVal) {
                reqMatch.classList.add('active');
                strength += 1;
            } else {
                reqMatch.classList.remove('active');
            }

            // Extra Strength (Complexity)
            if (/[0-9]/.test(val)) strength += 0.5;
            if (/[A-Z]/.test(val)) strength += 0.5;

            // Update Segments
            strengthSegments.forEach((seg, idx) => {
                const step = idx + 1;
                if (strength >= step) {
                    if (step === 1) { seg.style.background = '#ef4444'; }
                    else if (step === 2) { seg.style.background = '#f59e0b'; }
                    else if (step === 3) { seg.style.background = '#3b82f6'; }
                    else if (step === 4) { seg.style.background = '#10b981'; }
                } else {
                    seg.style.background = '#e2e8f0';
                }
            });
            
            if (strength < 1) {
                strengthLabel.innerText = 'Very Weak';
                strengthLabel.style.background = '#fee2e2';
                strengthLabel.style.color = '#ef4444';
            } else if (strength < 2) {
                strengthLabel.innerText = 'Weak';
                strengthLabel.style.background = '#fee2e2';
                strengthLabel.style.color = '#ef4444';
            } else if (strength < 3) {
                strengthLabel.innerText = 'Moderate';
                strengthLabel.style.background = '#fef3c7';
                strengthLabel.style.color = '#d97706';
            } else if (strength < 4) {
                strengthLabel.innerText = 'Strong';
                strengthLabel.style.background = '#dbeafe';
                strengthLabel.style.color = '#2563eb';
            } else {
                strengthLabel.innerText = 'Exceptional';
                strengthLabel.style.background = '#d1fae5';
                strengthLabel.style.color = '#059669';
            }
        }

        if (newPassInput) {
            newPassInput.addEventListener('input', updateValidation);
            if (confirmPassInput) confirmPassInput.addEventListener('input', updateValidation);
        }

        const changePasswordForm = document.getElementById('changePasswordForm');

        function generateStrongPassword() {
            const length = 14;
            const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+";
            let retVal = "";
            
            // Ensure at least one of each required type
            retVal += "ABCDEFGHIJKLMNOPQRSTUVWXYZ".charAt(Math.floor(Math.random() * 26));
            retVal += "0123456789".charAt(Math.floor(Math.random() * 10));
            retVal += "!@#$%^&*".charAt(Math.floor(Math.random() * 8));
            
            for (var i = 3, n = charset.length; i < length; ++i) {
                retVal += charset.charAt(Math.floor(Math.random() * n));
            }
            
            // Shuffle
            retVal = retVal.split('').sort(() => 0.5 - Math.random()).join('');
            
            newPassInput.value = retVal;
            confirmPassInput.value = retVal;
            
            updateValidation();
            
            Swal.fire({
                icon: 'info',
                title: 'Password Dihasilkan!',
                text: 'Password kuat telah dibuat otomatis. Simpan baik-baik ya!',
                timer: 2000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        }

        if (changePasswordForm) {
            changePasswordForm.addEventListener('submit', function(e) {
                const newPass = newPassInput.value;
                const confirmPass = confirmPassInput.value;
                const symbolRegex = /[!@#$%^&*(),.?":{}|<>]/;

                if (newPass.length < 8) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Password Terlalu Pendek',
                        text: 'Minimal harus 8 karakter ya!'
                    });
                    return;
                }

                if (!symbolRegex.test(newPass)) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Simbol Dibutuhkan',
                        text: 'Jangan lupa tambahkan minimal satu simbol unik (seperti #, @, $, dll).'
                    });
                    return;
                }

                if (newPass !== confirmPass) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Password Tidak Cocok',
                        text: 'Konfirmasi password baru tidak sama dengan password baru.'
                    });
                    return;
                }

                // Show loading before submit
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Sedang memperbarui keamanan akun Anda',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            });
        }


        window.onload = function() {
            const hash = window.location.hash.replace('#', '');
            if (hash && document.getElementById('section-' + hash)) {
                showSection(hash);
            }
        }
    </script>
</body>
</html>
