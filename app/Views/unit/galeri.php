<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-6 py-16">
    <h1 class="text-5xl font-bold text-center text-gray-900 mb-16 leading-tight tracking-tight">
        Jelajahi Unit Kami
    </h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-6 py-4 rounded-xl shadow text-center mb-10">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
        <?php foreach ($units as $unit): ?>
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden flex flex-col">
                <div class="relative w-full h-56">

                    <!-- Gambar unit -->
                    <?php if (!empty($unit['gambar'])): ?>
                        <img src="<?= base_url('uploads/unit/' . $unit['gambar']) ?>"
                             alt="<?= esc($unit['nama_unit']) ?>"
                             class="w-full h-full object-cover block z-0">
                    <?php else: ?>
                        <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                            Tidak ada gambar
                        </div>
                    <?php endif; ?>

                    <!-- Overlay nama unit -->
                    <div class="absolute bottom-0 left-0 w-full bg-black bg-opacity-60 px-4 py-2 z-10">
                        <h2 class="text-white text-base font-semibold truncate">
                            <?= esc($unit['nama_unit'] ?? 'Tanpa Nama') ?>
                        </h2>
                    </div>
                </div>

                <!-- Detail unit -->
                <div class="flex-1 p-6 flex flex-col justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-3">
                            <?= ucfirst($unit['jenis']) ?> • Rp<?= number_format($unit['harga'], 0, ',', '.') ?>
                        </p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            <?= character_limiter(strip_tags($unit['deskripsi']), 100) ?>
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2 mt-6">
                        <a href="<?= base_url('/unit/' . $unit['id']) ?>"
                           class="bg-indigo-600 text-white px-4 py-2 text-sm rounded-full hover:bg-indigo-700 transition">
                            Lihat Detail
                        </a>

                        <?php if (session()->get('role') === 'admin'): ?>
                            <a href="<?= base_url('unit/edit/' . $unit['id']) ?>"
                               class="bg-yellow-500 text-white px-4 py-2 text-sm rounded-full hover:bg-yellow-600 transition">
                                Edit
                            </a>
                            <form action="<?= base_url('unit/delete/' . $unit['id']) ?>" method="post"
                                  onsubmit="return confirm('Yakin ingin menghapus unit ini?');">
                                <?= csrf_field() ?>
                                <button type="submit"
                                        class="bg-red-500 text-white px-4 py-2 text-sm rounded-full hover:bg-red-600 transition">
                                    Hapus
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>
