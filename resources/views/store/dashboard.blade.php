@extends('layouts.store')

@section('title', 'Dashboard Pembeli')

@section('content')
    <div class="section-title">
        <div>
            <h2>Dashboard Pembeli</h2>
            <span class="muted">Halo, {{ auth()->user()->name }}. Pantau belanja dan pesanan dari sini.</span>
        </div>
        <a class="btn btn-primary" href="{{ route('store.home') }}#produk">Belanja Lagi</a>
    </div>
    <div class="grid grid-3">
        <div class="stat-card"><div class="muted">Total Pesanan</div><div class="stat-value">{{ $orderCount }}</div></div>
        <div class="stat-card"><div class="muted">Item di Keranjang</div><div class="stat-value">{{ $cartCount }}</div></div>
        <div class="stat-card"><div class="muted">Status Akun</div><div class="stat-value">Aktif</div></div>
    </div>
    <div class="section-title">
        <div><h2>Pesanan Terbaru</h2><span class="muted">Ringkasan aktivitas belanja terakhir</span></div>
        <a class="btn btn-outline" href="{{ route('buyer.orders.index') }}">Lihat Semua</a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>No Pesanan</th><th>Status</th><th>Total</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                        <td>Rp{{ number_format($order->grand_total, 0, ',', '.') }}</td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td><a class="btn btn-outline" href="{{ route('buyer.orders.show', $order) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
