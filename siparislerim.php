<?php
$page_title = 'Siparişlerim';
require_once 'config.php';
requireLogin();

// Siparişleri getir
$orders = getUserOrders($_SESSION['user_id']);

require_once 'includes/header.php';
?>

<div class="max-w-4xl mx-auto">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-zinc-900">Siparişlerim</h1>
        <a href="<?php echo SITE_URL; ?>" class="text-primary font-medium hover:underline">
            Alışverişe Devam Et
        </a>
    </div>
    
    <?php if (empty($orders)): ?>
        <!-- Empty State -->
        <div class="text-center py-16 bg-surface-container-lowest rounded-2xl">
            <span class="material-symbols-outlined text-6xl text-zinc-300 mb-4">shopping_bag</span>
            <h2 class="text-xl font-bold text-zinc-900 mb-2">Henüz Siparişiniz Yok</h2>
            <p class="text-zinc-500 mb-6">Siparişleriniz burada listelenecek.</p>
            <a href="<?php echo SITE_URL; ?>" class="premium-gradient text-white px-8 py-3 rounded-xl font-bold inline-block">
                Alışverişe Başla
            </a>
        </div>
    <?php else: ?>
        <!-- Orders List -->
        <div class="space-y-6">
            <?php foreach ($orders as $order): 
                $items = getOrderItems($order['id']);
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
            <div class="bg-surface-container-lowest rounded-2xl overflow-hidden">
                <!-- Order Header -->
                <div class="p-6 border-b border-surface-container-high">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <span class="font-bold text-lg">Sipariş No: <?php echo $order['order_number']; ?></span>
                                <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo $status[1]; ?>">
                                    <?php echo $status[0]; ?>
                                </span>
                            </div>
                            <p class="text-sm text-secondary">
                                <?php echo formatDate($order['created_at'], 'd F Y, H:i'); ?> • 
                                <?php echo count($items); ?> ürün • 
                                Toplam: <?php echo formatPrice($order['final_amount']); ?>
                            </p>
                        </div>
                        <div class="flex gap-3">
                            <a href="<?php echo SITE_URL; ?>siparis-detay.php?id=<?php echo $order['id']; ?>" 
                               class="px-4 py-2 bg-surface-container-low rounded-lg text-sm font-medium hover:bg-surface-container transition-colors">
                                Sipariş Detayı
                            </a>
                            <?php if ($order['order_status'] === 'shipped'): ?>
                                <a href="<?php echo SITE_URL; ?>kargo-takip.php?order=<?php echo $order['order_number']; ?>" 
                                   class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:opacity-90 transition-opacity">
                                    Kargo Takip
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Order Items -->
                <div class="p-6">
                    <div class="space-y-4">
                        <?php foreach (array_slice($items, 0, 2) as $item): ?>
                        <div class="flex items-center gap-4">
                            <img src="<?php echo $item['product_image'] ?: 'https://via.placeholder.com/80x80?text=Urun'; ?>" 
                                 alt="<?php echo e($item['product_name']); ?>" 
                                 class="w-16 h-16 rounded-lg object-cover">
                            <div class="flex-1">
                                <h4 class="font-medium text-sm"><?php echo e($item['product_name']); ?></h4>
                                <p class="text-sm text-secondary"><?php echo $item['quantity']; ?> adet</p>
                            </div>
                            <span class="font-bold text-sm"><?php echo formatPrice($item['total']); ?></span>
                        </div>
                        <?php endforeach; ?>
                        
                        <?php if (count($items) > 2): ?>
                            <p class="text-sm text-secondary text-center">+<?php echo count($items) - 2; ?> ürün daha</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Order Actions -->
                <div class="px-6 py-4 bg-surface-container-low flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <?php if ($order['payment_status'] === 'paid'): ?>
                            <span class="material-symbols-outlined text-green-500 text-sm">check_circle</span>
                            <span class="text-sm text-green-600">Ödendi</span>
                        <?php else: ?>
                            <span class="material-symbols-outlined text-yellow-500 text-sm">schedule</span>
                            <span class="text-sm text-yellow-600">Ödeme Bekliyor</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex gap-3">
                        <?php if ($order['order_status'] === 'delivered'): ?>
                            <a href="<?php echo SITE_URL; ?>iade-talebi.php?order=<?php echo $order['id']; ?>" 
                               class="text-sm text-secondary hover:text-primary transition-colors">
                                İade Talebi
                            </a>
                            <a href="<?php echo SITE_URL; ?>degerlendirme-yap.php?order=<?php echo $order['id']; ?>" 
                               class="text-sm text-primary hover:underline">
                                Değerlendirme Yap
                            </a>
                        <?php endif; ?>
                        <?php if (in_array($order['order_status'], ['pending', 'confirmed'])): ?>
                            <button onclick="cancelOrder(<?php echo $order['id']; ?>)" 
                                    class="text-sm text-error hover:underline">
                                Siparişi İptal Et
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function cancelOrder(orderId) {
    if (!confirm('Bu siparişi iptal etmek istediğinize emin misiniz?')) return;
    
    fetch('<?php echo SITE_URL; ?>ajax/siparis-iptal.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'order_id=' + orderId + '&csrf_token=<?php echo generateCSRFToken(); ?>'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Sipariş iptal edildi', 'success');
            location.reload();
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Bir hata oluştu', 'error');
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
