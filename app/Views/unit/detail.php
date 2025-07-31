<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="max-w-4xl mx-auto px-4 py-10">
    <!-- Judul dan Harga -->
    <header class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900"><?= esc($unit['nama_unit']) ?></h1>
        <p class="mt-1 text-sm text-gray-500">
            <?= ucfirst($unit['jenis']) ?> · <span class="font-semibold text-gray-700">Rp<?= number_format($unit['harga'], 0, ',', '.') ?></span>
        </p>
    </header>

    <!-- Gambar -->
    <?php if ($unit['gambar']): ?>
        <div class="rounded-xl overflow-hidden shadow-md mb-10 border border-gray-200">
            <img src="<?= base_url('uploads/unit/' . $unit['gambar']) ?>" alt="<?= esc($unit['nama_unit']) ?>" class="w-full h-64 object-cover">
        </div>
    <?php endif; ?>

    <!-- Deskripsi -->
    <section class="mb-10">
        <h2 class="text-lg font-semibold text-gray-800 mb-1">Deskripsi</h2>
        <p class="text-gray-700 text-sm leading-relaxed whitespace-pre-line"><?= nl2br(esc($unit['deskripsi'])) ?></p>
    </section>

    <!-- Tombol kembali -->
    <div class="flex justify-end">
        <a href="<?= base_url('/galeri-unit') ?>" class="inline-flex items-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-1.5 rounded-full text-xs font-medium transition">
            ← Kembali ke Galeri
        </a>
    </div>
</section>

<?= $this->endSection() ?>
