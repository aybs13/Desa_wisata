<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-center mb-10">Statistik Penyewaan</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white shadow rounded p-6 text-center">
            <p class="text-gray-500">Total Penyewaan</p>
            <p class="text-3xl font-bold text-blue-600"><?= $totalPenyewaan ?></p>
        </div>
        <div class="bg-white shadow rounded p-6 text-center">
            <p class="text-gray-500">Total Pendapatan</p>
            <p class="text-3xl font-bold text-green-600">Rp<?= number_format($totalPendapatan, 0, ',', '.') ?></p>
        </div>
        <div class="bg-white shadow rounded p-6 text-center">
            <p class="text-gray-500">Kupon Terpakai</p>
            <p class="text-3xl font-bold text-purple-600"><?= $kuponTerpakai ?></p>
        </div>
        <div class="bg-white shadow rounded p-6 text-center">
            <p class="text-gray-500">Unit Favorit</p>
            <p class="text-2xl font-bold text-red-600">
                <?= $unitFavorit['nama_unit'] ?? 'Belum Ada' ?>
            </p>
        </div>
    </div>

    <h2 class="text-2xl font-semibold mb-4">Pendapatan Bulanan (<?= date('Y') ?>)</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow rounded">
            <thead>
                <tr class="bg-gray-200 text-gray-700 text-left">
                    <th class="px-4 py-2">Bulan</th>
                    <th class="px-4 py-2">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendapatanBulanan as $item): ?>
                    <tr class="border-t">
                        <td class="px-4 py-2"><?= date("F", mktime(0, 0, 0, $item['bulan'], 10)) ?></td>
                        <td class="px-4 py-2">Rp<?= number_format($item['total'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach ?>
                <?php if (empty($pendapatanBulanan)): ?>
                    <tr><td colspan="2" class="px-4 py-2 text-center text-gray-500">Belum ada data</td></tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
