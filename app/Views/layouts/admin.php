<!doctype html>
<html lang="id">
<head>
    <?= $this->include('partials/head') ?>
</head>
<body>
<div class="admin">
    <aside class="side">
        <a class="logo" href="<?= site_url('admin') ?>"><?= $this->include('partials/logo') ?><span class="logo-text">Ne' Gandeng</span></a>
        <nav>
            <a href="<?= site_url('admin') ?>" class="<?= url_is('admin') ? 'active' : '' ?>">Dashboard</a>
            <a href="<?= site_url('admin/penyewaan') ?>" class="<?= url_is('admin/penyewaan*') ? 'active' : '' ?>">Penyewaan</a>
            <a href="<?= site_url('admin/unit') ?>" class="<?= url_is('admin/unit*') ? 'active' : '' ?>">Unit</a>
            <a href="<?= site_url('admin/kupon') ?>" class="<?= url_is('admin/kupon*') ? 'active' : '' ?>">Kupon</a>
            <a href="<?= site_url('/') ?>">Lihat situs ↗</a>
        </nav>
        <div class="side-foot">
            <?= esc(session()->get('username')) ?>
            <form action="<?= site_url('logout') ?>" method="post"><?= csrf_field() ?><button class="btn btn-ghost btn-sm" type="submit">Keluar</button></form>
        </div>
    </aside>
    <main class="admin-main">
        <?= $this->include('partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </main>
</div>
</body>
</html>
