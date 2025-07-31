<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
  <h1 class="text-3xl font-bold text-gray-900">Data Penyewaan</h1>
  <a href="/penyewaan/create" class="bg-primary hover:bg-indigo-600 text-white px-5 py-2 rounded shadow transition">+ Tambah Penyewaan</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4">
    <?= session()->getFlashdata('success') ?>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">
    <?= session()->getFlashdata('error') ?>
  </div>
<?php endif; ?>

<div class="overflow-x-auto bg-white shadow-lg rounded-lg">
  <table class="min-w-full divide-y divide-gray-200 text-sm text-center">
    <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
      <tr>
        <th class="py-3 px-4">Nama Penyewa</th>
        <th class="py-3 px-4">Unit</th>
        <th class="py-3 px-4">Tanggal</th>
        <th class="py-3 px-4">Jam</th>
        <th class="py-3 px-4">Total Harga</th>
        <th class="py-3 px-4">Status</th>
        <th class="py-3 px-4">Refund</th>
        <th class="py-3 px-4">Aksi</th>
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200 text-gray-800">
      <?php foreach ($penyewaan as $p): ?>
        <tr class="hover:bg-gray-50">
          <td class="py-3 px-4 font-medium"><?= esc($p['nama_penyewa']) ?></td>
          <td class="py-3 px-4">
            <?= esc($p['nama_unit'] ?? '-') ?><br>
            <span class="text-xs text-gray-500">(<?= esc($p['jenis'] ?? '-') ?>)</span>
          </td>
          <td class="py-3 px-4">
            <?= date('d/m/Y', strtotime($p['tanggal_mulai'])) ?> -<br>
            <?= date('d/m/Y', strtotime($p['tanggal_selesai'])) ?>
          </td>
          <td class="py-3 px-4">
            <?= esc($p['jam_mulai']) ?> - <?= esc($p['jam_selesai']) ?>
          </td>
          <td class="py-3 px-4 font-semibold text-gray-900">Rp<?= number_format($p['total_harga'], 0, ',', '.') ?></td>
          <td class="py-3 px-4">
            <?php if ($p['status'] == 'pending'): ?>
              <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded">Pending</span>
            <?php elseif ($p['status'] == 'disetujui'): ?>
              <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Disetujui</span>
            <?php else: ?>
              <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded">Ditolak</span>
            <?php endif; ?>
          </td>
          <td class="py-3 px-4 text-xs">
            <?php if ($p['status_refund']): ?>
              <span class="block font-semibold mb-1">
                <?= ucfirst($p['status_refund']) ?>
              </span>
              <?php if (!empty($p['alasan_refund'])): ?>
                <span class="text-gray-500 italic"><?= esc($p['alasan_refund']) ?></span>
              <?php endif; ?>
            <?php else: ?>
              <span class="text-gray-400 italic">-</span>
            <?php endif; ?>
          </td>
          <td class="py-3 px-4 space-y-1">
            <?php if ($p['status'] == 'pending'): ?>
              <a href="/penyewaan/bayar/<?= $p['id'] ?>" class="block bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-1 rounded text-xs">
                💳 Bayar
              </a>
            <?php endif; ?>

            <form action="/penyewaan/delete/<?= $p['id'] ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus penyewaan ini?')">
              <?= csrf_field() ?>
              <button class="block bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs w-full">🗑️ Hapus</button>
            </form>
            <?php if ($p['status'] === 'disetujui' && $p['status_refund'] === 'belum'): ?>
                <a href="/penyewaan/refund/<?= $p['id'] ?>" class="block bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs mt-1">
                    ♻️ Ajukan Refund
                </a>
            <?php elseif ($p['status_refund'] === 'selesai'): ?>
                <span class="block bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs mt-1">✔️ Sudah Refund</span>
            <?php elseif ($p['status_refund'] === 'diproses'): ?>
                <span class="block bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs mt-1">⌛ Refund Diproses</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
