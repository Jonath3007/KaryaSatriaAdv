<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karya Satria Advertising - Advertising Recommendations</title>
    <link rel="stylesheet" href="assets/style.css?v=<?php echo time(); ?>">
    <!-- SweetAlert2 for modern alerts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<?php 
require_once 'includes/db.php';

// Fetch all content sections at once for efficiency
$sections_res = $conn->query("SELECT section_name, section_title, section_content FROM content_sections WHERE is_active = 1");
$content = [];
while($row = $sections_res->fetch_assoc()) {
    $content[$row['section_name']] = [
        'title' => $row['section_title'],
        'content' => $row['section_content']
    ];
}

// Helper to get content safely
function getContent($key, $type = 'title') {
    global $content;
    // Default values for new keys if empty
    $defaults = [
        'hero_title' => ['title' => 'Advertising<br>Recommendations.'],
        'hero_subtitle' => ['title' => 'Showcasing Case Studies, Campaign Milestones, and Key Brand Partnerships.'],
        'portfolio_title' => ['title' => 'Our <br>Portfolio'],
        'portfolio_desc' => ['content' => 'A collection of our best advertising projects.'],
        'discuss_title' => ['title' => 'Discuss Your Advertising'],
        'discuss_desc' => ['content' => "Need impactful outdoor ads? Let's bring your brand to life. Contact us."]
    ];
    
    if (empty($content[$key][$type]) && isset($defaults[$key][$type])) {
        return $defaults[$key][$type];
    }
    
    return htmlspecialchars_decode($content[$key][$type] ?? '');
}
?>

    <header id="main-header">
        <nav>
            <div class="logo">
                <a href="#home">
                    <!-- Updated to use local asset logoks.png directly as requested -->
                    <img src="assets/logoks.png" alt="Karya Satria Advertising">
                </a>
            </div>
            <div class="menu-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
            <ul class="nav-links" id="nav-links">
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#about">About us</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#portfolio">Portfolio</a></li>
                <li><a href="#contact">Contact</a></li>
                <!-- WhatsApp button inside dropdown (mobile only) -->
                <li class="mobile-whatsapp-item">
                    <a href="https://api.whatsapp.com/send?phone=6281391608275&text=Halo!%20Saya%20ingin%20mengetahui%20lebih%20lanjut%20soal%20Karya%20Satria!" target="_blank" class="btn-whatsapp-dropdown">
                        <svg style="width:18px;height:18px" viewBox="0 0 24 24"><path fill="currentColor" d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.23 8.23 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.19 8.19 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m-3.53 4.75c-.17 0-.47.06-.71.31-.24.26-.9.88-.9 2.15 0 1.27.92 2.5 1.05 2.68.12.17 1.81 2.76 4.38 3.87.61.26 1.09.42 1.46.54.62.2 1.17.17 1.62.11.49-.07 1.53-.62 1.74-1.23.21-.61.21-1.13.15-1.23-.06-.1-.23-.17-.48-.3s-1.53-.76-1.77-.85c-.23-.09-.4-.13-.57.13-.17.27-.66.85-.81 1.02-.15.17-.3.19-.55.06s-1.05-.38-1.99-1.23c-.74-.66-1.23-1.47-1.38-1.72-.15-.25-.02-.38.11-.51.11-.11.25-.3.38-.45s.17-.25.26-.43c.09-.17.04-.33-.02-.45-.06-.12-.57-1.37-.78-1.88-.2-.51-.41-.43-.57-.44h-.41z"/></svg>
                        WhatsApp
                    </a>
                </li>
            </ul>
            <!-- Desktop WhatsApp button (outside dropdown) -->
            <a href="https://api.whatsapp.com/send?phone=6281391608275&text=Halo!%20Saya%20ingin%20mengetahui%20lebih%20lanjut%20soal%20Karya%20Satria!" target="_blank" class="btn-whatsapp-header">
                <svg style="width:18px;height:18px" viewBox="0 0 24 24"><path fill="currentColor" d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.23 8.23 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.19 8.19 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m-3.53 4.75c-.17 0-.47.06-.71.31-.24.26-.9.88-.9 2.15 0 1.27.92 2.5 1.05 2.68.12.17 1.81 2.76 4.38 3.87.61.26 1.09.42 1.46.54.62.2 1.17.17 1.62.11.49-.07 1.53-.62 1.74-1.23.21-.61.21-1.13.15-1.23-.06-.1-.23-.17-.48-.3s-1.53-.76-1.77-.85c-.23-.09-.4-.13-.57.13-.17.27-.66.85-.81 1.02-.15.17-.3.19-.55.06s-1.05-.38-1.99-1.23c-.74-.66-1.23-1.47-1.38-1.72-.15-.25-.02-.38.11-.51.11-.11.25-.3.38-.45s.17-.25.26-.43c.09-.17.04-.33-.02-.45-.06-.12-.57-1.37-.78-1.88-.2-.51-.41-.43-.57-.44h-.41z"/></svg>
                WhatsApp
            </a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="hero-card-container">
            <div class="hero-content">
                <span class="nav-active-line"></span>
                <h1>
                    <?php echo getContent('hero_title'); ?>
                    <?php if(getContent('hero_title', 'content')): ?>
                        <br><?php echo getContent('hero_title', 'content'); ?>
                    <?php endif; ?>
                </h1>
                <p><?php echo getContent('hero_subtitle'); ?></p>
                <a href="#portfolio" class="btn-explore-white">
                    Explore Projects
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="10 7 17 7 17 14"></polyline></svg>
                </a>
            </div>
            <div class="hero-image-v2">
                <img src="assets/billboard.png" alt="Billboard Advertising">
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="about">
        <div class="features-grid">
            <div class="feature-card">
                <h2><?php echo getContent('feature_1_val'); ?></h2>
                <h3><?php echo getContent('feature_1_val', 'content'); ?></h3>
                <p><?php echo getContent('feature_1_desc', 'content'); ?></p>
            </div>
            <div class="feature-card">
                <h2><?php echo getContent('feature_2_val'); ?></h2>
                <h3><?php echo getContent('feature_2_val', 'content'); ?></h3>
                <p><?php echo getContent('feature_2_desc', 'content'); ?></p>
            </div>
            <div class="feature-card">
                <h2><?php echo getContent('feature_3_val'); ?></h2>
                <h3><?php echo getContent('feature_3_val', 'content'); ?></h3>
                <p><?php echo getContent('feature_3_desc', 'content'); ?></p>
            </div>
        </div>
    </section>

    <!-- We Provide Section -->
    <section class="provide-section" id="services">
        <span class="section-tag"><?php echo getContent('we_provide_title'); ?></span>
        <div class="provide-grid">
            <?php
            $services_res = $conn->query("SELECT * FROM services WHERE is_active = 1 ORDER BY service_order");
            while($service = $services_res->fetch_assoc()):
                $bg_class = ($service['service_bg_type'] == 'red') ? 'red' : 'gray';
                $img_path = !empty($service['service_image']) ? $service['service_image'] : 'assets/placeholder_truck.png';
            ?>
            <div class="provide-card <?php echo $bg_class; ?>">
                <div class="provide-info">
                    <h3><?php echo htmlspecialchars($service['service_name']); ?></h3>
                    <p><?php echo htmlspecialchars($service['service_description']); ?></p>
                </div>
                <!-- Icons/Images for services -->
                <?php if(!empty($service['service_image'])): ?>
                    <img src="<?php echo htmlspecialchars($img_path); ?>" alt="<?php echo htmlspecialchars($service['service_name']); ?>" class="provide-img">
                <?php else: ?>
                    <div style="font-size: 3rem;"><?php echo $service['service_icon']; ?></div>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Happy Clients Section -->
    <section class="clients-section" id="clients-section">
        <span class="section-tag"><?php echo getContent('clients_title'); ?></span>
        <div class="clients-grid">
            <?php
            $clients_res = $conn->query("SELECT * FROM clients WHERE is_active = 1 ORDER BY client_order");
            if($clients_res->num_rows > 0):
                while($client = $clients_res->fetch_assoc()):
            ?>
                <img src="<?php echo htmlspecialchars($client['client_logo']); ?>" alt="<?php echo htmlspecialchars($client['client_name']); ?>">
            <?php 
                endwhile;
            else:
            ?>
                <!-- Placeholder clients if empty -->
                <span class="text-muted">No client logos uploaded yet.</span>
            <?php endif; ?>
        </div>
    </section>

    <!-- Quote Section (Gambar 4 Style) -->
    <section class="quote-section-v2" id="quote-section">
        <div class="quote-container-v2">
            <div class="quote-card-red">
                <p class="quote-text-white">“For over 20 years, we’ve built this company by focusing on quality, service, and long-term partnerships.”</p>
            </div>
            <div class="profile-card-v2">
                <div class="profile-content-v2">
                    <span class="company-label-v2">PT Karya Satria</span>
                    <h2 class="profile-name-v2">Bambang</h2>
                    <span class="profile-title-v2">Direktur</span>
                </div>
                <img src="assets/line.png" alt="Decorative Line" class="profile-line-bg">
                <div class="profile-image-v2">
                    <img src="assets/bambang.png" alt="Bambang">
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section (New Layout) -->
    <section id="portfolio">
        <div class="portfolio-container">
            <div class="portfolio-text-container">
                <div class="portfolio-text">
                    <h2><?php echo getContent('portfolio_title'); ?></h2>
                    <p><?php echo getContent('portfolio_desc', 'content'); ?></p>
                </div>
                <div class="portfolio-nav-btns">
                    <button class="pf-nav-btn" id="pf-prev">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <button class="pf-nav-btn" id="pf-next" style="background: #ff0000; color: white; border-color: #ff0000;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
            </div>
            
            <div class="portfolio-slider-wrapper" id="portfolio-slider">
                <div class="portfolio-slider">
                    <?php
                    // Changed order to ASC as requested (1 to 2 ...)
                    $portfolio_result = $conn->query("SELECT * FROM portfolio_items WHERE is_active = 1 ORDER BY id ASC");
                    while ($item = $portfolio_result->fetch_assoc()):
                        // Use main_image
                    ?>
                    <div class="portfolio-card-vertical" onclick="openLightbox(this)" 
                         data-title="<?php echo htmlspecialchars($item['campaign_name']); ?>"
                         data-desc="<?php echo htmlspecialchars($item['campaign_description']); ?>">
                        
                        <img src="<?php echo htmlspecialchars($item['main_image']); ?>" alt="<?php echo htmlspecialchars($item['campaign_name']); ?>" data-images='<?php echo htmlspecialchars(json_encode([$item['main_image']]), ENT_QUOTES, 'UTF-8'); ?>'>
                        <div class="portfolio-overlay">
                            <h3><?php echo htmlspecialchars($item['campaign_name']); ?></h3>
                            <!-- Description removed from overlay to prevent hover cut-off issues, now only in lightbox -->
                        </div>
                    </div>
                    <?php endwhile; ?>
                    
                    <!-- Dummy items if empty -->
                    <?php if($portfolio_result->num_rows == 0): ?>
                    <div class="portfolio-card-vertical"><img src="assets/portfolio1.jpg" style="background:#eee;"></div>
                    <div class="portfolio-card-vertical"><img src="assets/portfolio2.jpg" style="background:#eee;"></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Discuss Section -->
    <section class="discuss-section" id="contact">
        <div class="discuss-container">
            <div class="discuss-info">
                <h2 class="discuss-title"><?php echo getContent('discuss_title'); ?></h2>
                <p class="discuss-subtitle"><?php echo getContent('discuss_desc', 'content'); ?></p>
                <div class="contact-links-boxed">
                    <div class="contact-item-boxed">
                        <div class="contact-icon-red">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l2.27-2.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        </div>
                        <span>(0281)6572506</span>
                    </div>
                    <div class="contact-item-boxed">
                        <div class="contact-icon-red">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </div>
                        <span>purwokerto@karyasatria.com</span>
                    </div>
                </div>
            </div>
            <div class="discuss-form-wrapper">
                <form class="discuss-form" id="contact-form">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" id="form-name" placeholder="E.g. John Doe">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="form-email" placeholder="example@domain.com">
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea id="form-message" rows="7" placeholder="Type your message here..."></textarea>
                    </div>
                    <button type="submit" class="btn-submit-red">Submit Email</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer (Kept as requested) -->
    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <h3>Kantor</h3>
                <p><strong>Purwokerto</strong></p>
                <p>Jl. Raya Prompong Rt.04/04 Kutasari Kec. Baturaden Kab. Banyumas</p>
            </div>
            <div class="footer-col">
                <h3>Hubungi Kami</h3>
                <p>Telp. (0281) 6572506</p>
                <p>Email : purwokerto@karyasatria.com</p>
            </div>
            <div class="footer-col">
                <h3>Media Sosial</h3>
                <div class="social-links">
                    <a href="https://www.instagram.com/karyasatria_purwokerto/?hl=en" target="_blank">Instagram</a>
                    <a href="https://www.tiktok.com/@karysatriapurwokerto" target="_blank">TikTok</a>
                    <a href="https://api.whatsapp.com/send?phone=6281391608275&text=Halo!%20Saya%20ingin%20mengetahui%20lebih%20lanjut%20soal%20Karya%20Satria!" target="_blank">WhatsApp</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Karya Satria Advertising. All rights reserved.</p>
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="lightbox">
        <span class="close" onclick="closeLightbox()">&times;</span>
        <div class="lightbox-content-wrapper">
            <img class="lightbox-content" id="lightbox-img">
            <div class="lightbox-caption">
                <h3 id="lightbox-title"></h3>
                <p id="lightbox-desc"></p>
            </div>
        </div>
        <a class="prev" onclick="changeImage(-1)">&#10094;</a>
        <a class="next" onclick="changeImage(1)">&#10095;</a>
    </div>

    <script src="assets/script.js"></script>
    <script>
        // Hamburger Menu Toggle - Fixed for mobile dropdown
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            const navLinks = document.getElementById('nav-links');
            
            if (mobileMenu && navLinks) {
                mobileMenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                    mobileMenu.classList.toggle('active');
                    navLinks.classList.toggle('active');
                });
                
                // Close menu when nav link is clicked
                const navItems = document.querySelectorAll('.nav-links li a');
                navItems.forEach(item => {
                    item.addEventListener('click', function() {
                        mobileMenu.classList.remove('active');
                        navLinks.classList.remove('active');
                    });
                });
                
                // Close menu when clicking outside
                document.addEventListener('click', function(event) {
                    const isClickInsideNav = navLinks.contains(event.target);
                    const isClickOnToggle = mobileMenu.contains(event.target);
                    
                    if (!isClickInsideNav && !isClickOnToggle && navLinks.classList.contains('active')) {
                        mobileMenu.classList.remove('active');
                        navLinks.classList.remove('active');
                    }
                });
            }
            
            // Contact Link -> Discuss Your Advertising Section
            const contactLink = document.querySelector('a[href="#contact"]');
            const discussSection = document.querySelector('#contact');
            
            if (contactLink && discussSection) {
                contactLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    discussSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            }
        });
    </script>
</body>
</html>
