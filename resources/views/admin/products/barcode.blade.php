<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Barcode Produk</title>
    <style>
        body{font-family:Arial,sans-serif;padding:24px}
        .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
        .item{border:1px solid #222;padding:14px;text-align:center}
        .name{font-weight:700;margin-bottom:8px}
        .code{font-family:"Courier New",monospace;font-size:22px;letter-spacing:2px;margin:10px 0}
        .fake-barcode{height:56px;background:repeating-linear-gradient(90deg,#111 0,#111 2px,#fff 2px,#fff 4px,#111 4px,#111 5px,#fff 5px,#fff 7px);margin-top:10px}
        @media print {.no-print{display:none}}
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()">Print</button>
    <h2>Barcode Produk</h2>
    <div class="grid">
        @forelse($products as $product)
            <div class="item">
                <div class="name">{{ $product->name }}</div>
                <div>{{ $product->code ?: 'PRD' }}</div>
                <div class="fake-barcode"></div>
                <div class="code">{{ $product->code ?: 'PRD' }}</div>
                <div>Rp{{ number_format((float) $product->price, 0, ',', '.') }}</div>
            </div>
        @empty
            <p>Tidak ada produk dipilih.</p>
        @endforelse
    </div>
</body>
</html>
