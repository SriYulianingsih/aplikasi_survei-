<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Survey Kepuasan Pasien</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #444; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 12px; }
        h2 { text-align: center; margin: 20px 0 10px; font-size: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #888; padding: 6px; }
        th { background: #f4f6f9; text-align: center; font-size: 12px; }
        td { font-size: 11px; }
        .text-center { text-align: center; }
        .footer { margin-top: 40px; text-align: right; font-size: 12px; }
        .signature { margin-top: 60px; text-align: right; font-size: 12px; }
        .signature p { margin: 2px 0; }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <h1>Klinik Cipanas</h1>
        <p>Jl. Raya Cipanas No.123, Garut, Jawa Barat</p>
        <p>Telp: (0262) 123456 | Email: klinikcipanas@gmail.com</p>
    </div>

    <!-- TITLE -->
    <h2>Laporan Hasil Survey Kepuasan Pasien</h2>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>P1</th>
                <th>P2</th>
                <th>P3</th>
                <th>P4</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($survei)): ?>
                <?php $no = 1; foreach ($survei as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= esc($row['nama']) ?></td>
                        <td><?= esc($row['email']) ?></td>
                        <td class="text-center"><?= esc($row['pertanyaan1']) ?></td>
                        <td class="text-center"><?= esc($row['pertanyaan2']) ?></td>
                        <td class="text-center"><?= esc($row['pertanyaan3']) ?></td>
                        <td class="text-center"><?= esc($row['pertanyaan4']) ?></td>
                        <td class="text-center"><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data survei.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        Garut, <?= date('d F Y') ?>
    </div>

    <div class="signature">
        <p>Mengetahui,</p>
        <p><strong>Kepala Klinik Cipanas</strong></p>
        <br><br><br>
        <p><u>dr. Andi Setiawan</u></p>
    </div>

</body>
</html>
