<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    body {
        background: linear-gradient(to right, #f4f7fa, #eef1f4);
        font-family: 'Inter', sans-serif;
    }
</style>

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-2xl bg-white/80 backdrop-blur-md rounded-3xl shadow-lg p-8">
        <h2 class="text-2xl font-semibold text-blue-700 mb-6 text-center">Tambah Kupon Diskon</h2>

        <form action="/admin/kupon/store" method="post" class="space-y-4">
            <?= csrf_field() ?>

            <div>
                <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">Kode Kupon</label>
                <input type="text" id="kode" name="kode" required
                       class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="tipe" class="block text-sm font-medium text-gray-700 mb-1">Tipe Diskon</label>
                    <select name="tipe" id="tipe" required
                            class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option selected disabled value="">Pilih Tipe</option>
                        <option value="persen">Persen (%)</option>
                        <option value="nominal">Nominal (Rp)</option>
                    </select>
                </div>

                <div>
                    <label for="nilai" class="block text-sm font-medium text-gray-700 mb-1">Nilai Diskon</label>
                    <input type="number" name="nilai" id="nilai" min="1" required
                           class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Kupon</label>
                <select name="status" id="status"
                        class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="aktif" selected>Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" required
                           class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" required
                           class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition-all">
                Simpan Kupon
            </button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
