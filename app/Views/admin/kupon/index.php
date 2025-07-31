<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    body {
        background: linear-gradient(to right, #f7fafc, #edf2f7);
        font-family: 'Inter', sans-serif;
    }
</style>

<div class="min-h-screen px-4 py-10">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Kupon</h2>
            <a href="/admin/kupon/create"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl shadow-sm transition-all text-sm font-semibold">
                + Tambah Kupon
            </a>
        </div>

        <div class="bg-white/70 backdrop-blur-md rounded-3xl shadow overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-700">
                <thead class="bg-blue-100 text-blue-900 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Kode</th>
                        <th class="px-6 py-4">Tipe</th>
                        <th class="px-6 py-4">Nilai</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Masa Berlaku</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (!empty($kupon)) : ?>
                        <?php foreach ($kupon as $k): ?>
                            <tr class="hover:bg-gray-50 transition-all">
                                <td class="px-6 py-4 font-medium"><?= esc($k['kode']) ?></td>
                                <td class="px-6 py-4 capitalize"><?= esc($k['tipe']) ?></td>
                                <td class="px-6 py-4"><?= esc($k['nilai']) ?><?= $k['tipe'] === 'persen' ? '%' : ' Rp' ?></td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                                        <?= $k['status'] === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                        <?= esc($k['status']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4"><?= esc($k['tanggal_mulai']) ?> - <?= esc($k['tanggal_selesai']) ?></td>
                                <td class="px-6 py-4 text-center space-x-2">
                                    <a href="/admin/kupon/edit/<?= $k['id'] ?>"
                                       class="inline-block bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-1 rounded-lg text-xs font-medium">
                                        Edit
                                    </a>
                                    <a href="/admin/kupon/delete/<?= $k['id'] ?>"
                                       onclick="return confirm('Hapus kupon?')"
                                       class="inline-block bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded-lg text-xs font-medium">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-6 text-gray-500">Belum ada kupon.</td>
                        </tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
