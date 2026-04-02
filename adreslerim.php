<?php
$page_title = 'Adreslerim';
require_once 'config.php';
requireLogin();

// Adresleri getir
$addresses = getUserAddresses($_SESSION['user_id']);

require_once 'includes/header.php';
?>

<div class="max-w-4xl mx-auto">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-zinc-900">Adreslerim</h1>
        <a href="<?php echo SITE_URL; ?>adres-ekle.php" class="premium-gradient text-white px-6 py-3 rounded-xl font-bold inline-flex items-center gap-2 hover:opacity-90 transition-opacity">
            <span class="material-symbols-outlined text-sm">add</span>
            Yeni Adres Ekle
        </a>
    </div>
    
    <?php if (empty($addresses)): ?>
        <!-- Empty State -->
        <div class="text-center py-16 bg-surface-container-lowest rounded-2xl">
            <span class="material-symbols-outlined text-6xl text-zinc-300 mb-4">location_off</span>
            <h2 class="text-xl font-bold text-zinc-900 mb-2">Kayıtlı Adresiniz Yok</h2>
            <p class="text-zinc-500 mb-6">Siparişlerinizin teslim edileceği adresleri ekleyin.</p>
            <a href="<?php echo SITE_URL; ?>adres-ekle.php" class="premium-gradient text-white px-8 py-3 rounded-xl font-bold inline-block">
                Adres Ekle
            </a>
        </div>
    <?php else: ?>
        <!-- Addresses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($addresses as $address): 
                $type_labels = ['home' => 'Ev', 'work' => 'İş', 'other' => 'Diğer'];
                $type_colors = ['home' => 'bg-primary-fixed text-on-primary-fixed', 'work' => 'bg-blue-100 text-blue-700', 'other' => 'bg-gray-100 text-gray-700'];
            ?>
            <div class="bg-surface-container-lowest rounded-2xl p-6 relative <?php echo $address['is_default'] ? 'ring-2 ring-primary' : ''; ?>">
                <!-- Default Badge -->
                <?php if ($address['is_default']): ?>
                    <div class="absolute top-4 right-4">
                        <span class="px-2 py-1 bg-primary text-white text-[10px] font-bold rounded uppercase">Varsayılan</span>
                    </div>
                <?php endif; ?>
                
                <!-- Type Badge -->
                <div class="mb-4">
                    <span class="px-3 py-1 <?php echo $type_colors[$address['type']]; ?> text-xs font-bold rounded uppercase">
                        <?php echo $type_labels[$address['type']]; ?>
                    </span>
                </div>
                
                <!-- Address Info -->
                <div class="space-y-2 mb-6">
                    <h3 class="font-bold text-lg"><?php echo e($address['full_name']); ?></h3>
                    <p class="text-secondary"><?php echo e($address['address']); ?></p>
                    <p class="text-secondary"><?php echo e($address['district']); ?> / <?php echo e($address['city']); ?></p>
                    <?php if ($address['postal_code']): ?>
                        <p class="text-secondary"><?php echo e($address['postal_code']); ?></p>
                    <?php endif; ?>
                    <p class="text-secondary font-medium"><?php echo e($address['phone']); ?></p>
                </div>
                
                <!-- Actions -->
                <div class="flex items-center gap-3 pt-4 border-t border-surface-container-high">
                    <a href="<?php echo SITE_URL; ?>adres-duzenle.php?id=<?php echo $address['id']; ?>" 
                       class="flex-1 px-4 py-2 bg-surface-container-low rounded-lg text-sm font-medium text-center hover:bg-surface-container transition-colors">
                        Düzenle
                    </a>
                    <?php if (!$address['is_default']): ?>
                        <button onclick="setDefaultAddress(<?php echo $address['id']; ?>)" 
                                class="px-4 py-2 bg-surface-container-low rounded-lg text-sm font-medium hover:bg-surface-container transition-colors">
                            Varsayılan Yap
                        </button>
                    <?php endif; ?>
                    <button onclick="deleteAddress(<?php echo $address['id']; ?>)" 
                            class="px-4 py-2 text-error hover:bg-error/10 rounded-lg transition-colors">
                        <span class="material-symbols-outlined text-sm">delete</span>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function setDefaultAddress(addressId) {
    fetch('<?php echo SITE_URL; ?>ajax/adres-varsayilan.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'address_id=' + addressId + '&csrf_token=<?php echo generateCSRFToken(); ?>'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Varsayılan adres güncellendi', 'success');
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

function deleteAddress(addressId) {
    if (!confirm('Bu adresi silmek istediğinize emin misiniz?')) return;
    
    fetch('<?php echo SITE_URL; ?>ajax/adres-sil.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'address_id=' + addressId + '&csrf_token=<?php echo generateCSRFToken(); ?>'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Adres silindi', 'success');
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
