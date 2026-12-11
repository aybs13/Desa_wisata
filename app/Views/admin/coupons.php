<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="admin-head"><div><div class="eyebrow">Promo</div><h1 style="margin:0">Kupon</h1></div><a class="btn" href="<?= site_url('admin/kupon/baru') ?>">+ Tambah kupon</a></div>
<div class="card table-wrap">
    <?php if (! $coupons): ?><p class="empty">Belum ada kupon.</p><?php else: ?>
    <table>
        <thead><tr><th>Kode</th><th>Potongan</th><th>Berlaku</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($coupons as $c): $expired = $c['tanggal_selesai'] < date('Y-m-d'); ?>
            <tr>
                <td style="font-weight:700;letter-spacing:.04em"><?= esc($c['kode']) ?></td>
                <td><?= $c['tipe'] === 'persen' ? (int) $c['nilai'] . '%' : rupiah($c['nilai']) ?></td>
                <td><?= tanggal($c['tanggal_mulai']) ?> → <?= tanggal($c['tanggal_selesai']) ?></td>
                <td><span class="badge <?= $c['status'] === 'aktif' && ! $expired ? 'badge-ok' : 'badge-muted' ?>"><?= $expired ? 'kedaluwarsa' : esc($c['status']) ?></span></td>
                <td><div class="actions">
                    <a class="btn btn-ghost btn-sm" href="<?= site_url('admin/kupon/' . $c['id'] . '/edit') ?>">Ubah</a>
                    <form action="<?= site_url('admin/kupon/' . $c['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus kupon <?= esc($c['kode'], 'js') ?>?')"><?= csrf_field() ?><button class="btn btn-danger btn-sm" type="submit">Hapus</button></form>
                </div></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
