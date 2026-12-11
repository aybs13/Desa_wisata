<?= $this->extend('layouts/site') ?>
<?= $this->section('head') ?>
<script src="<?= esc($snapJs) ?>" data-client-key="<?= esc($clientKey) ?>"></script>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card form-narrow" style="margin:0 auto">
    <div class="eyebrow">Pembayaran</div>
    <h1><?= esc($booking['nama_unit']) ?></h1>
    <div class="summary-row"><span>Tanggal</span><strong><?= tanggal($booking['tanggal_mulai']) ?> → <?= tanggal($booking['tanggal_selesai']) ?></strong></div>
    <div class="summary-row"><span>Atas nama</span><strong><?= esc($booking['nama_penyewa']) ?></strong></div>
    <?php if ($booking['diskon'] > 0): ?><div class="summary-row"><span>Diskon <?= esc($booking['kupon_kode']) ?></span><strong>−<?= rupiah($booking['diskon']) ?></strong></div><?php endif ?>
    <div class="summary-row summary-total"><span>Total</span><span><?= rupiah($booking['total_harga']) ?></span></div>
    <button id="pay" class="btn btn-block" type="button" style="margin-top:16px">Bayar sekarang</button>
    <a class="btn btn-ghost btn-block" style="margin-top:10px" href="<?= site_url('penyewaan') ?>">Nanti saja</a>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
  (function () {
    var go = function () { window.location.href = <?= json_encode(site_url('penyewaan/' . $booking['id'] . '/status')) ?>; };
    function pay() { window.snap.pay(<?= json_encode($snapToken) ?>, { onSuccess: go, onPending: go, onError: go, onClose: go }); }
    document.getElementById('pay').addEventListener('click', pay);
    pay();
  })();
</script>
<?= $this->endSection() ?>
