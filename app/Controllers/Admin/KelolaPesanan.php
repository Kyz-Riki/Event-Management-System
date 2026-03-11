<?php

namespace App\Controllers\Admin;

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
        if (!$session->get('logged_in') || $session->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak.');
        }
        return null;
    }

    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $db = \Config\Database::connect();
        
        $builder = $db->table('registrations r');
        $builder->select('r.*, 
                         m.name as mahasiswa_name, 
                         m.nim, 
                         e.title as event_title, 
                         e.start_date as event_start_date,
                         e.capacity,
                         e.harga,
                         r.proof_of_payment,
                         (SELECT COUNT(*) FROM registrations r2 
                          WHERE r2.event_id = r.event_id 
                          AND r2.status = "diterima" 
                          AND r2.is_deleted = 0) as accepted_count');
        
        $builder->join('mahasiswa m', 'm.nim = r.user_id');
        $builder->join('events e', 'e.event_id = r.event_id');
        $builder->where('r.is_deleted', 0);
        $builder->where('e.is_deleted', 0);
        // Admin hanya bisa melihat pesanan dari event yang dibuat sendiri
        $builder->where('e.created_by', session()->get('id'));
        $builder->orderBy('r.registration_date', 'DESC');
        
        $registrations = $builder->get()->getResultArray();

        return view('admin/pesanan/index', ['registrations' => $registrations]);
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
            $registration = $db->table('registrations r')
                ->select('r.*, e.created_by')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('r.registration_id', $id)
                ->where('r.is_deleted', 0)
                ->get()->getRowArray();

            if (!$registration) {
                return redirect()->back()->with('error', 'Registrasi tidak ditemukan.');
            }

            // Cek apakah event milik admin yang sedang login
            if ($registration['created_by'] != session()->get('id')) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk memverifikasi registrasi ini.');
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
                'verified_by' => session()->get('id'),  // TAMBAH INI - ID admin yang login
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
