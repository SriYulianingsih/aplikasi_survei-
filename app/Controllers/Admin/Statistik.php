<?php 
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SurveiModel;

class Statistik extends BaseController
{
    public function index()
    {
        if (!session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/login');
        }

        $surveiModel = new SurveiModel();

        // Total responden
        $totalResponden = $surveiModel->countAllResults();

        // Rata-rata kepuasan per pertanyaan
        $avgKepuasan = [
            'pertanyaan1' => $surveiModel->selectAvg('pertanyaan1')->first()['pertanyaan1'] ?? 0,
            'pertanyaan2' => $surveiModel->selectAvg('pertanyaan2')->first()['pertanyaan2'] ?? 0,
            'pertanyaan3' => $surveiModel->selectAvg('pertanyaan3')->first()['pertanyaan3'] ?? 0,
            'pertanyaan4' => $surveiModel->selectAvg('pertanyaan4')->first()['pertanyaan4'] ?? 0,
        ];

        // Hitung jumlah puas vs tidak puas (3-4 = puas, 1-2 = tidak puas)
        $builder = $surveiModel->builder();
        $puas = $builder->where('pertanyaan1 >=', 3)
                        ->where('pertanyaan2 >=', 3)
                        ->where('pertanyaan3 >=', 3)
                        ->where('pertanyaan4 >=', 3)
                        ->countAllResults();

        $tidakPuas = $totalResponden - $puas;

        // Data distribusi jawaban per pertanyaan
        $dataDistribusi = [];
        for ($i = 1; $i <= 4; $i++) {
            $pertanyaan = 'pertanyaan'.$i;
            $rows = $surveiModel->select("$pertanyaan, COUNT(*) as jumlah")
                                ->groupBy($pertanyaan)
                                ->get()
                                ->getResultArray();
            $dataDistribusi[$pertanyaan] = $rows;
        }

        // ===== Hitung jumlah responden per bulan =====
        $bulanLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $respondenBulanan = array_fill(0, 12, 0);

        $allResponden = $surveiModel->findAll();
        foreach($allResponden as $res) {
            $bulan = (int) date('m', strtotime($res['created_at']));
            $respondenBulanan[$bulan - 1]++;
        }

        // Kirim ke view
        return view('admin/statistik', [
            'totalResponden' => $totalResponden,
            'avgKepuasan'    => $avgKepuasan,
            'puas'           => $puas,
            'tidakPuas'      => $tidakPuas,
            'dataDistribusi' => $dataDistribusi,
            'bulanLabels'    => $bulanLabels,
            'respondenBulanan' => $respondenBulanan
        ]);
    }

    public function exportStatistik()
{
    $surveiModel = new \App\Models\SurveiModel();

    // Total responden
    $totalResponden = $surveiModel->countAllResults();

    // Rata-rata kepuasan per pertanyaan
    $avgKepuasanData = $surveiModel->selectAvg('pertanyaan1')
                                   ->selectAvg('pertanyaan2')
                                   ->selectAvg('pertanyaan3')
                                   ->selectAvg('pertanyaan4')
                                   ->first();

    $avgKepuasan = [
        'pertanyaan1' => $avgKepuasanData['pertanyaan1'] ?? 0,
        'pertanyaan2' => $avgKepuasanData['pertanyaan2'] ?? 0,
        'pertanyaan3' => $avgKepuasanData['pertanyaan3'] ?? 0,
        'pertanyaan4' => $avgKepuasanData['pertanyaan4'] ?? 0,
    ];

    // Jumlah puas / tidak puas
    $builder = $surveiModel->builder();
    $puas = $builder->where('pertanyaan1 >=', 3)
                    ->orWhere('pertanyaan2 >=', 3)
                    ->orWhere('pertanyaan3 >=', 3)
                    ->orWhere('pertanyaan4 >=', 3)
                    ->countAllResults(false);

    $tidakPuas = $totalResponden - $puas;

    // Data distribusi jawaban
    $dataDistribusi = [];
    for ($i = 1; $i <= 4; $i++) {
        $pertanyaan = 'pertanyaan'.$i;
        $rows = $surveiModel->select("$pertanyaan, COUNT(*) as jumlah")
                            ->groupBy($pertanyaan)
                            ->get()
                            ->getResultArray();
        $dataDistribusi[$pertanyaan] = $rows;
    }

    // Responden per bulan
    $bulanLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $respondenBulanan = array_fill(0, 12, 0);
    $allResponden = $surveiModel->findAll();

    foreach($allResponden as $res) {
        if (!empty($res['created_at'])) {
            $bulan = (int) date('m', strtotime($res['created_at']));
            if ($bulan >= 1 && $bulan <= 12) {
                $respondenBulanan[$bulan - 1]++;
            }
        }
    }

    // Load view untuk PDF
    $html = view('admin/statistik_pdf_dashboard', [
        'totalResponden'   => $totalResponden,
        'avgKepuasan'      => $avgKepuasan,
        'puas'             => $puas,
        'tidakPuas'        => $tidakPuas,
        'dataDistribusi'   => $dataDistribusi,
        'bulanLabels'      => $bulanLabels,
        'respondenBulanan' => $respondenBulanan
    ]);

    // Generate PDF
    $dompdf = new \Dompdf\Dompdf(); // pastikan use Dompdf\Dompdf; di atas controller
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait'); // bisa diganti 'landscape' jika tabel terlalu lebar
    $dompdf->render();

    // Output ke browser
    $dompdf->stream('statistik_survei.pdf', ['Attachment' => true]);
}

}
