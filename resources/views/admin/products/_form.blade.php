<div class="grid grid-2">
    <div class="form-group"><label class="label">Nama Produk</label><input class="form-control" name="name" value="{{ old('name', $product->name ?? '') }}" required></div>
    <div class="form-group"><label class="label">Kategori</label>
        <select class="form-control" name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    @isset($suppliers)
        <div class="form-group"><label class="label">Supplier</label>
            <select class="form-control" name="supplier_id">
                <option value="">Pilih Supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(old('supplier_id', $product->supplier_id ?? '') == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>
    @endisset
    <div class="form-group"><label class="label">Harga</label><input class="form-control" type="number" name="price" min="0" step="100" value="{{ old('price', $product->price ?? '') }}" required></div>
    <div class="form-group"><label class="label">Stok</label><input class="form-control" type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? '') }}" required></div>
</div>
<div class="form-group"><label class="label">URL Gambar Produk</label><input class="form-control" type="url" name="image_url" value="{{ old('image_url', $product->image_url ?? '') }}" placeholder="https://..."></div>
<div class="form-group"><label class="label">Deskripsi Produk</label><textarea class="form-control" name="description" rows="5" required>{{ old('description', $product->description ?? '') }}</textarea></div>
<label style="display:flex;gap:9px;align-items:center;margin-bottom:16px;font-weight:850"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> Produk aktif dan tampil di toko pembeli</label>
<div class="actions"><button class="btn btn-primary" type="submit">Simpan Produk</button><a class="btn btn-outline" href="{{ route('admin.products.index') }}">Batal</a></div>
