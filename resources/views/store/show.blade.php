@extends('layouts.store')

@section('title', $product->name.' - Mall Eun')

@section('content')
    <div class="card product-detail-grid">
        <div>
            <div class="product-image" style="border-radius:22px">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                @else
                    <span class="product-placeholder">🛍️</span>
                @endif
            </div>
            <div class="hero-metrics" style="margin-top:14px">
                <div class="hero-metric"><strong>COD</strong><span class="muted">Tersedia</span></div>
                <div class="hero-metric"><strong>{{ $product->stock }}</strong><span class="muted">Stok</span></div>
            </div>
        </div>
        <div>
            <div class="badge badge-pending">{{ $product->category->name ?? '-' }}</div>
            <h1 style="font-size:36px;margin:15px 0 9px;letter-spacing:-.8px">{{ $product->name }}</h1>
            <div class="price" style="font-size:34px">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
            <p class="muted">Produk masih tersedia dan bisa langsung dimasukkan ke keranjang.</p>
            <p style="line-height:1.78">{{ $product->description }}</p>
            @auth
                @if(auth()->user()->isBuyer())
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="qty-inline" style="margin-top:20px;flex-wrap:wrap">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ max($product->stock, 1) }}">
                        <button class="btn btn-primary" type="submit" {{ $product->stock < 1 ? 'disabled' : '' }}>Masukkan Keranjang</button>
                        <a class="btn btn-outline" href="{{ route('cart.index') }}">Lihat Keranjang</a>
                    </form>
                @else
                    <a class="btn btn-dark" href="{{ route('admin.products.edit', $product) }}">Edit di Admin</a>
                @endif
            @else
                <div class="actions" style="margin-top:20px">
                    <a class="btn btn-primary" href="{{ route('login') }}">Login untuk Membeli</a>
                    <a class="btn btn-light" href="{{ route('register') }}">Daftar Akun</a>
                </div>
            @endauth
        </div>
    </div>
@endsection
