<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Admin Marketplace'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/marketplace.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="classic-admin-body">
    <div class="classic-admin-wrapper">
        <aside class="classic-sidebar">
            <div class="classic-brand">
                <span class="classic-brand-logo"><i class="fa-solid fa-cart-shopping"></i></span>
                <span>Marketplace</span>
            </div>

            <div class="classic-user-panel">
                <div class="classic-user-avatar"><?php echo e(strtoupper(substr(auth()->user()->name ?? 'A', 0, 1))); ?></div>
                <div>
                    <div class="classic-user-name"><?php echo e(auth()->user()->name ?? 'Admin'); ?></div>
                    <div class="classic-user-status"><span></span> Online</div>
                </div>
            </div>

            <nav class="classic-menu">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-gauge-high"></i> <span>Dashboard</span>
                </a>

                <a href="<?php echo e(route('admin.categories.index')); ?>" class="<?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-layer-group"></i> <span>Kategori</span>
                </a>
                <a href="<?php echo e(route('admin.products.index')); ?>" class="<?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-box-open"></i> <span>Produk</span>
                </a>
                <a href="<?php echo e(route('admin.suppliers.index')); ?>" class="<?php echo e(request()->routeIs('admin.suppliers.*') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-truck-field"></i> <span>Supplier</span>
                </a>

                <a href="<?php echo e(route('admin.orders.index')); ?>" class="<?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-receipt"></i> <span>Transaksi</span>
                </a>

                <a href="<?php echo e(route('admin.users.index')); ?>" class="<?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-users"></i> <span>Pengguna</span>
                </a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span></button>
                </form>
            </nav>
        </aside>

        <div class="classic-main">
            <header class="classic-topbar">
                <button type="button" class="classic-toggle"><i class="fa-solid fa-bars"></i></button>
                <div class="classic-topbar-title">Aplikasi Penjualan Produk</div>
                <div class="classic-topbar-right">
                    <span><?php echo e(auth()->user()->name ?? 'Admin'); ?></span>
                    <i class="fa-solid fa-user-circle"></i>
                </div>
            </header>

            <main class="classic-content">
                <div class="classic-page-heading">
                    <div>
                        <h1><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></h1>
                        <p><?php echo $__env->yieldContent('page_subtitle', 'Ringkasan data aplikasi penjualan produk'); ?></p>
                    </div>
                    <div class="classic-breadcrumb">
                        <i class="fa-solid fa-home"></i> Home <span>/</span> <?php echo $__env->yieldContent('page_title', 'Dashboard'); ?>
                    </div>
                </div>

                <?php echo $__env->make('layouts.partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script>window.mallEunConfig = { barcodeUrl: '<?php echo e(route('admin.products.barcode')); ?>' };</script>
    <script src="<?php echo e(asset('js/mall-eun.js')); ?>" defer></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\marketplace\resources\views/layouts/admin.blade.php ENDPATH**/ ?>