<?php
$page_title = 'Giriş Yap';
require_once 'config.php';

// Zaten giriş yapmışsa ana sayfaya yönlendir
if (isLoggedIn()) {
    header('Location: ' . SITE_URL);
    exit;
}

$error = '';
$success = '';

// Giriş işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    if (empty($email) || empty($password)) {
        $error = 'Lütfen e-posta ve şifrenizi girin';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, email, password, first_name, last_name, is_seller, status FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] == 0) {
                $error = 'Hesabınız aktif değil. Lütfen yönetici ile iletişime geçin.';
            } else {
                // Giriş başarılı
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['is_seller'] = $user['is_seller'];
                
                // Sepeti veritabanına aktar
                if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $item) {
                        addToCart($item['product_id'], $item['quantity'], $item['variant_id']);
                    }
                    unset($_SESSION['cart']);
                }
                
                $redirect = isset($_SESSION['redirect_after_login']) ? $_SESSION['redirect_after_login'] : SITE_URL;
                unset($_SESSION['redirect_after_login']);
                
                header('Location: ' . $redirect);
                exit;
            }
        } else {
            $error = 'E-posta veya şifre hatalı';
        }
    }
}

// Kayıt işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $email = isset($_POST['reg_email']) ? trim($_POST['reg_email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $password = isset($_POST['reg_password']) ? $_POST['reg_password'] : '';
    $password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';
    $agree_terms = isset($_POST['agree_terms']) ? true : false;
    
    // Validasyon
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = 'Lütfen tüm zorunlu alanları doldurun';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Geçerli bir e-posta adresi girin';
    } elseif (strlen($password) < 6) {
        $error = 'Şifre en az 6 karakter olmalıdır';
    } elseif ($password !== $password_confirm) {
        $error = 'Şifreler eşleşmiyor';
    } elseif (!$agree_terms) {
        $error = 'Kullanım koşullarını kabul etmelisiniz';
    } else {
        $db = getDB();
        
        // E-posta kontrolü
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Bu e-posta adresi zaten kayıtlı';
        } else {
            // Kullanıcı oluştur
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (email, password, first_name, last_name, phone) VALUES (?, ?, ?, ?, ?)");
            
            try {
                $stmt->execute([$email, $hashed_password, $first_name, $last_name, $phone]);
                
                // Yeni üye kuponu ver
                $user_id = $db->lastInsertId();
                $stmt = $db->prepare("SELECT id FROM coupons WHERE code = 'YENIUYE100' LIMIT 1");
                $stmt->execute();
                $coupon = $stmt->fetch();
                if ($coupon) {
                    $stmt = $db->prepare("INSERT INTO user_coupons (user_id, coupon_id) VALUES (?, ?)");
                    $stmt->execute([$user_id, $coupon['id']]);
                }
                
                $success = 'Hesabınız başarıyla oluşturuldu! Giriş yapabilirsiniz.';
            } catch (PDOException $e) {
                $error = 'Kayıt olurken bir hata oluştu. Lütfen tekrar deneyin.';
            }
        }
    }
}

