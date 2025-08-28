<?php 

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Login extends BaseController
{
    public function index()
    {
        // kalau udah login, ga perlu ke form login lagi
        if (session()->get('is_admin_logged_in')) {
            return redirect()->to('/admin/statistik');
        }

        return view('admin/login');
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $adminModel = new AdminModel();
        $admin = $adminModel->where('username', $username)->first();

        if ($admin && password_verify($password, $admin['password'])) {
            // set session
            session()->set([
                'admin_id'       => $admin['id'],
                'admin_username' => $admin['username'],
                'is_admin_logged_in' => true
            ]);

            return redirect()->to('/admin/statistik');
        } else {
            session()->setFlashdata('error', 'Username atau password salah.');
            return redirect()->back()->withInput();
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}
