<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white py-16 px-4 text-center shadow-md rounded-xl">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-4xl font-extrabold mb-4 tracking-tight">Pembayaran Penyewaan</h1>
        <p class="text-lg opacity-90">Silakan lakukan pembayaran untuk penyewaan Anda.</p>
    </div>
</section>

<!-- Form Pembayaran -->
<section class="py-16 px-4 bg-gray-50 min-h-[60vh]">
    <div class="max-w-xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-semibold text-center mb-6">Pembayaran untuk: 
                <span class="font-bold text-indigo-600"><?= esc($penyewaan['nama_penyewa']) ?></span>
            </h2>

            <div class="flex justify-center mb-6">
                <button id="pay-button" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-xl shadow transition duration-200">
                    Bayar Sekarang
                </button>
            </div>

            <!-- CSRF Token -->
            <input type="hidden" id="csrf_token" value="<?= csrf_hash() ?>">
        </div>
    </div>
</section>

<!-- Midtrans Snap Script -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-erFAq6u8gciJrbGt"></script>

<script type="text/javascript">
    document.getElementById('pay-button').onclick = function () {
        snap.pay('<?= $snapToken ?>', {
            onSuccess: function(result){
                alert("Pembayaran Berhasil!");

                const csrfToken = document.getElementById('csrf_token').value;
                fetch('/penyewaan/updateStatus/<?= $penyewaan['id'] ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ status: 'disetujui' })
                }).then(response => {
                    if(response.ok){
                        window.location.href = "/penyewaan"; 
                    }
                }).catch(error => {
                    console.error('Gagal update status:', error);
                    window.location.href = "/penyewaan";
                });
            },
            onPending: function(result){
                alert("Pembayaran Pending!");
                window.location.href = "/penyewaan";
            },
            onError: function(result){
                alert("Pembayaran Gagal!");
                window.location.href = "/penyewaan";
            }
        });
    };
</script>

<?= $this->endSection() ?>
