<?php
/**
 * Hepsiburada PHP - Ana Yapılandırma Dosyası
 * XAMPP için yapılandırılmıştır
 */

// Hata raporlama (Geliştirme aşamasında)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Oturum başlat
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Zaman dilimi
date_default_timezone_set('Europe/Istanbul');

// Veritabanı bağlantı bilgileri
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // XAMPP varsayılan kullanıcısı
define('DB_PASS', '');          // XAMPP varsayılan şifresi (boş)
define('DB_NAME', 'hepsiburada');

// Site URL ve yollar
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/hepsiburada_php/');
define('SITE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/hepsiburada_php/');
define('ADMIN_URL', SITE_URL . 'admin/');

// Dosya yolları
define('ROOT_PATH', __DIR__ . '/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');
define('UPLOADS_PATH', ROOT_PATH . 'uploads/');
define('ASSETS_URL', SITE_URL . 'assets/');

// E-ticaret ayarları
define('CURRENCY', 'TL');
define('CURRENCY_SYMBOL', '₺');
define('TAX_RATE', 18);
define('FREE_SHIPPING_LIMIT', 500);
define('SHIPPING_PRICE', 29.90);

// Sayfalama ayarları
define('PRODUCTS_PER_PAGE', 24);
define('ORDERS_PER_PAGE', 10);

// Güvenlik ayarları
define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_LIFETIME', 7200); // 2 saat

// Veritabanı bağlantısı
function getDB() {
    static $db = null;
    
    if ($db === null) {
        try {
            $db = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            die("Veritabanı bağlantı hatası: " . $e->getMessage());
        }
    }
    
    return $db;
}

// CSRF Token oluştur
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

// CSRF Token doğrula
function validateCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

// Güvenli çıktı
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Fiyat formatla
function formatPrice($price, $showCurrency = true) {
    $formatted = number_format($price, 2, ',', '.');
    return $showCurrency ? $formatted . ' ' . CURRENCY : $formatted;
}

// Tarih formatla
function formatDate($date, $format = 'd.m.Y') {
    return date($format, strtotime($date));
}

// Kısa metin
function truncate($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

// SEO URL oluştur
function createSlug($string) {
    $turkish = array('ı', 'ğ', 'ü', 'ş', 'ö', 'ç', 'İ', 'Ğ', 'Ü', 'Ş', 'Ö', 'Ç');
    $english = array('i', 'g', 'u', 's', 'o', 'c', 'i', 'g', 'u', 's', 'o', 'c');
    $string = str_replace($turkish, $english, $string);
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9\-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

// Rastgele string oluştur
function generateRandomString($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

// Sipariş numarası oluştur
function generateOrderNumber() {
    return 'HB' . date('Ymd') . strtoupper(substr(uniqid(), -6));
}

// Kullanıcı giriş kontrolü
function isLoggedIn() {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
}

// Satıcı kontrolü
function isSeller() {
    return isset($_SESSION['is_seller']) && $_SESSION['is_seller'] == 1;
}

// Admin kontrolü
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

// Giriş yapılmamışsa yönlendir
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . SITE_URL . 'giris.php');
        exit;
    }
}

