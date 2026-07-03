<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $order->order_number }}</title>
    <link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">
    <style>
        body{background:#f5f5f5;padding:20px}.receipt{box-shadow:0 8px 24px rgba(0,0,0,.12)}
        @media print{body{background:#fff;padding:0}.print-actions{display:none}.receipt{box-shadow:none;width:3;margin:0;padding:0}}
    </style>
</head>
<body>
    <div class="print-actions">
        <button class="btn btn-primary" onclick="window.print()">Print Thermal</button>
        <button class="btn btn-outline" onclick="window.close()">Tutup</button>
    </div>
    <div class="receipt">
        <h1>MALL EUN</h1>
        <div style="text-align:center;font-size:12px">Struk Belanja Online<br>{{ now()->format('d/m/Y H:i') }}</div>
        <div class="line"></div>
        <table>
            <tr><td>No</td><td class="right">{{ $order->order_number }}</td></tr>
            <tr><td>Status</td><td class="right">{{ $order->statusLabel() }}</td></tr>
            <tr><td>Pembeli</td><td class="right">{{ $order->buyer_name }}</td></tr>
            <tr><td>Bayar</td><td class="right">{{ strtoupper($order->payment_method) }}</td></tr>
        </table>
        <div class="line"></div>
        <table>
            @foreach($order->items as $item)
                <tr><td colspan="2">{{ $item->product_name }}</td></tr>
                <tr><td>{{ $item->quantity }} x {{ number_format($item->price, 0, ',', '.') }}</td><td class="right">{{ number_format($item->total, 0, ',', '.') }}</td></tr>
            @endforeach
        </table>
        <div class="line"></div>
        <table>
            <tr><td>Subtotal</td><td class="right">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
            <tr><td>Ongkir</td><td class="right">Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</td></tr>
            <tr><td><strong>TOTAL</strong></td><td class="right"><strong>Rp{{ number_format($order->grand_total, 0, ',', '.') }}</strong></td></tr>
        </table>
        <div class="line"></div>
        <div style="text-align:center;font-size:12px">Terima kasih sudah belanja.<br>Simpan struk ini sebagai bukti transaksi.</div>
    </div>
    <script src="{{ asset('js/mall-eun.js') }}" defer></script>
</body>
</html>
