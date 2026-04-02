<?php
$page_title = 'Arama Sonuçları';
require_once 'config.php';

// Arama parametrelerini al
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'relevance';
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : null;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : null;
$rating = isset($_GET['rating']) ? (int)$_GET['rating'] : null;
$shipping = isset($_GET['shipping']) ? $_GET['shipping'] : null;

// Boş arama kontrolü
if (empty($keyword) && !$category_id) {
    require_once 'includes/header.php';
    require_once 'includes/sidebar.php';
    ?>
    <div class="text-center py-16">
        <span class="material-symbols-outlined text-6xl text-zinc-300 mb-4">search</span>
        <h1 class="text-2xl font-bold text-zinc-900 mb-2">Arama Yapın</h1>
        <p class="text-zinc-500 mb-6">Aramak istediğiniz ürün, kategori veya markayı yazın.</p>
        <form action="" method="GET" class="max-w-md mx-auto">
            <div class="relative">
                <input type="text" name="q" 
                       class="w-full bg-surface-container-low border-0 rounded-full px-6 py-3 focus:ring-2 focus:ring-primary/20 transition-all" 
                       placeholder="Ürün, kategori veya marka ara"
                       autofocus>
                <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-primary">
                    <span class="material-symbols-outlined">search</span>
                </button>
            </div>
        </form>
    </div>
    <?php
    require_once 'includes/footer.php';
    exit;
}

// Arama yap
$result = searchProducts($keyword, $category_id, $page, PRODUCTS_PER_PAGE);
$products = $result['products'];
$total = $result['total'];
$pages = $result['pages'];
$current_page = $result['current_page'];

// Kategorileri al (filtre için)
$categories = getCategories();

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<!-- Search Header -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-zinc-900 mb-2">
        "<?php echo e($keyword); ?>" için arama sonuçları
    </h1>
    <p class="text-secondary">
        <?php echo $total; ?> ürün bulundu
        <?php if ($category_id): ?>
            <?php 
            foreach ($categories as $cat) {
                if ($cat['id'] == $category_id) {
                    echo ' - ' . e($cat['name']) . ' kategorisinde';
                    break;
                }
            }
            ?>
        <?php endif; ?>
    </p>
</div>

