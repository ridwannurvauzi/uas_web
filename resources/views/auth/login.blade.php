<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Aplikasi Penjualan Produk</title>
    <link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">
</head>
<body>
    <div class="auth-shell">
        <div class="auth-card">
            <a class="auth-brand" href="{{ route('store.home') }}">
                <span class="auth-logo">MVC</span>
                <span>Aplikasi Penjualan Produk</span>
            </a>
            <h1>Login Admin</h1>
            <p class="muted">Panel pengelolaan Kategori, Produk, Supplier, dan Transaksi.</p>
            @include('layouts.partials.flash')
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="form-group">
                    <label class="label">Email</label>
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="nama@gmail.com" required autofocus>
                </div>
                <div class="form-group">
                    <label class="label">Password</label>
                    <input class="form-control" type="password" name="password" required>
                </div>
                <label style="display:flex;gap:8px;align-items:center;margin-bottom:16px">
                    <input type="checkbox" name="remember" value="1"> Ingat saya
                </label>
                <button class="btn btn-primary" style="width:100%" type="submit">Login</button>
            </form>
            <p class="muted" style="text-align:center">Email: admin.malleun@gmail.com · Password: password</p>
        </div>
    </div>
    <script src="{{ asset('js/mall-eun.js') }}" defer></script>
</body>
</html>
