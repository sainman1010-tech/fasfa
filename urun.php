<?php
require_once 'config.php';

// Ürün slug'ını al
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

if (empty($slug)) {
    header('Location: ' . SITE_URL);
    exit;
}

// Ürünü getir
$product = getProduct($slug);

if (!$product) {
    header('HTTP/1.0 404 Not Found');
    $page_title = 'Ürün Bulunamadı';
    require_once 'includes/header.php';
    require_once 'includes/sidebar.php';
    ?>
    <div class="text-center py-20">
        <span class="material-symbols-outlined text-8xl text-zinc-300 mb-4">search_off</span>
        <h1 class="text-2xl font-bold text-zinc-900 mb-2">Ürün Bulunamadı</h1>
        <p class="text-zinc-500 mb-6">Aradığınız ürün mevcut değil veya kaldırılmış olabilir.</p>
        <a href="<?php echo SITE_URL; ?>" class="premium-gradient text-white px-8 py-3 rounded-xl font-bold inline-block">
            Ana Sayfaya Dön
        </a>
    </div>
    <?php
    require_once 'includes/footer.php';
    exit;
}

// Ürün görsellerini al
$images = getProductImages($product['id']);
if (empty($images)) {
    $images = [['image' => 'https://via.placeholder.com/600x600?text=Urun', 'is_main' => 1]];
}

// Varyantları al
$variants = getProductVariants($product['id']);

// Benzer ürünleri al
$related_products = getRelatedProducts($product['id'], $product['category_id'], 4);

// Değerlendirmeleri al
$reviews = getProductReviews($product['id'], 3);

// Favori kontrolü
$is_favorite = isFavorite($product['id']);

$page_title = $product['name'];
$current_category = $product['category_id'];

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<!-- Breadcrumb -->
<nav class="flex items-center gap-2 mb-8 text-secondary text-sm">
    <a href="<?php echo SITE_URL; ?>" class="hover:text-primary">Ana Sayfa</a>
    <span class="material-symbols-outlined text-xs">chevron_right</span>
    <a href="<?php echo SITE_URL; ?>kategori.php?slug=<?php echo $product['category_slug']; ?>" class="hover:text-primary">
        <?php echo e($product['category_name']); ?>
    </a>
    <span class="material-symbols-outlined text-xs">chevron_right</span>
    <span class="text-on-surface font-medium"><?php echo e($product['name']); ?></span>
</nav>

<!-- Product Detail -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
    <!-- Left Side: Product Gallery -->
    <div class="lg:col-span-7">
        <div class="flex flex-col md:flex-row gap-6 sticky top-28">
            <!-- Thumbnail Sidebar -->
            <div class="flex md:flex-col gap-3 order-2 md:order-1 no-scrollbar overflow-x-auto">
                <?php foreach ($images as $index => $image): ?>
                <div class="w-20 h-20 bg-surface-container-lowest rounded-xl overflow-hidden border-2 <?php echo $index === 0 ? 'border-primary' : 'border-outline-variant/10'; ?> cursor-pointer shrink-0"
                     onclick="changeMainImage('<?php echo $image['image']; ?>', this)">
                    <img src="<?php echo $image['image']; ?>" 
                         alt="<?php echo e($product['name']); ?> - <?php echo $index + 1; ?>" 
                         class="w-full h-full object-cover">
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Main Image Display -->
            <div class="flex-1 bg-surface-container-lowest rounded-3xl overflow-hidden aspect-square flex items-center justify-center p-12 order-1 md:order-2 shadow-sm">
                <img id="main-image" src="<?php echo $images[0]['image']; ?>" 
                     alt="<?php echo e($product['name']); ?>" 
                     class="max-w-full max-h-full object-contain">
            </div>
        </div>
    </div>
    
    <!-- Right Side: Product Info & Buy Box -->
    <div class="lg:col-span-5 flex flex-col gap-8">
        <!-- Header Info -->
        <div class="flex flex-col gap-4">
            <div class="flex items-center gap-2 text-primary font-semibold text-sm">
                <span><?php echo e($product['brand'] ?: 'Hepsiburada'); ?></span>
                <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                <span class="text-secondary font-normal"><?php echo e($product['category_name']); ?></span>
            </div>
            <h1 class="text-3xl font-bold tracking-tight text-on-background leading-tight"><?php echo e($product['name']); ?></h1>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1 text-orange-500">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' <?php echo $i <= round($product['rating']) ? '1' : '0'; ?>;">star</span>
                    <?php endfor; ?>
                    <span class="text-on-surface font-semibold ml-1"><?php echo $product['rating']; ?></span>
                </div>
                <a href="#reviews" class="text-secondary text-sm underline cursor-pointer hover:text-primary">
                    <?php echo $product['review_count']; ?> Değerlendirme
                </a>
                <span class="text-zinc-300">|</span>
                <span class="text-secondary text-sm"><?php echo $product['sold_count']; ?> Satıldı</span>
            </div>
        </div>
        
        <!-- Price Section -->
        <div class="bg-surface-container-low p-6 rounded-2xl border border-outline-variant/10">
            <div class="flex flex-col gap-1">
                <?php if ($product['discount_price']): ?>
                    <span class="text-secondary line-through text-sm"><?php echo formatPrice($product['price']); ?></span>
                    <div class="flex items-baseline gap-1">
                        <span class="text-4xl font-extrabold text-on-surface"><?php echo formatPrice($product['discount_price'], false); ?></span>
                        <span class="text-xl font-bold text-on-surface"><?php echo CURRENCY; ?></span>
                        <span class="ml-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">
                            %<?php echo round((($product['price'] - $product['discount_price']) / $product['price']) * 100); ?> İNDİRİM
                        </span>
                    </div>
                <?php else: ?>
                    <div class="flex items-baseline gap-1">
                        <span class="text-4xl font-extrabold text-on-surface"><?php echo formatPrice($product['price'], false); ?></span>
                        <span class="text-xl font-bold text-on-surface"><?php echo CURRENCY; ?></span>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Premium Badge -->
            <div class="mt-6 p-4 bg-zinc-950 rounded-xl flex items-center justify-between group cursor-pointer transition-transform active:scale-95">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-tr from-amber-200 to-amber-500 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-zinc-950 text-xl" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-white font-bold text-sm tracking-wide">PREMIUM'LA KAZAN</span>
                        <span class="text-zinc-400 text-xs">Bu alışverişten <?php echo formatPrice(($product['discount_price'] ?: $product['price']) * 0.01); ?> Hepsipay Papel kazan</span>
                    </div>
                </div>
                <span class="material-symbols-outlined text-white opacity-50 group-hover:translate-x-1 transition-transform">chevron_right</span>
            </div>
        </div>
        
        <!-- Product Options -->
        <?php if (!empty($variants)): ?>
        <div class="flex flex-col gap-6">
            <?php 
            $grouped_variants = [];
            foreach ($variants as $variant) {
                $grouped_variants[$variant['variant_name']][] = $variant;
            }
            foreach ($grouped_variants as $variant_name => $variant_values): 
            ?>
            <div>
                <span class="block text-sm font-semibold mb-3"><?php echo e($variant_name); ?>:</span>
                <div class="flex gap-3 flex-wrap">
                    <?php foreach ($variant_values as $value): ?>
                    <button class="px-6 py-2.5 rounded-lg border-2 border-outline-variant/30 text-secondary font-medium text-sm hover:border-primary hover:text-primary transition-colors variant-option"
                            data-variant-id="<?php echo $value['id']; ?>"
                            onclick="selectVariant(this, <?php echo $value['id']; ?>)">
                        <?php echo e($value['variant_value']); ?>
                        <?php if ($value['price_difference'] > 0): ?>
                            <span class="text-xs text-zinc-400">+<?php echo formatPrice($value['price_difference']); ?></span>
                        <?php endif; ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- CTA Actions -->
        <div class="flex flex-col gap-3 mt-4">
            <div class="flex gap-4">
                <!-- Quantity Selector -->
                <div class="flex items-center border border-surface-container-high rounded-xl px-2">
                    <button onclick="updateQuantity(-1)" class="w-10 h-10 rounded-lg hover:bg-surface-container-low flex items-center justify-center">-</button>
                    <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" 
                           class="w-12 text-center bg-transparent border-none focus:ring-0 font-bold">
                    <button onclick="updateQuantity(1)" class="w-10 h-10 rounded-lg hover:bg-surface-container-low flex items-center justify-center">+</button>
                </div>
                
                <button onclick="addToCartWithVariant()" 
                        class="flex-1 premium-gradient text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-primary/20 hover:opacity-90 active:scale-[0.98] transition-all">
                    Sepete Ekle
                </button>
                <button onclick="toggleFavoriteAjax(<?php echo $product['id']; ?>)" 
                        data-favorite="<?php echo $product['id']; ?>"
                        class="w-14 h-14 rounded-xl border border-outline-variant/30 flex items-center justify-center hover:bg-surface-container-low transition-colors <?php echo $is_favorite ? 'text-primary' : 'text-secondary'; ?>">
                    <span class="material-symbols-outlined">favorite</span>
                </button>
            </div>
            <button onclick="buyNow()" class="w-full bg-on-background text-white py-4 rounded-xl font-bold text-lg hover:bg-zinc-800 active:scale-[0.98] transition-all">
                Hemen Al
            </button>
        </div>
        
        <!-- Delivery Info -->
        <div class="bg-surface-container-low/50 rounded-2xl p-4 flex flex-col gap-4">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">local_shipping</span>
                <div>
                    <span class="block text-sm font-bold text-primary">
                        <?php 
                        if ($product['shipping_type'] === 'tomorrow') {
                            echo 'Yarın Kapında';
                        } elseif ($product['shipping_type'] === 'free') {
                            echo 'Kargo Bedava';
                        } else {
                            echo 'Standart Kargo';
                        }
                        ?>
                    </span>
                    <span class="block text-xs text-secondary leading-tight">
                        <?php 
                        if ($product['shipping_type'] === 'tomorrow') {
                            echo 'İstanbul içine bugün 22:00\'ye kadar sipariş verirseniz yarın teslim.';
                        } elseif ($product['shipping_type'] === 'free') {
                            echo 'Bu üründe kargo ücretsizdir.';
                        } else {
                            echo 'Kargo ücreti: ' . formatPrice($product['shipping_price']);
                        }
                        ?>
                    </span>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-secondary">verified_user</span>
                <div>
                    <span class="block text-sm font-bold"><?php echo $product['warranty']; ?> Ay Garantili</span>
                    <span class="block text-xs text-secondary leading-tight">Resmi distribütör garantisi altındadır.</span>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-secondary">store</span>
                <div>
                    <span class="block text-sm font-bold"><?php echo e($product['seller_name'] ?: 'Hepsiburada'); ?></span>
                    <span class="block text-xs text-secondary leading-tight">Satıcı puanı: 4.9 / 5.0</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Description & Specs -->
