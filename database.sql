-- Hepsiburada PHP E-Ticaret Veritabanı Şeması
-- XAMPP/MySQL için oluşturulmuştur

CREATE DATABASE IF NOT EXISTS hepsiburada CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hepsiburada;

-- Kullanıcılar Tablosu
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    avatar VARCHAR(255),
    is_seller TINYINT(1) DEFAULT 0,
    seller_name VARCHAR(255),
    seller_description TEXT,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Kategoriler Tablosu
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    icon VARCHAR(50),
    image VARCHAR(255),
    sort_order INT DEFAULT 0,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ürünler Tablosu
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2),
    stock INT DEFAULT 0,
    sku VARCHAR(100),
    brand VARCHAR(100),
    warranty INT DEFAULT 24,
    shipping_type ENUM('free', 'paid', 'tomorrow') DEFAULT 'paid',
    shipping_price DECIMAL(10,2) DEFAULT 0,
    rating DECIMAL(2,1) DEFAULT 5.0,
    review_count INT DEFAULT 0,
    sold_count INT DEFAULT 0,
    featured TINYINT(1) DEFAULT 0,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ürün Görselleri Tablosu
CREATE TABLE IF NOT EXISTS product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,
    is_main TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ürün Varyantları Tablosu (Renk, Beden vb.)
