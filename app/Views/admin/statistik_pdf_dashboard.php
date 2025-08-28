    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Statistik Survei PDF - Dashboard</title>
        <style>
            body {
                font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
                font-size: 12px;
                color: #1e293b;
                margin: 20px;
                background-color: #f9fafb;
            }
            h2 {
                text-align: center;
                color: #111827;
                margin-bottom: 25px;
                font-size: 24px;
                letter-spacing: 1px;
            }
            h3 { color: #1e293b; border-bottom: 2px solid #3b82f6; padding-bottom: 5px; margin-bottom: 15px; }
            h4 { margin: 5px 0; color: #1e293b; font-weight: bold; }
            .summary-grid {
                display: flex;
                flex-wrap: wrap;
                gap: 15px;
                margin-bottom: 25px;
            }
            .summary-card {
                flex: 1;
                min-width: 130px;
                padding: 15px;
                border-radius: 12px;
                color: #fff;
                text-align: center;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                transition: transform 0.2s;
            }
            .summary-card:hover { transform: translateY(-2px); }
            .bg-blue { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
            .bg-green { background: linear-gradient(135deg, #22c55e, #4ade80); }
            .bg-red { background: linear-gradient(135deg, #ef4444, #f87171); }
            .bg-yellow { background: linear-gradient(135deg, #facc15, #fde047); color: #1e293b; }
            .card {
                background: #fff;
                border-radius: 12px;
                padding: 20px;
                margin-bottom: 20px;
                box-shadow: 0 6px 12px rgba(0,0,0,0.08);
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
            }
            th, td {
                border: 1px solid #e2e8f0;
                padding: 8px;
                text-align: center;
            }
            th {
                background-color: #f3f4f6;
                font-weight: bold;
            }
            .progress { 
                background-color: #e5e7eb; 
                border-radius: 6px; 
                height: 12px; 
                width: 100%; 
                overflow: hidden;
            }
            .progress-bar {
                height: 12px; 
                border-radius: 6px;
            }
            .analysis-text {
                line-height: 1.6;
            }
        </style>
    </head>
    <body>
        <h2>📊 Statistik Survei Kepuasan</h2>

        <!-- Summary Cards -->
        <div class="summary-grid">
            <div class="summary-card bg-blue">
                <div>Total Responden</div>
                <h4><?= $totalResponden ?></h4>
            </div>
            <div class="summary-card bg-green">
                <div>Puas</div>
                <h4><?= $puas ?></h4>
            </div>
            <div class="summary-card bg-red">
                <div>Tidak Puas</div>
                <h4><?= $tidakPuas ?></h4>
            </div>
            <div class="summary-card bg-yellow">
                <div>Rata-rata Kepuasan</div>
                <h4><?= round(($avgKepuasan['pertanyaan1'] + $avgKepuasan['pertanyaan2'] + $avgKepuasan['pertanyaan3'] + $avgKepuasan['pertanyaan4'])/4, 2) ?></h4>
            </div>
        </div>

        <!-- Analisis Singkat -->
        <div class="card">
            <h3>Analisis Singkat</h3>
            <p class="analysis-text">Dari total <strong><?= $totalResponden ?></strong> responden:</p>
            <p class="analysis-text">
                <span style="color: #22c55e; font-weight:bold"><?= $puas ?></span> (<?= round(($puas/$totalResponden)*100,1) ?>%) merasa puas, 
                sementara <span style="color: #ef4444; font-weight:bold"><?= $tidakPuas ?></span> (<?= round(($tidakPuas/$totalResponden)*100,1) ?>%) merasa tidak puas.
            </p>

            <div style="margin-top: 10px;">
                <div style="margin-bottom:5px;">Puas</div>
                <div class="progress"><div class="progress-bar" style="width: <?= round(($puas/$totalResponden)*100,1) ?>%; background-color: #22c55e;"></div></div>
                <div style="margin-top:8px; margin-bottom:5px;">Tidak Puas</div>
                <div class="progress"><div class="progress-bar" style="width: <?= round(($tidakPuas/$totalResponden)*100,1) ?>%; background-color: #ef4444;"></div></div>
            </div>
        </div>

        <!-- Distribusi Jawaban -->
        <h3>Distribusi Jawaban</h3>
        <?php foreach($dataDistribusi as $pertanyaan => $rows): ?>
            <div class="card">
                <h4><?= ucfirst($pertanyaan) ?></h4>
                <table>
                    <tr>
                        <th>Jawaban</th>
                        <th>Jumlah</th>
                    </tr>
                    <?php foreach($rows as $row): ?>
                    <tr>
                        <td><?= $row[$pertanyaan] ?></td>
                        <td><?= $row['jumlah'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endforeach; ?>

        <!-- Responden Per Bulan -->
        <h3>Jumlah Responden Per Bulan</h3>
        <div class="card">
            <table>
                <tr>
                    <?php foreach($bulanLabels as $bln): ?>
                        <th><?= $bln ?></th>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <?php foreach($respondenBulanan as $jml): ?>
                        <td><?= $jml ?></td>
                    <?php endforeach; ?>
                </tr>
            </table>
        </div>
    </body>
    </html>
