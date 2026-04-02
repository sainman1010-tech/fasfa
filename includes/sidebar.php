        <!-- Side Navigation Bar -->
        <aside class="hidden lg:flex flex-col gap-2 p-4 pt-10 h-[calc(100vh-64px)] w-64 bg-zinc-50 sticky top-16 overflow-y-auto custom-scrollbar">
            <div class="mb-6 px-2">
                <h2 class="text-zinc-900 font-bold text-lg">Kategoriler</h2>
                <p class="text-zinc-500 text-xs">Alışverişe Başla</p>
            </div>
            
            <nav class="space-y-1">
                <?php foreach ($categories as $category): ?>
                    <?php 
                    $is_active = isset($current_category) && ($current_category == $category['id'] || $current_category == $category['slug']);
                    $category_url = SITE_URL . 'kategori.php?slug=' . $category['slug'];
                    ?>
                    <div class="group">
                        <a href="<?php echo $category_url; ?>" 
                           class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all duration-300 <?php echo $is_active ? 'bg-white text-orange-600 font-bold shadow-sm' : 'text-zinc-500 hover:bg-zinc-200/50'; ?>">
                            <span class="material-symbols-outlined"><?php echo $category['icon'] ?: 'category'; ?></span>
                            <span class="text-sm"><?php echo e($category['name']); ?></span>
                        </a>
                        
                        <?php if (!empty($category['children'])): ?>
                            <div class="ml-8 mt-1 space-y-1 <?php echo $is_active ? 'block' : 'hidden group-hover:block'; ?>">
                                <?php foreach ($category['children'] as $child): ?>
                                    <?php 
                                    $is_child_active = isset($current_category) && ($current_category == $child['id'] || $current_category == $child['slug']);
                                    $child_url = SITE_URL . 'kategori.php?slug=' . $child['slug'];
                                    ?>
                                    <a href="<?php echo $child_url; ?>" 
                                       class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo $is_child_active ? 'text-orange-600 font-medium bg-orange-50' : 'text-zinc-400 hover:text-zinc-600 hover:bg-zinc-100'; ?>">
                                        <?php echo e($child['name']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </nav>
            
            <!-- Hızlı Erişim -->
            <div class="mt-8 pt-6 border-t border-zinc-200">
                <h3 class="text-xs font-bold text-zinc-400 uppercase tracking-wider mb-4 px-2">Hızlı Erişim</h3>
                <nav class="space-y-1">
                    <a href="<?php echo SITE_URL; ?>super-firsatlar.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-zinc-500 hover:bg-zinc-200/50 transition-all text-sm">
                        <span class="material-symbols-outlined text-orange-500">bolt</span>
                        Süper Fırsat
                    </a>
                    <a href="<?php echo SITE_URL; ?>hepsiexpress.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-zinc-500 hover:bg-zinc-200/50 transition-all text-sm">
                        <span class="material-symbols-outlined text-green-500">local_shipping</span>
                        Hepsiburada Market
                    </a>
                    <a href="<?php echo SITE_URL; ?>premium.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-zinc-500 hover:bg-zinc-200/50 transition-all text-sm">
                        <span class="material-symbols-outlined text-amber-500">diamond</span>
                        Premium'a Geç
                    </a>
                    <a href="<?php echo SITE_URL; ?>kuponlarim.php" class="flex items-center gap-3 px-3 py-2 rounded-xl text-zinc-500 hover:bg-zinc-200/50 transition-all text-sm">
                        <span class="material-symbols-outlined text-purple-500">loyalty</span>
                        Kuponlarım
                    </a>
                </nav>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="flex-1 p-6 space-y-12">
            <?php echo showFlashMessage(); ?>
