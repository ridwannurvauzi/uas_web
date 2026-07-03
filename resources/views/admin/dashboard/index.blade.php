@extends('layouts.admin')

@section('page_title', 'Dashboard')
@section('page_subtitle', 'Panel utama pengelolaan kategori, produk, supplier, dan transaksi')

@section('content')
    <div class="classic-stat-grid">
        <a class="classic-small-box box-blue" href="{{ route('admin.categories.index') }}">
            <div class="classic-small-box-content">
                <h3>{{ $stats['categories'] ?? 0 }}</h3>
                <p>Kategori</p>
            </div>
        </a>

        <a class="classic-small-box box-green" href="{{ route('admin.products.index') }}">
            <div class="classic-small-box-content">
                <h3>{{ $stats['products'] ?? 0 }}</h3>
                <p>Produk</p>
            </div>
        </a>

        <a class="classic-small-box box-orange" href="{{ route('admin.suppliers.index') }}">
            <div class="classic-small-box-content">
                <h3>{{ $stats['suppliers'] ?? 0 }}</h3>
                <p>Supplier</p>
            </div>
        </a>

        <a class="classic-small-box box-red" href="{{ route('admin.orders.index') }}">
            <div class="classic-small-box-content">
                <h3>{{ $stats['orders'] ?? 0 }}</h3>
                <p>Transaksi</p>
            </div>
        </a>
    </div>

    <div class="classic-card mt-4">
        <div class="classic-card-header">
            <h3>Transaksi Terbaru</h3>
        </div>

        <div class="classic-card-body">
            <table class="classic-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Transaksi</th>
                        <th>Pembeli</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestOrders ?? [] as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->buyer_name }}</td>
                            <td>{{ ucfirst($order->status) }}</td>
                            <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection