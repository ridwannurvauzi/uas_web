<?php $__env->startSection('title', 'Mall Eun - Belanja Online Sederhana'); ?>

<?php $__env->startSection('content'); ?>
    <section class="market-hero">
        <div class="market-hero-main">
            <div class="hero-eyebrow">Pilihan harian Mall Eun</div>
            <h1>Cari barang harian tanpa alur yang ribet.</h1>
            <p>Pilih produk, masukkan ke keranjang, lalu selesaikan pesanan dengan alamat dan metode pembayaran yang jelas. Toko bisa memantau stok dan pesanan dari panel admin.</p>
            <div class="actions">
                <a class="btn btn-primary" href="#produk">Mulai Belanja</a>
                <?php if(auth()->guard()->guest()): ?>
                    <a class="btn btn-light" href="<?php echo e(route('register')); ?>">Daftar Pembeli</a>
                <?php endif; ?>
            </div>
            <div class="hero-metrics">
                <div class="hero-metric"><strong><?php echo e($products->total()); ?></strong><span class="muted">Produk aktif</span></div>
                <div class="hero-metric"><strong><?php echo e($categories->count()); ?></strong><span class="muted">Kategori</span></div>
                <div class="hero-metric"><strong>3</strong><span class="muted">Metode bayar</span></div>
            </div>
        </div>
        <div class="market-promo-stack">
            <div class="promo-card orange">
                <strong>Checkout Lebih Tenang</strong>
                <span>Subtotal, ongkir, alamat, dan catatan pesanan ditampilkan terpisah agar mudah dicek sebelum pesanan dibuat.</span>
            </div>
            <div class="promo-card dark">
                <strong>Stok Lebih Terkontrol</strong>
                <span>Produk, kategori, dan status pesanan bisa dipantau dari panel toko tanpa bercampur dengan halaman pembeli.</span>
            </div>
        </div>
    </section>

    <div id="kategori" class="section-title">
        <div>
            <h2>Kategori Produk</h2>
            <span class="muted">Cari produk berdasarkan kebutuhan</span>
        </div>
        <span class="muted">Filter katalog</span>
    </div>
    <div class="category-row">
        <a class="category-chip <?php echo e(request('category') ? '' : 'active'); ?>" href="<?php echo e(route('store.home')); ?>">Semua Produk</a>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a class="category-chip <?php echo e(request('category') === $category->slug ? 'active' : ''); ?>" href="<?php echo e(route('store.home', ['category' => $category->slug])); ?>"><?php echo e($category->name); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div id="produk" class="section-title">
        <div>
            <h2>Produk Pilihan</h2>
            <span class="muted">Barang yang sedang tersedia di toko</span>
        </div>
        <span class="badge badge-pending"><?php echo e($products->total()); ?> item tersedia</span>
    </div>

    <div class="grid grid-4">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('store.partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card" style="grid-column:1/-1">Produk tidak ditemukan.</div>
        <?php endif; ?>
    </div>

    <div style="margin-top:20px"><?php echo e($products->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\marketplace\resources\views/store/home.blade.php ENDPATH**/ ?>