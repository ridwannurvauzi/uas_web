<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Marketplace')</title>
    <link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="classic-admin-body">
    <div class="classic-admin-wrapper">
        <aside class="classic-sidebar">
            <div class="classic-brand">
                <span class="classic-brand-logo"><i class="fa-solid fa-cart-shopping"></i></span>
                <span>Marketplace</span>
            </div>

            <div class="classic-user-panel">
                <div class="classic-user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                <div>
                    <div class="classic-user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="classic-user-status"><span></span> Online</div>
                </div>
            </div>

            <nav class="classic-menu">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> <span>Dashboard</span>
                </a>

                <div class="classic-menu-title">MASTER DATA</div>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group"></i> <span>Kategori</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-box-open"></i> <span>Produk</span>
                </a>
                <a href="{{ route('admin.suppliers.index') }}" class="{{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-truck-field"></i> <span>Supplier</span>
                </a>

                <div class="classic-menu-title">TRANSAKSI</div>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-receipt"></i> <span>Transaksi</span>
                </a>

                <div class="classic-menu-title">LAINNYA</div>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i> <span>Pengguna</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span></button>
                </form>
            </nav>
        </aside>

        <div class="classic-main">
            <header class="classic-topbar">
                <button type="button" class="classic-toggle"><i class="fa-solid fa-bars"></i></button>
                <div class="classic-topbar-title">Aplikasi Penjualan Produk</div>
                <div class="classic-topbar-right">
                    <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                    <i class="fa-solid fa-user-circle"></i>
                </div>
            </header>

            <main class="classic-content">
                <div class="classic-page-heading">
                    <div>
                        <h1>@yield('page_title', 'Dashboard')</h1>
                        <p>@yield('page_subtitle', 'Ringkasan data aplikasi penjualan produk')</p>
                    </div>
                    <div class="classic-breadcrumb">
                        <i class="fa-solid fa-home"></i> Home <span>/</span> @yield('page_title', 'Dashboard')
                    </div>
                </div>

                @include('layouts.partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    <script>window.mallEunConfig = { barcodeUrl: '{{ route('admin.products.barcode') }}' };</script>
    <script src="{{ asset('js/mall-eun.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