<div class="flex flex-col lg:flex-row gap-8">
    <!-- Filters Sidebar -->
    <aside class="w-full lg:w-64 space-y-6">
        <!-- Active Filters -->
        <?php if ($category_id || $min_price || $max_price || $rating || $shipping): ?>
        <div class="bg-surface-container-lowest rounded-xl p-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-sm">Aktif Filtreler</h3>
                <a href="<?php echo SITE_URL; ?>arama.php?q=<?php echo urlencode($keyword); ?>" class="text-xs text-primary hover:underline">Temizle</a>
            </div>
            <div class="flex flex-wrap gap-2">
                <?php if ($category_id): ?>
                    <?php foreach ($categories as $cat): ?>
                        <?php if ($cat['id'] == $category_id): ?>
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-primary/10 text-primary text-xs rounded">
                                <?php echo e($cat['name']); ?>
                                <a href="<?php echo SITE_URL; ?>arama.php?q=<?php echo urlencode($keyword); ?>" class="hover:text-primary-dark">×</a>
                            </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Category Filter -->
        <div class="bg-surface-container-lowest rounded-xl p-4">
            <h3 class="font-bold text-sm mb-3">Kategoriler</h3>
            <div class="space-y-2">
                <?php foreach ($categories as $cat): ?>
                <label class="flex items-center gap-2 cursor-pointer hover:text-primary transition-colors">
                    <input type="checkbox" 
                           onchange="toggleCategory(<?php echo $cat['id']; ?>)"
                           <?php echo $category_id == $cat['id'] ? 'checked' : ''; ?>
                           class="rounded border-surface-container-high text-primary focus:ring-primary">
                    <span class="text-sm"><?php echo e($cat['name']); ?></span>
                </label>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Price Filter -->
        <div class="bg-surface-container-lowest rounded-xl p-4">
            <h3 class="font-bold text-sm mb-3">Fiyat Aralığı</h3>
            <div class="flex items-center gap-2">
                <input type="number" placeholder="Min" 
                       value="<?php echo $min_price ?: ''; ?>"
                       class="w-full px-3 py-2 bg-surface-container-low rounded-lg text-sm border-none focus:ring-2 focus:ring-primary/20">
                <span class="text-secondary">-</span>
                <input type="number" placeholder="Max" 
                       value="<?php echo $max_price ?: ''; ?>"
                       class="w-full px-3 py-2 bg-surface-container-low rounded-lg text-sm border-none focus:ring-2 focus:ring-primary/20">
            </div>
            <button onclick="applyPriceFilter()" class="w-full mt-3 bg-primary text-white py-2 rounded-lg text-sm font-bold hover:opacity-90 transition-opacity">
                Uygula
            </button>
        </div>
        
        <!-- Rating Filter -->
        <div class="bg-surface-container-lowest rounded-xl p-4">
            <h3 class="font-bold text-sm mb-3">Değerlendirme</h3>
            <div class="space-y-2">
                <?php for ($i = 4; $i >= 1; $i--): ?>
                <label class="flex items-center gap-2 cursor-pointer hover:text-primary transition-colors">
                    <input type="radio" name="rating" value="<?php echo $i; ?>"
                           <?php echo $rating == $i ? 'checked' : ''; ?>
                           onchange="applyRatingFilter(<?php echo $i; ?>)"
                           class="rounded-full border-surface-container-high text-primary focus:ring-primary">
                    <div class="flex items-center gap-1">
                        <?php for ($j = 1; $j <= 5; $j++): ?>
                            <span class="material-symbols-outlined text-sm <?php echo $j <= $i ? 'text-orange-500' : 'text-zinc-300'; ?>" style="font-variation-settings: 'FILL' 1;">star</span>
                        <?php endfor; ?>
                        <span class="text-sm text-secondary">ve üzeri</span>
                    </div>
                </label>
                <?php endfor; ?>
            </div>
        </div>
        
        <!-- Shipping Filter -->
        <div class="bg-surface-container-lowest rounded-xl p-4">
            <h3 class="font-bold text-sm mb-3">Kargo</h3>
            <div class="space-y-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" 
                           onchange="toggleShipping('free')"
                           <?php echo $shipping === 'free' ? 'checked' : ''; ?>
                           class="rounded border-surface-container-high text-primary focus:ring-primary">
                    <span class="text-sm">Ücretsiz Kargo</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" 
                           onchange="toggleShipping('tomorrow')"
                           <?php echo $shipping === 'tomorrow' ? 'checked' : ''; ?>
                           class="rounded border-surface-container-high text-primary focus:ring-primary">
                    <span class="text-sm">Yarın Kapında</span>
                </label>
            </div>
        </div>
    </aside>
    
    <!-- Results -->
    <div class="flex-1">
        <!-- Sort & View -->
        <div class="flex items-center justify-between mb-6 pb-6 border-b border-surface-container-high">
            <span class="text-sm text-secondary"><?php echo $total; ?> sonuç</span>
            <div class="flex items-center gap-3">
                <span class="text-sm text-secondary">Sırala:</span>
                <select onchange="changeSort(this.value)" class="px-4 py-2 bg-surface-container-low rounded-lg text-sm font-medium border-none focus:ring-2 focus:ring-primary/20">
                    <option value="relevance" <?php echo $sort === 'relevance' ? 'selected' : ''; ?>>İlgililik</option>
                    <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Fiyat: Düşükten Yükseğe</option>
                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Fiyat: Yüksekten Düşüğe</option>
                    <option value="new" <?php echo $sort === 'new' ? 'selected' : ''; ?>>En Yeniler</option>
                    <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>En Çok Satanlar</option>
                    <option value="rated" <?php echo $sort === 'rated' ? 'selected' : ''; ?>>En Çok Değerlendirilenler</option>
                </select>
            </div>
        </div>
        
        <?php if (empty($products)): ?>
            <div class="text-center py-16">
                <span class="material-symbols-outlined text-6xl text-zinc-300 mb-4">search_off</span>
                <h2 class="text-xl font-bold text-zinc-900 mb-2">Sonuç Bulunamadı</h2>
                <p class="text-zinc-500 mb-6">Aramanızla eşleşen ürün bulunamadı. Farklı anahtar kelimeler deneyin.</p>
                <div class="max-w-md mx-auto">
                    <h3 class="font-bold text-sm mb-3">Öneriler:</h3>
                    <ul class="text-sm text-zinc-500 space-y-1">
                        <li>• Yazım hatası yapmadığınızdan emin olun</li>
                        <li>• Daha genel anahtar kelimeler kullanın</li>
                        <li>• Benzer ürünler için farklı terimler deneyin</li>
                    </ul>
                </div>
            </div>
        <?php else: ?>
            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($products as $product): ?>
                <div class="bg-surface-container-lowest rounded-2xl p-4 transition-all hover:shadow-[0_10px_30px_rgba(26,28,28,0.06)] group">
                    <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $product['slug']; ?>" class="block">
                        <div class="aspect-square bg-zinc-50 rounded-xl mb-4 overflow-hidden relative">
                            <img src="<?php echo $product['main_image'] ?: 'https://via.placeholder.com/300x300?text=Urun'; ?>" 
                                 alt="<?php echo e($product['name']); ?>" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            
                            <?php if ($product['discount_price']): ?>
                                <span class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                                    %<?php echo round((($product['price'] - $product['discount_price']) / $product['price']) * 100); ?>
                                </span>
                            <?php endif; ?>
                            
                            <?php if ($product['shipping_type'] === 'tomorrow'): ?>
                                <span class="absolute bottom-2 left-2 bg-primary-fixed-dim text-on-primary-fixed text-[10px] font-bold px-2 py-0.5 rounded">
                                    Yarın Kapında
                                </span>
                            <?php elseif ($product['shipping_type'] === 'free'): ?>
                                <span class="absolute bottom-2 left-2 bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded">
                                    Kargo Bedava
                                </span>
                            <?php endif; ?>
                        </div>
                    </a>
                    
                    <a href="<?php echo SITE_URL; ?>urun.php?slug=<?php echo $product['slug']; ?>" class="block">
                        <h3 class="text-zinc-800 font-medium text-sm line-clamp-2 mb-2"><?php echo e($product['name']); ?></h3>
                    </a>
                    
                    <div class="flex items-center gap-1 mb-2">
                        <span class="material-symbols-outlined text-orange-500 text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="text-sm font-bold"><?php echo $product['rating']; ?></span>
                        <span class="text-xs text-zinc-400">(<?php echo $product['review_count']; ?>)</span>
                    </div>
                    
                    <div class="flex items-baseline gap-2">
                        <?php if ($product['discount_price']): ?>
                            <span class="text-sm text-zinc-400 line-through"><?php echo formatPrice($product['price']); ?></span>
                            <span class="text-lg font-bold text-zinc-900"><?php echo formatPrice($product['discount_price']); ?></span>
                        <?php else: ?>
                            <span class="text-lg font-bold text-zinc-900"><?php echo formatPrice($product['price']); ?></span>
                        <?php endif; ?>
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
            
            <!-- Pagination -->
            <?php if ($pages > 1): ?>
            <div class="mt-12">
                <?php 
                $url_pattern = SITE_URL . 'arama.php?q=' . urlencode($keyword) . ($category_id ? '&category=' . $category_id : '') . '&sort=' . $sort . '&page=%d';
                echo pagination($pages, $current_page, $url_pattern); 
                ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function changeSort(sort) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sort);
    window.location.href = url.toString();
}

