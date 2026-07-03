<article class="product-card">
    <div class="product-ribbon"><?php echo e($product->category->name ?? 'Produk'); ?></div>
    <a href="<?php echo e(route('store.products.show', $product)); ?>" class="product-image">
        <?php if($product->image_url): ?>
            <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>">
        <?php else: ?>
            <span class="product-placeholder">🛍️</span>
        <?php endif; ?>
    </a>
    <div class="product-body">
        <div class="product-title"><a href="<?php echo e(route('store.products.show', $product)); ?>"><?php echo e($product->name); ?></a></div>
        <div class="product-meta">
            <span>Stok <?php echo e($product->stock); ?></span>
            <span>Siap dikirim</span>
        </div>
        <div class="price">Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></div>
        <div class="old-note">Dikemas rapi dari toko</div>
        <div style="margin-top:13px">
            <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->isBuyer()): ?>
                    <form method="POST" action="<?php echo e(route('cart.add', $product)); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="quantity" value="1">
                        <button class="btn btn-primary" type="submit" <?php echo e($product->stock < 1 ? 'disabled' : ''); ?>>+ Keranjang</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-outline" href="<?php echo e(route('store.products.show', $product)); ?>">Lihat Produk</a>
                <?php endif; ?>
            <?php else: ?>
                <a class="btn btn-primary" href="<?php echo e(route('login')); ?>">Login untuk Beli</a>
            <?php endif; ?>
        </div>
    </div>
</article>
<?php /**PATH C:\xampp\htdocs\marketplace\resources\views/store/partials/product-card.blade.php ENDPATH**/ ?>