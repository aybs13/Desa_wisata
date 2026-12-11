<!doctype html>
<html lang="id">
<head>
    <?= $this->include('partials/head') ?>
    <?= $this->renderSection('head') ?>
</head>
<body>
<header class="site-head">
    <div class="wrap">
        <a class="logo" href="<?= site_url('/') ?>"><?= $this->include('partials/logo') ?><span class="logo-text">Ne' Gandeng</span></a>
        <nav class="menu">
            <a href="<?= site_url('unit') ?>" class="<?= url_is('unit*') ? 'active' : '' ?>">Unit</a>
            <a href="<?= site_url('/') ?>#cara-pesan">Cara pesan</a>
            <a href="<?= site_url('/') ?>#lokasi">Lokasi</a>
            <?php if (session()->get('role') === 'user'): ?>
                <a href="<?= site_url('penyewaan') ?>" class="<?= url_is('penyewaan') ? 'active' : '' ?>">Pesanan saya</a>
            <?php endif ?>
        </nav>
        <div class="head-actions">
            <?php if (session()->get('user_id')): ?>
                <?php if (session()->get('role') === 'admin'): ?>
                    <a class="btn btn-ghost btn-sm" href="<?= site_url('admin') ?>">Dashboard</a>
                <?php endif ?>
                <form action="<?= site_url('logout') ?>" method="post"><?= csrf_field() ?><button class="btn btn-ghost btn-sm" type="submit">Keluar</button></form>
            <?php else: ?>
                <a class="btn btn-ghost btn-sm" href="<?= site_url('login') ?>">Masuk</a>
                <a class="btn btn-sm" href="<?= site_url('penyewaan/baru') ?>">Pesan</a>
            <?php endif ?>
        </div>
    </div>
</header>

<?= $this->renderSection('hero') ?>

<?php if (! ($bare ?? false)): ?>
<main class="<?= ($fullWidth ?? false) ? '' : 'wrap page' ?>">
    <?php if ($fullWidth ?? false): ?><div class="wrap" style="padding-top:18px"><?= $this->include('partials/flash') ?></div><?php else: ?><?= $this->include('partials/flash') ?><?php endif ?>
    <?= $this->renderSection('content') ?>
</main>
<?php endif ?>

<footer class="site-foot">
    <div class="wrap">
        <div><strong style="color:#fff">Desa Wisata Ne' Gandeng</strong><br>Toraja Utara, Sulawesi Selatan</div>
        <div>Check-in <?= esc(config(\Config\Wisata::class)->checkIn) ?> · Check-out <?= esc(config(\Config\Wisata::class)->checkOut) ?><br>Pembayaran aman lewat Midtrans</div>
        <div>&copy; <?= date('Y') ?> Ne' Gandeng</div>
    </div>
</footer>
<?= $this->renderSection('scripts') ?>
</body>
</html>
