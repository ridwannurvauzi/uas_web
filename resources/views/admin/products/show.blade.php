@extends('layouts.admin')

@section('title', 'Detail Produk')
@section('page_title', 'Detail Produk')

@section('content')
    <div class="card">
        <h2>{{ $product->name }}</h2>
        <p>{{ $product->description }}</p>
        <p><strong>Kategori:</strong> {{ $product->category->name ?? '-' }}</p>
        <p><strong>Harga:</strong> Rp{{ number_format($product->price, 0, ',', '.') }}</p>
        <p><strong>Stok:</strong> {{ $product->stock }}</p>
    </div>
@endsection
