<?= $this->extend('admin/layout/template') ?>
<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 py-4" style="background: linear-gradient(90deg, #e0e7ff 0%, #f0fdfa 100%); min-height: 100vh;">
       <div class="flex justify-between items-center mb-4">
        <div>
                <h2 class="text-2xl font-bold text-indigo-700 drop-shadow">Statistik Survei Kepuasan</h2>
                <p class="text-teal-600">Ringkasan dan analisis data survei responden</p>
        </div>
        <div>
            <a href="<?= base_url('admin/statistik/export') ?>" 
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-red-500 text-white hover:bg-red-600 transition text-sm font-medium shadow">
               <i class="fas fa-file-pdf mr-2"></i>Export PDF
            </a>
        </div>
    </div>
    <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Responden -->
    <div class="bg-gradient-to-br from-blue-100 to-blue-300 border rounded-2xl shadow-lg p-5 flex flex-col transition-transform duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Total Responden</span>
                <div class="bg-blue-100 text-blue-500 p-2 rounded-lg">
                    <i class="fas fa-user-friends"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold mt-2"><?= number_format($totalResponden) ?></h3>
        </div>

        <!-- Rata-rata Kepuasan -->
    <div class="bg-gradient-to-br from-green-100 to-green-300 border rounded-2xl shadow-lg p-5 flex flex-col transition-transform duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Rata-rata Kepuasan</span>
                <div class="bg-green-100 text-green-500 p-2 rounded-lg">
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold mt-2">
                <?= number_format(($avgKepuasan['pertanyaan1'] + $avgKepuasan['pertanyaan2'] + $avgKepuasan['pertanyaan3'] + $avgKepuasan['pertanyaan4'])/4, 2) ?>
            </h3>
        </div>

        <!-- Puas -->
    <div class="bg-gradient-to-br from-teal-100 to-teal-300 border rounded-2xl shadow-lg p-5 flex flex-col transition-transform duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Puas</span>
                <div class="bg-teal-100 text-teal-500 p-2 rounded-lg">
                    <i class="fas fa-smile"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold mt-2"><?= $puas ?></h3>
        </div>

        <!-- Tidak Puas -->
    <div class="bg-gradient-to-br from-red-100 to-red-300 border rounded-2xl shadow-lg p-5 flex flex-col transition-transform duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Tidak Puas</span>
                <div class="bg-red-100 text-red-500 p-2 rounded-lg">
                    <i class="fas fa-frown"></i>
                </div>
            </div>
            <h3 class="text-2xl font-bold mt-2"><?= $tidakPuas ?></h3>
        </div>
    </div>

    <!-- Grafik -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Line Chart -->
        <div class="bg-gradient-to-br from-indigo-100 to-indigo-300 border rounded-2xl shadow-lg p-5 transition-transform duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
            <h4 class="font-semibold text-gray-700 mb-3">Tren Responden Bulanan</h4>
            <div class="h-64">
                <canvas id="lineChart"></canvas>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="bg-gradient-to-br from-pink-100 to-pink-300 border rounded-2xl shadow-lg p-5 transition-transform duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
            <h4 class="font-semibold text-gray-700 mb-3">Distribusi Kepuasan</h4>
            <div class="flex justify-center">
                <div class="h-64 w-64">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekap Jawaban -->
    <div class="mt-10">
        <h4 class="text-xl font-bold text-gray-800 mb-4">Rekap Jawaban</h4>
        <div class="bg-gradient-to-r from-blue-50 to-indigo-100 border rounded-2xl shadow-lg overflow-hidden transition-transform duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm border-collapse">
                    <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 text-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold uppercase tracking-wide">Pertanyaan</th>
                            <th class="px-6 py-4 text-left font-semibold uppercase tracking-wide">Jawaban</th>
                            <th class="px-6 py-4 text-left font-semibold uppercase tracking-wide">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($dataDistribusi as $pertanyaan => $data): ?>
                            <?php foreach($data as $i => $row): ?>
                                <tr class="<?= $i % 2 == 0 ? 'bg-gray-50' : 'bg-white' ?> hover:bg-indigo-50 transition">
                                    <td class="px-6 py-3 font-medium text-gray-800">
                                        <?= ucfirst($pertanyaan) ?>
                                    </td>
                                    <td class="px-6 py-3">
                                        <?php 
                                            $badgeColor = 'bg-gray-100 text-gray-600';
                                            if(strtolower($row[$pertanyaan]) == 'puas') $badgeColor = 'bg-green-100 text-green-700';
                                            if(strtolower($row[$pertanyaan]) == 'tidak puas') $badgeColor = 'bg-red-100 text-red-700';
                                            if(strtolower($row[$pertanyaan]) == 'cukup') $badgeColor = 'bg-yellow-100 text-yellow-700';
                                        ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $badgeColor ?>">
                                            <?= ucfirst($row[$pertanyaan]) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 font-semibold text-gray-900">
                                        <?= $row['jumlah'] ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Analisis Singkat -->
        <div class="mt-10 p-6 bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl border border-gray-200 shadow-lg transition-transform duration-300 hover:scale-105 hover:shadow-2xl cursor-pointer">
        <!-- ...existing code... -->
        <div class="flex items-center gap-3 mb-4">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-xl">
                <i class="fas fa-chart-line text-xl"></i>
            </div>
            <h5 class="font-bold text-lg text-gray-800">Analisis Singkat</h5>
        </div>
        <p class="leading-relaxed text-gray-700 mb-4">
            Dari total <span class="font-bold text-gray-900"><?= $totalResponden ?></span> responden, 
            sebanyak <span class="text-green-600 font-bold"><?= $puas ?></span> 
            (<?= round(($puas/$totalResponden)*100,1) ?>%) merasa puas, 
            sementara <span class="text-red-600 font-bold"><?= $tidakPuas ?></span> 
            (<?= round(($tidakPuas/$totalResponden)*100,1) ?>%) merasa tidak puas.
        </p>

        <!-- Progress Bar -->
        <div class="space-y-3">
            <div>
                <span class="text-sm font-medium text-gray-600">Puas</span>
                <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                    <div class="bg-green-500 h-2 rounded-full" style="width: <?= round(($puas/$totalResponden)*100,1) ?>%"></div>
                </div>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-600">Tidak Puas</span>
                <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                    <div class="bg-red-500 h-2 rounded-full" style="width: <?= round(($tidakPuas/$totalResponden)*100,1) ?>%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Line Chart
    const lineCtx = document.getElementById('lineChart').getContext('2d');
    new Chart(lineCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($bulanLabels) ?>,
datasets: [{
    label: 'Jumlah Responden',
    data: <?= json_encode($respondenBulanan) ?>,
    borderColor: '#3b82f6',
    backgroundColor: '#3b82f6',
    tension: 0.4,
    fill: false,
    pointBackgroundColor: '#3b82f6',
    pointRadius: 5
}]

        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });

    // Pie Chart
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: ['Puas', 'Tidak Puas'],
            datasets: [{
                data: [<?= $puas ?>, <?= $tidakPuas ?>],
                backgroundColor: ['#22c55e', '#ef4444']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>

<?= $this->endSection() ?>
