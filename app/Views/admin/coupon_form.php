<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $e = $coupon !== null; $tipe = old('tipe', $coupon['tipe'] ?? 'persen'); $status = old('status', $coupon['status'] ?? 'aktif'); ?>
<a class="small" href="<?= site_url('admin/kupon') ?>">← Kupon</a>
<h1 style="margin-top:8px"><?= $e ? 'Ubah kupon' : 'Tambah kupon' ?></h1>
<form class="card form-narrow" action="<?= site_url($e ? 'admin/kupon/' . $coupon['id'] : 'admin/kupon') ?>" method="post">
    <?= csrf_field() ?>
    <div class="field"><label for="kode">Kode</label><input id="kode" name="kode" type="text" maxlength="50" value="<?= esc(old('kode', $coupon['kode'] ?? '')) ?>" style="text-transform:uppercase" required><div class="hint">Huruf dan angka saja, contoh TORAJA10.</div></div>
    <div class="field-row">
        <div class="field"><label for="tipe">Jenis potongan</label><select id="tipe" name="tipe">
            <option value="persen" <?= $tipe === 'persen' ? 'selected' : '' ?>>Persen (%)</option>
            <option value="rupiah" <?= $tipe === 'rupiah' ? 'selected' : '' ?>>Nominal (Rp)</option>
        </select></div>
        <div class="field"><label for="nilai">Nilai</label><input id="nilai" name="nilai" type="number" min="1" value="<?= esc(old('nilai', (string) ($coupon['nilai'] ?? ''))) ?>" required></div>
    </div>
    <div class="field-row">
        <div class="field"><label for="mulai">Mulai</label><input id="mulai" name="tanggal_mulai" type="date" value="<?= esc(old('tanggal_mulai', $coupon['tanggal_mulai'] ?? date('Y-m-d'))) ?>" required></div>
        <div class="field"><label for="selesai">Berakhir</label><input id="selesai" name="tanggal_selesai" type="date" value="<?= esc(old('tanggal_selesai', $coupon['tanggal_selesai'] ?? date('Y-m-d', strtotime('+1 month')))) ?>" required></div>
    </div>
    <div class="field"><label for="status">Status</label><select id="status" name="status">
        <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
    </select></div>
    <button class="btn btn-block" type="submit"><?= $e ? 'Simpan perubahan' : 'Tambah kupon' ?></button>
</form>
<?= $this->endSection() ?>
