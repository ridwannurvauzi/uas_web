@extends('layouts.store')

@section('title', 'Pesanan Saya')

@section('content')
    <div class="section-title">
        <div>
            <h2>Pesanan Saya</h2>
            <span class="muted">Riwayat checkout dan status pemrosesan pesanan.</span>
        </div>
        <a class="btn btn-outline" href="{{ route('store.home') }}#produk">Belanja Lagi</a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>No Pesanan</th><th>Status</th><th>Item</th><th>Total</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                        <td>{{ $order->items_count }}</td>
                        <td>Rp{{ number_format($order->grand_total, 0, ',', '.') }}</td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td><a class="btn btn-outline" href="{{ route('buyer.orders.show', $order) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:18px">{{ $orders->links() }}</div>
@endsection