CREATE TABLE IF NOT EXISTS product_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    variant_name VARCHAR(50) NOT NULL,
    variant_value VARCHAR(100) NOT NULL,
    price_difference DECIMAL(10,2) DEFAULT 0,
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Adresler Tablosu
CREATE TABLE IF NOT EXISTS addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(50) NOT NULL,
    full_name VARCHAR(200) NOT NULL,
    phone VARCHAR(20),
    city VARCHAR(100) NOT NULL,
    district VARCHAR(100) NOT NULL,
    neighborhood VARCHAR(100),
    address TEXT NOT NULL,
    postal_code VARCHAR(10),
    is_default TINYINT(1) DEFAULT 0,
    type ENUM('home', 'work', 'other') DEFAULT 'home',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sepet Tablosu
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    session_id VARCHAR(255),
    product_id INT NOT NULL,
    variant_id INT,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Siparişler Tablosu
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    address_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_amount DECIMAL(10,2) DEFAULT 0,
    discount_amount DECIMAL(10,2) DEFAULT 0,
    final_amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('credit_card', 'hepsipay', 'cash_on_delivery') DEFAULT 'credit_card',
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    order_status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_company VARCHAR(100),
    tracking_number VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (address_id) REFERENCES addresses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sipariş Ürünleri Tablosu
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    variant_name VARCHAR(255),
    product_name VARCHAR(255) NOT NULL,
    product_image VARCHAR(255),
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    seller_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Favoriler Tablosu
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (user_id, product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Değerlendirmeler Tablosu
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    order_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    title VARCHAR(255),
    comment TEXT,
    is_purchased TINYINT(1) DEFAULT 0,
    is_approved TINYINT(1) DEFAULT 0,
    helpful_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Kuponlar Tablosu
CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    discount_type ENUM('percentage', 'fixed') NOT NULL,
    discount_value DECIMAL(10,2) NOT NULL,
    min_purchase DECIMAL(10,2) DEFAULT 0,
    max_discount DECIMAL(10,2),
    usage_limit INT,
    usage_count INT DEFAULT 0,
    start_date DATE,
    end_date DATE,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Kullanıcı Kuponları Tablosu
CREATE TABLE IF NOT EXISTS user_coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    coupon_id INT NOT NULL,
    is_used TINYINT(1) DEFAULT 0,
    used_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bildirimler Tablosu
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT,
    type ENUM('order', 'campaign', 'system', 'message') DEFAULT 'system',
    is_read TINYINT(1) DEFAULT 0,
    link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Mesajlar Tablosu
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    parent_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES messages(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Slider/Banner Tablosu
CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    subtitle VARCHAR(255),
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255),
    position ENUM('home_main', 'home_secondary', 'category', 'product') DEFAULT 'home_main',
    sort_order INT DEFAULT 0,
    status TINYINT(1) DEFAULT 1,
    start_date DATE,
    end_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Site Ayarları Tablosu
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Örnek Veriler

-- Kategoriler
INSERT INTO categories (name, slug, icon, description) VALUES
('Elektronik', 'elektronik', 'devices', 'Telefon, bilgisayar, TV ve daha fazlası'),
('Moda', 'moda', 'checkroom', 'Kadın, erkek ve çocuk giyim'),
('Ev & Yaşam', 'ev-yasam', 'home_mini', 'Ev dekorasyonu ve yaşam ürünleri'),
('Kırtasiye & Ofis', 'kirtasiye-ofis', 'edit_note', 'Kırtasiye ve ofis malzemeleri'),
('Anne & Bebek & Oyuncak', 'anne-bebek-oyuncak', 'toys', 'Anne bebek ürünleri ve oyuncaklar'),
('Spor & Outdoor', 'spor-outdoor', 'sports_basketball', 'Spor ekipmanları ve outdoor ürünler');

-- Alt Kategoriler - Elektronik
INSERT INTO categories (parent_id, name, slug, description) VALUES
(1, 'Cep Telefonu', 'cep-telefonu', 'Akıllı telefonlar'),
(1, 'Laptop', 'laptop', 'Dizüstü bilgisayarlar'),
(1, 'Tablet', 'tablet', 'Tablet bilgisayarlar'),
(1, 'Kulaklık', 'kulaklik', 'Kablosuz ve kablolu kulaklıklar'),
(1, 'Akıllı Saat', 'akilli-saat', 'Akıllı saat ve bileklikler');

-- Alt Kategoriler - Moda
INSERT INTO categories (parent_id, name, slug, description) VALUES
(2, 'Kadın Giyim', 'kadin-giyim', 'Kadın kıyafetleri'),
(2, 'Erkek Giyim', 'erkek-giyim', 'Erkek kıyafetleri'),
(2, 'Ayakkabı', 'ayakkabi', 'Kadın ve erkek ayakkabıları'),
(2, 'Çanta & Aksesuar', 'canta-aksesuar', 'Çantalar ve aksesuarlar');

-- Demo Kullanıcı
INSERT INTO users (email, password, first_name, last_name, phone, is_seller) VALUES
('demo@hepsiburada.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Demo', 'Kullanıcı', '5551234567', 0);

-- Demo Satıcı
INSERT INTO users (email, password, first_name, last_name, phone, is_seller, seller_name, seller_description) VALUES
('seller@hepsiburada.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Satıcı', 'Hesabı', '5559876543', 1, 'Hepsiburada Store', 'Resmi Hepsiburada satıcı hesabı');

-- Demo Ürünler
INSERT INTO products (seller_id, category_id, name, slug, description, short_description, price, discount_price, stock, brand, shipping_type, rating, review_count, featured) VALUES
(2, 7, 'iPhone 15 Pro Max 256 GB - Natural Titanium', 'iphone-15-pro-max-256gb-natural-titanium', 'Apple iPhone 15 Pro Max, A17 Pro chip, 6.7 inç Super Retina XDR ekran, 48MP ana kamera', 'En yeni iPhone modeli', 78499.00, 74999.00, 50, 'Apple', 'tomorrow', 4.8, 1248, 1),
(2, 8, 'MacBook Air M2 Çip 16GB 512GB SSD 13.6"', 'macbook-air-m2-16gb-512gb', 'Apple MacBook Air M2 chip, 16GB RAM, 512GB SSD, 13.6 inç Liquid Retina ekran', 'M2 chip ile güçlü performans', 42499.50, 39999.00, 30, 'Apple', 'free', 4.9, 856, 1),
(2, 6, 'SmartWatch Series 8 Pro - Gümüş Rengi', 'smartwatch-series-8-pro-gumus', 'Akıllı saat, nabız ölçer, adım sayar, uyku takibi', 'Sağlıklı yaşam için akıllı saat', 8499.00, 7999.00, 100, 'SmartWatch', 'tomorrow', 4.5, 423, 1),
(2, 10, 'Ultra Bass Kablosuz Kulak Üstü Kulaklık', 'ultra-bass-kablosuz-kulaklik', 'Gürültü önleyici, 40 saat pil ömrü, yüksek kaliteli ses', 'Premium ses deneyimi', 2149.90, 1899.00, 75, 'SoundMax', 'free', 4.6, 234, 0),
(2, 13, 'Nike Air Zoom Pegasus 40 Koşu Ayakkabısı', 'nike-air-zoom-pegasus-40', 'Nike koşu ayakkabısı, hafif ve konforlu', 'Profesyonel koşu ayakkabısı', 3899.00, 3499.00, 60, 'Nike', 'free', 4.7, 567, 1),
(2, 11, 'AromaMaster Espresso ve Kahve Makinesi', 'aromamaster-espresso-kahve-makinesi', 'Espresso, americano, cappuccino yapma özelliği', 'Kahve tutkunları için', 4750.00, 4299.00, 40, 'AromaMaster', 'tomorrow', 4.4, 189, 0);

-- Demo Banner
INSERT INTO banners (title, subtitle, image, link, position, sort_order, status) VALUES
('Teknoloji Günleri', '5G Güçlü Telefonlar ve Laptoplarda %30 İndirim', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=1200', '/kategori/elektronik', 'home_main', 1, 1),
('Yeni Üyelere Özel', 'İlk alışverişinize 100 TL indirim', 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1200', '/kampanya/yeni-uye', 'home_secondary', 1, 1);

-- Demo Kupon
INSERT INTO coupons (code, description, discount_type, discount_value, min_purchase, max_discount, usage_limit, start_date, end_date, status) VALUES
('ELEKTRONIK200', '2.500 TL ve üzerine 200 TL indirim', 'fixed', 200.00, 2500.00, 200.00, 1000, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1),
('YENIUYE100', 'Yeni üyelere özel 100 TL indirim', 'fixed', 100.00, 500.00, 100.00, 1, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 1);

-- Site Ayarları
INSERT INTO settings (setting_key, setting_value) VALUES
('site_title', 'Hepsiburada'),
('site_description', 'Her Şey Ayağına Gelsin - Türkiyenin en büyük online alışveriş sitesi'),
('site_email', 'destek@hepsiburada.com'),
('site_phone', '0850 252 40 00'),
('currency', 'TL'),
('tax_rate', '18');
