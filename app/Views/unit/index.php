<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-lg mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Tambah Unit Baru</h1>

    <form action="<?= base_url('/unit/store') ?>" method="post" enctype="multipart/form-data" class="space-y-5">
        <div>
            <label for="nama_unit" class="block text-sm font-medium text-gray-700 mb-1">Nama Unit</label>
            <input type="text" name="nama_unit" id="nama_unit"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                   required>
        </div>

        <div>
            <label for="jenis" class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
            <select name="jenis" id="jenis"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500"
                    required>
                <option value="">Pilih Jenis</option>
                <option value="tongkonan">Tongkonan</option>
                <option value="lumbung">Lumbung</option>
            </select>
        </div>

        <div>
            <label for="harga" class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
            <input type="number" name="harga" id="harga"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                   required>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="3"
                      class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
        </div>

        <div>
            <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
            <input type="file" name="gambar" id="gambar"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm file:bg-gray-100 file:border-0 file:rounded-md file:px-4 file:py-2 file:text-sm file:text-gray-700 file:hover:bg-gray-200">
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2 rounded-lg text-sm transition">
                Simpan
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
