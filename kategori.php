<?php
require_once 'config.php';

// Kategori slug'ını al
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'featured';

if (empty($slug)) {
    header('Location: ' . SITE_URL);
    exit;
}

// Kategoriyi getir
$db = getDB();
$stmt = $db->prepare("SELECT * FROM categories WHERE slug = ? AND status = 1");
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    header('HTTP/1.0 404 Not Found');
    $page_title = 'Kategori Bulunamadı';
    require_once 'includes/header.php';
    require_once 'includes/sidebar.php';
    ?>
    <div class="text-center py-20">
        <span class="material-symbols-outlined text-8xl text-zinc-300 mb-4">category</span>
        <h1 class="text-2xl font-bold text-zinc-900 mb-2">Kategori Bulunamadı</h1>
        <p class="text-zinc-500 mb-6">Aradığınız kategori mevcut değil veya kaldırılmış olabilir.</p>
        <a href="<?php echo SITE_URL; ?>" class="premium-gradient text-white px-8 py-3 rounded-xl font-bold inline-block">
            Ana Sayfaya Dön
        </a>
    </div>
    <?php
    require_once 'includes/footer.php';
    exit;
}

$page_title = $category['name'];
$current_category = $category['id'];

// Ürünleri getir
$result = getCategoryProducts($category['id'], $page, PRODUCTS_PER_PAGE);
$products = $result['products'];
$total = $result['total'];
$pages = $result['pages'];
$current_page = $result['current_page'];

// Alt kategorileri getir
$subcategories = getCategories($category['id']);

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<!-- Breadcrumb -->
<nav class="flex items-center gap-2 mb-8 text-secondary text-sm">
    <a href="<?php echo SITE_URL; ?>" class="hover:text-primary">Ana Sayfa</a>
    <span class="material-symbols-outlined text-xs">chevron_right</span>
    <?php if ($category['parent_id']): ?>
        <?php 
        $parent = getCategories();
        foreach ($parent as $p) {
            if ($p['id'] == $category['parent_id']) {
                echo '<a href="' . SITE_URL . 'kategori.php?slug=' . $p['slug'] . '" class="hover:text-primary">' . e($p['name']) . '</a>';
                echo '<span class="material-symbols-outlined text-xs">chevron_right</span>';
                break;
            }
        }
        ?>
    <?php endif; ?>
    <span class="text-on-surface font-medium"><?php echo e($category['name']); ?></span>
</nav>

<!-- Category Header -->
<div class="mb-8">
    <div class="flex items-center gap-4 mb-4">
        <?php if ($category['icon']): ?>
            <span class="material-symbols-outlined text-4xl text-primary"><?php echo $category['icon']; ?></span>
        <?php endif; ?>
        <div>
            <h1 class="text-3xl font-bold text-zinc-900"><?php echo e($category['name']); ?></h1>
            <p class="text-secondary text-sm mt-1"><?php echo $total; ?> ürün bulundu</p>
        </div>
    </div>
    
    <?php if ($category['description']): ?>
        <p class="text-zinc-600 max-w-2xl"><?php echo e($category['description']); ?></p>
    <?php endif; ?>
</div>

