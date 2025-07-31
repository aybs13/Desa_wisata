<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto px-6 py-16">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">✏️ Edit Unit</h1>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-50 border border-red-300 text-red-700 px-6 py-4 rounded-2xl mb-6 shadow-sm">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('unit/update/' . $unit['id']) ?>" method="post" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded-3xl shadow-lg p-8 space-y-6">
        <?= csrf_field() ?>

        <div>
            <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Unit</label>
            <input type="text" name="nama" id="nama" value="<?= esc($unit['nama_unit']) ?>" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 bg-gray-50 text-gray-800" required>
        </div>

        <div>
            <label for="harga" class="block text-sm font-semibold text-gray-700 mb-2">Harga</label>
            <input type="number" name="harga" id="harga" value="<?= esc($unit['harga']) ?>" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 bg-gray-50 text-gray-800" required>
        </div>

        <div>
            <label for="tipe" class="block text-sm font-semibold text-gray-700 mb-2">Jenis Unit</label>
            <select name="tipe" id="tipe" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 bg-gray-50 text-gray-800" required>
                <option value="tongkonan" <?= $unit['jenis'] === 'tongkonan' ? 'selected' : '' ?>>Tongkonan</option>
                <option value="lumbung" <?= $unit['jenis'] === 'lumbung' ? 'selected' : '' ?>>Lumbung</option>
            </select>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="4" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 bg-gray-50 text-gray-800" required><?= esc($unit['deskripsi']) ?></textarea>
        </div>

        <div>
            <label for="gambar" class="block text-sm font-semibold text-gray-700 mb-2">Gambar Baru (opsional)</label>
            <input type="file" name="gambar" id="gambar" class="w-full px-4 py-2 rounded-xl border border-gray-300 bg-white text-gray-800">
            <?php if ($unit['gambar']): ?>
                <div class="mt-4">
                    <img src="<?= base_url('uploads/unit/' . $unit['gambar']) ?>" alt="gambar lama" class="w-48 rounded-2xl border border-gray-200 shadow">
                </div>
            <?php endif; ?>
        </div>

        <div class="pt-4 flex justify-between items-center">
            <button type="submit" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-2xl font-semibold transition shadow-md">
                💾 Simpan Perubahan
            </button>
            <a href="<?= base_url('galeri-unit') ?>" class="text-gray-600 hover:underline">
                Batal
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