// Sepet sayısını al
function getCartCount() {
    if (isLoggedIn()) {
        $db = getDB();
        $stmt = $db->prepare("SELECT SUM(quantity) as count FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $result = $stmt->fetch();
        return $result['count'] ?: 0;
    } else {
        return isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
    }
}

// Bildirim sayısını al
function getNotificationCount() {
    if (!isLoggedIn()) return 0;
    
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    return $result['count'] ?: 0;
}

// Mesaj sayısını al
function getMessageCount() {
    if (!isLoggedIn()) return 0;
    
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM messages WHERE receiver_id = ? AND is_read = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    return $result['count'] ?: 0;
}

// Kategorileri al
function getCategories($parent_id = null) {
    $db = getDB();
    
    if ($parent_id === null) {
        $stmt = $db->prepare("SELECT * FROM categories WHERE parent_id IS NULL AND status = 1 ORDER BY sort_order, name");
        $stmt->execute();
    } else {
        $stmt = $db->prepare("SELECT * FROM categories WHERE parent_id = ? AND status = 1 ORDER BY sort_order, name");
        $stmt->execute([$parent_id]);
    }
    
    return $stmt->fetchAll();
}

// Tüm kategorileri ağaç yapısında al
function getCategoryTree() {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM categories WHERE status = 1 ORDER BY parent_id, sort_order, name");
    $categories = $stmt->fetchAll();
    
    $tree = [];
    $references = [];
    
    foreach ($categories as $category) {
        $references[$category['id']] = $category;
        $references[$category['id']]['children'] = [];
    }
    
    foreach ($references as $id => &$category) {
        if ($category['parent_id'] === null) {
            $tree[] = &$category;
        } else {
            if (isset($references[$category['parent_id']])) {
                $references[$category['parent_id']]['children'][] = &$category;
            }
        }
    }
    
    return $tree;
}

// Ürün detayını al
function getProduct($id_or_slug) {
    $db = getDB();
    
    if (is_numeric($id_or_slug)) {
        $stmt = $db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug, 
                              u.seller_name, u.seller_description
                              FROM products p 
                              LEFT JOIN categories c ON p.category_id = c.id 
                              LEFT JOIN users u ON p.seller_id = u.id
                              WHERE p.id = ? AND p.status = 1");
        $stmt->execute([$id_or_slug]);
    } else {
        $stmt = $db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug,
                              u.seller_name, u.seller_description
                              FROM products p 
                              LEFT JOIN categories c ON p.category_id = c.id 
                              LEFT JOIN users u ON p.seller_id = u.id
                              WHERE p.slug = ? AND p.status = 1");
        $stmt->execute([$id_or_slug]);
    }
    
    return $stmt->fetch();
}

// Ürün görsellerini al
function getProductImages($product_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_main DESC, sort_order");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll();
}

// Ürün varyantlarını al
function getProductVariants($product_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM product_variants WHERE product_id = ? ORDER BY variant_name, variant_value");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll();
}

// Benzer ürünleri al
function getRelatedProducts($product_id, $category_id, $limit = 4) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, 
                          (SELECT image FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image
                          FROM products p 
                          WHERE p.id != ? AND p.category_id = ? AND p.status = 1 
                          ORDER BY RAND() LIMIT ?");
    $stmt->execute([$product_id, $category_id, $limit]);
    return $stmt->fetchAll();
}

// Ürün değerlendirmelerini al
function getProductReviews($product_id, $limit = null) {
    $db = getDB();
    
    $sql = "SELECT r.*, u.first_name, u.last_name, u.avatar 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.product_id = ? AND r.is_approved = 1 
            ORDER BY r.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    
    $stmt = $db->prepare($sql);
    $stmt->execute([$product_id]);
    return $stmt->fetchAll();
}

// Kullanıcı bilgilerini al
function getUser($user_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT id, email, first_name, last_name, phone, avatar, is_seller, seller_name, status, created_at FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

// Kullanıcı adreslerini al
function getUserAddresses($user_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Varsayılan adresi al
function getDefaultAddress($user_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM addresses WHERE user_id = ? AND is_default = 1 LIMIT 1");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

// Kullanıcı siparişlerini al
function getUserOrders($user_id, $limit = null) {
    $db = getDB();
    
    $sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    
    $stmt = $db->prepare($sql);
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Sipariş detayını al
function getOrder($order_id, $user_id = null) {
    $db = getDB();
    
    if ($user_id) {
        $stmt = $db->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->execute([$order_id, $user_id]);
    } else {
        $stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
    }
    
    return $stmt->fetch();
}

// Sipariş ürünlerini al
function getOrderItems($order_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->execute([$order_id]);
    return $stmt->fetchAll();
}

// Kullanıcı favorilerini al
function getUserFavorites($user_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT f.*, p.name, p.slug, p.price, p.discount_price, 
                          (SELECT image FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image
                          FROM favorites f 
                          JOIN products p ON f.product_id = p.id 
                          WHERE f.user_id = ? AND p.status = 1 
                          ORDER BY f.created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Kullanıcı kuponlarını al
function getUserCoupons($user_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT uc.*, c.code, c.description, c.discount_type, c.discount_value, c.min_purchase, c.max_discount
                          FROM user_coupons uc 
                          JOIN coupons c ON uc.coupon_id = c.id 
                          WHERE uc.user_id = ? AND uc.is_used = 0 AND c.status = 1 AND c.end_date >= CURDATE()
                          ORDER BY c.end_date");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Kullanıcı bildirimlerini al
function getUserNotifications($user_id, $limit = null) {
    $db = getDB();
    
    $sql = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    
    $stmt = $db->prepare($sql);
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Kullanıcı mesajlarını al
function getUserMessages($user_id, $type = 'received') {
    $db = getDB();
    
    if ($type === 'received') {
        $stmt = $db->prepare("SELECT m.*, u.first_name, u.last_name 
                              FROM messages m 
                              JOIN users u ON m.sender_id = u.id 
                              WHERE m.receiver_id = ? 
                              ORDER BY m.created_at DESC");
    } else {
        $stmt = $db->prepare("SELECT m.*, u.first_name, u.last_name 
                              FROM messages m 
                              JOIN users u ON m.receiver_id = u.id 
                              WHERE m.sender_id = ? 
                              ORDER BY m.created_at DESC");
    }
    
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Bannerları al
function getBanners($position = 'home_main', $limit = null) {
    $db = getDB();
    
    $sql = "SELECT * FROM banners WHERE position = ? AND status = 1 
            AND (start_date IS NULL OR start_date <= CURDATE()) 
            AND (end_date IS NULL OR end_date >= CURDATE()) 
            ORDER BY sort_order";
    
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    
    $stmt = $db->prepare($sql);
    $stmt->execute([$position]);
    return $stmt->fetchAll();
}

// Arama fonksiyonu
function searchProducts($keyword, $category_id = null, $page = 1, $per_page = 24) {
    $db = getDB();
    
    $offset = ($page - 1) * $per_page;
    
    $where = "p.status = 1 AND (p.name LIKE ? OR p.description LIKE ? OR p.brand LIKE ?)";
    $params = ["%$keyword%", "%$keyword%", "%$keyword%"];
    
    if ($category_id) {
        $where .= " AND p.category_id = ?";
        $params[] = $category_id;
    }
    
    // Toplam sayı
    $count_sql = "SELECT COUNT(*) as total FROM products p WHERE $where";
    $stmt = $db->prepare($count_sql);
    $stmt->execute($params);
    $total = $stmt->fetch()['total'];
    
    // Ürünler
    $sql = "SELECT p.*, c.name as category_name,
            (SELECT image FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE $where 
            ORDER BY p.featured DESC, p.created_at DESC 
            LIMIT ? OFFSET ?";
    
    $params[] = $per_page;
    $params[] = $offset;
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
    
    return [
        'products' => $products,
        'total' => $total,
        'pages' => ceil($total / $per_page),
        'current_page' => $page
    ];
}

// Kategori ürünlerini al
function getCategoryProducts($category_id, $page = 1, $per_page = 24) {
    $db = getDB();
    
    $offset = ($page - 1) * $per_page;
    
    // Alt kategorileri de al
    $stmt = $db->prepare("SELECT id FROM categories WHERE parent_id = ? OR id = ?");
    $stmt->execute([$category_id, $category_id]);
    $category_ids = array_column($stmt->fetchAll(), 'id');
    $in_clause = implode(',', array_fill(0, count($category_ids), '?'));
    
    // Toplam sayı
    $count_sql = "SELECT COUNT(*) as total FROM products WHERE category_id IN ($in_clause) AND status = 1";
    $stmt = $db->prepare($count_sql);
    $stmt->execute($category_ids);
    $total = $stmt->fetch()['total'];
    
    // Ürünler
    $sql = "SELECT p.*, c.name as category_name,
            (SELECT image FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.category_id IN ($in_clause) AND p.status = 1 
            ORDER BY p.featured DESC, p.created_at DESC 
            LIMIT ? OFFSET ?";
    
    $params = array_merge($category_ids, [$per_page, $offset]);
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
    
    return [
        'products' => $products,
        'total' => $total,
        'pages' => ceil($total / $per_page),
        'current_page' => $page
    ];
}

// Öne çıkan ürünleri al
function getFeaturedProducts($limit = 8) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name,
                          (SELECT image FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image
                          FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.featured = 1 AND p.status = 1 
                          ORDER BY p.created_at DESC 
                          LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Yeni ürünleri al
function getNewProducts($limit = 8) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name,
                          (SELECT image FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image
                          FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.status = 1 
                          ORDER BY p.created_at DESC 
                          LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// İndirimli ürünleri al
function getDiscountedProducts($limit = 8) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name,
                          (SELECT image FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image,
                          ROUND(((p.price - p.discount_price) / p.price) * 100) as discount_percent
                          FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.discount_price IS NOT NULL AND p.discount_price > 0 AND p.status = 1 
                          ORDER BY discount_percent DESC 
                          LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Popüler ürünleri al
function getPopularProducts($limit = 8) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name,
                          (SELECT image FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image
                          FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.status = 1 
                          ORDER BY p.sold_count DESC, p.rating DESC 
                          LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Sepete ürün ekle
function addToCart($product_id, $quantity = 1, $variant_id = null) {
    $db = getDB();
    
    if (isLoggedIn()) {
        // Veritabanına ekle
        $stmt = $db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND (variant_id = ? OR (variant_id IS NULL AND ? IS NULL))");
        $stmt->execute([$_SESSION['user_id'], $product_id, $variant_id, $variant_id]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            $new_quantity = $existing['quantity'] + $quantity;
            $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->execute([$new_quantity, $existing['id']]);
        } else {
            $stmt = $db->prepare("INSERT INTO cart (user_id, product_id, variant_id, quantity) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $product_id, $variant_id, $quantity]);
        }
    } else {
        // Oturuma ekle
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        $key = $product_id . '_' . ($variant_id ?: '0');
        
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$key] = [
                'product_id' => $product_id,
                'variant_id' => $variant_id,
                'quantity' => $quantity
            ];
        }
    }
    
    return true;
}

// Sepeti al
function getCart() {
    $db = getDB();
    
    if (isLoggedIn()) {
        $stmt = $db->prepare("SELECT c.*, p.name, p.slug, p.price, p.discount_price, p.shipping_type, p.shipping_price,
                              u.seller_name,
                              (SELECT image FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image
                              FROM cart c 
                              JOIN products p ON c.product_id = p.id 
                              LEFT JOIN users u ON p.seller_id = u.id
                              WHERE c.user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetchAll();
    } else {
        $cart = [];
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $product = getProduct($item['product_id']);
                if ($product) {
                    $cart[] = array_merge($item, [
                        'name' => $product['name'],
                        'slug' => $product['slug'],
                        'price' => $product['price'],
                        'discount_price' => $product['discount_price'],
                        'shipping_type' => $product['shipping_type'],
                        'shipping_price' => $product['shipping_price'],
                        'seller_name' => $product['seller_name'],
                        'main_image' => getProductImages($product['id'])[0]['image'] ?? null
                    ]);
                }
            }
        }
        return $cart;
    }
}

// Sepet toplamını hesapla
function calculateCartTotal() {
    $cart = getCart();
    
    $subtotal = 0;
    $shipping = 0;
    $discount = 0;
    
    foreach ($cart as $item) {
        $price = $item['discount_price'] ?: $item['price'];
        $subtotal += $price * $item['quantity'];
        
        if ($item['shipping_type'] === 'paid') {
            $shipping += $item['shipping_price'] * $item['quantity'];
        }
    }
    
    // Ücretsiz kargo kontrolü
    if ($subtotal >= FREE_SHIPPING_LIMIT) {
        $shipping = 0;
    }
    
    $total = $subtotal + $shipping - $discount;
    
    return [
        'subtotal' => $subtotal,
        'shipping' => $shipping,
        'discount' => $discount,
        'total' => $total
    ];
}

// Sepetten ürün sil
function removeFromCart($cart_id) {
    $db = getDB();
    
    if (isLoggedIn()) {
        $stmt = $db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cart_id, $_SESSION['user_id']]);
    } else {
        if (isset($_SESSION['cart'][$cart_id])) {
            unset($_SESSION['cart'][$cart_id]);
        }
    }
    
    return true;
}

// Sepet miktarını güncelle
function updateCartQuantity($cart_id, $quantity) {
    $db = getDB();
    
    if ($quantity <= 0) {
        return removeFromCart($cart_id);
    }
    
    if (isLoggedIn()) {
        $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$quantity, $cart_id, $_SESSION['user_id']]);
    } else {
        if (isset($_SESSION['cart'][$cart_id])) {
            $_SESSION['cart'][$cart_id]['quantity'] = $quantity;
        }
    }
    
    return true;
}

// Sepeti temizle
function clearCart() {
    $db = getDB();
    
    if (isLoggedIn()) {
        $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
    } else {
        $_SESSION['cart'] = [];
    }
    
    return true;
}

// Sipariş oluştur
function createOrder($address_id, $payment_method, $coupon_code = null) {
    $db = getDB();
    
    $cart = getCart();
    $totals = calculateCartTotal();
    
    if (empty($cart)) {
        return ['success' => false, 'message' => 'Sepetiniz boş'];
    }
    
    $order_number = generateOrderNumber();
    
    try {
        $db->beginTransaction();
        
        // Kupon kontrolü
        $discount_amount = 0;
        if ($coupon_code) {
            $stmt = $db->prepare("SELECT c.* FROM coupons c 
                                  JOIN user_coupons uc ON c.id = uc.coupon_id 
                                  WHERE c.code = ? AND uc.user_id = ? AND uc.is_used = 0");
            $stmt->execute([$coupon_code, $_SESSION['user_id']]);
            $coupon = $stmt->fetch();
            
            if ($coupon && $totals['subtotal'] >= $coupon['min_purchase']) {
                if ($coupon['discount_type'] === 'percentage') {
                    $discount_amount = $totals['subtotal'] * ($coupon['discount_value'] / 100);
                    if ($coupon['max_discount'] && $discount_amount > $coupon['max_discount']) {
                        $discount_amount = $coupon['max_discount'];
                    }
                } else {
                    $discount_amount = $coupon['discount_value'];
                }
                
                // Kullanılan olarak işaretle
                $stmt = $db->prepare("UPDATE user_coupons SET is_used = 1, used_at = NOW() WHERE coupon_id = ? AND user_id = ?");
                $stmt->execute([$coupon['id'], $_SESSION['user_id']]);
            }
        }
        
        $final_amount = $totals['subtotal'] + $totals['shipping'] - $discount_amount;
        
        // Sipariş oluştur
        $stmt = $db->prepare("INSERT INTO orders (order_number, user_id, address_id, total_amount, shipping_amount, discount_amount, final_amount, payment_method, payment_status) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $order_number,
            $_SESSION['user_id'],
            $address_id,
            $totals['subtotal'],
            $totals['shipping'],
            $discount_amount,
            $final_amount,
            $payment_method,
            $payment_method === 'cash_on_delivery' ? 'pending' : 'paid'
        ]);
        
        $order_id = $db->lastInsertId();
        
        // Sipariş ürünlerini ekle
        foreach ($cart as $item) {
            $price = $item['discount_price'] ?: $item['price'];
            $total = $price * $item['quantity'];
            
            $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_image, price, quantity, total, seller_id) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $order_id,
                $item['product_id'],
                $item['name'],
                $item['main_image'],
                $price,
                $item['quantity'],
                $total,
                2 // Satıcı ID (demo)
            ]);
            
            // Stok güncelle
            $stmt = $db->prepare("UPDATE products SET stock = stock - ?, sold_count = sold_count + ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['quantity'], $item['product_id']]);
        }
        
        // Sepeti temizle
        clearCart();
        
        // Bildirim oluştur
        $stmt = $db->prepare("INSERT INTO notifications (user_id, title, message, type, link) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user_id'],
            'Siparişiniz Alındı',
            "Siparişiniz başarıyla oluşturuldu. Sipariş numaranız: $order_number",
            'order',
            '/siparislerim.php'
        ]);
        
        $db->commit();
        
        return ['success' => true, 'order_id' => $order_id, 'order_number' => $order_number];
        
    } catch (Exception $e) {
        $db->rollBack();
        return ['success' => false, 'message' => 'Sipariş oluşturulurken bir hata oluştu: ' . $e->getMessage()];
    }
}

// Favorilere ekle/çıkar
function toggleFavorite($product_id) {
    $db = getDB();
    
    $stmt = $db->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$_SESSION['user_id'], $product_id]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        $stmt = $db->prepare("DELETE FROM favorites WHERE id = ?");
        $stmt->execute([$existing['id']]);
        return ['success' => true, 'action' => 'removed'];
    } else {
        $stmt = $db->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $product_id]);
        return ['success' => true, 'action' => 'added'];
    }
}

// Favori kontrolü
function isFavorite($product_id) {
    if (!isLoggedIn()) return false;
    
    $db = getDB();
    $stmt = $db->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$_SESSION['user_id'], $product_id]);
    return $stmt->fetch() ? true : false;
}

// Değerlendirme ekle
function addReview($product_id, $order_id, $rating, $title, $comment) {
    $db = getDB();
    
    // Sipariş kontrolü
    $stmt = $db->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ? AND order_status = 'delivered'");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    if (!$stmt->fetch()) {
        return ['success' => false, 'message' => 'Bu ürünü değerlendirmek için siparişinizin teslim edilmiş olması gerekir'];
    }
    
    // Daha önce değerlendirme yapılmış mı
    $stmt = $db->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ? AND order_id = ?");
    $stmt->execute([$_SESSION['user_id'], $product_id, $order_id]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Bu ürünü daha önce değerlendirdiniz'];
    }
    
    $stmt = $db->prepare("INSERT INTO reviews (user_id, product_id, order_id, rating, title, comment, is_purchased) VALUES (?, ?, ?, ?, ?, ?, 1)");
    $stmt->execute([$_SESSION['user_id'], $product_id, $order_id, $rating, $title, $comment]);
    
    // Ürün rating güncelle
    $stmt = $db->prepare("UPDATE products SET rating = (SELECT AVG(rating) FROM reviews WHERE product_id = ? AND is_approved = 1), review_count = review_count + 1 WHERE id = ?");
    $stmt->execute([$product_id, $product_id]);
    
    return ['success' => true, 'message' => 'Değerlendirmeniz gönderildi, onaylandıktan sonra yayınlanacak'];
}

// Sayfalama fonksiyonu
function pagination($total_pages, $current_page, $url_pattern) {
    if ($total_pages <= 1) return '';
    
    $html = '<nav class="flex justify-center mt-8"><ul class="flex items-center gap-2">';
    
    // Önceki sayfa
    if ($current_page > 1) {
        $html .= '<li><a href="' . sprintf($url_pattern, $current_page - 1) . '" class="px-4 py-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high transition-colors"><span class="material-symbols-outlined text-sm">chevron_left</span></a></li>';
    }
    
    // Sayfa numaraları
    $start = max(1, $current_page - 2);
    $end = min($total_pages, $current_page + 2);
    
    if ($start > 1) {
        $html .= '<li><a href="' . sprintf($url_pattern, 1) . '" class="px-4 py-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high transition-colors">1</a></li>';
        if ($start > 2) {
            $html .= '<li><span class="px-2">...</span></li>';
        }
    }
    
    for ($i = $start; $i <= $end; $i++) {
        if ($i == $current_page) {
            $html .= '<li><span class="px-4 py-2 rounded-lg bg-primary text-white font-bold">' . $i . '</span></li>';
        } else {
            $html .= '<li><a href="' . sprintf($url_pattern, $i) . '" class="px-4 py-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high transition-colors">' . $i . '</a></li>';
        }
    }
    
    if ($end < $total_pages) {
        if ($end < $total_pages - 1) {
            $html .= '<li><span class="px-2">...</span></li>';
        }
        $html .= '<li><a href="' . sprintf($url_pattern, $total_pages) . '" class="px-4 py-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high transition-colors">' . $total_pages . '</a></li>';
    }
    
    // Sonraki sayfa
    if ($current_page < $total_pages) {
        $html .= '<li><a href="' . sprintf($url_pattern, $current_page + 1) . '" class="px-4 py-2 rounded-lg bg-surface-container-low hover:bg-surface-container-high transition-colors"><span class="material-symbols-outlined text-sm">chevron_right</span></a></li>';
    }
    
    $html .= '</ul></nav>';
    
    return $html;
}

// Flash mesaj ekle
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = ['type' => $type, 'message' => $message];
}

// Flash mesaj göster
function showFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        
        $bg_color = $message['type'] === 'success' ? 'bg-green-500' : ($message['type'] === 'error' ? 'bg-red-500' : 'bg-blue-500');
        
        return '<div class="fixed top-20 right-4 ' . $bg_color . ' text-white px-6 py-4 rounded-xl shadow-lg z-50 animate-fade-in">
                <p class="font-medium">' . e($message['message']) . '</p>
                </div>';
    }
    return '';
}
