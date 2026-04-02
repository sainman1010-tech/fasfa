<?php
$page_title = 'Satıcı Paneli';
require_once '../config.php';

// Satıcı kontrolü
if (!isLoggedIn() || !isSeller()) {
    header('Location: ' . SITE_URL . 'giris.php');
    exit;
}

$db = getDB();

// İstatistikler
$product_count = $db->query("SELECT COUNT(*) FROM products WHERE seller_id = " . $_SESSION['user_id'])->fetchColumn();
$order_count = $db->query("SELECT COUNT(*) FROM order_items WHERE seller_id = " . $_SESSION['user_id'])->fetchColumn();
$total_sales = $db->query("SELECT COALESCE(SUM(total), 0) FROM order_items WHERE seller_id = " . $_SESSION['user_id'])->fetchColumn();

// Son siparişler
$stmt = $db->prepare("SELECT oi.*, o.order_number, o.order_status, o.created_at 
                      FROM order_items oi 
                      JOIN orders o ON oi.order_id = o.id 
                      WHERE oi.seller_id = ? 
                      ORDER BY o.created_at DESC LIMIT 5");
$stmt->execute([$_SESSION['user_id']]);
$recent_orders = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="max-w-6xl mx-auto">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Satıcı Paneli</h1>
            <p class="text-secondary">Hoş geldiniz, <?php echo e($_SESSION['user_name']); ?></p>
        </div>
        <a href="<?php echo SITE_URL; ?>admin/urun-ekle.php" class="premium-gradient text-white px-6 py-3 rounded-xl font-bold inline-flex items-center gap-2 hover:opacity-90 transition-opacity">
            <span class="material-symbols-outlined text-sm">add</span>
            Yeni Ürün Ekle
        </a>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-surface-container-lowest rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-secondary text-sm mb-1">Toplam Ürün</p>
                    <p class="text-3xl font-bold"><?php echo $product_count; ?></p>
                </div>
                <div class="w-14 h-14 bg-primary/10 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-2xl">inventory_2</span>
                </div>
            </div>
        </div>
        <div class="bg-surface-container-lowest rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-secondary text-sm mb-1">Toplam Sipariş</p>
                    <p class="text-3xl font-bold"><?php echo $order_count; ?></p>
                </div>
                <div class="w-14 h-14 bg-green-500/10 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-500 text-2xl">shopping_bag</span>
                </div>
            </div>
        </div>
        <div class="bg-surface-container-lowest rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-secondary text-sm mb-1">Toplam Satış</p>
                    <p class="text-3xl font-bold"><?php echo formatPrice($total_sales); ?></p>
                </div>
                <div class="w-14 h-14 bg-amber-500/10 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-amber-500 text-2xl">payments</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <a href="<?php echo SITE_URL; ?>admin/urunlerim.php" class="bg-surface-container-lowest rounded-xl p-4 hover:shadow-md transition-shadow text-center">
            <span class="material-symbols-outlined text-primary text-2xl mb-2">inventory</span>
            <p class="font-medium text-sm">Ürünlerim</p>
        </a>
        <a href="<?php echo SITE_URL; ?>admin/siparisler.php" class="bg-surface-container-lowest rounded-xl p-4 hover:shadow-md transition-shadow text-center">
            <span class="material-symbols-outlined text-primary text-2xl mb-2">receipt_long</span>
            <p class="font-medium text-sm">Siparişler</p>
        </a>
        <a href="<?php echo SITE_URL; ?>admin/raporlar.php" class="bg-surface-container-lowest rounded-xl p-4 hover:shadow-md transition-shadow text-center">
            <span class="material-symbols-outlined text-primary text-2xl mb-2">analytics</span>
            <p class="font-medium text-sm">Raporlar</p>
        </a>
        <a href="<?php echo SITE_URL; ?>admin/ayarlar.php" class="bg-surface-container-lowest rounded-xl p-4 hover:shadow-md transition-shadow text-center">
            <span class="material-symbols-outlined text-primary text-2xl mb-2">settings</span>
            <p class="font-medium text-sm">Ayarlar</p>
        </a>
    </div>
    
    <!-- Recent Orders -->
    <div class="bg-surface-container-lowest rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold">Son Siparişler</h2>
            <a href="<?php echo SITE_URL; ?>admin/siparisler.php" class="text-primary font-medium hover:underline">Tümünü Gör</a>
        </div>
        
        <?php if (empty($recent_orders)): ?>
            <div class="text-center py-8">
                <span class="material-symbols-outlined text-4xl text-zinc-300 mb-2">receipt_long</span>
                <p class="text-zinc-500">Henüz sipariş bulunmuyor</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-surface-container-high">
                            <th class="text-left py-3 px-4 text-sm font-semibold text-secondary">Sipariş No</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-secondary">Ürün</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-secondary">Tutar</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-secondary">Durum</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-secondary">Tarih</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): 
                            $status_labels = [
                                'pending' => ['Bekliyor', 'bg-yellow-100 text-yellow-700'],
                                'confirmed' => ['Onaylandı', 'bg-blue-100 text-blue-700'],
                                'processing' => ['Hazırlanıyor', 'bg-purple-100 text-purple-700'],
                                'shipped' => ['Kargoya Verildi', 'bg-orange-100 text-orange-700'],
                                'delivered' => ['Teslim Edildi', 'bg-green-100 text-green-700'],
                                'cancelled' => ['İptal Edildi', 'bg-red-100 text-red-700']
                            ];
                            $status = $status_labels[$order['order_status']] ?? ['Bilinmiyor', 'bg-gray-100 text-gray-700'];
                        ?>
                        <tr class="border-b border-surface-container-high last:border-0">
                            <td class="py-4 px-4 font-medium"><?php echo $order['order_number']; ?></td>
                            <td class="py-4 px-4"><?php echo e(truncate($order['product_name'], 30)); ?></td>
                            <td class="py-4 px-4 font-bold"><?php echo formatPrice($order['total']); ?></td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-1 rounded text-xs font-bold <?php echo $status[1]; ?>">
                                    <?php echo $status[0]; ?>
                                </span>
                            </td>
                            <td class="py-4 px-4 text-secondary"><?php echo formatDate($order['created_at']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
