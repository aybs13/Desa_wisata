<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $e = $unit !== null; $jenis = old('jenis', $unit['jenis'] ?? 'tongkonan'); $status = old('status', $unit['status'] ?? 'tersedia'); ?>
<a class="small" href="<?= site_url('admin/unit') ?>">← Unit</a>
<h1 style="margin-top:8px"><?= $e ? 'Ubah unit' : 'Tambah unit' ?></h1>
<form class="card form-narrow" action="<?= site_url($e ? 'admin/unit/' . $unit['id'] : 'admin/unit') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="field"><label for="nama_unit">Nama unit</label><input id="nama_unit" name="nama_unit" type="text" maxlength="120" value="<?= esc(old('nama_unit', $unit['nama_unit'] ?? '')) ?>" required></div>
    <div class="field-row">
        <div class="field"><label for="jenis">Jenis</label><select id="jenis" name="jenis">
            <?php foreach (config(\Config\Wisata::class)->jenis as $k => $v): ?><option value="<?= $k ?>" <?= $jenis === $k ? 'selected' : '' ?>><?= esc($v) ?></option><?php endforeach ?>
        </select></div>
        <div class="field"><label for="harga">Harga per malam (Rp)</label><input id="harga" name="harga" type="number" min="1000" step="1000" value="<?= esc(old('harga', (string) ($unit['harga'] ?? ''))) ?>" required></div>
    </div>
    <div class="field"><label for="status">Status</label><select id="status" name="status">
        <option value="tersedia" <?= $status === 'tersedia' ? 'selected' : '' ?>>Tersedia (bisa dipesan)</option>
        <option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : '' ?>>Nonaktif (disembunyikan)</option>
    </select></div>
    <div class="field"><label for="deskripsi">Deskripsi</label><textarea id="deskripsi" name="deskripsi" maxlength="2000"><?= esc(old('deskripsi', $unit['deskripsi'] ?? '')) ?></textarea></div>
    <div class="field">
        <label for="gambar">Foto <?= $e ? '(kosongkan bila tidak diganti)' : '' ?></label>
        <?php if ($e && ($img = unit_image($unit['gambar']))): ?><img src="<?= $img ?>" alt="" style="width:200px;border-radius:12px;margin-bottom:8px"><?php endif ?>
        <input id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp">
        <div class="hint">JPG, PNG, atau WebP, maksimal 4 MB.</div>
    </div>
    <button class="btn btn-block" type="submit"><?= $e ? 'Simpan perubahan' : 'Tambah unit' ?></button>
</form>
<?= $this->endSection() ?>