<!-- Subcategories -->
<?php if (!empty($subcategories)): ?>
<section class="mb-8">
    <div class="flex overflow-x-auto gap-4 pb-4 scrollbar-hide">
        <?php foreach ($subcategories as $sub): ?>
        <a href="<?php echo SITE_URL; ?>kategori.php?slug=<?php echo $sub['slug']; ?>" 
           class="flex items-center gap-2 px-4 py-3 bg-surface-container-lowest rounded-xl hover:bg-surface-container-low transition-colors flex-shrink-0">
            <?php if ($sub['icon']): ?>
                <span class="material-symbols-outlined text-primary"><?php echo $sub['icon']; ?></span>
            <?php endif; ?>
            <span class="font-medium text-sm"><?php echo e($sub['name']); ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Filters & Sort -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 pb-6 border-b border-surface-container-high">
    <!-- Filters -->
    <div class="flex items-center gap-3 overflow-x-auto scrollbar-hide">
        <button class="flex items-center gap-2 px-4 py-2 bg-surface-container-low rounded-lg text-sm font-medium hover:bg-surface-container transition-colors">
            <span class="material-symbols-outlined text-sm">filter_list</span>
            Filtrele
        </button>
        <button class="flex items-center gap-2 px-4 py-2 bg-surface-container-low rounded-lg text-sm font-medium hover:bg-surface-container transition-colors">
            <span class="material-symbols-outlined text-sm">payments</span>
            Fiyat
        </button>
        <button class="flex items-center gap-2 px-4 py-2 bg-surface-container-low rounded-lg text-sm font-medium hover:bg-surface-container transition-colors">
            <span class="material-symbols-outlined text-sm">local_shipping</span>
            Kargo
        </button>
        <button class="flex items-center gap-2 px-4 py-2 bg-surface-container-low rounded-lg text-sm font-medium hover:bg-surface-container transition-colors">
            <span class="material-symbols-outlined text-sm">star</span>
            Değerlendirme
        </button>
    </div>
    
    <!-- Sort -->
    <div class="flex items-center gap-3">
        <span class="text-sm text-secondary">Sırala:</span>
        <select onchange="changeSort(this.value)" class="px-4 py-2 bg-surface-container-low rounded-lg text-sm font-medium border-none focus:ring-2 focus:ring-primary/20">
            <option value="featured" <?php echo $sort === 'featured' ? 'selected' : ''; ?>>Öne Çıkanlar</option>
            <option value="new" <?php echo $sort === 'new' ? 'selected' : ''; ?>>En Yeniler</option>
            <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Fiyat: Düşükten Yükseğe</option>
            <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Fiyat: Yüksekten Düşüğe</option>
            <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>En Çok Satanlar</option>
            <option value="rated" <?php echo $sort === 'rated' ? 'selected' : ''; ?>>En Çok Değerlendirilenler</option>
        </select>
    </div>
</div>

<!-- Products Grid -->
<?php if (empty($products)): ?>
    <div class="text-center py-16">
        <span class="material-symbols-outlined text-6xl text-zinc-300 mb-4">inventory_2</span>
        <h2 class="text-xl font-bold text-zinc-900 mb-2">Bu Kategoride Ürün Bulunamadı</h2>
        <p class="text-zinc-500 mb-6">Bu kategoride henüz ürün eklenmemiş.</p>
        <a href="<?php echo SITE_URL; ?>" class="premium-gradient text-white px-8 py-3 rounded-xl font-bold inline-block">
            Ana Sayfaya Dön
        </a>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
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
        $url_pattern = SITE_URL . 'kategori.php?slug=' . $slug . '&sort=' . $sort . '&page=%d';
        echo pagination($pages, $current_page, $url_pattern); 
        ?>
    </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Related Categories -->
<?php if ($category['parent_id']): ?>
<section class="mt-16 pt-8 border-t border-surface-container-high">
    <h2 class="text-xl font-bold text-zinc-900 mb-6">İlgili Kategoriler</h2>
    <div class="flex flex-wrap gap-3">
        <?php 
        $siblings = getCategories($category['parent_id']);
        foreach ($siblings as $sibling): 
            if ($sibling['id'] != $category['id']):
        ?>
        <a href="<?php echo SITE_URL; ?>kategori.php?slug=<?php echo $sibling['slug']; ?>" 
           class="px-4 py-2 bg-surface-container-low rounded-lg text-sm font-medium hover:bg-surface-container transition-colors">
            <?php echo e($sibling['name']); ?>
        </a>
        <?php 
            endif;
        endforeach; 
        ?>
    </div>
</section>
<?php endif; ?>

<script>
function changeSort(sort) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sort);
    window.location.href = url.toString();
}
</script>

<?php require_once 'includes/footer.php'; ?>
