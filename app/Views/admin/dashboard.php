<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $max = max(1, max($monthly)); $bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; ?>
<div class="admin-head"><div><div class="eyebrow">Ringkasan</div><h1 style="margin:0">Dashboard</h1></div></div>

<div class="stats">
    <div class="card"><div class="stat-label">Pendapatan <?= $year ?></div><div class="stat-value"><?= rupiah($stats['revenue']) ?></div><div class="muted small"><?= (int) $stats['paid'] ?> pesanan lunas</div></div>
    <div class="card"><div class="stat-label">Menunggu bayar</div><div class="stat-value"><?= (int) $stats['pending'] ?></div><a class="small" href="<?= site_url('admin/penyewaan?status=pending') ?>">Lihat</a></div>
    <div class="card"><div class="stat-label">Refund diproses</div><div class="stat-value"><?= (int) $stats['refunds'] ?></div><a class="small" href="<?= site_url('admin/penyewaan?status=refund') ?>">Lihat</a></div>
    <div class="card"><div class="stat-label">Unit · Tamu</div><div class="stat-value"><?= (int) $stats['units'] ?> · <?= (int) $stats['guests'] ?></div></div>
</div>

<div class="card" style="margin-bottom:22px">
    <h2>Pendapatan per bulan (berdasarkan tanggal check-in)</h2>
    <div class="chart" role="img" aria-label="Pendapatan per bulan tahun <?= $year ?>">
        <?php foreach ($monthly as $m => $v): ?>
            <div class="bar <?= $v === 0 ? 'zero' : '' ?>" style="height:<?= max(2, round($v / $max * 100)) ?>%" title="<?= $bulan[$m - 1] ?>: <?= rupiah($v) ?>"></div>
        <?php endforeach ?>
    </div>
    <div class="chart-labels"><?php foreach ($bulan as $b): ?><span><?= $b ?></span><?php endforeach ?></div>
</div>

<div class="card table-wrap">
    <h2>Tamu yang akan datang</h2>
    <?php if (! $upcoming): ?>
        <p class="empty">Belum ada tamu terjadwal.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>Tamu</th><th>Unit</th><th>Tanggal</th><th class="num">Total</th></tr></thead>
        <tbody>
        <?php foreach ($upcoming as $b): ?>
            <tr><td style="font-weight:600"><?= esc($b['nama_penyewa']) ?></td><td><?= esc($b['nama_unit'] ?? '-') ?></td><td><?= tanggal($b['tanggal_mulai']) ?> → <?= tanggal($b['tanggal_selesai']) ?></td><td class="num"><?= rupiah($b['total_harga']) ?></td></tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
