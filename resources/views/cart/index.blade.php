@extends('layouts.store')

@section('title', 'Keranjang Belanja')

@section('content')
    <div class="section-title">
        <div>
            <h2>Keranjang Belanja</h2>
            <span class="muted">Periksa item sebelum checkout.</span>
        </div>
        <a class="btn btn-outline" href="{{ route('store.home') }}#produk">Tambah Produk</a>
    </div>
    @if(count($items) === 0)
        <div class="card" style="text-align:center;padding:44px">
            <h2 style="margin-top:0">Keranjang masih kosong</h2>
            <p class="muted">Pilih produk dari katalog, lalu masukkan ke keranjang.</p>
            <a class="btn btn-primary" href="{{ route('store.home') }}#produk">Mulai Belanja</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Total</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>
                                <div class="mini-product">
                                    <div class="mini-thumb">
                                        @if($item['product']->image_url)
                                            <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}">
                                        @else
                                            🛍️
                                        @endif
                                    </div>
                                    <div><strong>{{ $item['product']->name }}</strong><br><span class="muted">Stok {{ $item['product']->stock }}</span></div>
                                </div>
                            </td>
                            <td>Rp{{ number_format($item['product']->price, 0, ',', '.') }}</td>
                            <td>
                                <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="qty-inline">
                                    @csrf @method('PATCH')
                                    <input type="number" name="quantity" min="1" max="{{ max($item['product']->stock, 1) }}" value="{{ $item['quantity'] }}">
                                    <button class="btn btn-outline" type="submit">Update</button>
                                </form>
                            </td>
                            <td><strong>Rp{{ number_format($item['total'], 0, ',', '.') }}</strong></td>
                            <td>
                                <form method="POST" action="{{ route('cart.remove', $item['product']) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card" style="margin-top:18px;display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap">
            <div>
                <div class="muted">Subtotal Belanja</div>
                <div class="price" style="font-size:30px">Rp{{ number_format($subtotal, 0, ',', '.') }}</div>
            </div>
            <div class="actions">
                <form method="POST" action="{{ route('cart.clear') }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline" type="submit">Kosongkan</button>
                </form>
                <a class="btn btn-primary" href="{{ route('checkout.show') }}">Checkout Sekarang</a>
            </div>
        </div>
    @endif
@endsection
