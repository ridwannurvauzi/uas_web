<?php $__env->startSection('title', 'Dashboard Admin'); ?>
<?php $__env->startSection('page_title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid grid-4">
        <div class="stat-card admin-stat"><div class="muted">Total Produk</div><div class="stat-value"><?php echo e($stats['products']); ?></div></div>
        <div class="stat-card admin-stat purple"><div class="muted">Total Pembeli</div><div class="stat-value"><?php echo e($stats['buyers']); ?></div></div>
        <div class="stat-card admin-stat orange"><div class="muted">Total Pesanan</div><div class="stat-value"><?php echo e($stats['orders']); ?></div></div>
        <div class="stat-card admin-stat green"><div class="muted">Pendapatan</div><div class="stat-value" style="font-size:23px">Rp<?php echo e(number_format($stats['revenue'], 0, ',', '.')); ?></div></div>
    </div>

    <div class="admin-dashboard-grid">
        <div class="admin-card">
            <div class="admin-card-title">
                <div>
                    <h2>Pesanan Terbaru</h2>
                    <span class="muted">Order masuk yang perlu dipantau admin</span>
                </div>
                <a class="btn btn-outline" href="<?php echo e(route('admin.orders.index')); ?>">Semua</a>
            </div>
            <div class="admin-table-wrap" style="box-shadow:none;border-radius:16px">
                <table class="admin-table">
                    <thead><tr><th>No</th><th>Pembeli</th><th>Status</th><th>Total</th><th></th></tr></thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $latestOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><strong><?php echo e($order->order_number); ?></strong></td>
                                <td><?php echo e($order->buyer_name); ?></td>
                                <td><span class="badge badge-<?php echo e($order->status); ?>"><?php echo e($order->statusLabel()); ?></span></td>
                                <td>Rp<?php echo e(number_format($order->grand_total, 0, ',', '.')); ?></td>
                                <td><a class="btn btn-outline" href="<?php echo e(route('admin.orders.show', $order)); ?>">Detail</a></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5">Belum ada pesanan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="admin-card">
            <div class="admin-card-title">
                <div>
                    <h2>Stok Menipis</h2>
                    <span class="muted">Produk dengan stok 5 atau kurang</span>
                </div>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e5e7eb;padding:12px 0;gap:12px">
                    <div class="mini-product">
                        <div class="mini-thumb">
                            <?php if($product->image_url): ?>
                                <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>">
                            <?php else: ?>
                                📦
                            <?php endif; ?>
                        </div>
                        <strong><?php echo e($product->name); ?></strong>
                    </div>
                    <span class="badge badge-cancelled"><?php echo e($product->stock); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="muted">Tidak ada produk stok menipis.</p>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\marketplace\resources\views/admin/dashboard/index.blade.php ENDPATH**/ ?>