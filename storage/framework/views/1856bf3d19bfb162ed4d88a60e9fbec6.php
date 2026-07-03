<?php $__env->startSection('title', 'Kelola Pesanan'); ?>
<?php $__env->startSection('page_title', 'Kelola Pesanan'); ?>

<?php $__env->startSection('content'); ?>
    <div class="admin-toolbar">
        <form method="GET" class="admin-search admin-filter-wide">
            <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nomor pesanan atau nama pembeli...">
            <select class="form-control" name="status" style="max-width:210px;border:0;background:#f8fafc">
                <option value="">Semua Status</option>
                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e(ucfirst($status)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button>Filter</button>
        </form>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>No Pesanan</th><th>Pembeli</th><th>Status</th><th>Item</th><th>Total</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong><?php echo e($order->order_number); ?></strong></td>
                        <td><?php echo e($order->buyer_name); ?><br><span class="muted"><?php echo e($order->buyer_phone); ?></span></td>
                        <td><span class="badge badge-<?php echo e($order->status); ?>"><?php echo e($order->statusLabel()); ?></span></td>
                        <td><?php echo e($order->items_count); ?></td>
                        <td>Rp<?php echo e(number_format($order->grand_total, 0, ',', '.')); ?></td>
                        <td><?php echo e($order->created_at->format('d M Y H:i')); ?></td>
                        <td><a class="btn btn-outline" href="<?php echo e(route('admin.orders.show', $order)); ?>">Kelola</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7">Belum ada pesanan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div style="margin-top:18px"><?php echo e($orders->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\marketplace\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>