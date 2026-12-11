<?= $this->extend('layouts/site') ?>
<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:end;gap:12px;flex-wrap:wrap;margin-bottom:18px">
    <div><div class="eyebrow">Akun saya</div><h1 style="margin:0">Pesanan saya</h1></div>
    <a class="btn" href="<?= site_url('penyewaan/baru') ?>">+ Pesan lagi</a>
</div>
<?php if (! $bookings): ?>
    <div class="card empty">
        <p>Anda belum punya pesanan.</p>
        <a class="btn" href="<?= site_url('unit') ?>">Lihat unit</a>
    </div>
<?php else: ?>
<div style="display:grid;gap:14px">
<?php foreach ($bookings as $b): [$label, $badge] = status_label($b['status']); ?>
    <article class="card booking-item">
        <img src="<?= unit_image($b['gambar']) ?? base_url('img/landing.jpg') ?>" alt="">
        <div>
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                <h3 style="margin:0"><?= esc($b['nama_unit'] ?? 'Unit dihapus') ?></h3>
                <span class="badge <?= $badge ?>"><?= $label ?></span>
                <?php if ($b['status_refund']): ?><span class="badge badge-brand">Refund <?= esc($b['status_refund']) ?></span><?php endif ?>
            </div>
            <div class="booking-meta" style="margin-top:6px">
                <span><?= tanggal($b['tanggal_mulai']) ?> → <?= tanggal($b['tanggal_selesai']) ?></span>
                <span>Atas nama <?= esc($b['nama_penyewa']) ?></span>
                <span>#<?= (int) $b['id'] ?></span>
                <?php if ($b['kupon_kode']): ?><span>Kupon <?= esc($b['kupon_kode']) ?> (−<?= rupiah($b['diskon']) ?>)</span><?php endif ?>
            </div>
        </div>
        <div class="booking-side">
            <div class="price"><?= rupiah($b['total_harga']) ?></div>
            <?php if ($b['status'] === 'pending'): ?>
                <div style="display:flex;gap:6px">
                    <form action="<?= site_url('penyewaan/' . $b['id'] . '/batal') ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini?')"><?= csrf_field() ?><button class="btn btn-ghost btn-sm" type="submit">Batalkan</button></form>
                    <a class="btn btn-sm" href="<?= site_url('penyewaan/' . $b['id'] . '/bayar') ?>">Bayar</a>
                </div>
            <?php elseif ($b['status'] === 'disetujui' && ! $b['status_refund']): ?>
                <a class="small" href="<?= site_url('penyewaan/' . $b['id'] . '/refund') ?>">Ajukan refund</a>
            <?php endif ?>
        </div>
    </article>
<?php endforeach ?>
</div>
<?php endif ?>
<?= $this->endSection() ?>
