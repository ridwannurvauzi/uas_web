<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mall Eun')</title>
    <link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">
</head>
<body class="store-body">
    @php($cartCount = array_sum(session('cart', [])))
    <div class="market-strip">
        <div class="container market-strip-inner">
            <div>Belanja kebutuhan harian dengan proses checkout yang ringkas.</div>
            <div class="actions">
                <a href="{{ route('store.home') }}">Beranda</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}">Masuk Admin</a>
                    @else
                        <a href="{{ route('buyer.dashboard') }}">Dashboard Pembeli</a>
                        <a href="{{ route('buyer.orders.index') }}">Pesanan Saya</a>
                    @endif
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </div>
    </div>

    <header class="market-header">
        <div class="container market-header-inner">
            <a class="market-brand" href="{{ route('store.home') }}">
                <span class="market-brand-mark">ME</span>
                <span>Mall Eun</span>
            </a>

            <form class="market-search" action="{{ route('store.home') }}" method="GET">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk favorit, contoh: keyboard, kaos, kopi...">
                <button type="submit">Cari</button>
            </form>

            <div class="market-actions">
                @auth
                    <span class="market-pill">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="market-pill" type="submit">Logout</button>
                    </form>
                @else
                    <a class="market-pill" href="{{ route('login') }}">Masuk</a>
                @endauth

                @auth
                    @if(auth()->user()->isBuyer())
                        <a class="market-cart" href="{{ route('cart.index') }}">Keranjang <span class="cart-count">{{ $cartCount }}</span></a>
                    @endif
                @else
                    <a class="market-cart" href="{{ route('login') }}">Keranjang <span class="cart-count">0</span></a>
                @endauth
            </div>
        </div>
        <div class="market-nav">
            <div class="container market-nav-inner">
                <a href="{{ route('store.home') }}#produk">Produk Pilihan</a>
                <a href="{{ route('store.home') }}#kategori">Kategori</a>
                @auth
                    @if(auth()->user()->isBuyer())
                        <a href="{{ route('cart.index') }}">Keranjang Belanja</a>
                        <a href="{{ route('buyer.orders.index') }}">Riwayat Pesanan</a>
                    @endif
                @else
                    <a href="{{ route('register') }}">Daftar Pembeli</a>
                @endauth
                <span>Pembayaran COD, transfer, dan e-wallet</span>
            </div>
        </div>
    </header>

    <main class="container market-main">
        @include('layouts.partials.flash')
        @yield('content')
    </main>

    <footer class="store-footer">
        <div class="container store-footer-grid">
            <div><strong>Mall Eun</strong><br>Katalog belanja sederhana untuk produk harian pilihan.</div>
            <div>Kelola produk, pesanan, pembayaran, dan struk dalam satu sistem.</div>
        </div>
    </footer>
    <script src="{{ asset('js/mall-eun.js') }}" defer></script>
</body>
</html>
