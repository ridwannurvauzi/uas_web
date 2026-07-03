@extends('layouts.admin')

@section('title', 'Daftar Supplier')
@section('page_title', 'Daftar Supplier')

@section('content')
    <div class="legacy-card">
        <div class="legacy-card-toolbar">
            <div>
                <button type="button" class="btn btn-success btn-sm" data-modal-target="#supplier-create-modal"><i class="fa-solid fa-circle-plus"></i> Tambah</button>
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
                        <th style="width: 70px;">No</th>
                        <th>Nama Supplier</th>
                        <th>No. Telepon</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th style="width: 110px;">Produk</th>
                        <th style="width: 160px;"><i class="fa-solid fa-gear"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $index => $supplier)
                        <tr>
                            <td>{{ $suppliers->firstItem() + $index }}</td>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->phone ?: '-' }}</td>
                            <td>{{ $supplier->email ?: '-' }}</td>
                            <td>{{ $supplier->address ?: '-' }}</td>
                            <td>{{ $supplier->products_count }}</td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('admin.suppliers.index', ['edit' => $supplier->id]) }}" class="btn btn-info btn-xs">Edit</a>
                                    <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" onsubmit="return confirm('Hapus supplier ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-xs" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="legacy-empty">No data available in table</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="legacy-pagination-bar">
            <div>Showing {{ $suppliers->firstItem() ?? 0 }} to {{ $suppliers->lastItem() ?? 0 }} of {{ $suppliers->total() }} entries</div>
            <div>{{ $suppliers->links() }}</div>
        </div>
    </div>

    <div class="legacy-modal-backdrop" id="supplier-create-modal">
        <div class="legacy-modal">
            <div class="legacy-modal-header">
                <h3>Tambah Supplier</h3>
                <button type="button" data-modal-close>&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.suppliers.store') }}">
                @csrf
                <div class="legacy-modal-body">
                    <div class="legacy-form-row horizontal"><label>Nama Supplier</label><input type="text" name="name" value="{{ old('name') }}" required></div>
                    <div class="legacy-form-row horizontal"><label>No. Telepon</label><input type="text" name="phone" value="{{ old('phone') }}"></div>
                    <div class="legacy-form-row horizontal"><label>Email</label><input type="email" name="email" value="{{ old('email') }}"></div>
                    <div class="legacy-form-row horizontal"><label>Alamat</label><textarea name="address">{{ old('address') }}</textarea></div>
                </div>
                <div class="legacy-modal-footer">
                    <button type="submit" class="btn btn-info"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
                    <button type="button" class="btn btn-warning" data-modal-close><i class="fa-solid fa-circle-xmark"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>

    @if($editSupplier)
        <div class="legacy-modal-backdrop show" id="supplier-edit-modal">
            <div class="legacy-modal">
                <div class="legacy-modal-header">
                    <h3>Edit Supplier</h3>
                    <a href="{{ route('admin.suppliers.index') }}" class="legacy-close-link">&times;</a>
                </div>
                <form method="POST" action="{{ route('admin.suppliers.update', $editSupplier) }}">
                    @csrf @method('PUT')
                    <div class="legacy-modal-body">
                        <div class="legacy-form-row horizontal"><label>Nama Supplier</label><input type="text" name="name" value="{{ old('name', $editSupplier->name) }}" required></div>
                        <div class="legacy-form-row horizontal"><label>No. Telepon</label><input type="text" name="phone" value="{{ old('phone', $editSupplier->phone) }}"></div>
                        <div class="legacy-form-row horizontal"><label>Email</label><input type="email" name="email" value="{{ old('email', $editSupplier->email) }}"></div>
                        <div class="legacy-form-row horizontal"><label>Alamat</label><textarea name="address">{{ old('address', $editSupplier->address) }}</textarea></div>
                    </div>
                    <div class="legacy-modal-footer">
                        <button type="submit" class="btn btn-info"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
                        <a href="{{ route('admin.suppliers.index') }}" class="btn btn-warning"><i class="fa-solid fa-circle-xmark"></i> Batal</a>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    @if($errors->any())
        <script>document.addEventListener('DOMContentLoaded', function(){ const modal = document.querySelector('#supplier-create-modal'); if(modal) modal.classList.add('show'); });</script>
    @endif
@endpush
