@extends('layouts.admin')

@section('title', 'Tambah Produk')
@section('page_title', 'Tambah Produk')

@section('content')
    <div class="admin-card">
        <div class="admin-card-title"><div><h2>Form Produk Baru</h2><span class="muted">Lengkapi data produk untuk katalog pembeli.</span></div></div>
        <form method="POST" action="{{ route('admin.products.store') }}">
            @csrf
            @include('admin.products._form')
        </form>
    </div>
@endsection
