<?= $this->extend('layouts/site') ?>
<?= $this->section('content') ?>
<?php $img = unit_image($unit['gambar']) ?? base_url('img/landing.jpg'); $cfg = config(\Config\Wisata::class); ?>
<a class="small" href="<?= site_url('unit') ?>">← Semua unit</a>
<div class="booking" style="margin-top:14px">
    <div>
        <img src="<?= $img ?>" alt="<?= esc($unit['nama_unit']) ?>" style="width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:var(--radius)">
        <div style="margin-top:22px">
            <span class="badge badge-brand"><?= esc(jenis_label($unit['jenis'])) ?></span>
            <h1 style="margin-top:10px"><?= esc($unit['nama_unit']) ?></h1>
            <p class="muted" style="white-space:pre-line"><?= esc($unit['deskripsi'] ?? '') ?></p>
        </div>
    </div>
    <aside class="card summary">
        <div class="price" style="font-size:1.6rem"><?= rupiah($unit['harga']) ?> <small>/ malam</small></div>
        <div class="summary-row"><span>Check-in</span><strong><?= esc($cfg->checkIn) ?></strong></div>
        <div class="summary-row"><span>Check-out</span><strong><?= esc($cfg->checkOut) ?></strong></div>
        <div class="summary-row"><span>Maksimal</span><strong><?= (int) $cfg->maxNights ?> malam</strong></div>
        <a class="btn btn-block" style="margin-top:14px" href="<?= site_url('penyewaan/baru?unit=' . $unit['id']) ?>">Pilih tanggal</a>
        <p class="muted small" style="margin:10px 0 0">Anda akan diminta masuk atau mendaftar sebelum memesan.</p>
    </aside>
</div>
<?= $this->endSection() ?>