function toggleCategory(categoryId) {
    const url = new URL(window.location.href);
    const currentCategory = url.searchParams.get('category');
    
    if (currentCategory == categoryId) {
        url.searchParams.delete('category');
    } else {
        url.searchParams.set('category', categoryId);
    }
    
    window.location.href = url.toString();
}

function applyPriceFilter() {
    const inputs = document.querySelectorAll('input[type="number"]');
    const minPrice = inputs[0].value;
    const maxPrice = inputs[1].value;
    
    const url = new URL(window.location.href);
    
    if (minPrice) url.searchParams.set('min_price', minPrice);
    else url.searchParams.delete('min_price');
    
    if (maxPrice) url.searchParams.set('max_price', maxPrice);
    else url.searchParams.delete('max_price');
    
    window.location.href = url.toString();
}

function applyRatingFilter(rating) {
    const url = new URL(window.location.href);
    url.searchParams.set('rating', rating);
    window.location.href = url.toString();
}

function toggleShipping(type) {
    const url = new URL(window.location.href);
    const currentShipping = url.searchParams.get('shipping');
    
    if (currentShipping === type) {
        url.searchParams.delete('shipping');
    } else {
        url.searchParams.set('shipping', type);
    }
    
    window.location.href = url.toString();
}
</script>

<?php require_once 'includes/footer.php'; ?>
