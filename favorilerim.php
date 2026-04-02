<?php
$page_title = 'Favorilerim';
require_once 'config.php';
requireLogin();

// Favorileri getir
$favorites = getUserFavorites($_SESSION['user_id']);

require_once 'includes/header.php';
?>

<div class="max-w-6xl mx-auto">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-zinc-900">Favorilerim</h1>
        <span class="text-secondary"><?php echo count($favorites); ?> ürün</span>
    </div>
    
    <?php if (empty($favorites)): ?>
        <!-- Empty State -->
        <div class="text-center py-16 bg-surface-container-lowest rounded-2xl">
            <span class="material-symbols-outlined text-6xl text-zinc-300 mb-4">favorite_border</span>
            <h2 class="text-xl font-bold text-zinc-900 mb-2">Favori Ürününüz Yok</h2>
            <p class="text-zinc-500 mb-6">Beğendiğiniz ürünleri favorilere ekleyerek kolayca ulaşabilirsiniz.</p>
            <a href="<?php echo SITE_URL; ?>" class="premium-gradient text-white px-8 py-3 rounded-xl font-bold inline-block">
                Alışverişe Başla
            </a>
        </div>
    <?php else: ?>
        <!-- Favorites Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($favorites as $favorite): ?>
            <div class="bg-surface-container-lowest rounded-2xl p-4 transition-all hover:shadow-[0_10px_30px_rgba(26,28,28,0.06)] group" id="favorite-<?php echo $favorite['product_id']; ?>">
                <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $favorite['slug']; ?>" class="block">
                    <div class="aspect-square bg-zinc-50 rounded-xl mb-4 overflow-hidden relative">
                        <img src="<?php echo $favorite['main_image'] ?: 'https://via.placeholder.com/300x300?text=Urun'; ?>" 
                             alt="<?php echo e($favorite['name']); ?>" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>
                </a>
                
                <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $favorite['slug']; ?>" class="block">
                    <h3 class="text-zinc-800 font-medium text-sm line-clamp-2 mb-2"><?php echo e($favorite['name']); ?></h3>
                </a>
                
                <div class="flex items-baseline gap-2 mb-3">
                    <?php if ($favorite['discount_price']): ?>
                        <span class="text-sm text-zinc-400 line-through"><?php echo formatPrice($favorite['price']); ?></span>
                        <span class="text-lg font-bold text-zinc-900"><?php echo formatPrice($favorite['discount_price']); ?></span>
                    <?php else: ?>
                        <span class="text-lg font-bold text-zinc-900"><?php echo formatPrice($favorite['price']); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="flex gap-2">
                    <button onclick="addToCartAjax(<?php echo $favorite['product_id']; ?>, 1)" 
                            class="flex-1 bg-primary text-white py-2 rounded-lg text-sm font-bold hover:opacity-90 transition-opacity">
                        Sepete Ekle
                    </button>
                    <button onclick="removeFavorite(<?php echo $favorite['product_id']; ?>)" 
                            class="w-10 h-10 rounded-lg border border-error/30 flex items-center justify-center text-error hover:bg-error/10 transition-colors">
                        <span class="material-symbols-outlined text-sm">delete</span>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function removeFavorite(productId) {
    if (!confirm('Bu ürünü favorilerden kaldırmak istediğinize emin misiniz?')) return;
    
    fetch('<?php echo SITE_URL; ?>ajax/favori-toggle.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&csrf_token=<?php echo generateCSRFToken(); ?>'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('favorite-' + productId).remove();
            showNotification('Favorilerden kaldırıldı', 'success');
            
            // Boş kontrolü
            if (document.querySelectorAll('[id^="favorite-"]').length === 0) {
                location.reload();
            }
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
