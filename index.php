<?php
$page_title = 'Ana Sayfa';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Bannerları al
$banners = getBanners('home_main', 3);

// Öne çıkan ürünleri al
$featured_products = getFeaturedProducts(8);

// Yeni ürünleri al
$new_products = getNewProducts(4);

// İndirimli ürünleri al
$discounted_products = getDiscountedProducts(3);

// Popüler ürünleri al
$popular_products = getPopularProducts(4);
?>

<!-- Hero Promotional Banner -->
<?php if (!empty($banners)): ?>
<section class="relative h-[480px] rounded-3xl overflow-hidden group">
    <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent z-10"></div>
    <img src="<?php echo e($banners[0]['image']); ?>" 
         alt="<?php echo e($banners[0]['title']); ?>" 
         class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
    <div class="relative z-20 h-full flex flex-col justify-center px-12 space-y-6">
        <span class="bg-orange-600 text-white px-4 py-1.5 rounded-full text-xs font-bold w-fit tracking-wide uppercase">
            <?php echo e($banners[0]['subtitle'] ?: 'Kampanya'); ?>
        </span>
        <h1 class="text-5xl font-black text-white leading-tight max-w-xl">
            <?php echo e($banners[0]['title']); ?>
        </h1>
        <p class="text-zinc-200 text-lg max-w-md">
            En yeni ürünler ve kaçırılmayacak fırsatlar sizi bekliyor.
        </p>
        <a href="<?php echo $banners[0]['link'] ?: '#'; ?>" 
           class="premium-gradient text-white px-8 py-4 rounded-xl font-bold w-fit shadow-lg shadow-orange-600/20 active:scale-95 transition-all inline-block">
            Fırsatları Yakala
        </a>
    </div>
</section>
<?php endif; ?>

<!-- Quick Access Categories -->
<section class="flex overflow-x-auto gap-8 pb-4 scrollbar-hide">
    <a href="<?php echo SITE_URL; ?>super-firsatlar.php" class="flex flex-col items-center gap-2 flex-shrink-0 group cursor-pointer">
        <div class="w-20 h-20 bg-surface-container-low rounded-full flex items-center justify-center group-hover:shadow-md transition-all">
            <span class="material-symbols-outlined text-orange-600 text-3xl">bolt</span>
        </div>
        <span class="text-sm font-bold text-zinc-700">Süper Fırsat</span>
    </a>
    <a href="<?php echo SITE_URL; ?>hepsiexpress.php" class="flex flex-col items-center gap-2 flex-shrink-0 group cursor-pointer">
        <div class="w-20 h-20 bg-surface-container-low rounded-full flex items-center justify-center group-hover:shadow-md transition-all">
            <span class="material-symbols-outlined text-orange-600 text-3xl">local_shipping</span>
        </div>
        <span class="text-sm font-bold text-zinc-700">Hepsiburada Market</span>
    </a>
    <a href="<?php echo SITE_URL; ?>premium.php" class="flex flex-col items-center gap-2 flex-shrink-0 group cursor-pointer">
        <div class="w-20 h-20 bg-surface-container-low rounded-full flex items-center justify-center group-hover:shadow-md transition-all">
            <span class="material-symbols-outlined text-orange-600 text-3xl">diamond</span>
        </div>
        <span class="text-sm font-bold text-zinc-700">Premium'a Geç</span>
    </a>
    <a href="<?php echo SITE_URL; ?>ucak-bileti.php" class="flex flex-col items-center gap-2 flex-shrink-0 group cursor-pointer">
        <div class="w-20 h-20 bg-surface-container-low rounded-full flex items-center justify-center group-hover:shadow-md transition-all">
            <span class="material-symbols-outlined text-orange-600 text-3xl">airplane_ticket</span>
        </div>
        <span class="text-sm font-bold text-zinc-700">Uçak Bileti</span>
    </a>
    <a href="<?php echo SITE_URL; ?>kuponlarim.php" class="flex flex-col items-center gap-2 flex-shrink-0 group cursor-pointer">
        <div class="w-20 h-20 bg-surface-container-low rounded-full flex items-center justify-center group-hover:shadow-md transition-all">
            <span class="material-symbols-outlined text-orange-600 text-3xl">loyalty</span>
        </div>
        <span class="text-sm font-bold text-zinc-700">Kuponlarım</span>
    </a>
</section>

