<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-md mx-auto px-3 py-8">
    <h1 class="text-lg font-semibold text-gray-800 mb-5">Tambah Unit</h1>

    <form action="<?= base_url('/unit/store') ?>" method="post" enctype="multipart/form-data" class="space-y-4">
        <div>
            <label for="nama_unit" class="block text-xs font-medium text-gray-600 mb-1">Nama Unit</label>
            <input type="text" name="nama_unit" id="nama_unit"
                   class="w-full border border-gray-300 rounded-md px-2 py-1 text-sm focus:ring-1 focus:ring-emerald-500"
                   required>
        </div>

        <div>
            <label for="jenis" class="block text-xs font-medium text-gray-600 mb-1">Jenis</label>
            <select name="jenis" id="jenis"
                    class="w-full border border-gray-300 rounded-md px-2 py-1 text-sm bg-white focus:ring-1 focus:ring-emerald-500"
                    required>
                <option value="">Pilih</option>
                <option value="tongkonan">Tongkonan</option>
                <option value="lumbung">Lumbung</option>
            </select>
        </div>

        <div>
            <label for="harga" class="block text-xs font-medium text-gray-600 mb-1">Harga</label>
            <input type="number" name="harga" id="harga"
                   class="w-full border border-gray-300 rounded-md px-2 py-1 text-sm focus:ring-1 focus:ring-emerald-500"
                   required>
        </div>

        <div>
            <label for="deskripsi" class="block text-xs font-medium text-gray-600 mb-1">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="2"
                      class="w-full border border-gray-300 rounded-md px-2 py-1 text-sm focus:ring-1 focus:ring-emerald-500"></textarea>
        </div>

        <div>
            <label for="gambar" class="block text-xs font-medium text-gray-600 mb-1">Gambar</label>
            <input type="file" name="gambar" id="gambar"
                   class="w-full border border-gray-300 rounded-md px-2 py-1 text-sm file:mr-3 file:py-1 file:px-2 file:border-0 file:text-sm file:bg-gray-100 file:text-gray-700 file:rounded">
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-4 py-1.5 rounded-md transition">
                Simpan
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
