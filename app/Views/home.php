<?= $this->extend('layouts/site') ?>

<?= $this->section('hero') ?>
<section class="hero">
    <img class="hero-img" src="<?= base_url('img/landing.jpg') ?>" alt="Deretan Tongkonan di Desa Wisata Ne' Gandeng">
    <div class="wrap">
        <div class="hero-body">
            <div class="eyebrow">Desa Wisata Ne' Gandeng · Toraja</div>
            <h1>Bermalam di dalam Tongkonan.</h1>
            <p>Rasakan hidup di rumah adat Toraja yang berusia ratusan tahun. Pilih Tongkonan atau Alang, cek tanggal kosong, dan bayar online dalam beberapa menit.</p>
            <div class="hero-actions">
                <a class="btn" href="<?= site_url('penyewaan/baru') ?>">Pesan sekarang</a>
                <a class="btn btn-light" href="<?= site_url('unit') ?>">Lihat semua unit</a>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="section">
    <div class="wrap">
        <div class="section-title">
            <div class="eyebrow">Pilihan menginap</div>
            <h2>Dua cara menginap, satu pengalaman budaya</h2>
        </div>
        <div class="grid-2">
            <div class="card price-card">
                <span class="badge badge-brand">Tongkonan</span>
                <h3 style="margin-top:12px">Rumah adat keluarga besar</h3>
                <p class="muted">Ruang luas untuk 5–6 orang di bawah atap melengkung berukir. Cocok untuk keluarga dan rombongan.</p>
                <div class="price"><?= isset($prices['tongkonan']) ? rupiah($prices['tongkonan']) : 'Segera' ?> <small>/ malam</small></div>
            </div>
            <div class="card price-card">
                <span class="badge badge-brand">Alang (lumbung)</span>
                <h3 style="margin-top:12px">Lumbung padi untuk berdua</h3>
                <p class="muted">Alang berukir yang ditata menjadi kamar hangat untuk 2 orang. Tenang, dekat sawah.</p>
                <div class="price"><?= isset($prices['lumbung']) ? rupiah($prices['lumbung']) : 'Segera' ?> <small>/ malam</small></div>
            </div>
        </div>
    </div>
</section>

<?php if ($units): ?>
<section class="section section-alt">
    <div class="wrap">
        <div class="section-title" style="display:flex;justify-content:space-between;align-items:end;max-width:none;gap:16px;flex-wrap:wrap">
            <div><div class="eyebrow">Unit tersedia</div><h2>Pilih tempat Anda bermalam</h2></div>
            <a href="<?= site_url('unit') ?>">Lihat semua →</a>
        </div>
        <div class="grid-3">
            <?php foreach (array_slice($units, 0, 3) as $unit): ?>
                <?= view('partials/unit_card', ['unit' => $unit]) ?>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>

<section class="section" id="cara-pesan">
    <div class="wrap">
        <div class="section-title">
            <div class="eyebrow">Cara pesan</div>
            <h2>Tiga langkah, tanpa telepon bolak-balik</h2>
        </div>
        <div class="grid-3">
            <div class="card"><div class="step-num">1</div><h3>Pilih unit &amp; tanggal</h3><p class="muted">Ketersediaan dicek langsung. Tanggal yang sudah dipesan orang lain tidak bisa diambil.</p></div>
            <div class="card"><div class="step-num">2</div><h3>Pakai kupon</h3><p class="muted">Punya kode promo? Masukkan, dan potongan harga langsung terlihat sebelum membayar.</p></div>
            <div class="card"><div class="step-num">3</div><h3>Bayar online</h3><p class="muted">QRIS, e-wallet, atau transfer bank lewat Midtrans. Status pesanan berubah otomatis setelah dibayar.</p></div>
        </div>
    </div>
</section>

<section class="section section-alt" id="lokasi">
    <div class="wrap grid-2" style="align-items:center">
        <div>
            <div class="eyebrow">Lokasi</div>
            <h2 class="display" style="font-size:2rem">Museum Ne' Gandeng, Toraja Utara</h2>
            <p class="muted">Sekitar 20 menit berkendara dari Rantepao. Tamu disambut pengelola desa, dan check-in mulai pukul <?= esc(config(\Config\Wisata::class)->checkIn) ?>.</p>
            <a class="btn" href="<?= site_url('penyewaan/baru') ?>">Pesan tanggal Anda</a>
        </div>
        <iframe class="map" title="Peta lokasi Ne' Gandeng" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.6041680985013!2d119.94583017472934!3d-2.9295453970467706!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d93c2e0271f617b%3A0xd8770c57a0d6da62!2sMuseum%20Ne&#39;%20Gandeng!5e0!3m2!1sid!2sid!4v1753866908704!5m2!1sid!2sid"></iframe>
    </div>
</section>
<?= $this->endSection() ?>
