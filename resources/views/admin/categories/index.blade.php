@extends('layouts.admin')

@section('title', 'Daftar Kategori')
@section('page_title', 'Daftar Kategori')

@section('content')
    <div class="legacy-card">
        <div class="legacy-card-toolbar">
            <div>
                <button type="button" class="btn btn-success btn-sm" data-modal-target="#category-create-modal"><i class="fa-solid fa-circle-plus"></i> Tambah</button>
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
                        <th>Kategori</th>
                        <th style="width: 140px;">Produk</th>
                        <th style="width: 160px;"><i class="fa-solid fa-gear"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $index }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('admin.categories.index', ['edit' => $category->id]) }}" class="btn btn-info btn-xs">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-xs" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="legacy-empty">No data available in table</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="legacy-pagination-bar">
            <div>Showing {{ $categories->firstItem() ?? 0 }} to {{ $categories->lastItem() ?? 0 }} of {{ $categories->total() }} entries</div>
            <div>{{ $categories->links() }}</div>
        </div>
    </div>

    <div class="legacy-modal-backdrop" id="category-create-modal">
        <div class="legacy-modal">
            <div class="legacy-modal-header">
                <h3>Tambah Kategori</h3>
                <button type="button" data-modal-close>&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="legacy-modal-body">
                    <div class="legacy-form-row horizontal">
                        <label>Kategori</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                    </div>
                </div>
                <div class="legacy-modal-footer">
                    <button type="submit" class="btn btn-info"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
                    <button type="button" class="btn btn-warning" data-modal-close><i class="fa-solid fa-circle-xmark"></i> Batal</button>
                </div>
            </form>
        </div>
    </div>

    @if($editCategory)
        <div class="legacy-modal-backdrop show" id="category-edit-modal">
            <div class="legacy-modal">
                <div class="legacy-modal-header">
                    <h3>Edit Kategori</h3>
                    <a href="{{ route('admin.categories.index') }}" class="legacy-close-link">&times;</a>
                </div>
                <form method="POST" action="{{ route('admin.categories.update', $editCategory) }}">
                    @csrf @method('PUT')
                    <div class="legacy-modal-body">
                        <div class="legacy-form-row horizontal">
                            <label>Kategori</label>
                            <input type="text" name="name" value="{{ old('name', $editCategory->name) }}" required>
                        </div>
                    </div>
                    <div class="legacy-modal-footer">
                        <button type="submit" class="btn btn-info"><i class="fa-regular fa-floppy-disk"></i> Simpan</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-warning"><i class="fa-solid fa-circle-xmark"></i> Batal</a>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    @if($errors->any())
        <script>document.addEventListener('DOMContentLoaded', function(){ const modal = document.querySelector('#category-create-modal'); if(modal) modal.classList.add('show'); });</script>
    @endif
@endpush
