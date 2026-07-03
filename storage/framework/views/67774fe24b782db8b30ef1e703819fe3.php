<?php $__env->startSection('title', 'Data Pembeli'); ?>
<?php $__env->startSection('page_title', 'Data Pembeli'); ?>

<?php $__env->startSection('content'); ?>
    <div class="admin-toolbar">
        <form method="GET" class="admin-search">
            <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama atau email pembeli...">
            <button>Cari</button>
        </form>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Alamat</th><th>Daftar</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong><?php echo e($user->name); ?></strong></td>
                        <td><?php echo e($user->email); ?></td>
                        <td><?php echo e($user->phone ?? '-'); ?></td>
                        <td><?php echo e($user->address ?? '-'); ?></td>
                        <td><?php echo e($user->created_at->format('d M Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5">Belum ada pembeli.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div style="margin-top:18px"><?php echo e($users->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\marketplace\resources\views/admin/users/index.blade.php ENDPATH**/ ?>