<?php 

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SurveiModel;
use App\Models\TestimoniModel;
use Dompdf\Dompdf;

class Dashboard extends BaseController
{
    public function index()
    {
        $surveiModel = new SurveiModel();
        $testimoniModel = new TestimoniModel();

        $data = [
            'total_survei'    => $surveiModel->countAllResults(),
            'total_testimoni' => $testimoniModel->countAllResults(),
        ];

        return view('admin/dashboard', $data);
    }
// Method Statistik
    public function statistik()
{
    $surveiModel = new SurveiModel();

    // Total responden
    $totalResponden = $surveiModel->countAllResults();

    // Rata-rata kepuasan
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

    // Jumlah puas (skor 3–4)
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

    // ===== Tambahan untuk chart jumlah responden per bulan =====
    $bulanLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $respondenBulanan = array_fill(0, 12, 0);

    $allResponden = $surveiModel->findAll();
    foreach($allResponden as $res) {
        $bulan = (int) date('m', strtotime($res['created_at']));
        $respondenBulanan[$bulan - 1]++;
    }

    // Kirim ke view
    return view('admin/statistik', [
        'totalResponden'    => $totalResponden,
        'avgKepuasan'       => $avgKepuasan,
        'puas'              => $puas,
        'tidakPuas'         => $tidakPuas,
        'dataDistribusi'    => $dataDistribusi,
        'bulanLabels'       => $bulanLabels,       // ini wajib
        'respondenBulanan'  => $respondenBulanan  // ini wajib
    ]);
}


    public function hasil()
{
    $surveiModel = new \App\Models\SurveiModel();
    $data['survei'] = $surveiModel->findAll();

    return view('admin/hasil', $data);
}


    public function testimoni()
    {
        $testimoniModel = new \App\Models\TestimoniModel();
        $data['testimoni'] = $testimoniModel->findAll();

        return view('admin/testimoni', $data);
    }

    public function kelolaAdmin()
    {
        return view('admin/kelola_admin');
 
   }

   public function read($id)
{
    $surveiModel = new \App\Models\SurveiModel();
    $data['survei'] = $surveiModel->find($id);

    if (!$data['survei']) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Data survei dengan ID $id tidak ditemukan");
    }

    return view('admin/survei_read', $data);
}

public function delete($id)
{
    $surveiModel = new \App\Models\SurveiModel();
    $surveiModel->delete($id);

    return redirect()->to(base_url('admin/hasil'))->with('success', 'Data survei berhasil dihapus');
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
