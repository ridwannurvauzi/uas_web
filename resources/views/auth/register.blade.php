<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Akun Pembeli Mall Eun</title>
    <link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">
</head>
<body>
    <div class="auth-shell">
        <div class="auth-card">
            <a class="auth-brand" href="{{ route('store.home') }}">
                <span class="auth-logo">ME</span>
                <span>Mall Eun</span>
            </a>
            <h1>Buat Akun Pembeli</h1>
            <p class="muted">Isi data yang diperlukan agar proses checkout dan riwayat pesanan tersimpan rapi.</p>
            @include('layouts.partials.flash')
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="form-group"><label class="label">Nama</label><input class="form-control" name="name" value="{{ old('name') }}" required></div>
                <div class="form-group"><label class="label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="nama@gmail.com" required></div>
                <div class="form-group"><label class="label">No. HP</label><input class="form-control" name="phone" value="{{ old('phone') }}"></div>
                <div class="form-group"><label class="label">Alamat</label><textarea class="form-control" name="address" rows="3">{{ old('address') }}</textarea></div>
                <div class="form-group"><label class="label">Password</label><input class="form-control" type="password" name="password" required></div>
                <div class="form-group"><label class="label">Konfirmasi Password</label><input class="form-control" type="password" name="password_confirmation" required></div>
                <button class="btn btn-primary" style="width:100%" type="submit">Buat Akun</button>
            </form>
            <p class="muted" style="text-align:center">Sudah punya akun? <a style="color:var(--brand);font-weight:900" href="{{ route('login') }}">Login</a></p>
        </div>
    </div>
    <script src="{{ asset('js/mall-eun.js') }}" defer></script>
</body>
</html>
