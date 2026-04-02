<?php
$page_title = 'Ödeme';
require_once 'config.php';

// Giriş kontrolü
requireLogin();

// Sepeti kontrol et
$cart_items = getCart();
if (empty($cart_items)) {
    header('Location: ' . SITE_URL . 'sepetim.php');
    exit;
}

// Sepet toplamlarını hesapla
$totals = calculateCartTotal();

// Kullanıcı adreslerini al
$addresses = getUserAddresses($_SESSION['user_id']);
$default_address = getDefaultAddress($_SESSION['user_id']);

// Ödeme işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address_id = isset($_POST['address_id']) ? (int)$_POST['address_id'] : 0;
    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'credit_card';
    $coupon_code = isset($_POST['coupon_code']) ? $_POST['coupon_code'] : null;
    
    if (!$address_id) {
        setFlashMessage('error', 'Lütfen bir teslimat adresi seçin');
    } else {
        $result = createOrder($address_id, $payment_method, $coupon_code);
        
        if ($result['success']) {
            setFlashMessage('success', 'Siparişiniz başarıyla oluşturuldu! Sipariş numaranız: ' . $result['order_number']);
            header('Location: ' . SITE_URL . 'siparis-tamamlandi.php?order=' . $result['order_number']);
            exit;
        } else {
            setFlashMessage('error', $result['message']);
        }
    }
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Left Column: Checkout Steps -->
    <div class="lg:col-span-8 space-y-6">
        <!-- Progress Indicator -->
        <div class="flex items-center space-x-4 mb-8">
            <div class="flex items-center space-x-2">
                <span class="w-8 h-8 rounded-full bg-checkout-gradient text-white flex items-center justify-center text-sm font-bold">1</span>
                <span class="font-bold text-primary">Adres Seçimi</span>
            </div>
            <div class="h-[2px] w-12 bg-surface-container-high"></div>
            <div class="flex items-center space-x-2">
                <span class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center text-sm font-bold">2</span>
                <span class="font-medium text-on-surface-variant">Ödeme Seçenekleri</span>
            </div>
        </div>
        
        <!-- Address Selection -->
        <section class="bg-surface-container-lowest rounded-xl p-6 shadow-[0_10px_30px_rgba(26,28,28,0.04)]">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold tracking-tight">Teslimat Adresi</h2>
                <a href="<?php echo SITE_URL; ?>adres-ekle.php?redirect=odeme" class="text-primary text-sm font-semibold hover:opacity-80 transition-opacity">+ Yeni Adres Ekle</a>
            </div>
            
            <?php if (empty($addresses)): ?>
                <div class="text-center py-8 bg-surface-container-low rounded-xl">
                    <span class="material-symbols-outlined text-4xl text-zinc-400 mb-2">location_off</span>
                    <p class="text-zinc-500 mb-4">Kayıtlı adresiniz bulunmuyor</p>
                    <a href="<?php echo SITE_URL; ?>adres-ekle.php?redirect=odeme" class="premium-gradient text-white px-6 py-2 rounded-lg font-bold inline-block">
                        Adres Ekle
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ($addresses as $address): ?>
                    <div class="relative p-5 rounded-lg border-2 cursor-pointer transition-all address-card <?php echo $address['is_default'] ? 'border-primary bg-orange-50/30' : 'border-transparent bg-surface-container-low hover:border-surface-container-highest'; ?>"
                         onclick="selectAddress(<?php echo $address['id']; ?>)">
                        <input type="radio" name="address_id" value="<?php echo $address['id']; ?>" 
                               <?php echo $address['is_default'] ? 'checked' : ''; ?> 
                               class="hidden address-radio">
                        <div class="flex justify-between items-start mb-3">
                            <span class="px-2 py-1 <?php echo $address['is_default'] ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container-high text-on-surface-variant'; ?> text-[10px] font-bold rounded uppercase tracking-wider">
                                <?php 
                                $type_labels = ['home' => 'Ev', 'work' => 'İş', 'other' => 'Diğer'];
                                echo $type_labels[$address['type']] ?? 'Diğer';
                                ?>
                            </span>
                            <?php if ($address['is_default']): ?>
                                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="font-bold text-on-surface mb-1"><?php echo e($address['full_name']); ?></h3>
                        <p class="text-sm text-tertiary leading-relaxed mb-4">
                            <?php echo e($address['address']); ?><br>
                            <?php echo e($address['district']); ?> / <?php echo e($address['city']); ?>
                        </p>
                        <p class="text-sm text-tertiary"><?php echo e($address['phone']); ?></p>
                        <div class="flex space-x-4 mt-4">
                            <a href="<?php echo SITE_URL; ?>adres-duzenle.php?id=<?php echo $address['id']; ?>&redirect=odeme" class="text-xs font-bold text-tertiary hover:text-primary">Düzenle</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
        
        <!-- Payment Method -->
        <section class="bg-surface-container-lowest rounded-xl p-6 shadow-[0_10px_30px_rgba(26,28,28,0.04)]">
            <h2 class="text-xl font-bold tracking-tight mb-6">Ödeme Yöntemi</h2>
            <div class="flex flex-wrap gap-4">
                <label class="flex items-center space-x-3 p-4 bg-surface rounded-xl border-2 border-primary cursor-pointer flex-1 min-w-[200px]">
                    <input type="radio" name="payment_method" value="credit_card" checked class="hidden">
                    <span class="material-symbols-outlined text-primary">credit_card</span>
                    <div>
                        <span class="block text-sm font-medium">Banka/Kredi Kartı</span>
                        <span class="text-xs text-tertiary">Güvenli ödeme</span>
                    </div>
                </label>
                
                <label class="flex items-center space-x-3 p-4 bg-surface-container-low rounded-xl border border-surface-container-high cursor-pointer flex-1 min-w-[200px] hover:bg-surface transition-colors">
                    <input type="radio" name="payment_method" value="hepsipay" class="hidden">
                    <span class="material-symbols-outlined text-tertiary">account_balance_wallet</span>
                    <div>
                        <span class="block text-sm font-medium">Hepsipay Cüzdan</span>
                        <span class="text-xs text-tertiary">Bakiye: <?php echo formatPrice(0); ?></span>
                    </div>
                </label>
                
                <label class="flex items-center space-x-3 p-4 bg-surface-container-low rounded-xl border border-surface-container-high cursor-pointer flex-1 min-w-[200px] hover:bg-surface transition-colors">
                    <input type="radio" name="payment_method" value="cash_on_delivery" class="hidden">
                    <span class="material-symbols-outlined text-tertiary">payments</span>
                    <div>
                        <span class="block text-sm font-medium">Kapıda Ödeme</span>
                        <span class="text-xs text-tertiary">Nakit veya kart</span>
                    </div>
                </label>
            </div>
        </section>
        
        <!-- Cargo Selection -->
        <section class="bg-surface-container-lowest rounded-xl p-6 shadow-[0_10px_30px_rgba(26,28,28,0.04)]">
            <h2 class="text-lg font-bold mb-4">Kargo Seçenekleri</h2>
            <div class="flex items-center justify-between p-4 rounded-lg bg-primary-fixed-dim/20 border border-primary-fixed-dim/40">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-lg bg-white flex items-center justify-center p-2 shadow-sm">
                        <span class="material-symbols-outlined text-orange-500 text-2xl">local_shipping</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm">Hepsijet - Yarın Kapında</p>
                        <p class="text-xs text-tertiary">En geç <?php echo date('d F', strtotime('+1 day')); ?> günü kapında.</p>
                    </div>
                </div>
                <div class="text-right">
                    <?php if ($totals['shipping'] == 0): ?>
                        <span class="text-primary font-bold text-sm">ÜCRETSİZ</span>
                    <?php else: ?>
                        <span class="text-on-surface font-bold text-sm"><?php echo formatPrice($totals['shipping']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        
        <!-- Order Items Summary -->
        <section class="bg-surface-container-lowest rounded-xl p-6 shadow-[0_10px_30px_rgba(26,28,28,0.04)]">
            <h2 class="text-lg font-bold mb-4">Sipariş Öğeleri</h2>
            <div class="space-y-4">
                <?php foreach ($cart_items as $item): ?>
                <div class="flex items-center gap-4 pb-4 border-b border-surface-container-high last:border-0 last:pb-0">
                    <img src="<?php echo $item['main_image'] ?: 'https://via.placeholder.com/80x80?text=Urun'; ?>" 
                         alt="<?php echo e($item['name']); ?>" 
                         class="w-16 h-16 rounded-lg object-cover">
                    <div class="flex-1">
                        <h4 class="text-sm font-medium line-clamp-1"><?php echo e($item['name']); ?></h4>
                        <p class="text-xs text-tertiary">Adet: <?php echo $item['quantity']; ?></p>
                    </div>
                    <div class="text-right">
                        <?php 
                        $price = $item['discount_price'] ?: $item['price'];
                        $total = $price * $item['quantity'];
                        ?>
                        <span class="text-sm font-bold"><?php echo formatPrice($total); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    
    <!-- Right Column: Order Summary Panel -->
    <div class="lg:col-span-4">
        <aside class="sticky top-24 space-y-4">
            <div class="bg-surface-container-lowest rounded-xl p-6 shadow-[0_10px_30px_rgba(26,28,28,0.06)]">
                <h2 class="text-xl font-bold mb-6">Sipariş Özeti</h2>
                <div class="space-y-4 mb-6 pb-6 border-b border-surface-container-low">
                    <div class="flex justify-between items-center">
                        <span class="text-tertiary text-sm">Ürün Toplamı (<?php echo count($cart_items); ?> Adet)</span>
                        <span class="font-medium text-on-surface"><?php echo formatPrice($totals['subtotal']); ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-tertiary text-sm">Kargo Toplamı</span>
                        <div class="text-right">
                            <?php if ($totals['shipping'] > 0): ?>
                                <span class="text-tertiary text-xs line-through block"><?php echo formatPrice(SHIPPING_PRICE); ?></span>
                            <?php endif; ?>
                            <span class="text-primary font-bold text-sm"><?php echo $totals['shipping'] == 0 ? 'Bedava' : formatPrice($totals['shipping']); ?></span>
                        </div>
                    </div>
                    <?php if ($totals['discount'] > 0): ?>
                    <div class="flex justify-between items-center text-primary">
                        <span class="text-sm font-medium">İndirim</span>
                        <span class="font-bold">-<?php echo formatPrice($totals['discount']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="flex justify-between items-end mb-8">
                    <span class="font-bold text-on-surface">Toplam</span>
                    <div class="text-right">
                        <div class="text-2xl font-black text-on-surface"><?php echo formatPrice($totals['total']); ?></div>
                        <span class="text-[10px] text-tertiary uppercase font-bold tracking-widest">KDV DAHİL</span>
                    </div>
                </div>
                
                <form method="POST" action="" id="checkout-form">
                    <input type="hidden" name="address_id" id="selected-address" value="<?php echo $default_address['id'] ?? ''; ?>">
                    <input type="hidden" name="payment_method" id="selected-payment" value="credit_card">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <button type="submit" 
                            class="w-full py-4 rounded-lg bg-checkout-gradient text-white font-bold text-lg shadow-[0_8px_20px_rgba(166,60,0,0.3)] hover:scale-[1.02] active:scale-[0.98] transition-all mb-4"
                            <?php echo empty($addresses) ? 'disabled' : ''; ?>>
                        <?php echo empty($addresses) ? 'Adres Ekleyin' : 'Ödemeyi Tamamla'; ?>
                    </button>
                </form>
                
                <div class="flex items-center justify-center space-x-2 text-tertiary-container">
                    <span class="material-symbols-outlined text-sm">verified_user</span>
                    <span class="text-xs font-medium">256 Bit SSL Güvenli Ödeme</span>
                </div>
            </div>
            
            <!-- Promo Code -->
            <div class="bg-surface-container-lowest rounded-xl p-4 border border-dashed border-surface-container-high">
                <div class="flex items-center justify-between cursor-pointer group" onclick="toggleCouponInput()">
                    <div class="flex items-center space-x-2">
                        <span class="material-symbols-outlined text-primary">confirmation_number</span>
                        <span class="text-sm font-bold group-hover:text-primary transition-colors">Kupon / Hediye Çeki Gir</span>
                    </div>
                    <span class="material-symbols-outlined text-tertiary text-sm transform transition-transform" id="coupon-arrow">chevron_right</span>
                </div>
                <div id="coupon-input" class="hidden mt-4">
                    <div class="flex gap-2">
                        <input type="text" id="coupon-code" placeholder="Kupon kodu" 
                               class="flex-1 px-4 py-2 rounded-lg border border-surface-container-high text-sm">
                        <button onclick="applyCouponCode()" class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-bold">Uygula</button>
                    </div>
                </div>
            </div>
            
            <!-- Payment Trust Icons -->
            <div class="flex justify-center space-x-4 opacity-50">
                <span class="material-symbols-outlined text-2xl">payments</span>
                <span class="material-symbols-outlined text-2xl">credit_card</span>
                <span class="material-symbols-outlined text-2xl">account_balance</span>
            </div>
        </aside>
    </div>
</div>

<style>
.bg-checkout-gradient {
    background: linear-gradient(135deg, #a63c00 0%, #ff6000 100%);
}
</style>

<script>
function selectAddress(addressId) {
    // Tüm adres kartlarını güncelle
    document.querySelectorAll('.address-card').forEach(card => {
        card.classList.remove('border-primary', 'bg-orange-50/30');
        card.classList.add('border-transparent', 'bg-surface-container-low');
    });
    
    // Seçili adresi işaretle
    event.currentTarget.classList.remove('border-transparent', 'bg-surface-container-low');
    event.currentTarget.classList.add('border-primary', 'bg-orange-50/30');
    
    // Radio butonu işaretle
    event.currentTarget.querySelector('.address-radio').checked = true;
    
    // Formdaki adres ID'sini güncelle
    document.getElementById('selected-address').value = addressId;
}

// Ödeme yöntemi seçimi
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        // Tüm ödeme seçeneklerini güncelle
        document.querySelectorAll('input[name="payment_method"]').forEach(r => {
            const label = r.closest('label');
            if (r.checked) {
                label.classList.remove('border-surface-container-high', 'bg-surface-container-low');
                label.classList.add('border-2', 'border-primary', 'bg-surface');
            } else {
                label.classList.remove('border-2', 'border-primary', 'bg-surface');
                label.classList.add('border', 'border-surface-container-high', 'bg-surface-container-low');
            }
        });
        
        document.getElementById('selected-payment').value = this.value;
    });
});

function toggleCouponInput() {
    const input = document.getElementById('coupon-input');
    const arrow = document.getElementById('coupon-arrow');
    input.classList.toggle('hidden');
    arrow.classList.toggle('rotate-90');
}

function applyCouponCode() {
    const code = document.getElementById('coupon-code').value.trim();
    if (!code) {
        showNotification('Lütfen bir kupon kodu girin', 'error');
        return;
    }
    
    fetch('<?php echo SITE_URL; ?>ajax/kupon-uygula.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'code=' + encodeURIComponent(code) + '&csrf_token=<?php echo generateCSRFToken(); ?>'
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

// Form gönderimi öncesi kontrol
document.getElementById('checkout-form').addEventListener('submit', function(e) {
    const addressId = document.getElementById('selected-address').value;
    if (!addressId) {
        e.preventDefault();
        showNotification('Lütfen bir teslimat adresi seçin', 'error');
        return false;
    }
    return true;
});
</script>

<?php require_once 'includes/footer.php'; ?>
