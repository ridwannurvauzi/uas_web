<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Admin Mall Eun'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/marketplace.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="legacy-admin-body">
    <div class="legacy-admin-shell">
        <aside class="legacy-sidebar">
            <div class="legacy-logo">Mall Eun</div>
            <div class="legacy-profile">
                <div class="legacy-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></div>
                <div>
                    <div class="legacy-profile-name"><?php echo e(auth()->user()->name); ?></div>
                    <div class="legacy-online"><span></span> Online</div>
                </div>
            </div>

            <nav class="legacy-nav">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-gauge"></i> Dashboard
                </a>

                <div class="legacy-menu-group <?php echo e(request()->routeIs('admin.categories.*') || request()->routeIs('admin.products.*') || request()->routeIs('admin.services.*') ? 'open' : ''); ?>">
                    <button type="button" class="legacy-menu-toggle">
                        <span><i class="fa-solid fa-cubes"></i> MASTER</span>
                        <i class="fa-solid fa-angle-down arrow"></i>
                    </button>
                    <div class="legacy-submenu">
                        <a href="<?php echo e(route('admin.categories.index')); ?>" class="<?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>"><i class="fa-solid fa-tags"></i> Kategori</a>
                        <a href="<?php echo e(route('admin.services.index')); ?>" class="<?php echo e(request()->routeIs('admin.services.*') ? 'active' : ''); ?>"><i class="fa-solid fa-briefcase"></i> Jasa</a>
                        <a href="<?php echo e(route('admin.products.index')); ?>" class="<?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>"><i class="fa-solid fa-box"></i> Produk</a>
                    </div>
                </div>

                <a href="<?php echo e(route('admin.orders.index')); ?>" class="<?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-receipt"></i> Pesanan
                </a>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="<?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-users"></i> Pengguna
                </a>
                <a href="<?php echo e(route('store.home')); ?>"><i class="fa-solid fa-store"></i> Lihat Toko</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="legacy-logout" type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                </form>
            </nav>
        </aside>

        <div class="legacy-main-wrap">
            <header class="legacy-topbar">
                <button type="button" class="legacy-sidebar-button"><i class="fa-solid fa-bars"></i></button>
                <div class="legacy-topbar-right">
                    <div class="legacy-user-info">
                        <div class="legacy-avatar small"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></div>
                        <span><?php echo e(auth()->user()->name); ?></span>
                    </div>
                    <i class="fa-solid fa-gear"></i>
                </div>
            </header>

            <main class="legacy-content">
                <div class="legacy-page-header">
                    <div>
                        <h1><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></h1>
                    </div>
                    <div class="legacy-breadcrumb">
                        <i class="fa-solid fa-gauge-high"></i>
                        <span>Home</span>
                        <span>&gt;</span>
                        <span><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></span>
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