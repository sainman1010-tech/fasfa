<?php
$page_title = 'Sepetim';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Sepeti al
$cart_items = getCart();

// Sepet toplamlarını hesapla
$totals = calculateCartTotal();

// Kullanıcı kuponlarını al
$user_coupons = isLoggedIn() ? getUserCoupons($_SESSION['user_id']) : [];

// Sepet boş mu kontrol et
$is_empty = empty($cart_items);
?>

<div class="flex flex-col lg:flex-row gap-8">
    <!-- Left Column: Items -->
    <div class="flex-1 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold tracking-tight">Sepetim (<?php echo count($cart_items); ?> Ürün)</h1>
            <?php if (!$is_empty): ?>
            <button onclick="clearCartAjax()" class="text-primary text-sm font-medium hover:underline">Tümünü Sil</button>
            <?php endif; ?>
        </div>
        
        <?php if ($is_empty): ?>
        <!-- Empty Cart -->
        <div class="bg-surface-container-lowest rounded-2xl p-12 text-center">
            <span class="material-symbols-outlined text-8xl text-zinc-300 mb-4">shopping_cart</span>
            <h2 class="text-xl font-bold text-zinc-900 mb-2">Sepetiniz Boş</h2>
            <p class="text-zinc-500 mb-6">Sepetinizde ürün bulunmuyor. Hemen alışverişe başlayın!</p>
            <a href="<?php echo SITE_URL; ?>" class="premium-gradient text-white px-8 py-3 rounded-xl font-bold inline-block">
                Alışverişe Başla
            </a>
        </div>
        <?php else: ?>
        <!-- Cart Items List -->
        <div class="space-y-4" id="cart-items">
            <?php foreach ($cart_items as $item): ?>
            <div class="bg-surface-container-lowest rounded-xl p-5 flex gap-6 shadow-[0_10px_30px_rgba(26,28,28,0.06)] transition-all hover:scale-[1.01]" data-cart-id="<?php echo $item['id'] ?? $item['product_id']; ?>">
                <div class="w-32 h-32 flex-shrink-0 bg-surface-container-low rounded-lg overflow-hidden border border-surface-container-high">
                    <img src="<?php echo $item['main_image'] ?: 'https://via.placeholder.com/150x150?text=Urun'; ?>" 
                         alt="<?php echo e($item['name']); ?>" 
                         class="w-full h-full object-cover">
                </div>
                <div class="flex-1 flex flex-col justify-between">
                    <div class="flex justify-between items-start">
                        <div>
                            <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $item['slug']; ?>" class="block">
                                <h3 class="font-semibold text-lg leading-tight hover:text-primary transition-colors"><?php echo e($item['name']); ?></h3>
                            </a>
                            <p class="text-sm text-secondary mt-1">Satıcı: <?php echo e($item['seller_name'] ?: 'Hepsiburada'); ?></p>
                            <?php if ($item['shipping_type'] === 'tomorrow'): ?>
                                <div class="mt-2 inline-flex items-center gap-1.5 px-2 py-0.5 bg-primary-fixed-dim/30 text-primary font-bold text-[10px] rounded uppercase tracking-wider">
                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">bolt</span>
                                    Yarın Kapında
                                </div>
                            <?php elseif ($item['shipping_type'] === 'free'): ?>
                                <div class="mt-2 inline-flex items-center gap-1.5 px-2 py-0.5 bg-green-50 text-green-700 font-bold text-[10px] rounded uppercase tracking-wider">
                                    Kargo Bedava
                                </div>
                            <?php endif; ?>
                        </div>
                        <button onclick="removeFromCartAjax(<?php echo $item['id'] ?? $item['product_id']; ?>)" 
                                class="text-zinc-400 hover:text-error transition-colors">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>
                    <div class="flex items-end justify-between">
                        <div class="flex items-center border border-surface-container-high rounded-full px-2 py-1 gap-4">
                            <button onclick="updateQuantityAjax(<?php echo $item['id'] ?? $item['product_id']; ?>, <?php echo $item['quantity'] - 1; ?>)" 
                                    class="w-8 h-8 rounded-full hover:bg-surface-container-low flex items-center justify-center">-</button>
                            <span class="font-bold text-sm w-4 text-center cart-quantity"><?php echo $item['quantity']; ?></span>
                            <button onclick="updateQuantityAjax(<?php echo $item['id'] ?? $item['product_id']; ?>, <?php echo $item['quantity'] + 1; ?>)" 
                                    class="w-8 h-8 rounded-full hover:bg-surface-container-low flex items-center justify-center">+</button>
                        </div>
                        <div class="text-right">
                            <?php 
                            $price = $item['discount_price'] ?: $item['price'];
                            $total = $price * $item['quantity'];
                            ?>
                            <span class="block text-2xl font-extrabold text-on-surface"><?php echo formatPrice($total); ?></span>
                            <?php if ($item['quantity'] > 1): ?>
                                <span class="text-xs text-secondary"><?php echo $item['quantity']; ?> x <?php echo formatPrice($price); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Recommendations Section -->
        <section class="mt-12">
            <h2 class="text-xl font-bold mb-6">Sizin İçin Seçtiklerimiz</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php 
                $recommendations = getFeaturedProducts(4);
                foreach ($recommendations as $rec): 
                ?>
                <div class="bg-surface-container-lowest p-3 rounded-xl hover:shadow-lg transition-all group">
                    <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $rec['slug']; ?>" class="block">
                        <div class="aspect-square bg-surface-container-low rounded-lg mb-3 overflow-hidden">
                            <img src="<?php echo $rec['main_image'] ?: 'https://via.placeholder.com/200x200?text=Urun'; ?>" 
                                 alt="<?php echo e($rec['name']); ?>" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                    </a>
                    <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $rec['slug']; ?>" class="block">
                        <h4 class="text-sm font-medium line-clamp-1"><?php echo e($rec['name']); ?></h4>
                    </a>
                    <p class="text-primary font-bold mt-1"><?php echo formatPrice($rec['discount_price'] ?: $rec['price']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
    
    <?php if (!$is_empty): ?>
    <!-- Right Column: Summary -->
    <aside class="w-full lg:w-[400px] space-y-6">
        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-[0_10px_30px_rgba(26,28,28,0.06)] sticky top-24">
            <a href="<?php echo SITE_URL; ?>odeme.php" 
               class="block w-full bg-gradient-to-br from-primary to-primary-container text-white py-4 rounded-xl font-bold text-lg mb-6 hover:shadow-lg hover:shadow-orange-200 transition-all active:scale-95 text-center">
                Alışverişi Tamamla
            </a>
            
            <div class="space-y-4">
                <h3 class="font-bold text-lg border-b border-surface-container-high pb-3 text-zinc-800">Sipariş Özeti</h3>
                <div class="space-y-2.5">
                    <div class="flex justify-between text-sm text-secondary">
                        <span>Ürün Toplamı</span>
                        <span class="font-medium text-on-surface"><?php echo formatPrice($totals['subtotal']); ?></span>
                    </div>
                    <div class="flex justify-between text-sm text-secondary">
                        <span>Kargo Toplamı</span>
                        <?php if ($totals['shipping'] == 0): ?>
                            <span class="font-medium text-green-600">Bedava</span>
                        <?php else: ?>
                            <span class="font-medium text-on-surface"><?php echo formatPrice($totals['shipping']); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($totals['discount'] > 0): ?>
                    <div class="flex justify-between text-sm text-secondary">
                        <span>İndirimler</span>
                        <span class="font-medium text-error">-<?php echo formatPrice($totals['discount']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="pt-4 border-t border-surface-container-high flex justify-between items-baseline">
                    <span class="font-bold text-lg">Toplam</span>
                    <div class="text-right">
                        <span class="block text-3xl font-black text-primary"><?php echo formatPrice($totals['total']); ?></span>
                        <span class="text-[10px] text-zinc-400 uppercase tracking-widest font-bold">KDV Dahil</span>
                    </div>
                </div>
            </div>
            
            <!-- Coupons Section -->
            <?php if (!empty($user_coupons)): ?>
            <div class="mt-8 pt-6 border-t border-surface-container-high">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-bold text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-orange-500" style="font-variation-settings: 'FILL' 1;">confirmation_number</span>
                        Kuponlarım
                    </h4>
                </div>
                <div class="space-y-2">
                    <?php foreach ($user_coupons as $coupon): ?>
                    <div class="p-3 bg-surface-container-low rounded-lg border border-dashed border-primary/30 flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary">sell</span>
                        <div class="flex-1">
                            <p class="text-xs font-bold text-primary"><?php echo e($coupon['code']); ?></p>
                            <p class="text-[10px] text-zinc-500">
                                <?php echo $coupon['discount_type'] === 'percentage' ? '%' . $coupon['discount_value'] : formatPrice($coupon['discount_value']); ?> indirim
                                <?php if ($coupon['min_purchase'] > 0): ?>
                                    (<?php echo formatPrice($coupon['min_purchase']); ?> ve üzeri)
                                <?php endif; ?>
                            </p>
                        </div>
                        <button onclick="applyCoupon('<?php echo $coupon['code']; ?>')" 
                                class="bg-white px-3 py-1 text-[10px] font-bold rounded shadow-sm border border-zinc-100 hover:bg-primary hover:text-white transition-colors">
                            Uygula
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Free Shipping Info -->
            <?php if ($totals['subtotal'] < FREE_SHIPPING_LIMIT && $totals['shipping'] > 0): ?>
            <div class="mt-6 p-4 bg-orange-50 rounded-xl">
                <div class="flex items-center gap-2 text-sm">
                    <span class="material-symbols-outlined text-orange-500">local_shipping</span>
                    <span class="text-zinc-700">
                        <strong><?php echo formatPrice(FREE_SHIPPING_LIMIT - $totals['subtotal']); ?></strong> daha harcayıp <strong>ücretsiz kargo</strong> fırsatını yakalayın!
                    </span>
                </div>
                <div class="mt-2 w-full bg-zinc-200 rounded-full h-2">
                    <div class="bg-orange-500 h-2 rounded-full" style="width: <?php echo min(100, ($totals['subtotal'] / FREE_SHIPPING_LIMIT) * 100); ?>"></div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Trust Badges -->
            <div class="mt-8 flex justify-center gap-6 opacity-40 grayscale">
                <span class="material-symbols-outlined text-4xl">verified_user</span>
                <span class="material-symbols-outlined text-4xl">local_shipping</span>
                <span class="material-symbols-outlined text-4xl">payments</span>
            </div>
        </div>
    </aside>
    <?php endif; ?>
</div>

<script>
function updateQuantityAjax(cartId, quantity) {
    if (quantity < 1) return;
    
    fetch('<?php echo SITE_URL; ?>ajax/sepet-guncelle.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'cart_id=' + cartId + '&quantity=' + quantity + '&csrf_token=<?php echo generateCSRFToken(); ?>'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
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

function removeFromCartAjax(cartId) {
    if (!confirm('Bu ürünü sepetten kaldırmak istediğinize emin misiniz?')) return;
    
    fetch('<?php echo SITE_URL; ?>ajax/sepet-sil.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'cart_id=' + cartId + '&csrf_token=<?php echo generateCSRFToken(); ?>'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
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

function clearCartAjax() {
    if (!confirm('Sepetinizdeki tüm ürünleri kaldırmak istediğinize emin misiniz?')) return;
    
    fetch('<?php echo SITE_URL; ?>ajax/sepet-temizle.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'csrf_token=<?php echo generateCSRFToken(); ?>'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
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

function applyCoupon(code) {
    fetch('<?php echo SITE_URL; ?>ajax/kupon-uygula.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'code=' + code + '&csrf_token=<?php echo generateCSRFToken(); ?>'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Kupon uygulandı', 'success');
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
