<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Akun Pembeli Mall Eun</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/marketplace.css')); ?>">
</head>
<body>
    <div class="auth-shell">
        <div class="auth-card">
            <a class="auth-brand" href="<?php echo e(route('store.home')); ?>">
                <span class="auth-logo">ME</span>
                <span>Mall Eun</span>
            </a>
            <h1>Buat Akun Pembeli</h1>
            <p class="muted">Isi data yang diperlukan agar proses checkout dan riwayat pesanan tersimpan rapi.</p>
            <?php echo $__env->make('layouts.partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <form method="POST" action="<?php echo e(route('register.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group"><label class="label">Nama</label><input class="form-control" name="name" value="<?php echo e(old('name')); ?>" required></div>
                <div class="form-group"><label class="label">Email</label><input class="form-control" type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="nama@gmail.com" required></div>
                <div class="form-group"><label class="label">No. HP</label><input class="form-control" name="phone" value="<?php echo e(old('phone')); ?>"></div>
                <div class="form-group"><label class="label">Alamat</label><textarea class="form-control" name="address" rows="3"><?php echo e(old('address')); ?></textarea></div>
                <div class="form-group"><label class="label">Password</label><input class="form-control" type="password" name="password" required></div>
                <div class="form-group"><label class="label">Konfirmasi Password</label><input class="form-control" type="password" name="password_confirmation" required></div>
                <button class="btn btn-primary" style="width:100%" type="submit">Buat Akun</button>
            </form>
            <p class="muted" style="text-align:center">Sudah punya akun? <a style="color:var(--brand);font-weight:900" href="<?php echo e(route('login')); ?>">Login</a></p>
        </div>
    </div>
    <script src="<?php echo e(asset('js/mall-eun.js')); ?>" defer></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\marketplace\resources\views/auth/register.blade.php ENDPATH**/ ?>