<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SurveiModel;
use Dompdf\Dompdf;

class HasilSurvei extends BaseController
{
    /**
     * Tampilkan semua hasil survei (support search)
     */
    public function index()
    {
        $model = new SurveiModel();
        $keyword = $this->request->getVar('keyword');

        if ($keyword) {
            $data['survei'] = $model->search($keyword);
        } else {
            $data['survei'] = $model->getAll();
        }

        $data['keyword'] = $keyword;
        // Cek dan kirim flashdata ke view
        $data['success_delete'] = session()->getFlashdata('success_delete');
        $data['error'] = session()->getFlashdata('error');

        return view('admin/hasil', $data);
    }

    /**
     * Tampilkan detail 1 hasil survei
     */
    public function show($id)
    {
        $model = new SurveiModel();
        $survei = $model->find($id);

        if (!$survei) {
            return redirect()->to('/admin/survei')->with('error', 'Data survei tidak ditemukan.');
        }

        return view('admin/hasil_detail', ['survei' => $survei]);
    }

    /**
     * Hapus data survei berdasarkan ID
     */
    public function delete($id)
    {
        $model = new SurveiModel();

        if ($model->find($id)) {
            $model->delete($id);
                // Set flashdata dengan key yang sesuai dengan view
                session()->setFlashdata('success_delete', 'Data survei berhasil dihapus.');
                return redirect()->to('/admin/survei');
        }

            session()->setFlashdata('error', 'Data survei tidak ditemukan.');
            return redirect()->to('/admin/survei');
    }

    /**
     * Download PDF semua hasil survei
     */
    public function downloadPdf()
{
    $surveiModel = new \App\Models\SurveiModel();
    $data['survei'] = $surveiModel->findAll();

    $html = view('admin/survei/pdf', $data);

    $options = new \Dompdf\Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new \Dompdf\Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();

    return $dompdf->stream("laporan_survei.pdf", ["Attachment" => true]);
}

}
