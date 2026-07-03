<article class="product-card">
    <div class="product-ribbon">{{ $product->category->name ?? 'Produk' }}</div>
    <a href="{{ route('store.products.show', $product) }}" class="product-image">
        @if($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
        @else
            <span class="product-placeholder">🛍️</span>
        @endif
    </a>
    <div class="product-body">
        <div class="product-title"><a href="{{ route('store.products.show', $product) }}">{{ $product->name }}</a></div>
        <div class="product-meta">
            <span>Stok {{ $product->stock }}</span>
            <span>Siap dikirim</span>
        </div>
        <div class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
        <div class="old-note">Dikemas rapi dari toko</div>
        <div style="margin-top:13px">
            @auth
                @if(auth()->user()->isBuyer())
                    <form method="POST" action="{{ route('cart.add', $product) }}">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button class="btn btn-primary" type="submit" {{ $product->stock < 1 ? 'disabled' : '' }}>+ Keranjang</button>
                    </form>
                @else
                    <a class="btn btn-outline" href="{{ route('store.products.show', $product) }}">Lihat Produk</a>
                @endif
            @else
                <a class="btn btn-primary" href="{{ route('login') }}">Login untuk Beli</a>
            @endauth
        </div>
    </div>
</article>