// Aktif tab
$active_tab = isset($_GET['tab']) && $_GET['tab'] === 'kayit' ? 'register' : 'login';
?>
<!DOCTYPE html>
<html lang="tr" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> | Hepsiburada</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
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
        .btn-gradient {
            background: linear-gradient(135deg, #a63c00 0%, #ff6000 100%);
        }
    </style>
</head>
<body class="bg-background font-body text-on-background min-h-screen flex flex-col">
    <!-- TopAppBar -->
    <header class="fixed top-0 w-full z-50 bg-white/80 dark:bg-zinc-950/80 backdrop-blur-xl shadow-[0_10px_30px_rgba(26,28,28,0.06)]">
        <nav class="flex items-center justify-between px-6 py-4 max-w-7xl mx-auto">
            <a href="<?php echo SITE_URL; ?>" class="text-2xl font-black tracking-tighter text-orange-600 dark:text-orange-500">
                Hepsiburada
            </a>
            <div class="hidden md:flex items-center gap-8">
                <a href="<?php echo SITE_URL; ?>kampanyalar.php" class="text-zinc-600 dark:text-zinc-400 font-medium hover:text-orange-500 transition-colors duration-200">Kampanyalar</a>
                <a href="<?php echo SITE_URL; ?>super-firsatlar.php" class="text-zinc-600 dark:text-zinc-400 font-medium hover:text-orange-500 transition-colors duration-200">Süper Fiyat</a>
                <a href="<?php echo SITE_URL; ?>yurt-disindan.php" class="text-zinc-600 dark:text-zinc-400 font-medium hover:text-orange-500 transition-colors duration-200">Yurt Dışından</a>
            </div>
            <div class="flex items-center gap-4">
                <a href="<?php echo SITE_URL; ?>sepetim.php" class="material-symbols-outlined p-2 text-zinc-600 hover:text-primary transition-colors">shopping_cart</a>
            </div>
        </nav>
    </header>
    
    <!-- Main Content -->
    <main class="flex-grow pt-24 pb-12 px-6 flex items-center justify-center">
        <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Branding Side -->
            <div class="hidden lg:block space-y-8">
                <div class="space-y-4">
                    <h1 class="text-5xl font-black tracking-tight leading-tight text-on-surface">
                        Her şey <span class="text-primary">ayağına gelsin.</span>
                    </h1>
                    <p class="text-lg text-tertiary max-w-md leading-relaxed">
                        Türkiye'nin en sevilen alışveriş platformuna hoş geldiniz. Milyonlarca ürün, süper fırsatlar ve yarın kapında avantajıyla alışverişe başlayın.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-6 rounded-xl bg-surface-container-low border-none space-y-2">
                        <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">local_shipping</span>
                        <h3 class="font-bold text-on-surface">Hızlı Teslimat</h3>
                        <p class="text-sm text-tertiary">Yarın Kapında ile beklemek yok.</p>
                    </div>
                    <div class="p-6 rounded-xl bg-surface-container-low border-none space-y-2">
                        <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                        <h3 class="font-bold text-on-surface">Güvenli Ödeme</h3>
                        <p class="text-sm text-tertiary">Bilgileriniz %100 güvende.</p>
                    </div>
                </div>
                <div class="relative overflow-hidden rounded-2xl h-64 shadow-[0_10px_30px_rgba(26,28,28,0.06)]">
                    <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=800" 
                         alt="Alışveriş" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-8">
                        <p class="text-white font-bold text-xl">Yeni üyelere özel 100 TL indirim!</p>
                    </div>
                </div>
            </div>
            
            <!-- Form Side -->
            <div class="flex justify-center">
                <div class="w-full max-w-md bg-surface-container-lowest p-10 rounded-2xl shadow-[0_10px_30px_rgba(26,28,28,0.06)] space-y-8">
                    <!-- Tabs -->
                    <div class="space-y-2">
                        <div class="flex gap-4 border-b border-surface-container-high">
                            <button onclick="switchTab('login')" id="tab-login" 
                                    class="pb-4 text-lg font-bold <?php echo $active_tab === 'login' ? 'text-primary border-b-2 border-primary' : 'text-tertiary hover:text-on-surface transition-colors'; ?>">
                                Giriş Yap
                            </button>
                            <button onclick="switchTab('register')" id="tab-register" 
                                    class="pb-4 text-lg font-medium <?php echo $active_tab === 'register' ? 'text-primary border-b-2 border-primary' : 'text-tertiary hover:text-on-surface transition-colors'; ?>">
                                Üye Ol
                            </button>
                        </div>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="bg-red-50 text-red-600 p-4 rounded-xl text-sm">
                            <?php echo e($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="bg-green-50 text-green-600 p-4 rounded-xl text-sm">
                            <?php echo e($success); ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Login Form -->
                    <form method="POST" action="" id="login-form" class="space-y-6 <?php echo $active_tab === 'register' ? 'hidden' : ''; ?>">
                        <input type="hidden" name="login" value="1">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <label class="text-sm font-semibold text-on-surface-variant px-1" for="email">E-posta Adresi</label>
                                <input type="email" name="email" id="email" required
                                       class="w-full px-4 py-3.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all text-on-surface placeholder:text-tertiary-container" 
                                       placeholder="e-posta@adresiniz.com"
                                       value="<?php echo isset($_POST['email']) ? e($_POST['email']) : ''; ?>">
                            </div>
                            <div class="space-y-1">
                                <div class="flex justify-between items-center px-1">
                                    <label class="text-sm font-semibold text-on-surface-variant" for="password">Şifre</label>
                                    <a href="<?php echo SITE_URL; ?>sifremi-unuttum.php" class="text-xs font-bold text-primary hover:underline">Şifremi Unuttum</a>
                                </div>
                                <div class="relative">
                                    <input type="password" name="password" id="password" required
                                           class="w-full px-4 py-3.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all text-on-surface placeholder:text-tertiary-container" 
                                           placeholder="••••••••">
                                    <button type="button" onclick="togglePassword('password')" class="absolute right-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-tertiary-container text-xl hover:text-primary transition-colors">
                                        visibility
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="w-full py-4 btn-gradient text-on-primary font-bold rounded-xl shadow-lg shadow-primary/20 scale-100 active:scale-95 transition-transform">
                            Giriş Yap
                        </button>
                    </form>
                    
                    <!-- Register Form -->
                    <form method="POST" action="" id="register-form" class="space-y-6 <?php echo $active_tab === 'login' ? 'hidden' : ''; ?>">
                        <input type="hidden" name="register" value="1">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-1">
                                    <label class="text-sm font-semibold text-on-surface-variant px-1" for="first_name">Ad</label>
                                    <input type="text" name="first_name" id="first_name" required
                                           class="w-full px-4 py-3.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all text-on-surface placeholder:text-tertiary-container" 
                                           placeholder="Adınız"
                                           value="<?php echo isset($_POST['first_name']) ? e($_POST['first_name']) : ''; ?>">
                                </div>
                                <div class="space-y-1">
                                    <label class="text-sm font-semibold text-on-surface-variant px-1" for="last_name">Soyad</label>
                                    <input type="text" name="last_name" id="last_name" required
                                           class="w-full px-4 py-3.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all text-on-surface placeholder:text-tertiary-container" 
                                           placeholder="Soyadınız"
                                           value="<?php echo isset($_POST['last_name']) ? e($_POST['last_name']) : ''; ?>">
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-semibold text-on-surface-variant px-1" for="reg_email">E-posta Adresi</label>
                                <input type="email" name="reg_email" id="reg_email" required
                                       class="w-full px-4 py-3.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all text-on-surface placeholder:text-tertiary-container" 
                                       placeholder="e-posta@adresiniz.com"
                                       value="<?php echo isset($_POST['reg_email']) ? e($_POST['reg_email']) : ''; ?>">
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-semibold text-on-surface-variant px-1" for="phone">Telefon (İsteğe Bağlı)</label>
                                <input type="tel" name="phone" id="phone"
                                       class="w-full px-4 py-3.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all text-on-surface placeholder:text-tertiary-container" 
                                       placeholder="05XX XXX XX XX"
                                       value="<?php echo isset($_POST['phone']) ? e($_POST['phone']) : ''; ?>">
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-semibold text-on-surface-variant px-1" for="reg_password">Şifre</label>
                                <div class="relative">
                                    <input type="password" name="reg_password" id="reg_password" required minlength="6"
                                           class="w-full px-4 py-3.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all text-on-surface placeholder:text-tertiary-container" 
                                           placeholder="En az 6 karakter">
                                    <button type="button" onclick="togglePassword('reg_password')" class="absolute right-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-tertiary-container text-xl hover:text-primary transition-colors">
                                        visibility
                                    </button>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-semibold text-on-surface-variant px-1" for="password_confirm">Şifre Tekrar</label>
                                <input type="password" name="password_confirm" id="password_confirm" required
                                       class="w-full px-4 py-3.5 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all text-on-surface placeholder:text-tertiary-container" 
                                       placeholder="Şifrenizi tekrar girin">
                            </div>
                            <div class="flex items-start gap-2">
                                <input type="checkbox" name="agree_terms" id="agree_terms" required class="mt-1 rounded border-surface-container-high text-primary focus:ring-primary">
                                <label for="agree_terms" class="text-sm text-tertiary">
                                    <a href="<?php echo SITE_URL; ?>kullanim-kosullari.php" class="text-primary underline">Kullanım Koşulları</a> ve 
                                    <a href="<?php echo SITE_URL; ?>gizlilik-politikasi.php" class="text-primary underline">Gizlilik Politikası</a>'nı kabul ediyorum.
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="w-full py-4 btn-gradient text-on-primary font-bold rounded-xl shadow-lg shadow-primary/20 scale-100 active:scale-95 transition-transform">
                            Üye Ol
                        </button>
                    </form>
                    
                    <!-- Social Login -->
                    <div class="relative py-2">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-surface-container-high"></div>
                        </div>
                        <div class="relative flex justify-center text-xs uppercase tracking-widest">
                            <span class="bg-surface-container-lowest px-4 text-tertiary font-bold">Veya Şununla Giriş Yap</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <button onclick="socialLogin('google')" class="flex items-center justify-center gap-3 py-3 px-4 bg-white border border-surface-container-high rounded-xl hover:bg-surface-container-low transition-colors group">
                            <img src="https://www.google.com/favicon.ico" alt="Google" class="w-5 h-5 group-hover:scale-110 transition-transform">
                            <span class="text-sm font-bold text-on-surface">Google</span>
                        </button>
                        <button onclick="socialLogin('facebook')" class="flex items-center justify-center gap-3 py-3 px-4 bg-[#1877F2] rounded-xl hover:opacity-90 transition-opacity group">
                            <span class="text-white font-bold text-lg">f</span>
                            <span class="text-sm font-bold text-white">Facebook</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="w-full mt-auto py-12 bg-zinc-50 dark:bg-zinc-900">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 px-6 max-w-7xl mx-auto">
            <div class="space-y-4">
                <div class="text-lg font-bold text-zinc-900 dark:text-zinc-100">Hepsiburada</div>
                <p class="text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed">© 2024 Hepsiburada - Her Şey Ayağına Gelsin.</p>
            </div>
            <div class="flex flex-col gap-3">
                <h4 class="font-bold text-zinc-900 dark:text-zinc-100 text-sm mb-1 uppercase tracking-wider">Kurumsal</h4>
                <a href="<?php echo SITE_URL; ?>hakkimizda.php" class="text-sm text-zinc-500 dark:text-zinc-400 hover:underline hover:text-orange-600 transition-all">Hakkımızda</a>
                <a href="<?php echo SITE_URL; ?>iletisim.php" class="text-sm text-zinc-500 dark:text-zinc-400 hover:underline hover:text-orange-600 transition-all">İletişim</a>
            </div>
            <div class="flex flex-col gap-3">
                <h4 class="font-bold text-zinc-900 dark:text-zinc-100 text-sm mb-1 uppercase tracking-wider">Yardım</h4>
                <a href="<?php echo SITE_URL; ?>yardim-merkezi.php" class="text-sm text-zinc-500 dark:text-zinc-400 hover:underline hover:text-orange-600 transition-all">Yardım Merkezi</a>
                <a href="<?php echo SITE_URL; ?>sss.php" class="text-sm text-zinc-500 dark:text-zinc-400 hover:underline hover:text-orange-600 transition-all">Sıkça Sorulan Sorular</a>
            </div>
            <div class="flex flex-col gap-3">
                <h4 class="font-bold text-zinc-900 dark:text-zinc-100 text-sm mb-1 uppercase tracking-wider">Sosyal Medya</h4>
                <div class="flex gap-4">
                    <a href="#" class="text-zinc-400 hover:text-primary transition-colors"><span class="material-symbols-outlined">public</span></a>
                    <a href="#" class="text-zinc-400 hover:text-primary transition-colors"><span class="material-symbols-outlined">share</span></a>
                </div>
            </div>
        </div>
    </footer>
    
    <script>
        function switchTab(tab) {
            if (tab === 'login') {
                document.getElementById('login-form').classList.remove('hidden');
                document.getElementById('register-form').classList.add('hidden');
                document.getElementById('tab-login').classList.add('text-primary', 'border-b-2', 'border-primary');
                document.getElementById('tab-login').classList.remove('text-tertiary');
                document.getElementById('tab-register').classList.remove('text-primary', 'border-b-2', 'border-primary');
                document.getElementById('tab-register').classList.add('text-tertiary');
            } else {
                document.getElementById('login-form').classList.add('hidden');
                document.getElementById('register-form').classList.remove('hidden');
                document.getElementById('tab-register').classList.add('text-primary', 'border-b-2', 'border-primary');
                document.getElementById('tab-register').classList.remove('text-tertiary');
                document.getElementById('tab-login').classList.remove('text-primary', 'border-b-2', 'border-primary');
                document.getElementById('tab-login').classList.add('text-tertiary');
            }
        }
        
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
        
        function socialLogin(provider) {
            showNotification(provider + ' ile giriş yakında aktif olacak', 'info');
        }
        
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = 'fixed top-20 right-4 px-6 py-4 rounded-xl shadow-lg z-50 animate-fade-in ' + 
                (type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500') + ' text-white';
            notification.innerHTML = '<p class="font-medium">' + message + '</p>';
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateY(-10px)';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    </script>
</body>
</html>
