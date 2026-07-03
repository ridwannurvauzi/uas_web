@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Panel utama pengelolaan kategori, produk, supplier, dan transaksi')

@section('content')
    <div class="classic-stat-grid">
        <a class="classic-small-box box-blue" href="{{ route('admin.categories.index') }}">
            <div class="classic-small-box-content">
                <h3>{{ $stats['categories'] }}</h3>
                <p>Kategori</p>
            </div>
            <i class="fa-solid fa-layer-group"></i>
            <span>More info <i class="fa-solid fa-circle-arrow-right"></i></span>
        </a>

        <a class="classic-small-box box-green" href="{{ route('admin.products.index') }}">
            <div class="classic-small-box-content">
                <h3>{{ $stats['products'] }}</h3>
                <p>Produk</p>
            </div>
            <i class="fa-solid fa-box-open"></i>
            <span>More info <i class="fa-solid fa-circle-arrow-right"></i></span>
        </a>

        <a class="classic-small-box box-yellow" href="{{ route('admin.suppliers.index') }}">
            <div class="classic-small-box-content">
                <h3>{{ $stats['suppliers'] }}</h3>
                <p>Supplier</p>
            </div>
            <i class="fa-solid fa-truck-field"></i>
            <span>More info <i class="fa-solid fa-circle-arrow-right"></i></span>
        </a>

        <a class="classic-small-box box-red" href="{{ route('admin.orders.index') }}">
            <div class="classic-small-box-content">
                <h3>{{ $stats['orders'] }}</h3>
                <p>Transaksi</p>
            </div>
            <i class="fa-solid fa-receipt"></i>
            <span>More info <i class="fa-solid fa-circle-arrow-right"></i></span>
        </a>
    </div>

    <div class="classic-dashboard-grid">
        <section class="classic-panel">
            <div class="classic-panel-header blue">
                <h2><i class="fa-solid fa-clock-rotate-left"></i> Transaksi Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}">Lihat Semua</a>
            </div>
            <div class="classic-table-wrap">
                <table class="classic-table">
                    <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Pembeli</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($latestOrders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->buyer_name }}</td>
                            <td><span class="badge badge-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                            <td>Rp{{ number_format($order->grand_total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="classic-empty">Belum ada transaksi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="classic-panel">
            <div class="classic-panel-header green">
                <h2><i class="fa-solid fa-boxes-stacked"></i> Produk Terbaru</h2>
                <a href="{{ route('admin.products.index') }}">Lihat Semua</a>
            </div>
            <div class="classic-table-wrap">
                <table class="classic-table">
                    <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Stok</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($latestProducts as $product)
                        <tr>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>{{ $product->supplier->name ?? '-' }}</td>
                            <td>{{ $product->stock }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="classic-empty">Belum ada produk.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="classic-dashboard-grid bottom">
        <section class="classic-panel">
            <div class="classic-panel-header yellow">
                <h2><i class="fa-solid fa-chart-line"></i> Rekap Singkat</h2>
            </div>
            <div class="classic-summary-list">
                <div><span>Total Pengguna</span><strong>{{ $stats['users'] }}</strong></div>
                <div><span>Total Pendapatan</span><strong>Rp{{ number_format($stats['revenue'], 0, ',', '.') }}</strong></div>
                <div><span>Produk Stok Menipis</span><strong>{{ $lowStockProducts->count() }}</strong></div>
            </div>
        </section>

        <section class="classic-panel">
            <div class="classic-panel-header red">
                <h2><i class="fa-solid fa-triangle-exclamation"></i> Stok Menipis</h2>
            </div>
            <div class="classic-stock-list">
                @forelse($lowStockProducts as $product)
                    <div>
                        <span>{{ $product->name }}</span>
                        <strong>{{ $product->stock }}</strong>
                    </div>
                @empty
                    <p class="classic-empty">Tidak ada produk stok menipis.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
