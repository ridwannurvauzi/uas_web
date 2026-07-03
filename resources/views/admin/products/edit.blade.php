@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk')

@section('content')
    <div class="admin-card">
        <div class="admin-card-title"><div><h2>Edit Data Produk</h2><span class="muted">Perubahan akan langsung memengaruhi katalog toko.</span></div></div>
        <form method="POST" action="{{ route('admin.products.update', $product) }}">
            @csrf @method('PUT')
            @include('admin.products._form')
        </form>
    </div>
@endsection
