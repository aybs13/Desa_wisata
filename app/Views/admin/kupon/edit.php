<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="min-h-screen px-4 py-10 bg-gradient-to-tr from-gray-100 to-gray-200">
    <div class="max-w-2xl mx-auto bg-white/80 backdrop-blur rounded-3xl shadow-lg p-8">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Kupon</h2>

        <form action="/admin/kupon/update<?= $kupon['id'] ?>" method="post" class="space-y-6">
            <?= csrf_field() ?>

            <div>
                <label for="kode" class="block mb-1 font-medium text-gray-700">Kode Kupon</label>
                <input type="text" id="kode" name="kode" value="<?= esc($kupon['kode']) ?>" required
                       class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="tipe" class="block mb-1 font-medium text-gray-700">Tipe Diskon</label>
                    <select name="tipe" id="tipe" required
                            class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                        <option value="persen" <?= $kupon['tipe'] == 'persen' ? 'selected' : '' ?>>Persen (%)</option>
                        <option value="nominal" <?= $kupon['tipe'] == 'nominal' ? 'selected' : '' ?>>Nominal (Rp)</option>
                    </select>
                </div>

                <div>
                    <label for="nilai" class="block mb-1 font-medium text-gray-700">Nilai Diskon</label>
                    <input type="number" name="nilai" id="nilai" value="<?= esc($kupon['nilai']) ?>" required min="1"
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                </div>
            </div>

            <div>
                <label for="status" class="block mb-1 font-medium text-gray-700">Status</label>
                <select name="status" id="status"
                        class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                    <option value="aktif" <?= $kupon['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= $kupon['status'] == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="tanggal_mulai" class="block mb-1 font-medium text-gray-700">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="<?= esc($kupon['tanggal_mulai']) ?>" required
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                </div>
                <div>
                    <label for="tanggal_selesai" class="block mb-1 font-medium text-gray-700">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="<?= esc($kupon['tanggal_selesai']) ?>" required
                           class="w-full rounded-xl border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