<section class="mt-16">
    <div class="border-b border-surface-container-high mb-8">
        <div class="flex gap-8">
            <button onclick="showTab('description')" id="tab-description" class="pb-4 text-lg font-bold text-primary border-b-2 border-primary">
                Ürün Açıklaması
            </button>
            <button onclick="showTab('specs')" id="tab-specs" class="pb-4 text-lg font-medium text-secondary hover:text-on-surface transition-colors">
                Teknik Özellikler
            </button>
            <button onclick="showTab('reviews')" id="tab-reviews" class="pb-4 text-lg font-medium text-secondary hover:text-on-surface transition-colors">
                Değerlendirmeler (<?php echo $product['review_count']; ?>)
            </button>
        </div>
    </div>
    
    <!-- Description Tab -->
    <div id="content-description" class="tab-content">
        <div class="prose max-w-none">
            <?php echo nl2br(e($product['description'])); ?>
        </div>
    </div>
    
    <!-- Specs Tab -->
    <div id="content-specs" class="tab-content hidden">
        <div class="bg-surface-container-lowest rounded-2xl p-8">
            <h3 class="text-xl font-bold mb-6">Teknik Özellikler</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-3 border-b border-outline-variant/10">
                    <span class="text-secondary">Marka</span>
                    <span class="font-bold"><?php echo e($product['brand'] ?: 'Belirtilmemiş'); ?></span>
                </div>
                <div class="flex justify-between py-3 border-b border-outline-variant/10">
                    <span class="text-secondary">Kategori</span>
                    <span class="font-bold"><?php echo e($product['category_name']); ?></span>
                </div>
                <div class="flex justify-between py-3 border-b border-outline-variant/10">
                    <span class="text-secondary">Garanti</span>
                    <span class="font-bold"><?php echo $product['warranty']; ?> Ay</span>
                </div>
                <div class="flex justify-between py-3 border-b border-outline-variant/10">
                    <span class="text-secondary">Stok Durumu</span>
                    <span class="font-bold <?php echo $product['stock'] > 0 ? 'text-green-600' : 'text-red-600'; ?>">
                        <?php echo $product['stock'] > 0 ? 'Stokta (' . $product['stock'] . ' adet)' : 'Tükendi'; ?>
                    </span>
                </div>
                <div class="flex justify-between py-3 border-b border-outline-variant/10">
                    <span class="text-secondary">Satıcı</span>
                    <span class="font-bold"><?php echo e($product['seller_name'] ?: 'Hepsiburada'); ?></span>
                </div>
                <div class="flex justify-between py-3 border-b border-outline-variant/10">
                    <span class="text-secondary">Kargo</span>
                    <span class="font-bold">
                        <?php 
                        if ($product['shipping_type'] === 'tomorrow') {
                            echo 'Yarın Kapında';
                        } elseif ($product['shipping_type'] === 'free') {
                            echo 'Ücretsiz';
                        } else {
                            echo formatPrice($product['shipping_price']);
                        }
                        ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Reviews Tab -->
    <div id="content-reviews" class="tab-content hidden">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Rating Summary -->
            <div class="bg-surface-container-lowest rounded-2xl p-6">
                <h3 class="text-lg font-bold mb-4">Değerlendirme Özeti</h3>
                <div class="text-center mb-6">
                    <span class="text-5xl font-black text-on-surface"><?php echo $product['rating']; ?></span>
                    <div class="flex justify-center gap-1 text-orange-500 my-2">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' <?php echo $i <= round($product['rating']) ? '1' : '0'; ?>;">star</span>
                        <?php endfor; ?>
                    </div>
                    <span class="text-secondary text-sm"><?php echo $product['review_count']; ?> değerlendirme</span>
                </div>
                
                <?php if (isLoggedIn()): ?>
                    <button onclick="openReviewModal()" class="w-full premium-gradient text-white py-3 rounded-xl font-bold hover:opacity-90 transition-opacity">
                        Değerlendirme Yap
                    </button>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>giris.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" 
                       class="w-full bg-surface-container-high text-on-surface py-3 rounded-xl font-bold text-center block hover:bg-surface-container transition-colors">
                        Değerlendirme Yapmak İçin Giriş Yap
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- Reviews List -->
            <div class="md:col-span-2 space-y-4">
                <?php if (empty($reviews)): ?>
                    <div class="text-center py-12 bg-surface-container-lowest rounded-2xl">
                        <span class="material-symbols-outlined text-6xl text-zinc-300 mb-4">rate_review</span>
                        <p class="text-zinc-500">Henüz değerlendirme yapılmamış.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                    <div class="bg-surface-container-lowest p-6 rounded-2xl">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="flex text-orange-500 text-sm">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' <?php echo $i <= $review['rating'] ? '1' : '0'; ?>;">star</span>
                                <?php endfor; ?>
                            </div>
                            <?php if ($review['is_purchased']): ?>
                                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded">Satın Aldı</span>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm font-semibold mb-2"><?php echo e($review['title']); ?></p>
                        <p class="text-sm text-secondary mb-4 leading-relaxed"><?php echo e($review['comment']); ?></p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-zinc-400">
                                <?php echo e($review['first_name'] . ' ' . substr($review['last_name'], 0, 1) . '.'); ?> | 
                                <?php echo formatDate($review['created_at']); ?>
                            </span>
                            <div class="flex items-center gap-1 text-zinc-400">
                                <span class="material-symbols-outlined text-sm">thumb_up</span>
                                <span class="text-xs"><?php echo $review['helpful_count']; ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if ($product['review_count'] > 3): ?>
                    <div class="text-center">
                        <a href="#" class="text-primary font-bold hover:underline">Tümünü Gör (<?php echo $product['review_count']; ?>)</a>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<section class="mt-16">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-zinc-900">Benzer Ürünler</h2>
        <a href="<?php echo SITE_URL; ?>kategori.php?slug=<?php echo $product['category_slug']; ?>" class="text-orange-600 font-bold text-sm hover:underline">Tümünü Gör</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($related_products as $related): ?>
        <div class="bg-surface-container-lowest rounded-2xl p-4 transition-all hover:shadow-[0_10px_30px_rgba(26,28,28,0.06)] group">
            <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $related['slug']; ?>" class="block">
                <div class="aspect-square bg-zinc-50 rounded-xl mb-4 overflow-hidden">
                    <img src="<?php echo $related['main_image'] ?: 'https://via.placeholder.com/300x300?text=Urun'; ?>" 
                         alt="<?php echo e($related['name']); ?>" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
            </a>
            <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $related['slug']; ?>" class="block">
                <h3 class="text-zinc-800 font-medium text-sm line-clamp-2 mb-4"><?php echo e($related['name']); ?></h3>
            </a>
            <div class="flex items-baseline gap-1">
                <?php if ($related['discount_price']): ?>
                    <span class="text-sm text-zinc-400 line-through"><?php echo formatPrice($related['price']); ?></span>
                <?php endif; ?>
                <span class="text-xl font-bold text-zinc-900"><?php echo formatPrice($related['discount_price'] ?: $related['price']); ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
