<?php

namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\RegistrationModel;
use App\Models\MahasiswaModel;
use App\Models\EventModel;

class KelolaPesanan extends BaseController
{
    protected $registrationModel;
    protected $mahasiswaModel;
    protected $eventModel;

    public function __construct()
    {
        $this->registrationModel = new RegistrationModel();
        $this->mahasiswaModel = new MahasiswaModel();
        $this->eventModel = new EventModel();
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

        $db = \Config\Database::connect();
        
        // Ambil parameter filter dari query string
        $filterCreatedBy = $this->request->getGet('created_by') ?? 'superadmin'; // Default ke superadmin
        $filterRole = $this->request->getGet('role') ?? 'superadmin'; // Default ke superadmin
        
        $builder = $db->table('registrations r');
        $builder->select('r.*, 
                         m.name as mahasiswa_name, 
                         m.nim, 
                         e.title as event_title, 
                         e.start_date as event_start_date,
                         e.capacity,
                         e.harga,
                         e.created_by as event_created_by,
                         r.proof_of_payment,
                         a.name as admin_name,
                         (SELECT COUNT(*) FROM registrations r2 
                          WHERE r2.event_id = r.event_id 
                          AND r2.status = "diterima" 
                          AND r2.is_deleted = 0) as accepted_count');
        
        $builder->join('mahasiswa m', 'm.nim = r.user_id');
        $builder->join('events e', 'e.event_id = r.event_id');
        $builder->join('admin a', 'a.id = e.created_by', 'left');
        $builder->where('r.is_deleted', 0);
        $builder->where('e.is_deleted', 0);
        
        // Logika filter yang disederhanakan
        if ($filterRole === 'superadmin') {
            // Hanya pesanan dari event superadmin
            $builder->where('e.created_by IS NULL');
        } elseif ($filterRole === 'admin') {
            // Hanya pesanan dari event admin
            $builder->where('e.created_by IS NOT NULL');
            
            // Jika ada filter creator spesifik untuk admin
            if ($filterCreatedBy !== 'all' && is_numeric($filterCreatedBy)) {
                $builder->where('e.created_by', $filterCreatedBy);
            }
        } elseif ($filterRole === 'all') {
            // Semua pesanan, tapi bisa difilter berdasarkan creator
            if ($filterCreatedBy === 'superadmin') {
                $builder->where('e.created_by IS NULL');
            } elseif ($filterCreatedBy !== 'all' && is_numeric($filterCreatedBy)) {
                $builder->where('e.created_by', $filterCreatedBy);
            }
            // Jika filterCreatedBy = 'all', tampilkan semua
        } else {
            // Default: hanya pesanan dari event superadmin
            $builder->where('e.created_by IS NULL');
        }
        
        // Terapkan filter berdasarkan creator spesifik jika role bukan superadmin
        if ($filterRole === 'admin' && $filterCreatedBy !== 'all' && is_numeric($filterCreatedBy)) {
            $builder->where('e.created_by', $filterCreatedBy);
        }
        
        $builder->orderBy('r.registration_date', 'DESC');
        $registrations = $builder->get()->getResultArray();

        // Proses hasil untuk menambahkan event_creator_name dan creator_role
        foreach ($registrations as &$reg) {
            if (empty($reg['event_created_by'])) {
                $reg['event_creator_name'] = 'Superadmin';
                $reg['creator_role'] = 'superadmin';
            } else {
                $reg['event_creator_name'] = $reg['admin_name'] ?: 'Unknown Admin';
                $reg['creator_role'] = 'admin';
            }
        }

        // Ambil daftar admin untuk filter
        $adminList = $db->table('admin')->select('id, name')->get()->getResultArray();

        $data = [
            'registrations' => $registrations,
            'adminList' => $adminList,
            'currentFilter' => $filterCreatedBy,
            'currentRoleFilter' => $filterRole
        ];

        return view('superadmin/pesanan/index', $data);
    }

    public function verifikasi($id, $status)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        if (!in_array($status, ['diterima', 'ditolak'])) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $db = \Config\Database::connect();

        try {
            // Ambil data registrasi
            $registration = $db->table('registrations')
                ->where('registration_id', $id)
                ->where('is_deleted', 0)
                ->get()->getRowArray();

            if (!$registration) {
                return redirect()->back()->with('error', 'Registrasi tidak ditemukan.');
            }

            // Jika status DITERIMA, cek kapasitas dulu
            if ($status === 'diterima') {
                // Ambil data event
                $event = $db->table('events')
                    ->where('event_id', $registration['event_id'])
                    ->get()->getRowArray();

                if (!$event) {
                    return redirect()->back()->with('error', 'Event tidak ditemukan.');
                }

                // Hitung jumlah yang sudah diterima
                $acceptedCount = $db->table('registrations')
                    ->where('event_id', $registration['event_id'])
                    ->where('status', 'diterima')
                    ->where('is_deleted', 0)
                    ->countAllResults();

                // Cek kapasitas
                if ($acceptedCount >= $event['capacity']) {
                    return redirect()->back()->with('error', 'Event sudah penuh! Kapasitas: ' . $event['capacity'] . ', Sudah diterima: ' . $acceptedCount);
                }
            }

            // Update status registrasi - TAMBAH verified_by
            $updateData = [
                'status' => $status,
                'verified_by' => session()->get('id'),  // TAMBAH INI - ID superadmin yang login
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $result = $db->table('registrations')
                ->where('registration_id', $id)
                ->update($updateData);

            if ($result) {
                $statusText = $status === 'diterima' ? 'diterima' : 'ditolak';
                return redirect()->back()->with('success', "Registrasi berhasil $statusText.");
            } else {
                return redirect()->back()->with('error', 'Gagal mengupdate status registrasi.');
            }

        } catch (\Exception $e) {
            log_message('error', 'Verifikasi error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}
