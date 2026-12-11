<?= $this->extend('layouts/site') ?>
<?= $this->section('content') ?>
<div class="eyebrow">Unit</div>
<h1>Pilih tempat bermalam</h1>
<div class="filters" style="margin-top:12px">
    <a href="<?= site_url('unit') ?>" class="<?= ! $jenis ? 'active' : '' ?>">Semua</a>
    <a href="<?= site_url('unit?jenis=tongkonan') ?>" class="<?= $jenis === 'tongkonan' ? 'active' : '' ?>">Tongkonan</a>
    <a href="<?= site_url('unit?jenis=lumbung') ?>" class="<?= $jenis === 'lumbung' ? 'active' : '' ?>">Alang (lumbung)</a>
</div>
<?php if (! $units): ?>
    <div class="card empty">Belum ada unit yang tersedia.</div>
<?php else: ?>
<div class="grid-3">
    <?php foreach ($units as $unit): ?><?= view('partials/unit_card', ['unit' => $unit]) ?><?php endforeach ?>
</div>
<?php endif ?>
<?= $this->endSection() ?>
