<?= $this->extend('layouts/site') ?>
<?= $this->section('content') ?>
<?php
$selected = (int) old('unit_id', $selected ?: ($units[0]['id'] ?? 0));
$today    = date('Y-m-d');
$start    = old('tanggal_mulai', date('Y-m-d', strtotime('+1 day')));
$end      = old('tanggal_selesai', date('Y-m-d', strtotime('+2 days')));
?>
<div class="eyebrow">Pesan menginap</div>
<h1>Pilih unit dan tanggal</h1>
<?php if (! $units): ?>
    <div class="card empty">Belum ada unit yang bisa dipesan.</div>
<?php else: ?>
<form id="booking" class="booking" action="<?= site_url('penyewaan') ?>" method="post" style="margin-top:18px">
    <?= csrf_field() ?>
    <div class="card">
        <h2>1. Unit</h2>
        <div class="unit-pick">
            <?php foreach ($units as $u): ?>
                <div>
                    <input type="radio" id="unit<?= $u['id'] ?>" name="unit_id" value="<?= $u['id'] ?>" data-name="<?= esc($u['nama_unit']) ?>" <?= $u['id'] == $selected ? 'checked' : '' ?>>
                    <label for="unit<?= $u['id'] ?>">
                        <span class="badge badge-brand"><?= esc(jenis_label($u['jenis'])) ?></span>
                        <div class="name" style="margin-top:8px"><?= esc($u['nama_unit']) ?></div>
                        <div class="muted small"><?= rupiah($u['harga']) ?> / malam</div>
                    </label>
                </div>
            <?php endforeach ?>
        </div>

        <h2 style="margin-top:26px">2. Tanggal</h2>
        <div class="field-row">
            <div class="field"><label for="mulai">Check-in (<?= esc($config->checkIn) ?>)</label><input id="mulai" name="tanggal_mulai" type="date" min="<?= $today ?>" value="<?= esc($start) ?>" required></div>
            <div class="field"><label for="selesai">Check-out (<?= esc($config->checkOut) ?>)</label><input id="selesai" name="tanggal_selesai" type="date" min="<?= $today ?>" value="<?= esc($end) ?>" required></div>
        </div>

        <h2 style="margin-top:10px">3. Data tamu</h2>
        <div class="field-row">
            <div class="field"><label for="nama">Nama penyewa</label><input id="nama" name="nama_penyewa" type="text" maxlength="120" value="<?= esc(old('nama_penyewa', session()->get('username'))) ?>" required></div>
            <div class="field">
                <label for="kupon">Kode kupon (opsional)</label>
                <input id="kupon" name="kupon_kode" type="text" maxlength="50" value="<?= esc(old('kupon_kode')) ?>" autocomplete="off" style="text-transform:uppercase">
                <div id="kupon-msg" class="hint" aria-live="polite"></div>
            </div>
        </div>
    </div>

    <aside class="card summary" aria-live="polite">
        <h2>Ringkasan</h2>
        <div class="summary-row"><span>Unit</span><strong id="s-unit">-</strong></div>
        <div class="summary-row"><span id="s-nights-label">Durasi</span><strong id="s-nights">-</strong></div>
        <div class="summary-row"><span>Subtotal</span><strong id="s-subtotal">-</strong></div>
        <div class="summary-row"><span>Diskon</span><strong id="s-discount">Rp0</strong></div>
        <div class="summary-row summary-total"><span>Total</span><span id="s-total">-</span></div>
        <div id="s-errors" class="alert alert-err" style="display:none;margin:12px 0 0"></div>
        <button id="submit" class="btn btn-block" type="submit" style="margin-top:16px">Lanjut ke pembayaran</button>
        <p class="muted small" style="margin:10px 0 0">Harga dihitung ulang di server sebelum disimpan.</p>
    </aside>
</form>
<?php endif ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
  var form = document.getElementById('booking');
  if (!form) return;
  var url = <?= json_encode(site_url('penyewaan/quote')) ?>;
  var $ = function (id) { return document.getElementById(id); };
  var rp = function (n) { return 'Rp' + Number(n || 0).toLocaleString('id-ID'); };
  var timer, seq = 0;

  function unit() { return form.querySelector('input[name=unit_id]:checked'); }

  function refresh() {
    clearTimeout(timer);
    timer = setTimeout(load, 250);
  }

  function load() {
    var u = unit();
    if (!u) return;
    $('selesai').min = $('mulai').value || $('selesai').min;
    $('s-unit').textContent = u.dataset.name;
    var q = new URLSearchParams({ unit_id: u.value, mulai: $('mulai').value, selesai: $('selesai').value, kupon: $('kupon').value.trim() });
    var mine = ++seq;
    fetch(url + '?' + q, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (mine !== seq) return;
        $('s-nights').textContent = d.nights > 0 ? d.nights + ' malam × ' + rp(d.price) : '-';
        $('s-subtotal').textContent = d.subtotal ? rp(d.subtotal) : '-';
        $('s-discount').textContent = '−' + rp(d.discount);
        $('s-total').textContent = d.total ? rp(d.total) : '-';
        $('kupon-msg').textContent = d.coupon_message || '';
        $('kupon-msg').style.color = d.coupon_ok ? 'var(--ok)' : (d.coupon_message ? 'var(--err)' : '');
        var box = $('s-errors');
        box.style.display = d.errors.length ? 'block' : 'none';
        box.textContent = d.errors.join(' ');
        $('submit').disabled = !d.ok;
      })
      .catch(function () { if (mine === seq) $('submit').disabled = false; });
  }

  form.addEventListener('change', refresh);
  $('kupon').addEventListener('input', refresh);
  load();
})();
</script>
<?= $this->endSection() ?>
