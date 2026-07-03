@extends('layouts.admin')

@section('title', 'Daftar Produk')
@section('page_title', 'Daftar Produk')

@section('content')
    <div class="legacy-card">
        <div class="legacy-card-toolbar multi-left">
            <div class="toolbar-buttons">
                <button type="button" class="btn btn-success btn-sm" data-modal-target="#product-create-modal"><i class="fa-solid fa-circle-plus"></i> Tambah</button>
                <form id="bulk-delete-form" method="POST" action="{{ route('admin.products.bulk-destroy') }}" style="display:inline-flex;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Hapus</button>
                </form>
                <button type="button" class="btn btn-info btn-sm" id="barcode-button"><i class="fa-solid fa-barcode"></i> Cetak Barcode</button>
            </div>
            <form method="GET" class="legacy-search-form">
                <label>Search:</label>
                <input type="text" name="q" value="{{ request('q') }}">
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
                        <th>Supplier</th>
                        <th>Merk</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Diskon</th>
                        <th>Stok</th>
                        <th style="width: 150px;"><i class="fa-solid fa-gear"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $index => $product)
                        <tr>
                            <td><input type="checkbox" class="product-checkbox" name="ids[]" value="{{ $product->id }}" form="bulk-delete-form"></td>
                            <td>{{ $products->firstItem() + $index }}</td>
                            <td>{{ $product->code ?: '-' }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>{{ $product->supplier->name ?? '-' }}</td>
                            <td>{{ $product->brand ?: '-' }}</td>
                            <td>Rp{{ number_format((float) $product->purchase_price, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format((float) $product->price, 0, ',', '.') }}</td>
                            <td>{{ rtrim(rtrim(number_format((float) $product->discount, 2, ',', '.'), '0'), ',') }}%</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('admin.products.index', ['edit' => $product->id]) }}" class="btn btn-info btn-xs">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-xs" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="12" class="legacy-empty">No data available in table</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="legacy-pagination-bar">
            <div>Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} entries</div>
            <div>{{ $products->links() }}</div>
        </div>
    </div>

    <div class="legacy-modal-backdrop" id="product-create-modal">
        <div class="legacy-modal large">
            <div class="legacy-modal-header">
                <h3>Tambah Produk</h3>
                <button type="button" data-modal-close>&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.products.store') }}">
                @csrf
                <div class="legacy-modal-body form-grid">
                    <div class="legacy-form-row horizontal"><label>Nama</label><input type="text" name="name" value="{{ old('name') }}" required></div>
                    <div class="legacy-form-row horizontal"><label>Kategori</label>
                        <select name="category_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="legacy-form-row horizontal"><label>Supplier</label>
                        <select name="supplier_id">
                            <option value="">Pilih Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="legacy-form-row horizontal"><label>Merk</label><input type="text" name="brand" value="{{ old('brand') }}"></div>
                    <div class="legacy-form-row horizontal"><label>Harga Beli</label><input type="number" step="0.01" min="0" name="purchase_price" value="{{ old('purchase_price', 0) }}" required></div>
                    <div class="legacy-form-row horizontal"><label>Harga Jual</label><input type="number" step="0.01" min="0" name="price" value="{{ old('price', 0) }}" required></div>
                    <div class="legacy-form-row horizontal"><label>Diskon</label><input type="number" step="0.01" min="0" max="100" name="discount" value="{{ old('discount', 0) }}" required></div>
                    <div class="legacy-form-row horizontal"><label>Stok</label><input type="number" min="0" name="stock" value="{{ old('stock', 0) }}" required></div>
                    <div class="legacy-form-row horizontal"><label>Deskripsi</label><textarea name="description">{{ old('description') }}</textarea></div>
                    <div class="legacy-form-row horizontal"><label>URL Gambar</label><input type="url" name="image_url" value="{{ old('image_url') }}"></div>
                </div>
                <div class="legacy-modal-footer">
                    <button type="submit" class="btn btn-info"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
                    <button type="button" class="btn btn-warning" data-modal-close><i class="fa-solid fa-circle-xmark"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>

    @if($editProduct)
        <div class="legacy-modal-backdrop show" id="product-edit-modal">
            <div class="legacy-modal large">
                <div class="legacy-modal-header">
                    <h3>Edit Produk</h3>
                    <a href="{{ route('admin.products.index') }}" class="legacy-close-link">&times;</a>
                </div>
                <form method="POST" action="{{ route('admin.products.update', $editProduct) }}">
                    @csrf @method('PUT')
                    <div class="legacy-modal-body form-grid">
                        <div class="legacy-form-row horizontal"><label>Nama</label><input type="text" name="name" value="{{ old('name', $editProduct->name) }}" required></div>
                        <div class="legacy-form-row horizontal"><label>Kategori</label>
                            <select name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $editProduct->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="legacy-form-row horizontal"><label>Supplier</label>
                            <select name="supplier_id">
                                <option value="">Pilih Supplier</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" @selected(old('supplier_id', $editProduct->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="legacy-form-row horizontal"><label>Merk</label><input type="text" name="brand" value="{{ old('brand', $editProduct->brand) }}"></div>
                        <div class="legacy-form-row horizontal"><label>Harga Beli</label><input type="number" step="0.01" min="0" name="purchase_price" value="{{ old('purchase_price', $editProduct->purchase_price) }}" required></div>
                        <div class="legacy-form-row horizontal"><label>Harga Jual</label><input type="number" step="0.01" min="0" name="price" value="{{ old('price', $editProduct->price) }}" required></div>
                        <div class="legacy-form-row horizontal"><label>Diskon</label><input type="number" step="0.01" min="0" max="100" name="discount" value="{{ old('discount', $editProduct->discount) }}" required></div>
                        <div class="legacy-form-row horizontal"><label>Stok</label><input type="number" min="0" name="stock" value="{{ old('stock', $editProduct->stock) }}" required></div>
                        <div class="legacy-form-row horizontal"><label>Deskripsi</label><textarea name="description">{{ old('description', $editProduct->description) }}</textarea></div>
                        <div class="legacy-form-row horizontal"><label>URL Gambar</label><input type="url" name="image_url" value="{{ old('image_url', $editProduct->image_url) }}"></div>
                    </div>
                    <div class="legacy-modal-footer">
                        <button type="submit" class="btn btn-info"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-warning"><i class="fa-solid fa-circle-xmark"></i> Batal</a>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    @if($errors->any())
        <script>document.addEventListener('DOMContentLoaded', function(){ const modal = document.querySelector('#product-create-modal'); if(modal) modal.classList.add('show'); });</script>
    @endif
@endpush
