<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="text-3xl font-bold mb-6">Data Penyewaan (Admin)</h1>

<?php if(session()->getFlashdata('success')): ?>
  <div class="bg-green-100 text-green-800 p-3 rounded mb-4"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>
  <div class="bg-red-100 text-red-800 p-3 rounded mb-4"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<table class="min-w-full bg-white rounded shadow overflow-hidden text-center text-sm">
  <thead class="bg-gray-100 text-gray-700 uppercase">
    <tr>
      <th class="p-3">Nama Penyewa</th>
      <th class="p-3">Unit</th>
      <th class="p-3">Tanggal</th>
      <th class="p-3">Status</th>
      <th class="p-3">Status Refund</th>
      <th class="p-3">Aksi</th>
    </tr>
  </thead>
  <tbody class="divide-y divide-gray-200">
    <?php foreach($penyewaan as $p): ?>
    <tr>
      <td class="p-3"><?= esc($p['nama_penyewa']) ?></td>
      <td class="p-3"><?= esc($p['nama_unit'] ?? '-') ?> (<?= esc($p['jenis'] ?? '-') ?>)</td>
      <td class="p-3"><?= date('d/m/Y', strtotime($p['tanggal_mulai'])) ?> - <?= date('d/m/Y', strtotime($p['tanggal_selesai'])) ?></td>
      <td class="p-3">
        <?php if($p['status'] == 'pending'): ?>
          <span class="bg-yellow-100 text-yellow-800 px-2 rounded text-xs">Pending</span>
        <?php elseif($p['status'] == 'disetujui'): ?>
          <span class="bg-green-100 text-green-800 px-2 rounded text-xs">Disetujui</span>
        <?php else: ?>
          <span class="bg-red-100 text-red-800 px-2 rounded text-xs">Ditolak</span>
        <?php endif; ?>
      </td>
      <td class="p-3">
        <?php if($p['status_refund']): ?>
          <span class="font-semibold"><?= ucfirst($p['status_refund']) ?></span><br>
          <?php if($p['alasan_refund']): ?>
            <small class="italic text-gray-600"><?= esc($p['alasan_refund']) ?></small>
          <?php endif; ?>
        <?php else: ?>
          <span class="text-gray-400 italic">Belum ada</span>
        <?php endif; ?>
      </td>
      <td class="p-3 space-y-1">
        <a href="/admin/penyewaan/editRefund/<?= $p['id'] ?>" class="inline-block bg-primary hover:bg-indigo-600 text-white px-3 py-1 rounded text-xs">Edit Refund</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?= $this->endSection() ?>