<!-- Sizin İçin Seçtiklerimiz Section -->
<section class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-zinc-900">Sizin İçin Seçtiklerimiz</h2>
        <a href="<?php echo SITE_URL; ?>urunler.php?sort=featured" class="text-orange-600 font-bold text-sm hover:underline">Tümünü Gör</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($featured_products as $product): ?>
        <div class="bg-surface-container-lowest rounded-2xl p-4 transition-all hover:shadow-[0_10px_30px_rgba(26,28,28,0.06)] group">
            <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $product['slug']; ?>" class="block">
                <div class="aspect-square bg-zinc-50 rounded-xl mb-4 overflow-hidden">
                    <img src="<?php echo $product['main_image'] ?: 'https://via.placeholder.com/300x300?text=Urun'; ?>" 
                         alt="<?php echo e($product['name']); ?>" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
            </a>
            
            <?php if ($product['shipping_type'] === 'tomorrow'): ?>
                <span class="bg-primary-fixed-dim text-on-primary-fixed text-[10px] font-bold px-2 py-0.5 rounded-md mb-2 inline-block">Yarın Kapında</span>
            <?php elseif ($product['shipping_type'] === 'free'): ?>
                <span class="bg-zinc-100 text-zinc-500 text-[10px] font-bold px-2 py-0.5 rounded-md mb-2 inline-block">Kargo Bedava</span>
            <?php endif; ?>
            
            <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $product['slug']; ?>" class="block">
                <h3 class="text-zinc-800 font-medium text-sm line-clamp-2 mb-4"><?php echo e($product['name']); ?></h3>
            </a>
            
            <div class="flex items-baseline gap-1">
                <?php if ($product['discount_price']): ?>
                    <span class="text-sm text-zinc-400 line-through"><?php echo formatPrice($product['price']); ?></span>
                <?php endif; ?>
                <span class="text-xl font-bold text-zinc-900"><?php echo formatPrice($product['discount_price'] ?: $product['price']); ?></span>
            </div>
            
            <div class="mt-3 flex gap-2">
                <button onclick="addToCartAjax(<?php echo $product['id']; ?>, 1)" 
                        class="flex-1 bg-primary text-white py-2 rounded-lg text-sm font-bold hover:opacity-90 transition-opacity">
                    Sepete Ekle
                </button>
                <button onclick="toggleFavoriteAjax(<?php echo $product['id']; ?>)" 
                        data-favorite="<?php echo $product['id']; ?>"
                        class="w-10 h-10 rounded-lg border border-surface-container-high flex items-center justify-center hover:bg-surface-container-low transition-colors <?php echo isFavorite($product['id']) ? 'text-primary' : 'text-secondary'; ?>">
                    <span class="material-symbols-outlined text-sm">favorite</span>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Fiyatı Düşenler (Bento Layout) -->
<section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-orange-50 rounded-3xl p-8 flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-2 mb-4">
                <span class="material-symbols-outlined text-orange-600">trending_down</span>
                <h2 class="text-2xl font-black text-zinc-900 uppercase">Fiyatı Düşenler</h2>
            </div>
            <p class="text-zinc-600 mb-8 max-w-sm">Takip listenizdeki ürünlerde büyük indirimler başladı. Kaçırmayın!</p>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <?php foreach (array_slice($discounted_products, 0, 3) as $product): ?>
            <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $product['slug']; ?>" class="bg-white p-3 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                <img src="<?php echo $product['main_image'] ?: 'https://via.placeholder.com/150x150?text=Urun'; ?>" 
                     alt="<?php echo e($product['name']); ?>" 
                     class="rounded-lg mb-2 w-full aspect-square object-cover">
                <span class="text-xs font-bold text-red-600">-%<?php echo $product['discount_percent']; ?> İndirim</span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Mobile App Promotion -->
    <div class="bg-zinc-900 rounded-3xl p-8 text-white flex flex-col items-center text-center justify-center space-y-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-orange-600/20 blur-3xl rounded-full translate-x-10 -translate-y-10"></div>
        <span class="material-symbols-outlined text-5xl text-orange-600">phone_iphone</span>
        <h3 class="text-2xl font-bold">Uygulamayı İndir, İlk Alışverişe 100 TL İndirim Kazan</h3>
        <div class="flex flex-col w-full gap-3">
            <a href="#" class="bg-zinc-800 p-4 rounded-2xl flex items-center justify-between border border-zinc-700 hover:bg-zinc-700 transition-colors">
                <div class="text-left">
                    <p class="text-[10px] text-zinc-400 uppercase font-bold">App Store'dan</p>
                    <p class="text-sm font-bold">İndir</p>
                </div>
                <span class="material-symbols-outlined text-zinc-500">arrow_forward</span>
            </a>
            <a href="#" class="bg-zinc-800 p-4 rounded-2xl flex items-center justify-between border border-zinc-700 hover:bg-zinc-700 transition-colors">
                <div class="text-left">
                    <p class="text-[10px] text-zinc-400 uppercase font-bold">Google Play'den</p>
                    <p class="text-sm font-bold">İndir</p>
                </div>
                <span class="material-symbols-outlined text-zinc-500">arrow_forward</span>
            </a>
        </div>
    </div>
</section>

