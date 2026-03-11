<?php

namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    private function checkAuth()
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'superadmin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak.');
        }
        return null;
    }

    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data['mahasiswa'] = $this->mahasiswaModel->where('is_deleted', 0)->findAll();
        return view('superadmin/mahasiswa_akun/index', $data);
    }

    public function create()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        return view('superadmin/mahasiswa_akun/create');
    }

    public function store()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $this->mahasiswaModel->insert([
            'nim'      => $this->request->getPost('nim'),
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => md5($this->request->getPost('password')),
            'phone'    => $this->request->getPost('phone'),
            'jurusan'  => $this->request->getPost('jurusan')
        ]);

        return redirect()->to('/superadmin/mahasiswa_akun')->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    public function edit($nim)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data['mahasiswa'] = $this->mahasiswaModel->find($nim);
        
        if (!$data['mahasiswa']) {
            return redirect()->to('/superadmin/mahasiswa_akun')->with('error', 'Mahasiswa tidak ditemukan!');
        }
        
        return view('superadmin/mahasiswa_akun/edit', $data);
    }

    public function update($nim)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $updateData = [
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'jurusan' => $this->request->getPost('jurusan'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $updateData['password'] = md5($password);
        }

        $this->mahasiswaModel->update($nim, $updateData);
        return redirect()->to('/superadmin/mahasiswa_akun')->with('success', 'Data mahasiswa berhasil diupdate!');
    }

    public function delete($nim)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;
        
        $this->mahasiswaModel->update($nim, ['is_deleted' => 1]);
        return redirect()->to('/superadmin/mahasiswa_akun')->with('success', 'Mahasiswa berhasil dihapus!');
    }
}
