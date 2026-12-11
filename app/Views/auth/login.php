<?= $this->extend('layouts/site') ?>
<?= $this->section('hero') ?>
<div class="auth">
    <div class="auth-art">
        <img src="<?= base_url('img/landing.jpg') ?>" alt="">
        <div><h2>Selamat datang kembali.</h2><p>Masuk untuk melihat pesanan, membayar, atau memesan tanggal baru.</p></div>
    </div>
    <div class="auth-form">
        <div class="card">
            <?= $this->include('partials/flash') ?>
            <h1 style="font-size:1.6rem">Masuk</h1>
            <form action="<?= site_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" value="<?= esc(old('email')) ?>" required autofocus></div>
                <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
                <button class="btn btn-block" type="submit">Masuk</button>
            </form>
            <p class="muted small" style="margin:14px 0 0">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a></p>
            <?php if (ENVIRONMENT !== 'production'): ?>
                <div class="demo">Demo (setelah <code>php spark db:seed DemoSeeder</code>):<br>admin@negandeng.test / admin123<br>tamu@negandeng.test / tamu12345</div>
            <?php endif ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
