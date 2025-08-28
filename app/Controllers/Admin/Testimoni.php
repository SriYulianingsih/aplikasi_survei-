<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\TestimoniModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class Testimoni extends BaseController
{
    protected $testimoniModel;

    public function __construct()
    {
        $this->testimoniModel = new TestimoniModel();
    }

    // Daftar testimoni + search
    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        if ($keyword) {
            $testimoni = $this->testimoniModel->searchTestimoni($keyword);
        } else {
            $testimoni = $this->testimoniModel->getAll();
        }

        return view('admin/testimoni', [
            'testimoni' => $testimoni,
            'keyword' => $keyword
        ]);
    }

    // Detail testimoni
    public function view($id)
    {
        $data = $this->testimoniModel->find($id);
        if (!$data) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Testimoni tidak ditemukan.');
        }

        return view('admin/testimoni_detail', [
            'testimoni' => $data
        ]);
    }

    // Hapus testimoni
    public function delete($id)
    {
        $this->testimoniModel->deleteById($id);
        return redirect()->to('/admin/testimoni')->with('success', 'Testimoni berhasil dihapus.');
    }

     public function downloadPdf()
    {
        $model = new TestimoniModel();
        $data['testimoni'] = $model->findAll();

        $html = view('admin/testimoni/pdf', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->stream("laporan_testimoni.pdf", ["Attachment" => true]);
    }
}
