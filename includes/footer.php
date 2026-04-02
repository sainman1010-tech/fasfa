        </main>
    </div>
    
    <!-- Footer -->
    <footer class="bg-zinc-100 dark:bg-zinc-900 mt-20 border-t border-zinc-200 dark:border-zinc-800">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8 px-8 py-12 max-w-screen-2xl mx-auto">
            <!-- Logo & Description -->
            <div class="col-span-full lg:col-span-1 space-y-4">
                <span class="text-lg font-bold text-zinc-400 uppercase tracking-widest">Hepsiburada</span>
                <p class="text-xs text-zinc-500 leading-relaxed">
                    1998'den beri Türkiye'nin en büyük online alışveriş merkezi olarak hizmet veriyoruz. Her şey ayağına gelsin.
                </p>
                <div class="flex gap-2">
                    <a href="#" class="w-8 h-8 rounded-full bg-zinc-200 flex items-center justify-center hover:bg-orange-500 hover:text-white transition-colors">
                        <span class="material-symbols-outlined text-sm">public</span>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full bg-zinc-200 flex items-center justify-center hover:bg-orange-500 hover:text-white transition-colors">
                        <span class="material-symbols-outlined text-sm">share</span>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full bg-zinc-200 flex items-center justify-center hover:bg-orange-500 hover:text-white transition-colors">
                        <span class="material-symbols-outlined text-sm">chat_bubble</span>
                    </a>
                </div>
            </div>
            
            <!-- Kurumsal -->
            <div class="flex flex-col gap-3">
                <span class="text-zinc-900 dark:text-zinc-100 font-bold text-sm">Kurumsal</span>
                <a href="<?php echo SITE_URL; ?>hakkimizda.php" class="text-zinc-500 text-xs hover:text-zinc-900 dark:hover:text-zinc-100 underline">Hakkımızda</a>
                <a href="<?php echo SITE_URL; ?>vizyonumuz.php" class="text-zinc-500 text-xs hover:text-zinc-900 dark:hover:text-zinc-100 underline">Vizyonumuz</a>
                <a href="<?php echo SITE_URL; ?>kariyer.php" class="text-zinc-500 text-xs hover:text-zinc-900 dark:hover:text-zinc-100 underline">Kariyer</a>
                <a href="<?php echo SITE_URL; ?>iletisim.php" class="text-zinc-500 text-xs hover:text-zinc-900 dark:hover:text-zinc-100 underline">İletişim</a>
            </div>
            
            <!-- Yardım -->
            <div class="flex flex-col gap-3">
                <span class="text-zinc-900 dark:text-zinc-100 font-bold text-sm">Yardım</span>
                <a href="<?php echo SITE_URL; ?>yardim-merkezi.php" class="text-zinc-500 text-xs hover:text-zinc-900 dark:hover:text-zinc-100 underline">Yardım Merkezi</a>
                <a href="<?php echo SITE_URL; ?>sss.php" class="text-zinc-500 text-xs hover:text-zinc-900 dark:hover:text-zinc-100 underline">Sıkça Sorulan Sorular</a>
                <a href="<?php echo SITE_URL; ?>iade-politikasi.php" class="text-zinc-500 text-xs hover:text-zinc-900 dark:hover:text-zinc-100 underline">İade Politikası</a>
                <a href="<?php echo SITE_URL; ?>kargo-takibi.php" class="text-zinc-500 text-xs hover:text-zinc-900 dark:hover:text-zinc-100 underline">Kargo Takibi</a>
            </div>
            
            <!-- Güvenli Alışveriş -->
            <div class="flex flex-col gap-3">
                <span class="text-zinc-900 dark:text-zinc-100 font-bold text-sm">Güvenli Alışveriş</span>
                <div class="flex gap-2">
                    <span class="material-symbols-outlined text-zinc-400">credit_card</span>
                    <span class="material-symbols-outlined text-zinc-400">verified_user</span>
                    <span class="material-symbols-outlined text-zinc-400">lock</span>
                </div>
                <p class="text-xs text-zinc-500">256 bit SSL güvenlik sertifikasıyla %100 güvenli ödeme.</p>
            </div>
            
            <!-- Uygulamayı İndir -->
            <div class="col-span-2 md:col-span-1 flex flex-col gap-4">
                <span class="text-zinc-900 dark:text-zinc-100 font-bold text-sm">Uygulamayı İndir</span>
                <div class="flex flex-col gap-2">
                    <a href="#" class="bg-zinc-800 text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-zinc-700 transition-colors">
                        <span class="material-symbols-outlined">apple</span>
                        <div>
                            <span class="text-[10px] block">App Store'dan</span>
                            <span class="text-xs font-bold">İndir</span>
                        </div>
                    </a>
                    <a href="#" class="bg-zinc-800 text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-zinc-700 transition-colors">
                        <span class="material-symbols-outlined">android</span>
                        <div>
                            <span class="text-[10px] block">Google Play'den</span>
                            <span class="text-xs font-bold">İndir</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="max-w-screen-2xl mx-auto px-8 py-6 border-t border-zinc-200 dark:border-zinc-800">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-center text-xs text-zinc-400">© 2024 Hepsiburada - Her Şey Ayağına Gelsin</p>
                <div class="flex items-center gap-6">
                    <a href="<?php echo SITE_URL; ?>kullanim-kosullari.php" class="text-xs text-zinc-400 hover:text-zinc-600">Kullanım Koşulları</a>
                    <a href="<?php echo SITE_URL; ?>gizlilik-politikasi.php" class="text-xs text-zinc-400 hover:text-zinc-600">Gizlilik Politikası</a>
                    <a href="<?php echo SITE_URL; ?>cerez-politikasi.php" class="text-xs text-zinc-400 hover:text-zinc-600">Çerez Politikası</a>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Mobile Bottom Navigation -->
    <nav class="fixed bottom-0 left-0 w-full bg-white border-t border-zinc-200 md:hidden z-50">
        <div class="flex items-center justify-around py-2">
            <a href="<?php echo SITE_URL; ?>" class="flex flex-col items-center gap-1 p-2 text-zinc-600 <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-orange-600' : ''; ?>">
                <span class="material-symbols-outlined text-xl">home</span>
                <span class="text-[10px]">Ana Sayfa</span>
            </a>
            <a href="<?php echo SITE_URL; ?>kategoriler.php" class="flex flex-col items-center gap-1 p-2 text-zinc-600">
                <span class="material-symbols-outlined text-xl">category</span>
                <span class="text-[10px]">Kategoriler</span>
            </a>
            <a href="<?php echo SITE_URL; ?>sepetim.php" class="flex flex-col items-center gap-1 p-2 text-zinc-600 relative">
                <span class="material-symbols-outlined text-xl">shopping_cart</span>
                <?php if ($cart_count > 0): ?>
                    <span class="absolute top-0 right-2 w-4 h-4 bg-primary text-white text-[10px] font-bold rounded-full flex items-center justify-center"><?php echo $cart_count; ?></span>
                <?php endif; ?>
                <span class="text-[10px]">Sepetim</span>
            </a>
            <a href="<?php echo SITE_URL . (isLoggedIn() ? 'hesabim.php' : 'giris.php'); ?>" class="flex flex-col items-center gap-1 p-2 text-zinc-600">
                <span class="material-symbols-outlined text-xl">person</span>
                <span class="text-[10px]"><?php echo isLoggedIn() ? 'Hesabım' : 'Giriş'; ?></span>
            </a>
        </div>
    </nav>
    
    <!-- Scripts -->
    <script>
        // Mobil menü toggle
        document.addEventListener('DOMContentLoaded', function() {
            // Flash mesajı otomatik kapat
            const flashMessage = document.querySelector('.animate-fade-in');
            if (flashMessage) {
                setTimeout(() => {
                    flashMessage.style.opacity = '0';
                    flashMessage.style.transform = 'translateY(-10px)';
                    setTimeout(() => flashMessage.remove(), 300);
                }, 3000);
            }
            
            // Arama önerileri
            const searchInput = document.querySelector('input[name="q"]');
            if (searchInput) {
                searchInput.addEventListener('focus', function() {
                    this.parentElement.classList.add('ring-2', 'ring-primary/20');
                });
                searchInput.addEventListener('blur', function() {
                    this.parentElement.classList.remove('ring-2', 'ring-primary/20');
                });
            }
        });
        
        // Sepete ekle fonksiyonu
        function addToCartAjax(productId, quantity = 1) {
            fetch('<?php echo SITE_URL; ?>ajax/sepet-ekle.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId + '&quantity=' + quantity + '&csrf_token=<?php echo generateCSRFToken(); ?>'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Sepet sayısını güncelle
                    const cartBadge = document.querySelector('a[href="<?php echo SITE_URL; ?>sepetim.php"] span.absolute');
                    if (cartBadge) {
                        cartBadge.textContent = data.cart_count;
                        cartBadge.classList.remove('hidden');
                    }
                    
                    // Başarı mesajı göster
                    showNotification('Ürün sepete eklendi', 'success');
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Bir hata oluştu', 'error');
            });
        }
        
        // Favorilere ekle fonksiyonu
        function toggleFavoriteAjax(productId) {
            <?php if (!isLoggedIn()): ?>
                window.location.href = '<?php echo SITE_URL; ?>giris.php?redirect=' + encodeURIComponent(window.location.href);
                return;
            <?php endif; ?>
            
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
                    const message = data.action === 'added' ? 'Favorilere eklendi' : 'Favorilerden çıkarıldı';
                    showNotification(message, 'success');
                    
                    // İkonu güncelle
                    const favBtn = document.querySelector('[data-favorite="' + productId + '"]');
                    if (favBtn) {
                        favBtn.classList.toggle('text-primary', data.action === 'added');
                        favBtn.classList.toggle('text-secondary', data.action === 'removed');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Bir hata oluştu', 'error');
            });
        }
        
        // Bildirim göster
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
