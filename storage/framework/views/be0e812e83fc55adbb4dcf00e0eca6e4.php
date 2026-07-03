<?php $__env->startSection('title', $product->name.' - Mall Eun'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card product-detail-grid">
        <div>
            <div class="product-image" style="border-radius:22px">
                <?php if($product->image_url): ?>
                    <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>">
                <?php else: ?>
                    <span class="product-placeholder">🛍️</span>
                <?php endif; ?>
            </div>
            <div class="hero-metrics" style="margin-top:14px">
                <div class="hero-metric"><strong>COD</strong><span class="muted">Tersedia</span></div>
                <div class="hero-metric"><strong><?php echo e($product->stock); ?></strong><span class="muted">Stok</span></div>
            </div>
        </div>
        <div>
            <div class="badge badge-pending"><?php echo e($product->category->name ?? '-'); ?></div>
            <h1 style="font-size:36px;margin:15px 0 9px;letter-spacing:-.8px"><?php echo e($product->name); ?></h1>
            <div class="price" style="font-size:34px">Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></div>
            <p class="muted">Produk masih tersedia dan bisa langsung dimasukkan ke keranjang.</p>
            <p style="line-height:1.78"><?php echo e($product->description); ?></p>
            <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->isBuyer()): ?>
                    <form method="POST" action="<?php echo e(route('cart.add', $product)); ?>" class="qty-inline" style="margin-top:20px;flex-wrap:wrap">
                        <?php echo csrf_field(); ?>
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo e(max($product->stock, 1)); ?>">
                        <button class="btn btn-primary" type="submit" <?php echo e($product->stock < 1 ? 'disabled' : ''); ?>>Masukkan Keranjang</button>
                        <a class="btn btn-outline" href="<?php echo e(route('cart.index')); ?>">Lihat Keranjang</a>
                    </form>
                <?php else: ?>
                    <a class="btn btn-dark" href="<?php echo e(route('admin.products.edit', $product)); ?>">Edit di Admin</a>
                <?php endif; ?>
            <?php else: ?>
                <div class="actions" style="margin-top:20px">
                    <a class="btn btn-primary" href="<?php echo e(route('login')); ?>">Login untuk Membeli</a>
                    <a class="btn btn-light" href="<?php echo e(route('register')); ?>">Daftar Akun</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\marketplace\resources\views/store/show.blade.php ENDPATH**/ ?>