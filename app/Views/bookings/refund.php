<?= $this->extend('layouts/site') ?>
<?= $this->section('content') ?>
<div class="form-narrow" style="margin:0 auto">
    <a class="small" href="<?= site_url('penyewaan') ?>">← Pesanan saya</a>
    <h1 style="margin-top:8px">Ajukan refund</h1>
    <p class="muted"><?= esc($booking['nama_unit']) ?> · <?= tanggal($booking['tanggal_mulai']) ?> → <?= tanggal($booking['tanggal_selesai']) ?> · <?= rupiah($booking['total_harga']) ?></p>

    <?php if ($booking['status_refund']): ?>
        <div class="card">
            <p><span class="badge badge-brand">Refund <?= esc($booking['status_refund']) ?></span></p>
            <p class="muted" style="white-space:pre-line"><?= esc($booking['alasan_refund']) ?></p>
            <?php if ($whatsapp): ?>
                <a class="btn btn-block" target="_blank" rel="noopener"
                   href="https://wa.me/<?= esc($whatsapp, 'url') ?>?text=<?= rawurlencode("Halo Admin Ne' Gandeng, saya mengajukan refund untuk pesanan #" . $booking['id'] . '.') ?>">Hubungi admin via WhatsApp</a>
            <?php endif ?>
        </div>
    <?php else: ?>
        <form class="card" action="<?= site_url('penyewaan/' . $booking['id'] . '/refund') ?>" method="post">
            <?= csrf_field() ?>
            <div class="field">
                <label for="alasan">Alasan refund</label>
                <textarea id="alasan" name="alasan_refund" minlength="10" maxlength="1000" required><?= esc(old('alasan_refund')) ?></textarea>
                <div class="hint">Admin akan memeriksa dan menghubungi Anda.</div>
            </div>
            <button class="btn btn-block" type="submit">Kirim permintaan</button>
        </form>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
