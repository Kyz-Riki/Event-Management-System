<?php

namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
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

        $data['categories'] = $this->categoryModel->where('is_deleted', 0)->findAll();
        return view('superadmin/categories/index', $data);
    }

    public function create()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;
        return view('superadmin/categories/create');
    }

    private function generateCategoryId()
    {
        $hasil = $this->categoryModel->autoNumber()->getRowArray();
        if (!$hasil) {
            $id = "KTG001";
        } else {
            $kode = $hasil['category_id'];
            $noUrut = (int) substr($kode, -3);
            $noUrut++;
            $id = "KTG" . sprintf("%03s", $noUrut);
        }
        return $id;
    }

    public function store()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $categoryId = $this->generateCategoryId();
        try {
            $this->categoryModel->insert([
                'category_id' => $categoryId,
                'name'        => $this->request->getPost('name'),
                'description' => $this->request->getPost('description'),
                'is_active'   => $this->request->getPost('is_active') ?? 0
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan kategori.');
        }     

        return redirect()->to('/superadmin/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data['category'] = $this->categoryModel->find($id);
        return view('superadmin/categories/edit', $data);
    }

    public function update($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $this->categoryModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'is_active'   => $this->request->getPost('is_active') ?? 0
        ]);

        return redirect()->to('/superadmin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;
        
        $this->categoryModel->update($id, ['is_deleted' => 1, 'is_active' => 0]);
        return redirect()->to('/superadmin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