let selectedVariantId = null;
let currentQuantity = 1;

function changeMainImage(src, thumbnail) {
    document.getElementById('main-image').src = src;
    
    // Thumbnail border güncelle
    document.querySelectorAll('.thumbnail').forEach(t => {
        t.classList.remove('border-primary');
        t.classList.add('border-outline-variant/10');
    });
    thumbnail.classList.remove('border-outline-variant/10');
    thumbnail.classList.add('border-primary');
}

function selectVariant(btn, variantId) {
    // Önceki seçimi kaldır
    document.querySelectorAll('.variant-option').forEach(b => {
        b.classList.remove('border-primary', 'text-primary');
        b.classList.add('border-outline-variant/30', 'text-secondary');
    });
    
    // Yeni seçimi işaretle
    btn.classList.remove('border-outline-variant/30', 'text-secondary');
    btn.classList.add('border-primary', 'text-primary');
    
    selectedVariantId = variantId;
}

function updateQuantity(change) {
    const input = document.getElementById('quantity');
    let newValue = parseInt(input.value) + change;
    const max = parseInt(input.max);
    
    if (newValue < 1) newValue = 1;
    if (newValue > max) newValue = max;
    
    input.value = newValue;
    currentQuantity = newValue;
}

function addToCartWithVariant() {
    const productId = <?php echo $product['id']; ?>;
    addToCartAjax(productId, currentQuantity, selectedVariantId);
}

function buyNow() {
    addToCartWithVariant();
    setTimeout(() => {
        window.location.href = '<?php echo SITE_URL; ?>sepetim.php';
    }, 500);
}

function showTab(tabName) {
    // Tüm içerikleri gizle
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Seçili içeriği göster
    document.getElementById('content-' + tabName).classList.remove('hidden');
    
    // Tab butonlarını güncelle
    document.querySelectorAll('[id^="tab-"]').forEach(tab => {
        tab.classList.remove('text-primary', 'border-b-2', 'border-primary');
        tab.classList.add('text-secondary');
    });
    
    document.getElementById('tab-' + tabName).classList.remove('text-secondary');
    document.getElementById('tab-' + tabName).classList.add('text-primary', 'border-b-2', 'border-primary');
}

function openReviewModal() {
    // Değerlendirme modalı açılabilir
    showNotification('Değerlendirme özelliği yakında aktif olacak', 'info');
}
</script>

<?php require_once 'includes/footer.php'; ?>
