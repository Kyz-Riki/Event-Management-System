<?php

namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class AdminController extends BaseController
{
    protected $adminModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
    }

    private function checkAuth()
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'superadmin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak.');
        }
        return null;
    }

    private function generateAdminId()
    {
        // Ambil admin terakhir berdasarkan ID
        $lastAdmin = $this->adminModel->orderBy('id', 'DESC')->first();
        
        if (!$lastAdmin) {
            return 'ADM001';
        }
        
        // Extract nomor dari ID terakhir (contoh: ADM001 -> 001)
        $lastNumber = (int) substr($lastAdmin['id'], 3);
        $newNumber = $lastNumber + 1;
        
        // Format dengan leading zero (001, 002, dst)
        return 'ADM' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data['admins'] = $this->adminModel->where('is_deleted', 0)->findAll();
        return view('superadmin/admin_akun/index', $data);
    }

    public function create()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        return view('superadmin/admin_akun/create');
    }

    public function store()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Generate ID admin otomatis
        $adminId = $this->generateAdminId();

        $this->adminModel->insert([
            'id'       => $adminId, // Tambahkan ID yang di-generate
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => md5($this->request->getPost('password')),
            'phone'    => $this->request->getPost('phone'),
            'role'     => $this->request->getPost('role')
        ]);

        return redirect()->to('/superadmin/admin_akun')->with('success', 'Admin berhasil ditambahkan dengan ID: ' . $adminId);
    }

    public function edit($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data['admin'] = $this->adminModel->find($id);
        
        if (!$data['admin']) {
            return redirect()->to('/superadmin/admin_akun')->with('error', 'Admin tidak ditemukan!');
        }
        
        return view('superadmin/admin_akun/edit', $data);
    }

    public function update($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $updateData = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'role'  => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $updateData['password'] = md5($password);
        }

        $this->adminModel->update($id, $updateData);
        return redirect()->to('/superadmin/admin_akun')->with('success', 'Admin berhasil diupdate!');
    }

    public function delete($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Cek jangan sampai menghapus diri sendiri
        if ($id == session()->get('id')) {
            return redirect()->to('/superadmin/admin_akun')->with('error', 'Tidak bisa menghapus akun sendiri!');
        }

        $this->adminModel->update($id, ['is_deleted' => 1]);
        return redirect()->to('/superadmin/admin_akun')->with('success', 'Admin berhasil dihapus!');
    }
}
