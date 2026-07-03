@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page_title', 'Detail Pesanan')

@section('content')
    <div class="grid grid-3">
        <div class="stat-card admin-stat"><div class="muted">No Pesanan</div><div class="stat-value" style="font-size:20px">{{ $order->order_number }}</div></div>
        <div class="stat-card admin-stat green"><div class="muted">Total Pesanan</div><div class="stat-value">Rp{{ number_format($order->grand_total, 0, ',', '.') }}</div></div>
        <div class="stat-card admin-stat purple">
            <div class="muted">Ubah Status Pesanan</div>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}" style="display:flex;gap:8px;margin-top:12px;flex-wrap:wrap">
                @csrf @method('PATCH')
                <select class="status-select" name="status">
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
    <div class="admin-card" style="margin-top:18px">
        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <h3 style="margin-top:0">Data Pembeli dan Pengiriman</h3>
                <p><strong>{{ $order->buyer_name }}</strong><br>{{ $order->buyer_phone }}<br>{{ $order->shipping_address }}</p>
                @if($order->note)<p class="muted">Catatan: {{ $order->note }}</p>@endif
            </div>
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('admin.orders.receipt', $order) }}" target="_blank">Print Struk</a>
                <a class="btn btn-outline" href="{{ route('admin.orders.index') }}">Kembali</a>
            </div>
        </div>
    </div>
    <div class="admin-table-wrap" style="margin-top:18px">
        <table class="admin-table">
            <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Total</th></tr></thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr><td><strong>{{ $item->product_name }}</strong></td><td>Rp{{ number_format($item->price, 0, ',', '.') }}</td><td>{{ $item->quantity }}</td><td>Rp{{ number_format($item->total, 0, ',', '.') }}</td></tr>
                @endforeach
                <tr><td colspan="3" style="text-align:right">Subtotal</td><td>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
                <tr><td colspan="3" style="text-align:right">Ongkir</td><td>Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</td></tr>
                <tr><td colspan="3" style="text-align:right"><strong>Grand Total</strong></td><td><strong>Rp{{ number_format($order->grand_total, 0, ',', '.') }}</strong></td></tr>
            </tbody>
        </table>
    </div>
@endsection
