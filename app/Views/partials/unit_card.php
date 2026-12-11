<?php $img = unit_image($unit['gambar']) ?? base_url('img/landing.jpg'); ?>
<article class="card unit-card">
    <img class="unit-img" src="<?= $img ?>" alt="<?= esc($unit['nama_unit']) ?>" loading="lazy">
    <div class="unit-body">
        <span class="badge badge-brand" style="align-self:flex-start"><?= esc(jenis_label($unit['jenis'])) ?></span>
        <h3 style="margin:0"><?= esc($unit['nama_unit']) ?></h3>
        <p><?= esc($unit['deskripsi'] ?? '') ?></p>
        <div class="unit-foot">
            <div class="price"><?= rupiah($unit['harga']) ?> <small>/ malam</small></div>
            <a class="btn btn-sm" href="<?= site_url('unit/' . $unit['id']) ?>">Lihat</a>
        </div>
    </div>
</article>
