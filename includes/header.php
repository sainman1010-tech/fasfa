<?php
require_once __DIR__ . '/../config.php';

// Sayfa başlığı
$page_title = isset($page_title) ? $page_title . ' | Hepsiburada' : 'Hepsiburada | Her Şey Ayağına Gelsin';

// Kategorileri al
$categories = getCategoryTree();

// Sepet sayısı
$cart_count = getCartCount();

// Bildirim sayısı
$notification_count = isLoggedIn() ? getNotificationCount() : 0;

// Kullanıcı bilgisi
$current_user = isLoggedIn() ? getUser($_SESSION['user_id']) : null;
?>
<!DOCTYPE html>
<html lang="tr" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?></title>
    <meta name="description" content="Türkiye'nin en büyük online alışveriş sitesi Hepsiburada. Her şey ayağına gelsin.">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <!-- Tailwind Config -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#a63c00",
                        "on-secondary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-fixed": "#1b1c1c",
                        "on-error": "#ffffff",
                        "on-primary-fixed-variant": "#7e2c00",
                        "on-secondary-fixed-variant": "#474747",
                        "surface-dim": "#dadada",
                        "on-tertiary-container": "#2c2d2d",
                        "surface-container-highest": "#e2e2e2",
                        "tertiary": "#5e5e5e",
                        "on-tertiary-fixed": "#1b1c1c",
                        "on-tertiary": "#ffffff",
                        "outline": "#8f7065",
                        "surface-container-high": "#e8e8e8",
                        "surface-tint": "#a63c00",
                        "tertiary-container": "#959494",
                        "tertiary-fixed": "#e4e2e2",
                        "on-tertiary-fixed-variant": "#464747",
                        "secondary-fixed": "#e4e2e2",
                        "outline-variant": "#e3bfb1",
                        "inverse-primary": "#ffb598",
                        "secondary-container": "#e4e2e2",
                        "surface-container-low": "#f3f3f3",
                        "error-container": "#ffdad6",
                        "on-background": "#1a1c1c",
                        "on-primary-container": "#531a00",
                        "on-error-container": "#93000a",
                        "on-primary": "#ffffff",
                        "background": "#f9f9f9",
                        "surface-variant": "#e2e2e2",
                        "on-secondary-container": "#656464",
                        "secondary": "#5e5e5e",
                        "primary-fixed": "#ffdbce",
                        "surface": "#f9f9f9",
                        "inverse-surface": "#2f3131",
                        "primary-fixed-dim": "#ffb598",
                        "inverse-on-surface": "#f1f1f1",
                        "on-primary-fixed": "#370e00",
                        "primary-container": "#ff6000",
                        "on-surface-variant": "#5b4137",
                        "secondary-fixed-dim": "#c8c6c6",
                        "tertiary-fixed-dim": "#c7c6c6",
                        "surface-container": "#eeeeee",
                        "on-surface": "#1a1c1c",
                        "surface-bright": "#f9f9f9",
                        "error": "#ba1a1a"
                    },
                    fontFamily: {
                        "headline": ["Inter"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
    
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .premium-gradient {
            background: linear-gradient(135deg, #a63c00 0%, #ff6000 100%);
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e2e2;
            border-radius: 10px;
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.3s ease-out;
        }
    </style>
</head>
<body class="bg-surface font-body text-on-surface min-h-screen">
    <!-- Top Navigation Bar -->
    <header class="fixed top-0 w-full z-50 bg-white/80 dark:bg-zinc-950/80 backdrop-blur-xl shadow-[0_10px_30px_rgba(26,28,28,0.06)]">
        <div class="flex items-center justify-between px-6 py-3 max-w-screen-2xl mx-auto">
            <!-- Logo & Search -->
            <div class="flex items-center gap-8 flex-1">
                <a href="<?php echo SITE_URL; ?>" class="text-2xl font-black tracking-tighter text-orange-600 dark:text-orange-500">
                    Hepsiburada
                </a>
                
                <!-- Search Bar -->
                <form action="<?php echo SITE_URL; ?>arama.php" method="GET" class="hidden md:flex flex-1 max-w-2xl relative items-center">
                    <input type="text" name="q" 
                           class="w-full bg-surface-container-low border-0 rounded-full px-6 py-2.5 text-sm focus:ring-2 focus:ring-primary/20 transition-all" 
                           placeholder="Ürün, kategori veya marka ara"
                           value="<?php echo isset($_GET['q']) ? e($_GET['q']) : ''; ?>">
                    <button type="submit" class="absolute right-4 text-secondary hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                </form>
            </div>
            
            <!-- Navigation -->
            <nav class="flex items-center gap-6">
                <?php if (isLoggedIn()): ?>
                    <!-- Kullanıcı Menüsü -->
                    <div class="relative group">
                        <button class="flex items-center gap-2 text-zinc-600 hover:text-orange-500 transition-colors duration-200">
                            <span class="material-symbols-outlined">person</span>
                            <span class="font-medium text-sm hidden lg:block"><?php echo e($current_user['first_name']); ?></span>
                        </button>
                        
                        <!-- Dropdown -->
                        <div class="absolute right-0 top-full mt-2 w-56 bg-white rounded-xl shadow-lg border border-surface-container-high opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                            <div class="p-4 border-b border-surface-container-high">
                                <p class="font-bold text-sm"><?php echo e($current_user['first_name'] . ' ' . $current_user['last_name']); ?></p>
                                <p class="text-xs text-secondary"><?php echo e($current_user['email']); ?></p>
                            </div>
                            <div class="p-2">
                                <a href="<?php echo SITE_URL; ?>hesabim.php" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-surface-container-low transition-colors text-sm">
                                    <span class="material-symbols-outlined text-secondary">account_circle</span>
                                    Hesabım
                                </a>
                                <a href="<?php echo SITE_URL; ?>siparislerim.php" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-surface-container-low transition-colors text-sm">
                                    <span class="material-symbols-outlined text-secondary">shopping_bag</span>
                                    Siparişlerim
                                </a>
                                <a href="<?php echo SITE_URL; ?>favorilerim.php" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-surface-container-low transition-colors text-sm">
                                    <span class="material-symbols-outlined text-secondary">favorite</span>
                                    Favorilerim
                                </a>
                                <a href="<?php echo SITE_URL; ?>adreslerim.php" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-surface-container-low transition-colors text-sm">
                                    <span class="material-symbols-outlined text-secondary">location_on</span>
                                    Adreslerim
                                </a>
                                <a href="<?php echo SITE_URL; ?>kuponlarim.php" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-surface-container-low transition-colors text-sm">
                                    <span class="material-symbols-outlined text-secondary">confirmation_number</span>
                                    Kuponlarım
                                </a>
                                <?php if (isSeller()): ?>
                                    <a href="<?php echo SITE_URL; ?>admin/" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-surface-container-low transition-colors text-sm text-primary">
                                        <span class="material-symbols-outlined">store</span>
                                        Satıcı Paneli
                                    </a>
                                <?php endif; ?>
                                <hr class="my-2 border-surface-container-high">
                                <a href="<?php echo SITE_URL; ?>cikis.php" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-surface-container-low transition-colors text-sm text-error">
                                    <span class="material-symbols-outlined">logout</span>
                                    Çıkış Yap
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bildirimler -->
                    <a href="<?php echo SITE_URL; ?>bildirimlerim.php" class="relative flex items-center gap-2 text-zinc-600 hover:text-orange-500 transition-colors duration-200">
                        <span class="material-symbols-outlined">notifications</span>
                        <?php if ($notification_count > 0): ?>
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-primary text-white text-[10px] font-bold rounded-full flex items-center justify-center"><?php echo $notification_count; ?></span>
                        <?php endif; ?>
                    </a>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>giris.php" class="flex items-center gap-2 text-zinc-600 hover:text-orange-500 transition-colors duration-200">
                        <span class="material-symbols-outlined">person</span>
                        <span class="font-medium text-sm hidden lg:block">Giriş Yap</span>
                    </a>
                <?php endif; ?>
                
                <!-- Sepet -->
                <a href="<?php echo SITE_URL; ?>sepetim.php" class="relative flex items-center gap-2 text-zinc-600 hover:text-orange-500 transition-colors duration-200">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    <span class="font-medium text-sm hidden lg:block">Sepetim</span>
                    <?php if ($cart_count > 0): ?>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-primary text-white text-[10px] font-bold rounded-full flex items-center justify-center"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
            </nav>
        </div>
    </header>
    
    <!-- Main Layout -->
    <div class="flex pt-16 max-w-screen-2xl mx-auto">
