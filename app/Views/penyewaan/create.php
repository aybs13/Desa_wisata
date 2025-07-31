<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-2xl mx-auto mt-10 p-8 bg-white rounded-2xl shadow-lg">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Form Penyewaan</h1>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-md">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('/penyewaan/store') ?>" method="post" id="formPenyewaan">
        <?= csrf_field() ?>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penyewa</label>
            <input type="text" name="nama_penyewa" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
            <input type="datetime-local" name="tanggal_mulai" id="tanggal_mulai" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
            <input type="datetime-local" name="tanggal_selesai" id="tanggal_selesai" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Unit</label>
            <select name="jenis_unit" id="jenis_unit" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="tongkonan">Tongkonan</option>
                <option value="lumbung">Lumbung</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Unit Tersedia</label>
            <select name="unit_id" id="unit_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                <option value="">-- Pilih Unit --</option>
            </select>
            <small id="status-unit" class="text-sm mt-1 block"></small>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Kupon (Opsional)</label>
            <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg" id="kupon" name="kupon_kode" value="<?= old('kupon_kode') ?>">
            <small id="kupon_status" class="text-sm mt-1 block"></small>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Total Harga</label>
            <input type="text" name="total_harga" id="total_harga" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly>
        </div>

        <!-- Hidden input tambahan agar tidak error di controller -->
        <input type="hidden" name="jam_mulai" value="00:00">
        <input type="hidden" name="jam_selesai" value="00:00">

        <div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">Simpan</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisUnit = document.getElementById('jenis_unit');
    const unitSelect = document.getElementById('unit_id');
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');
    const kuponInput = document.getElementById('kupon');
    const totalHarga = document.getElementById('total_harga');
    const statusUnit = document.getElementById('status-unit');
    const kuponStatus = document.getElementById('kupon_status');

    let hargaPerMalam = {
        tongkonan: 650000,
        lumbung: 250000
    };
    let diskonKupon = 0; // simpan diskon jika valid

    // Ambil unit tersedia
    jenisUnit.addEventListener('change', function () {
        const jenis = this.value;
        unitSelect.innerHTML = '<option value="">-- Memuat Unit --</option>';

        fetch(`/penyewaan/unit-tersedia?jenis=${jenis}`)
            .then(res => res.json())
            .then(data => {
                unitSelect.innerHTML = '<option value="">-- Pilih Unit --</option>';
                data.forEach(unit => {
                    const option = document.createElement('option');
                    option.value = unit.id;
                    option.textContent = unit.nama;
                    unitSelect.appendChild(option);
                });
            });
    });

    // Cek kupon saat keluar dari input
    kuponInput.addEventListener('blur', function () {
        const kode = kuponInput.value.trim();
        if (kode === '') {
            diskonKupon = 0;
            kuponStatus.textContent = '';
            updateHarga();
            return;
        }

        fetch(`/penyewaan/cek-kupon?kode=${kode}`)
            .then(res => res.json())
            .then(data => {
                if (data.valid) {
                    diskonKupon = data.tipe === 'persen'
                        ? data.diskon + '%' : 'Rp ' + data.diskon;
                    kuponStatus.textContent = `Kupon valid: diskon ${diskonKupon}`;
                    kuponStatus.className = 'text-green-600';
                    updateHarga(data);
                } else {
                    kuponStatus.textContent = 'Kupon tidak valid atau sudah digunakan';
                    kuponStatus.className = 'text-red-600';
                    kuponInput.value = '';
                    diskonKupon = 0;
                    updateHarga();
                }
            });
    });

    // Cek bentrok tanggal
    [tanggalMulai, tanggalSelesai, unitSelect].forEach(el => {
        el.addEventListener('change', () => {
            const mulai = tanggalMulai.value;
            const selesai = tanggalSelesai.value;
            const unit = unitSelect.value;

            if (!mulai || !selesai || !unit) return;

            fetch(`/penyewaan/cek-bentrok?unit_id=${unit}&mulai=${mulai}&selesai=${selesai}`)
                .then(res => res.json())
                .then(data => {
                    if (data.bentrok) {
                        statusUnit.textContent = 'Unit ini sudah disewa di waktu tersebut';
                        statusUnit.className = 'text-red-500';
                        unitSelect.setCustomValidity("Jadwal bentrok");
                    } else {
                        statusUnit.textContent = 'Unit tersedia di waktu tersebut';
                        statusUnit.className = 'text-green-500';
                        unitSelect.setCustomValidity("");
                    }
                });
        });
    });

    // Hitung total harga otomatis
    [tanggalMulai, tanggalSelesai, jenisUnit].forEach(el => {
        el.addEventListener('change', updateHarga);
    });

    function updateHarga(kuponData = null) {
        const jenis = jenisUnit.value;
        const mulai = new Date(tanggalMulai.value);
        const selesai = new Date(tanggalSelesai.value);

        if (!jenis || isNaN(mulai) || isNaN(selesai)) {
            totalHarga.value = '';
            return;
        }

        const durasi = Math.ceil((selesai - mulai) / (1000 * 60 * 60 * 24));
        let harga = hargaPerMalam[jenis] * durasi;

        if (kuponData && kuponData.valid) {
            if (kuponData.tipe === 'persen') {
                harga -= harga * (kuponData.diskon / 100);
            } else if (kuponData.tipe === 'nominal') {
                harga -= kuponData.diskon;
            }
        }

        if (harga < 0) harga = 0;
        totalHarga.value = harga.toLocaleString('id-ID');
    }

});
</script>

<?= $this->endSection() ?>
