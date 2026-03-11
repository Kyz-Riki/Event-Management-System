<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\MahasiswaModel;

class Auth extends BaseController
{
    public function login()
    {

        return view('auth/login');
    }

    public function loginPost()
    {
        $email = $this->request->getPost('email');
        $password = md5($this->request->getPost('password'));

        // Cek di tabel admin
        $adminModel = new AdminModel();
        $admin = $adminModel->where('email', $email)->where('password', $password)->where('is_deleted',0)->first();

        if ($admin) {
            session()->set([
                'id' => $admin['id'],
                'name' => $admin['name'],
                'email' => $admin['email'],
                'role' => $admin['role'],
                'logged_in' => true
            ]);
            
            // Redirect berdasarkan role admin
            if ($admin['role'] === 'superadmin') {
                return redirect()->to('/superadmin/dashboard')->with('success', 'Login berhasil sebagai Super Admin!');
            } elseif ($admin['role'] === 'admin') {
                return redirect()->to('/admin/dashboard')->with('success', 'Login berhasil sebagai Admin!');
            } else {
                return redirect()->to('/login')->with('error', 'Role tidak valid.');
            }
        }

        // Cek di tabel mahasiswa
        $mahasiswaModel = new MahasiswaModel();
        $mahasiswa = $mahasiswaModel->where('email', $email)->where('password', $password)->where('is_deleted',0)->first();

        if ($mahasiswa) {
            session()->set([
                'id' => $mahasiswa['nim'],        // ID menggunakan NIM
                'nim' => $mahasiswa['nim'],       // NIM terpisah
                'name' => $mahasiswa['name'],
                'email' => $mahasiswa['email'],
                'phone' => $mahasiswa['phone'],
                'jurusan' => $mahasiswa['jurusan'],
                'role' => 'mahasiswa',
                'logged_in' => true
            ]);
            
            session()->setFlashData('success', 'Login berhasil!');
            return redirect()->to('/mahasiswa/dashboard');
        }

        return redirect()->back()->with('gagal_log', 'Email atau password salah');
    }


    public function logout()
    {
        // Simpan role sebelum destroy session untuk redirect yang tepat
        $role = session()->get('role');
        
        session()->destroy();
        
        // Redirect ke halaman yang sesuai
        if ($role === 'superadmin' || $role === 'admin') {
            return redirect()->to('/login')->with('success', 'Anda telah logout.');
        } else {
            return redirect()->to('/')->with('success', 'Anda telah logout.');
        }
    }
}
