-- Note: DROP/CREATE DATABASE removed for Shared Hosting (InfinityFree) compatibility.
-- Please select your database in phpMyAdmin before importing this script.

-- ============================================
-- TABLE: admin_users
-- ============================================
CREATE TABLE IF NOT EXISTS admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: content_sections
-- ============================================
CREATE TABLE IF NOT EXISTS content_sections (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section_name VARCHAR(50) UNIQUE NOT NULL,
    section_title VARCHAR(255),
    section_content TEXT,
    section_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: images
-- ============================================
CREATE TABLE IF NOT EXISTS images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section_name VARCHAR(50) NOT NULL,
    image_name VARCHAR(255) NOT NULL,
    image_path VARCHAR(500) NOT NULL,
    image_alt VARCHAR(255),
    image_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: services
-- ============================================
CREATE TABLE IF NOT EXISTS services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    service_name VARCHAR(255) NOT NULL,
    service_description TEXT,
    service_icon VARCHAR(100),
    service_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: portfolio_items
-- ============================================
CREATE TABLE IF NOT EXISTS portfolio_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    campaign_name VARCHAR(255) NOT NULL,
    campaign_description TEXT,
    main_image VARCHAR(500),
    additional_images TEXT,
    portfolio_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERT DEFAULT DATA
-- ============================================

-- Admin User (Password: admin123)
INSERT INTO admin_users (username, password, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@karyasatria.com');

-- Content Sections
INSERT INTO content_sections (section_name, section_title, section_content) VALUES
('hero_title', 'Welcome to Karya Satria Advertising', NULL),
('hero_subtitle', 'Your partner in creative advertising solutions.', NULL),
('about_title', 'About Us', NULL),
('about_content', NULL, 'Karya Satria Advertising is a leading advertising agency specializing in innovative campaigns that drive results. With years of experience, we help brands connect with their audience through creative strategies and cutting-edge media.'),
('services_title', 'Our Services', NULL),
('portfolio_title', 'Our Portfolio', NULL),
('contact_title', 'Contact Us', NULL);

-- Services (tanpa emoji, pakai FontAwesome class atau text)
INSERT INTO services (service_name, service_description, service_icon, service_order) VALUES
('Brand Strategy', 'Develop comprehensive brand strategies that define your identity and guide your marketing efforts.', 'fa-bullseye', 1),
('Digital Marketing', 'Leverage digital channels to reach your target audience and drive conversions.', 'fa-mobile-alt', 2),
('Social Media Management', 'Manage and grow your social media presence across all platforms.', 'fa-share-alt', 3),
('Content Creation', 'Create engaging content that resonates with your audience and builds brand loyalty.', 'fa-pencil-alt', 4),
('SEO Optimization', 'Improve your search engine rankings and increase organic traffic to your website.', 'fa-search', 5),
('Graphic Design', 'Design visually stunning graphics that capture attention and communicate your message.', 'fa-palette', 6),
('Video Production', 'Produce high-quality videos that tell your story and engage your audience.', 'fa-video', 7),
('Event Marketing', 'Plan and execute memorable events that create lasting impressions.', 'fa-calendar-alt', 8),
('Public Relations', 'Build and maintain positive relationships with the media and your stakeholders.', 'fa-newspaper', 9),
('Market Research', 'Gain insights into your market and customers to inform your business decisions.', 'fa-chart-bar', 10);

-- Portfolio Items (dengan gambar sample)
INSERT INTO portfolio_items (campaign_name, campaign_description, main_image, additional_images, portfolio_order) VALUES
('Campaign 1: Brand Launch', 'A successful launch campaign for a new product, increasing market share by 30%.', 
 'https://blue.kumparan.com/image/upload/fl_progressive,fl_lossy,c_fill,f_auto,q_auto:best,w_640/v1634025439/0b74afe02987ce5c83f2da8ff2f55a7c10cd0c57c8736337fba21a37853ba042.jpg', 
 '["https://awsimages.detik.net.id/visual/2022/07/15/kfc_169.jpeg?w=1200", "https://foto.kontan.co.id/stf9s7pHDGYpXNJvaiyvOLz0Q38=/smart/2023/09/08/1385473158p.jpg"]', 
 1),

('Campaign 2: Social Media Blitz', 'Engaged millions of users through targeted social media ads and viral content.', 
 'https://awsimages.detik.net.id/visual/2020/09/29/dokmcdonalds-indonesia_169.png?w=650', 
 '["https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRpDixEWgAof1CW-XNfg4B25FqlN2sy0qIAWQ&s", "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRwXxp5uELSn1DDyiRRuOXNRB8MxBlucsqozg&s"]', 
 2),

('Campaign 3: Event Promotion', 'Promoted a major event with integrated marketing, resulting in record attendance.', 
 'https://awsimages.detik.net.id/community/media/visual/2025/04/10/richeese-factory-1744256822051_169.webp?w=1200', 
 '["https://awsimages.detik.net.id/visual/2023/11/14/gerai-richeese-factory-tersebar-di-238-titik-di-indonesia-dan-malaysia_169.jpeg?w=480&q=90", "https://akcdn.detik.net.id/visual/2023/11/15/nabati-group_169.jpeg?w=480&q=90"]', 
 3),

('Campaign 4: Digital Transformation', 'Helped a client transition to digital advertising, boosting online sales significantly.', 
 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS2UDxz6HxfxVOSiA9sa2I6RS1y3D95DM4xew&s', 
 '["https://cdn.yummy.co.id/content-images/images/20231121/96710cded7873dd3913e33066fefdee8.jpg?x-oss-process=image/format,webp", "https://www.centrepoint.co.id/sites/default/files/styles/hero_image_small/public/2021-10/RICHESE%20FACTORY.jpg?itok=xa3VJwUZ"]', 
 4),

('Campaign 5: Product Showcase', 'Showcased innovative products through interactive digital experiences.', 
 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQxX29Ay0Oq89MUgR9x-aEvzkj_22HzFnk-PQ&s', 
 '["https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRY1w1F1sFq0RlnYiJz6_q3_lwNqE3oD_UOng&s", "https://cms.disway.id/uploads/3675433986e2be750fd6d4b8856716ad.jpeg"]', 
 5),

('Campaign 6: Brand Awareness', 'Built brand recognition through targeted online and offline campaigns.', 
 'https://franchisebisniskost.com/wp-content/uploads/2024/12/Franchise-KFC.jpg', 
 '["https://restaurantindia.s3.ap-south-1.amazonaws.com/s3fs-public/content6528.jpg", "https://awsimages.detik.net.id/visual/2020/12/18/kfc-taco-bell_169.jpeg?w=650"]', 
 6),

('Campaign 7: Seasonal Promotion', 'Leveraged seasonal trends to drive sales and engagement.', 
 'https://tuwaga.id/wp-content/uploads/2025/03/ayam-almaz-fried-chicken.jpg', 
 '["https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTu-qIGtr3ZPSkfKDzYJwO0CbHZtrIgb9geIw&s", "https://satunusa.news/wp-content/uploads/2025/06/IMG_20250627_191455-800x620.jpg"]', 
 7),

('Campaign 8: Influencer Collaboration', 'Partnered with influencers to reach niche audiences effectively.', 
 'https://zetizens.id/wp-content/uploads/2024/12/Almaz-Fried-Chicken-scaled.jpg', 
 '["https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTD88Uv5geTDSjAFIPY6TUtw6kI0o_cyn7Xfg&s", "https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEic9DB9tmq10MwN4_ZoRlTZtjG70-jaazuFqQ_MBXE8o7manI3lTOq-kviZsZG_PssyyxYuYj-mXGalc_GzSg7Yy3I5AqztLxprExRxnU4HXRFp3mbmElxMbIqREUJsKcs4PRz6qrBn1L-Lmv1U71ypjd1P4GFtBQ0vOmzm70t-a4lpsXPXHC-Hp4M0zVHQ/w1200-h630-p-k-no-nu/Almaz%20Fried%20Chicken.jpg"]', 
 8);

-- ============================================
-- SELESAI!
-- ============================================
