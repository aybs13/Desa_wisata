<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="admin-head"><div><div class="eyebrow">Katalog</div><h1 style="margin:0">Unit</h1></div><a class="btn" href="<?= site_url('admin/unit/baru') ?>">+ Tambah unit</a></div>
<div class="card table-wrap">
    <?php if (! $units): ?><p class="empty">Belum ada unit.</p><?php else: ?>
    <table>
        <thead><tr><th></th><th>Unit</th><th>Jenis</th><th class="num">Harga / malam</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($units as $u): ?>
            <tr>
                <td style="width:76px"><img class="thumb" src="<?= unit_image($u['gambar']) ?? base_url('img/landing.jpg') ?>" alt=""></td>
                <td style="font-weight:600"><?= esc($u['nama_unit']) ?></td>
                <td><?= esc(jenis_label($u['jenis'])) ?></td>
                <td class="num"><?= rupiah($u['harga']) ?></td>
                <td><span class="badge <?= $u['status'] === 'tersedia' ? 'badge-ok' : 'badge-muted' ?>"><?= esc($u['status']) ?></span></td>
                <td><div class="actions">
                    <a class="btn btn-ghost btn-sm" href="<?= site_url('admin/unit/' . $u['id'] . '/edit') ?>">Ubah</a>
                    <form action="<?= site_url('admin/unit/' . $u['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus <?= esc($u['nama_unit'], 'js') ?>?')"><?= csrf_field() ?><button class="btn btn-danger btn-sm" type="submit">Hapus</button></form>
                </div></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
