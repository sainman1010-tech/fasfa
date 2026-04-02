<?php
$page_title = 'Hesabım';
require_once 'config.php';
requireLogin();

$db = getDB();
$user = getUser($_SESSION['user_id']);

// Form gönderimi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    
    if (empty($first_name) || empty($last_name)) {
        setFlashMessage('error', 'Ad ve soyad alanları zorunludur');
    } else {
        $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ? WHERE id = ?");
        $stmt->execute([$first_name, $last_name, $phone, $_SESSION['user_id']]);
        
        // Session güncelle
        $_SESSION['user_name'] = $first_name . ' ' . $last_name;
        
        setFlashMessage('success', 'Bilgileriniz güncellendi');
        header('Location: ' . SITE_URL . 'hesabim.php');
        exit;
    }
}

// İstatistikler
$order_count = $db->query("SELECT COUNT(*) FROM orders WHERE user_id = " . $_SESSION['user_id'])->fetchColumn();
$favorite_count = $db->query("SELECT COUNT(*) FROM favorites WHERE user_id = " . $_SESSION['user_id'])->fetchColumn();
$address_count = $db->query("SELECT COUNT(*) FROM addresses WHERE user_id = " . $_SESSION['user_id'])->fetchColumn();
$review_count = $db->query("SELECT COUNT(*) FROM reviews WHERE user_id = " . $_SESSION['user_id'])->fetchColumn();

require_once 'includes/header.php';
?>

<div class="max-w-4xl mx-auto">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-zinc-900">Hesabım</h1>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <a href="<?php echo SITE_URL; ?>siparislerim.php" class="bg-surface-container-lowest rounded-xl p-4 hover:shadow-md transition-shadow">
            <span class="material-symbols-outlined text-primary text-2xl mb-2">shopping_bag</span>
            <p class="text-2xl font-bold"><?php echo $order_count; ?></p>
            <p class="text-sm text-secondary">Sipariş</p>
        </a>
        <a href="<?php echo SITE_URL; ?>favorilerim.php" class="bg-surface-container-lowest rounded-xl p-4 hover:shadow-md transition-shadow">
            <span class="material-symbols-outlined text-primary text-2xl mb-2">favorite</span>
            <p class="text-2xl font-bold"><?php echo $favorite_count; ?></p>
            <p class="text-sm text-secondary">Favori</p>
        </a>
        <a href="<?php echo SITE_URL; ?>adreslerim.php" class="bg-surface-container-lowest rounded-xl p-4 hover:shadow-md transition-shadow">
            <span class="material-symbols-outlined text-primary text-2xl mb-2">location_on</span>
            <p class="text-2xl font-bold"><?php echo $address_count; ?></p>
            <p class="text-sm text-secondary">Adres</p>
        </a>
        <a href="<?php echo SITE_URL; ?>degerlendirmelerim.php" class="bg-surface-container-lowest rounded-xl p-4 hover:shadow-md transition-shadow">
            <span class="material-symbols-outlined text-primary text-2xl mb-2">star</span>
            <p class="text-2xl font-bold"><?php echo $review_count; ?></p>
            <p class="text-sm text-secondary">Değerlendirme</p>
        </a>
    </div>
    
    <!-- Profile Form -->
    <div class="bg-surface-container-lowest rounded-2xl p-8">
        <h2 class="text-xl font-bold mb-6">Kişisel Bilgilerim</h2>
        
        <form method="POST" action="" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Ad</label>
                    <input type="text" name="first_name" required
                           value="<?php echo e($user['first_name']); ?>"
                           class="w-full px-4 py-3 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-2">Soyad</label>
                    <input type="text" name="last_name" required
                           value="<?php echo e($user['last_name']); ?>"
                           class="w-full px-4 py-3 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 transition-all">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-on-surface-variant mb-2">E-posta Adresi</label>
                <input type="email" disabled
                       value="<?php echo e($user['email']); ?>"
                       class="w-full px-4 py-3 bg-surface-container-low/50 border-none rounded-xl text-secondary cursor-not-allowed">
                <p class="text-xs text-secondary mt-1">E-posta adresinizi değiştirmek için müşteri hizmetleri ile iletişime geçin.</p>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-on-surface-variant mb-2">Telefon</label>
                <input type="tel" name="phone"
                       value="<?php echo e($user['phone']); ?>"
                       class="w-full px-4 py-3 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 transition-all"
                       placeholder="05XX XXX XX XX">
            </div>
            
            <div class="flex items-center justify-between pt-4">
                <a href="<?php echo SITE_URL; ?>sifre-degistir.php" class="text-primary font-medium hover:underline">
                    Şifremi Değiştir
                </a>
                <button type="submit" class="premium-gradient text-white px-8 py-3 rounded-xl font-bold hover:opacity-90 transition-opacity">
                    Kaydet
                </button>
            </div>
        </form>
    </div>
    
    <!-- Account Settings -->
    <div class="mt-8 bg-surface-container-lowest rounded-2xl p-8">
        <h2 class="text-xl font-bold mb-6">Hesap Ayarları</h2>
        
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-xl">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-secondary">notifications</span>
                    <div>
                        <p class="font-medium">Bildirimler</p>
                        <p class="text-sm text-secondary">E-posta ve SMS bildirimleri</p>
                    </div>
                </div>
                <a href="<?php echo SITE_URL; ?>bildirim-ayarlari.php" class="text-primary font-medium hover:underline">Yönet</a>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-xl">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-secondary">security</span>
                    <div>
                        <p class="font-medium">Güvenlik</p>
                        <p class="text-sm text-secondary">Şifre ve hesap güvenliği</p>
                    </div>
                </div>
                <a href="<?php echo SITE_URL; ?>guvenlik.php" class="text-primary font-medium hover:underline">Yönet</a>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-surface-container-low rounded-xl">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-secondary">delete</span>
                    <div>
                        <p class="font-medium">Hesabı Sil</p>
                        <p class="text-sm text-secondary">Hesabınızı kalıcı olarak silin</p>
                    </div>
                </div>
                <a href="<?php echo SITE_URL; ?>hesap-sil.php" class="text-error font-medium hover:underline">Sil</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