<!-- Yeni Gelenler Section -->
<section class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-zinc-900">Yeni Gelenler</h2>
        <a href="<?php echo SITE_URL; ?>urunler.php?sort=new" class="text-orange-600 font-bold text-sm hover:underline">Tümünü Gör</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($new_products as $product): ?>
        <div class="bg-surface-container-lowest rounded-2xl p-4 transition-all hover:shadow-[0_10px_30px_rgba(26,28,28,0.06)] group">
            <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $product['slug']; ?>" class="block">
                <div class="aspect-square bg-zinc-50 rounded-xl mb-4 overflow-hidden relative">
                    <img src="<?php echo $product['main_image'] ?: 'https://via.placeholder.com/300x300?text=Urun'; ?>" 
                         alt="<?php echo e($product['name']); ?>" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <span class="absolute top-2 left-2 bg-green-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">Yeni</span>
                </div>
            </a>
            
            <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $product['slug']; ?>" class="block">
                <h3 class="text-zinc-800 font-medium text-sm line-clamp-2 mb-4"><?php echo e($product['name']); ?></h3>
            </a>
            
            <div class="flex items-baseline gap-1">
                <span class="text-xl font-bold text-zinc-900"><?php echo formatPrice($product['discount_price'] ?: $product['price']); ?></span>
            </div>
            
            <div class="mt-3 flex gap-2">
                <button onclick="addToCartAjax(<?php echo $product['id']; ?>, 1)" 
                        class="flex-1 bg-primary text-white py-2 rounded-lg text-sm font-bold hover:opacity-90 transition-opacity">
                    Sepete Ekle
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Popüler Ürünler Section -->
<section class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-zinc-900">Popüler Ürünler</h2>
        <a href="<?php echo SITE_URL; ?>urunler.php?sort=popular" class="text-orange-600 font-bold text-sm hover:underline">Tümünü Gör</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($popular_products as $product): ?>
        <div class="bg-surface-container-lowest rounded-2xl p-4 transition-all hover:shadow-[0_10px_30px_rgba(26,28,28,0.06)] group">
            <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $product['slug']; ?>" class="block">
                <div class="aspect-square bg-zinc-50 rounded-xl mb-4 overflow-hidden">
                    <img src="<?php echo $product['main_image'] ?: 'https://via.placeholder.com/300x300?text=Urun'; ?>" 
                         alt="<?php echo e($product['name']); ?>" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
            </a>
            
            <div class="flex items-center gap-1 mb-2">
                <span class="material-symbols-outlined text-orange-500 text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                <span class="text-sm font-bold"><?php echo $product['rating']; ?></span>
                <span class="text-xs text-zinc-400">(<?php echo $product['review_count']; ?>)</span>
            </div>
            
            <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $product['slug']; ?>" class="block">
                <h3 class="text-zinc-800 font-medium text-sm line-clamp-2 mb-4"><?php echo e($product['name']); ?></h3>
            </a>
            
            <div class="flex items-baseline gap-1">
                <?php if ($product['discount_price']): ?>
                    <span class="text-sm text-zinc-400 line-through"><?php echo formatPrice($product['price']); ?></span>
                <?php endif; ?>
                <span class="text-xl font-bold text-zinc-900"><?php echo formatPrice($product['discount_price'] ?: $product['price']); ?></span>
            </div>
            
            <div class="mt-3 flex gap-2">
                <button onclick="addToCartAjax(<?php echo $product['id']; ?>, 1)" 
                        class="flex-1 bg-primary text-white py-2 rounded-lg text-sm font-bold hover:opacity-90 transition-opacity">
                    Sepete Ekle
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Markalar Section -->
<section class="space-y-6">
    <h2 class="text-2xl font-bold text-zinc-900">Öne Çıkan Markalar</h2>
    <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
        <?php 
        $brands = ['Apple', 'Samsung', 'Nike', 'Adidas', 'Sony', 'Philips'];
        foreach ($brands as $brand): 
        ?>
        <a href="<?php echo SITE_URL; ?>arama.php?q=<?php echo urlencode($brand); ?>" 
           class="bg-surface-container-lowest rounded-xl p-6 flex items-center justify-center hover:shadow-md transition-shadow">
            <span class="text-lg font-bold text-zinc-600"><?php echo $brand; ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Güven Bildirimi Section -->
<section class="bg-surface-container-low rounded-3xl p-8">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-primary/10 rounded-full flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-2xl">local_shipping</span>
            </div>
            <div>
                <h4 class="font-bold text-zinc-900">Hızlı Teslimat</h4>
                <p class="text-sm text-zinc-500">Yarın kapında</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-primary/10 rounded-full flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-2xl">verified_user</span>
            </div>
            <div>
                <h4 class="font-bold text-zinc-900">Güvenli Alışveriş</h4>
                <p class="text-sm text-zinc-500">256-bit SSL</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-primary/10 rounded-full flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-2xl">replay</span>
            </div>
            <div>
                <h4 class="font-bold text-zinc-900">Kolay İade</h4>
                <p class="text-sm text-zinc-500">14 gün içinde</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-primary/10 rounded-full flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-2xl">headset_mic</span>
            </div>
            <div>
                <h4 class="font-bold text-zinc-900">7/24 Destek</h4>
                <p class="text-sm text-zinc-500">Müşteri hizmetleri</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
