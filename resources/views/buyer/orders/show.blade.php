@extends('layouts.store')

@section('title', 'Detail Pesanan')

@section('content')
    <div class="section-title">
        <div>
            <h2>Detail Pesanan</h2>
            <span class="muted">Informasi transaksi dan pengiriman.</span>
        </div>
        <div class="actions">
            <a class="btn btn-outline" href="{{ route('buyer.orders.index') }}">Kembali</a>
            <a class="btn btn-primary" href="{{ route('buyer.orders.receipt', $order) }}" target="_blank">Print Struk</a>
        </div>
    </div>
    <div class="grid grid-3">
        <div class="stat-card"><div class="muted">No Pesanan</div><div class="stat-value" style="font-size:20px">{{ $order->order_number }}</div></div>
        <div class="stat-card"><div class="muted">Status</div><div style="margin-top:12px"><span class="badge badge-{{ $order->status }}">{{ $order->statusLabel() }}</span></div></div>
        <div class="stat-card"><div class="muted">Total</div><div class="stat-value">Rp{{ number_format($order->grand_total, 0, ',', '.') }}</div></div>
    </div>
    <div class="card" style="margin-top:18px">
        <h3 style="margin-top:0">Alamat Pengiriman</h3>
        <p><strong>{{ $order->buyer_name }}</strong><br>{{ $order->buyer_phone }}<br>{{ $order->shipping_address }}</p>
        @if($order->note)<p class="muted">Catatan: {{ $order->note }}</p>@endif
    </div>
    <div class="table-wrap" style="margin-top:18px">
        <table class="table">
            <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Total</th></tr></thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td><strong>{{ $item->product_name }}</strong></td>
                        <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp{{ number_format($item->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr><td colspan="3" style="text-align:right">Subtotal</td><td>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
                <tr><td colspan="3" style="text-align:right">Ongkir</td><td>Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</td></tr>
                <tr><td colspan="3" style="text-align:right"><strong>Grand Total</strong></td><td><strong>Rp{{ number_format($order->grand_total, 0, ',', '.') }}</strong></td></tr>
            </tbody>
        </table>
    </div>
@endsection
