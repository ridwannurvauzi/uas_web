<?php $__env->startSection('title', 'Daftar Produk'); ?>
<?php $__env->startSection('page_title', 'Daftar Produk'); ?>

<?php $__env->startSection('content'); ?>
    <div class="legacy-card">
        <div class="legacy-card-toolbar multi-left">
            <div class="toolbar-buttons">
                <button type="button" class="btn btn-success btn-sm" data-modal-target="#product-create-modal"><i class="fa-solid fa-circle-plus"></i> Tambah</button>
                <form id="bulk-delete-form" method="POST" action="<?php echo e(route('admin.products.bulk-destroy')); ?>" style="display:inline-flex;">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Hapus</button>
                </form>
                <button type="button" class="btn btn-info btn-sm" id="barcode-button"><i class="fa-solid fa-barcode"></i> Cetak Barcode</button>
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
                        <th style="width: 45px;"><input type="checkbox" id="check-all-products"></th>
                        <th style="width: 70px;">No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Merk</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Diskon</th>
                        <th>Stok</th>
                        <th style="width: 150px;"><i class="fa-solid fa-gear"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><input type="checkbox" class="product-checkbox" name="ids[]" value="<?php echo e($product->id); ?>" form="bulk-delete-form"></td>
                            <td><?php echo e($products->firstItem() + $index); ?></td>
                            <td><?php echo e($product->code ?: '-'); ?></td>
                            <td><?php echo e($product->name); ?></td>
                            <td><?php echo e($product->category->name ?? '-'); ?></td>
                            <td><?php echo e($product->brand ?: '-'); ?></td>
                            <td>Rp<?php echo e(number_format((float) $product->purchase_price, 0, ',', '.')); ?></td>
                            <td>Rp<?php echo e(number_format((float) $product->price, 0, ',', '.')); ?></td>
                            <td><?php echo e(rtrim(rtrim(number_format((float) $product->discount, 2, ',', '.'), '0'), ',')); ?>%</td>
                            <td><?php echo e($product->stock); ?></td>
                            <td>
                                <div class="row-actions">
                                    <a href="<?php echo e(route('admin.products.index', ['edit' => $product->id])); ?>" class="btn btn-info btn-xs">Edit</a>
                                    <form method="POST" action="<?php echo e(route('admin.products.destroy', $product)); ?>" onsubmit="return confirm('Hapus produk ini?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-danger btn-xs" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="11" class="legacy-empty">No data available in table</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="legacy-pagination-bar">
            <div>Showing <?php echo e($products->firstItem() ?? 0); ?> to <?php echo e($products->lastItem() ?? 0); ?> of <?php echo e($products->total()); ?> entries</div>
            <div><?php echo e($products->links()); ?></div>
        </div>
    </div>

    <div class="legacy-modal-backdrop" id="product-create-modal">
        <div class="legacy-modal large">
            <div class="legacy-modal-header">
                <h3>Tambah Produk</h3>
                <button type="button" data-modal-close>&times;</button>
            </div>
            <form method="POST" action="<?php echo e(route('admin.products.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="legacy-modal-body form-grid">
                    <div class="legacy-form-row horizontal"><label>Nama</label><input type="text" name="name" value="<?php echo e(old('name')); ?>" required></div>
                    <div class="legacy-form-row horizontal"><label>Kategori</label>
                        <select name="category_id" required>
                            <option value="">Pilih Kategori</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php if(old('category_id') == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="legacy-form-row horizontal"><label>Merk</label><input type="text" name="brand" value="<?php echo e(old('brand')); ?>"></div>
                    <div class="legacy-form-row horizontal"><label>Harga Beli</label><input type="number" step="0.01" min="0" name="purchase_price" value="<?php echo e(old('purchase_price', 0)); ?>" required></div>
                    <div class="legacy-form-row horizontal"><label>Harga Jual</label><input type="number" step="0.01" min="0" name="price" value="<?php echo e(old('price', 0)); ?>" required></div>
                    <div class="legacy-form-row horizontal"><label>Diskon</label><input type="number" step="0.01" min="0" max="100" name="discount" value="<?php echo e(old('discount', 0)); ?>" required></div>
                    <div class="legacy-form-row horizontal"><label>Stok</label><input type="number" min="0" name="stock" value="<?php echo e(old('stock', 0)); ?>" required></div>
                    <div class="legacy-form-row horizontal"><label>Deskripsi</label><textarea name="description"><?php echo e(old('description')); ?></textarea></div>
                    <div class="legacy-form-row horizontal"><label>URL Gambar</label><input type="url" name="image_url" value="<?php echo e(old('image_url')); ?>"></div>
                </div>
                <div class="legacy-modal-footer">
                    <button type="submit" class="btn btn-info"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
                    <button type="button" class="btn btn-warning" data-modal-close><i class="fa-solid fa-circle-xmark"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>

    <?php if($editProduct): ?>
        <div class="legacy-modal-backdrop show" id="product-edit-modal">
            <div class="legacy-modal large">
                <div class="legacy-modal-header">
                    <h3>Edit Produk</h3>
                    <a href="<?php echo e(route('admin.products.index')); ?>" class="legacy-close-link">&times;</a>
                </div>
                <form method="POST" action="<?php echo e(route('admin.products.update', $editProduct)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <div class="legacy-modal-body form-grid">
                        <div class="legacy-form-row horizontal"><label>Nama</label><input type="text" name="name" value="<?php echo e(old('name', $editProduct->name)); ?>" required></div>
                        <div class="legacy-form-row horizontal"><label>Kategori</label>
                            <select name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>" <?php if(old('category_id', $editProduct->category_id) == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="legacy-form-row horizontal"><label>Merk</label><input type="text" name="brand" value="<?php echo e(old('brand', $editProduct->brand)); ?>"></div>
                        <div class="legacy-form-row horizontal"><label>Harga Beli</label><input type="number" step="0.01" min="0" name="purchase_price" value="<?php echo e(old('purchase_price', $editProduct->purchase_price)); ?>" required></div>
                        <div class="legacy-form-row horizontal"><label>Harga Jual</label><input type="number" step="0.01" min="0" name="price" value="<?php echo e(old('price', $editProduct->price)); ?>" required></div>
                        <div class="legacy-form-row horizontal"><label>Diskon</label><input type="number" step="0.01" min="0" max="100" name="discount" value="<?php echo e(old('discount', $editProduct->discount)); ?>" required></div>
                        <div class="legacy-form-row horizontal"><label>Stok</label><input type="number" min="0" name="stock" value="<?php echo e(old('stock', $editProduct->stock)); ?>" required></div>
                        <div class="legacy-form-row horizontal"><label>Deskripsi</label><textarea name="description"><?php echo e(old('description', $editProduct->description)); ?></textarea></div>
                        <div class="legacy-form-row horizontal"><label>URL Gambar</label><input type="url" name="image_url" value="<?php echo e(old('image_url', $editProduct->image_url)); ?>"></div>
                    </div>
                    <div class="legacy-modal-footer">
                        <button type="submit" class="btn btn-info"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
                        <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-warning"><i class="fa-solid fa-circle-xmark"></i> Batal</a>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <?php if($errors->any()): ?>
        <script>document.addEventListener('DOMContentLoaded', function(){ const modal = document.querySelector('#product-create-modal'); if(modal) modal.classList.add('show'); });</script>
    <?php endif; ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\marketplace\resources\views/admin/products/index.blade.php ENDPATH**/ ?>