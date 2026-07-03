<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Mall Eun'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/marketplace.css')); ?>">
</head>
<body class="store-body">
    <?php ($cartCount = array_sum(session('cart', []))); ?>
    <div class="market-strip">
        <div class="container market-strip-inner">
            <div>Belanja kebutuhan harian dengan proses checkout yang ringkas.</div>
            <div class="actions">
                <a href="<?php echo e(route('store.home')); ?>">Beranda</a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>">Masuk Admin</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('buyer.dashboard')); ?>">Dashboard Pembeli</a>
                        <a href="<?php echo e(route('buyer.orders.index')); ?>">Pesanan Saya</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>">Login</a>
                    <a href="<?php echo e(route('register')); ?>">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <header class="market-header">
        <div class="container market-header-inner">
            <a class="market-brand" href="<?php echo e(route('store.home')); ?>">
                <span class="market-brand-mark">ME</span>
                <span>Mall Eun</span>
            </a>

            <form class="market-search" action="<?php echo e(route('store.home')); ?>" method="GET">
                <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari produk favorit, contoh: keyboard, kaos, kopi...">
                <button type="submit">Cari</button>
            </form>

            <div class="market-actions">
                <?php if(auth()->guard()->check()): ?>
                    <span class="market-pill"><?php echo e(auth()->user()->name); ?></span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="market-pill" type="submit">Logout</button>
                    </form>
                <?php else: ?>
                    <a class="market-pill" href="<?php echo e(route('login')); ?>">Masuk</a>
                <?php endif; ?>

                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isBuyer()): ?>
                        <a class="market-cart" href="<?php echo e(route('cart.index')); ?>">Keranjang <span class="cart-count"><?php echo e($cartCount); ?></span></a>
                    <?php endif; ?>
                <?php else: ?>
                    <a class="market-cart" href="<?php echo e(route('login')); ?>">Keranjang <span class="cart-count">0</span></a>
                <?php endif; ?>
            </div>
        </div>
        <div class="market-nav">
            <div class="container market-nav-inner">
                <a href="<?php echo e(route('store.home')); ?>#produk">Produk Pilihan</a>
                <a href="<?php echo e(route('store.home')); ?>#kategori">Kategori</a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isBuyer()): ?>
                        <a href="<?php echo e(route('cart.index')); ?>">Keranjang Belanja</a>
                        <a href="<?php echo e(route('buyer.orders.index')); ?>">Riwayat Pesanan</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('register')); ?>">Daftar Pembeli</a>
                <?php endif; ?>
                <span>Pembayaran COD, transfer, dan e-wallet</span>
            </div>
        </div>
    </header>

    <main class="container market-main">
        <?php echo $__env->make('layouts.partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="store-footer">
        <div class="container store-footer-grid">
            <div><strong>Mall Eun</strong><br>Katalog belanja sederhana untuk produk harian pilihan.</div>
            <div>Kelola produk, pesanan, pembayaran, dan struk dalam satu sistem.</div>
        </div>
    </footer>
    <script src="<?php echo e(asset('js/mall-eun.js')); ?>" defer></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\marketplace\resources\views/layouts/store.blade.php ENDPATH**/ ?>