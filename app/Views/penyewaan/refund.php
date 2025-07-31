<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-xl mx-auto mt-10 p-6 bg-white rounded-xl shadow-md">
    <h2 class="text-2xl font-bold mb-4">Ajukan Refund</h2>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
          <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('/penyewaan/refund/submit/' . $penyewaan['id']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Alasan Refund</label>
            <textarea name="alasan_refund" rows="4" required class="w-full border rounded p-2"></textarea>
        </div>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Ajukan Refund via WhatsApp
        </button>
    </form>
</div>

<?= $this->endSection() ?>
