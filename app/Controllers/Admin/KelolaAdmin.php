<?php 
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\LogActivityModel;

class KelolaAdmin extends BaseController
{
    protected $adminModel;
    protected $logModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
        $this->logModel   = new LogActivityModel();
    }

    // ===========================
    // Menu utama Kelola Admin
    // ===========================
    public function index()
    {
        $id = session()->get('admin_id'); 
        $data['admin'] = $this->adminModel->find($id);

        // ambil log aktivitas admin ini
        $data['logs'] = $this->logModel
            ->where('admin_id', $id)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // ambil semua admin untuk tab CRUD
        $data['allAdmins'] = $this->adminModel->findAll();

        return view('admin/kelola_admin', $data);
    }

    // ===========================
    // Update profil saya
    // ===========================
    public function updateProfile()
    {
        $id       = session()->get('admin_id');
        $nama     = $this->request->getPost('nama');
        $username = $this->request->getPost('username');

        $this->adminModel->update($id, [
            'nama'     => $nama,
            'username' => $username
        ]);

        $this->saveLog($id, "Memperbarui profil");
        session()->setFlashdata('success_profile', 'Profil berhasil diperbarui.');
        return redirect()->to('/admin/kelola-admin');
    }

    // ===========================
    // Update password
    // ===========================
    public function updatePassword()
    {
        $id              = session()->get('admin_id');
        $old_password    = $this->request->getPost('old_password');
        $new_password    = $this->request->getPost('new_password');
        $confirm_password = $this->request->getPost('confirm_password');

        $admin = $this->adminModel->find($id);

        if (!password_verify($old_password, $admin['password'])) {
            session()->setFlashdata('error_password', 'Password lama salah.');
            return redirect()->to('/admin/kelola-admin');
        }

        if ($new_password !== $confirm_password) {
            session()->setFlashdata('error_password', 'Konfirmasi password baru tidak cocok.');
            return redirect()->to('/admin/kelola-admin');
        }

        $this->adminModel->update($id, [
            'password' => password_hash($new_password, PASSWORD_DEFAULT)
        ]);

        $this->saveLog($id, "Mengubah password");
        session()->setFlashdata('success_password', 'Password berhasil diperbarui.');
        return redirect()->to('/admin/kelola-admin');
    }

    // ===========================
    // CRUD Admin (Tab Kelola)
    // ===========================
    public function create()
    {
        $data = [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ];

        $this->adminModel->insert($data);
        $this->saveLog(session()->get('admin_id'), "Menambahkan admin baru: ".$data['username']);
        session()->setFlashdata('success_crud', 'Admin baru berhasil ditambahkan.');
        return redirect()->to('/admin/kelola-admin#crud');
    }

    public function update($id)
    {
        $data = [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username')
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->adminModel->update($id, $data);
        $this->saveLog(session()->get('admin_id'), "Mengupdate admin dengan ID: ".$id);
        session()->setFlashdata('success_crud', 'Admin berhasil diperbarui.');
        return redirect()->to('/admin/kelola-admin#crud');
    }

    public function delete($id)
    {
        $this->adminModel->delete($id);
        $this->saveLog(session()->get('admin_id'), "Menghapus admin dengan ID: ".$id);
        session()->setFlashdata('success_crud', 'Admin berhasil dihapus.');
        return redirect()->to('/admin/kelola-admin#crud');
    }

    // ===========================
    // Helper: Simpan log aktivitas
    // ===========================
    private function saveLog($admin_id, $aktivitas)
    {
        $this->logModel->insert([
            'admin_id'  => $admin_id,
            'aktivitas' => $aktivitas,
            'created_at'=> date('Y-m-d H:i:s')
        ]);
    }
}
