<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="text-3xl font-bold text-gray-800 mb-8">Dashboard Admin</h1>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-blue-500">
        <h2 class="text-sm text-gray-600 uppercase font-semibold">Total Penyewaan</h2>
        <p class="text-3xl font-bold mt-2"><?= esc($total_penyewaan) ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-green-500">
        <h2 class="text-sm text-gray-600 uppercase font-semibold">Total User</h2>
        <p class="text-3xl font-bold mt-2"><?= esc($total_user) ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-yellow-500">
        <h2 class="text-sm text-gray-600 uppercase font-semibold">Pending Penyewaan</h2>
        <p class="text-3xl font-bold mt-2"><?= esc($pending_penyewaan) ?></p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-purple-500">
        <h2 class="text-sm text-gray-600 uppercase font-semibold">Total Unit</h2>
        <p class="text-3xl font-bold mt-2"><?= esc($total_unit) ?></p>
    </div>
</div>

<div class="bg-white p-6 rounded-xl shadow mb-10">
    <h2 class="text-xl font-semibold text-gray-700 mb-4">Statistik Penyewaan per Bulan</h2>
    <canvas id="penyewaanChart" height="100"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('penyewaanChart').getContext('2d');
    const data = <?= $grafik_data ?>;
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Jumlah Penyewaan',
                data: data,
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.2)',
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>

<?= $this->endSection() ?>
