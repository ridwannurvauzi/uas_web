@extends('layouts.store')

@section('title', 'Checkout')

@section('content')
    <div class="section-title">
        <div><h2>Checkout</h2><span class="muted">Lengkapi alamat, kontak, dan metode pembayaran.</span></div>
        <span class="badge badge-pending">Cek sebelum pesan</span>
    </div>
    <div class="checkout-grid">
        <div class="card">
            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <div class="form-group"><label class="label">Nama Penerima</label><input class="form-control" name="buyer_name" value="{{ old('buyer_name', auth()->user()->name) }}" required></div>
                <div class="form-group"><label class="label">No. HP</label><input class="form-control" name="buyer_phone" value="{{ old('buyer_phone', auth()->user()->phone) }}" required></div>
                <div class="form-group"><label class="label">Alamat Pengiriman</label><textarea class="form-control" name="shipping_address" rows="4" required>{{ old('shipping_address', auth()->user()->address) }}</textarea></div>
                <div class="form-group"><label class="label">Metode Pembayaran</label>
                    <select class="form-control" name="payment_method" required>
                        <option value="transfer">Transfer Bank</option>
                        <option value="cod">COD</option>
                        <option value="ewallet">E-Wallet</option>
                    </select>
                </div>
                <div class="form-group"><label class="label">Catatan</label><textarea class="form-control" name="note" rows="3" placeholder="Contoh: kirim sore hari, hubungi sebelum sampai">{{ old('note') }}</textarea></div>
                <button class="btn btn-primary" type="submit">Buat Pesanan</button>
            </form>
        </div>
        <div class="card">
            <h3 style="margin-top:0">Ringkasan Belanja</h3>
            @foreach($items as $item)
                <div style="display:flex;justify-content:space-between;gap:12px;border-bottom:1px solid #e5e7eb;padding:12px 0">
                    <div><strong>{{ $item['product']->name }}</strong><br><span class="muted">{{ $item['quantity'] }} x Rp{{ number_format($item['product']->price, 0, ',', '.') }}</span></div>
                    <div><strong>Rp{{ number_format($item['total'], 0, ',', '.') }}</strong></div>
                </div>
            @endforeach
            <div style="display:grid;gap:10px;margin-top:16px">
                <div style="display:flex;justify-content:space-between"><span>Subtotal</span><strong>Rp{{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                <div style="display:flex;justify-content:space-between"><span>Ongkir</span><strong>Rp{{ number_format($shippingCost, 0, ',', '.') }}</strong></div>
                <div style="display:flex;justify-content:space-between;font-size:20px;border-top:1px solid #e5e7eb;padding-top:12px"><span>Total</span><strong class="price">Rp{{ number_format($grandTotal, 0, ',', '.') }}</strong></div>
            </div>
        </div>
    </div>
@endsection
