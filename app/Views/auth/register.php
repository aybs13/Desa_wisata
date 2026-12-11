<?= $this->extend('layouts/site') ?>
<?= $this->section('hero') ?>
<div class="auth">
    <div class="auth-art">
        <img src="<?= base_url('img/landing.jpg') ?>" alt="">
        <div><h2>Buat akun tamu.</h2><p>Satu akun untuk memesan, membayar, dan mengatur semua kunjungan Anda ke Ne' Gandeng.</p></div>
    </div>
    <div class="auth-form">
        <div class="card">
            <?= $this->include('partials/flash') ?>
            <h1 style="font-size:1.6rem">Daftar</h1>
            <form action="<?= site_url('register') ?>" method="post">
                <?= csrf_field() ?>
                <div class="field"><label for="username">Nama</label><input id="username" name="username" type="text" autocomplete="name" value="<?= esc(old('username')) ?>" required></div>
                <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" value="<?= esc(old('email')) ?>" required></div>
                <div class="field-row">
                    <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required></div>
                    <div class="field"><label for="password_confirm">Ulangi password</label><input id="password_confirm" name="password_confirm" type="password" minlength="8" autocomplete="new-password" required></div>
                </div>
                <div class="hint" style="margin:-6px 0 14px">Minimal 8 karakter.</div>
                <button class="btn btn-block" type="submit">Buat akun</button>
            </form>
            <p class="muted small" style="margin:14px 0 0">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
