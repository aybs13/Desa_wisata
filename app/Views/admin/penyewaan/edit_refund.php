<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="text-2xl font-bold mb-6">Edit Status Refund Penyewaan</h1>

<?php if(session()->getFlashdata('error')): ?>
  <div class="bg-red-100 text-red-800 p-3 rounded mb-4"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<form action="/admin/penyewaan/updateRefund/<?= $penyewaan['id'] ?>" method="post" class="max-w-md space-y-4">
  <?= csrf_field() ?>

  <div>
    <label class="block mb-1 font-semibold">Status Refund</label>
    <select name="status_refund" class="w-full border rounded px-3 py-2">
      <option value="belum" <?= $penyewaan['status_refund'] == 'belum' ? 'selected' : '' ?>>Belum</option>
      <option value="diproses" <?= $penyewaan['status_refund'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
      <option value="selesai" <?= $penyewaan['status_refund'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
    </select>
  </div>

  <div>
    <label class="block mb-1 font-semibold">Alasan Refund (Opsional)</label>
    <textarea name="alasan_refund" rows="4" class="w-full border rounded px-3 py-2"><?= esc($penyewaan['alasan_refund']) ?></textarea>
  </div>

  <button type="submit" class="bg-primary text-white px-4 py-2 rounded hover:bg-indigo-600 transition">Simpan</button>
</form>

<?= $this->endSection() ?>
