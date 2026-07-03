<?php $__env->startSection('title', 'Daftar Kategori'); ?>
<?php $__env->startSection('page_title', 'Daftar Kategori'); ?>

<?php $__env->startSection('content'); ?>
    <div class="legacy-card">
        <div class="legacy-card-toolbar">
            <div>
                <button type="button" class="btn btn-success btn-sm" data-modal-target="#category-create-modal"><i class="fa-solid fa-circle-plus"></i> Tambah</button>
            </div>
            <form method="GET" class="legacy-search-form">
                <label>Search:</label>
                <input type="text" name="q" value="<?php echo e(request('q')); ?>">
            </form>
        </div>

        <div class="legacy-table-top">
            <div>Show
                <select>
                    <option>10</option>
                </select>
                entries
            </div>
        </div>

        <div class="legacy-table-wrap">
            <table class="legacy-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">No</th>
                        <th>Kategori</th>
                        <th style="width: 140px;">Produk</th>
                        <th style="width: 160px;"><i class="fa-solid fa-gear"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($categories->firstItem() + $index); ?></td>
                            <td><?php echo e($category->name); ?></td>
                            <td><?php echo e($category->products_count); ?></td>
                            <td>
                                <div class="row-actions">
                                    <a href="<?php echo e(route('admin.categories.index', ['edit' => $category->id])); ?>" class="btn btn-info btn-xs">Edit</a>
                                    <form method="POST" action="<?php echo e(route('admin.categories.destroy', $category)); ?>" onsubmit="return confirm('Hapus kategori ini?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-danger btn-xs" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="legacy-empty">No data available in table</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="legacy-pagination-bar">
            <div>Showing <?php echo e($categories->firstItem() ?? 0); ?> to <?php echo e($categories->lastItem() ?? 0); ?> of <?php echo e($categories->total()); ?> entries</div>
            <div><?php echo e($categories->links()); ?></div>
        </div>
    </div>

    <div class="legacy-modal-backdrop" id="category-create-modal">
        <div class="legacy-modal">
            <div class="legacy-modal-header">
                <h3>Tambah Kategori</h3>
                <button type="button" data-modal-close>&times;</button>
            </div>
            <form method="POST" action="<?php echo e(route('admin.categories.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="legacy-modal-body">
                    <div class="legacy-form-row horizontal">
                        <label>Kategori</label>
                        <input type="text" name="name" value="<?php echo e(old('name')); ?>" required>
                    </div>
                </div>
                <div class="legacy-modal-footer">
                    <button type="submit" class="btn btn-info"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
                    <button type="button" class="btn btn-warning" data-modal-close><i class="fa-solid fa-circle-xmark"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>

    <?php if($editCategory): ?>
        <div class="legacy-modal-backdrop show" id="category-edit-modal">
            <div class="legacy-modal">
                <div class="legacy-modal-header">
                    <h3>Edit Kategori</h3>
                    <a href="<?php echo e(route('admin.categories.index')); ?>" class="legacy-close-link">&times;</a>
                </div>
                <form method="POST" action="<?php echo e(route('admin.categories.update', $editCategory)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <div class="legacy-modal-body">
                        <div class="legacy-form-row horizontal">
                            <label>Kategori</label>
                            <input type="text" name="name" value="<?php echo e(old('name', $editCategory->name)); ?>" required>
                        </div>
                    </div>
                    <div class="legacy-modal-footer">
                        <button type="submit" class="btn btn-info"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
                        <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn btn-warning"><i class="fa-solid fa-circle-xmark"></i> Batal</a>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <?php if($errors->any()): ?>
        <script>document.addEventListener('DOMContentLoaded', function(){ const modal = document.querySelector('#category-create-modal'); if(modal) modal.classList.add('show'); });</script>
    <?php endif; ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\marketplace\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>