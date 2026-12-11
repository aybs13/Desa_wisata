<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="admin-head">
    <div><div class="eyebrow">Pesanan</div><h1 style="margin:0">Penyewaan</h1></div>
    <form method="get" style="display:flex;gap:8px">
        <?php if ($status): ?><input type="hidden" name="status" value="<?= esc($status) ?>"><?php endif ?>
        <input type="search" name="q" value="<?= esc($q) ?>" placeholder="Cari nama, unit, kupon" style="width:240px">
        <button class="btn btn-ghost" type="submit">Cari</button>
    </form>
</div>
<div class="filters">
    <?php foreach (['' => 'Semua', 'pending' => 'Menunggu bayar', 'disetujui' => 'Lunas', 'refund' => 'Refund', 'dibatalkan' => 'Dibatalkan', 'ditolak' => 'Ditolak'] as $k => $v): ?>
        <a href="<?= site_url('admin/penyewaan' . ($k ? '?status=' . $k : '')) ?>" class="<?= $status === $k ? 'active' : '' ?>"><?= $v ?></a>
    <?php endforeach ?>
</div>
<div class="card table-wrap">
    <?php if (! $bookings): ?>
        <p class="empty">Tidak ada pesanan.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>#</th><th>Tamu</th><th>Unit &amp; tanggal</th><th class="num">Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($bookings as $b): [$label, $badge] = status_label($b['status']); ?>
            <tr>
                <td class="muted"><?= (int) $b['id'] ?></td>
                <td><div style="font-weight:600"><?= esc($b['nama_penyewa']) ?></div><div class="muted small">dipesan <?= tanggal($b['created_at'], true) ?></div></td>
                <td><div><?= esc($b['nama_unit'] ?? '-') ?></div><div class="muted small"><?= tanggal($b['tanggal_mulai']) ?> → <?= tanggal($b['tanggal_selesai']) ?></div></td>
                <td class="num"><div style="font-weight:700"><?= rupiah($b['total_harga']) ?></div><?php if ($b['kupon_kode']): ?><div class="muted small"><?= esc($b['kupon_kode']) ?> −<?= rupiah($b['diskon']) ?></div><?php endif ?></td>
                <td>
                    <span class="badge <?= $badge ?>"><?= $label ?></span>
                    <?php if ($b['status_refund']): ?><div style="margin-top:4px"><span class="badge badge-brand" title="<?= esc($b['alasan_refund']) ?>">Refund <?= esc($b['status_refund']) ?></span></div><?php endif ?>
                </td>
                <td>
                    <div class="actions">
                        <form action="<?= site_url('admin/penyewaan/' . $b['id'] . '/status') ?>" method="post">
                            <?= csrf_field() ?>
                            <select name="status" aria-label="Status pesanan #<?= (int) $b['id'] ?>">
                                <?php foreach (['pending' => 'Menunggu bayar', 'disetujui' => 'Lunas', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan'] as $k => $v): ?>
                                    <option value="<?= $k ?>" <?= $b['status'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                                <?php endforeach ?>
                            </select>
                            <button class="btn btn-ghost btn-sm" type="submit">Simpan</button>
                        </form>
                        <?php if ($b['status_refund']): ?>
                        <form action="<?= site_url('admin/penyewaan/' . $b['id'] . '/refund') ?>" method="post">
                            <?= csrf_field() ?>
                            <select name="status_refund" aria-label="Refund pesanan #<?= (int) $b['id'] ?>">
                                <?php foreach (['diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $k => $v): ?>
                                    <option value="<?= $k ?>" <?= $b['status_refund'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                                <?php endforeach ?>
                            </select>
                            <button class="btn btn-ghost btn-sm" type="submit">Refund</button>
                        </form>
                        <?php endif ?>
                    </div>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
