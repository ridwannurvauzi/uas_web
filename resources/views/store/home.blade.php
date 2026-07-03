@extends('layouts.store')

@section('title', 'Mall Eun - Belanja Online Sederhana')

@section('content')
    <section class="market-hero">
        <div class="market-hero-main">
            <div class="hero-eyebrow">Pilihan harian Mall Eun</div>
            <h1>Cari barang harian tanpa alur yang ribet.</h1>
            <p>Pilih produk, masukkan ke keranjang, lalu selesaikan pesanan dengan alamat dan metode pembayaran yang jelas. Toko bisa memantau stok dan pesanan dari panel admin.</p>
            <div class="actions">
                <a class="btn btn-primary" href="#produk">Mulai Belanja</a>
                @guest
                    <a class="btn btn-light" href="{{ route('register') }}">Daftar Pembeli</a>
                @endguest
            </div>
            <div class="hero-metrics">
                <div class="hero-metric"><strong>{{ $products->total() }}</strong><span class="muted">Produk aktif</span></div>
                <div class="hero-metric"><strong>{{ $categories->count() }}</strong><span class="muted">Kategori</span></div>
                <div class="hero-metric"><strong>3</strong><span class="muted">Metode bayar</span></div>
            </div>
        </div>
        <div class="market-promo-stack">
            <div class="promo-card orange">
                <strong>Checkout Lebih Tenang</strong>
                <span>Subtotal, ongkir, alamat, dan catatan pesanan ditampilkan terpisah agar mudah dicek sebelum pesanan dibuat.</span>
            </div>
            <div class="promo-card dark">
                <strong>Stok Lebih Terkontrol</strong>
                <span>Produk, kategori, dan status pesanan bisa dipantau dari panel toko tanpa bercampur dengan halaman pembeli.</span>
            </div>
        </div>
    </section>

    <div id="kategori" class="section-title">
        <div>
            <h2>Kategori Produk</h2>
            <span class="muted">Cari produk berdasarkan kebutuhan</span>
        </div>
        <span class="muted">Filter katalog</span>
    </div>
    <div class="category-row">
        <a class="category-chip {{ request('category') ? '' : 'active' }}" href="{{ route('store.home') }}">Semua Produk</a>
        @foreach($categories as $category)
            <a class="category-chip {{ request('category') === $category->slug ? 'active' : '' }}" href="{{ route('store.home', ['category' => $category->slug]) }}">{{ $category->name }}</a>
        @endforeach
    </div>

    <div id="produk" class="section-title">
        <div>
            <h2>Produk Pilihan</h2>
            <span class="muted">Barang yang sedang tersedia di toko</span>
        </div>
        <span class="badge badge-pending">{{ $products->total() }} item tersedia</span>
    </div>

    <div class="grid grid-4">
        @forelse($products as $product)
            @include('store.partials.product-card', ['product' => $product])
        @empty
            <div class="card" style="grid-column:1/-1">Produk tidak ditemukan.</div>
        @endforelse
    </div>

    <div style="margin-top:20px">{{ $products->links() }}</div>
@endsection
