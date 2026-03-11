<?php
namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\RegistrationModel;

class Registrasi extends BaseController
{
    protected $categoryModel;
    protected $registrationModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->registrationModel = new RegistrationModel();
    }

    protected function checkAuth()
    {
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'mahasiswa') {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        return true;
    }

    public function index()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck !== true) return $authCheck;

        $db = \Config\Database::connect();
        $nim = session()->get('nim');

        try {
            // Dapatkan semua event yang aktif
            $builder = $db->table('events e');
            $builder->select('e.*, c.name as category_name');
            
            // Join kategori
            $builder->join('categories c', 'c.category_id = e.category_id', 'left');
            
            // Filter hanya event yang aktif
            $builder->where('e.status', 'aktif');
            $builder->where('e.is_deleted', 0);
            
            // Hapus filter registration period yang rumit untuk sementara
            // Kita akan coba tampilkan SEMUA event yang aktif dulu
            
            $builder->orderBy('e.created_at', 'DESC');
            
            // Ambil semua event
            $events = $builder->get()->getResultArray();
            
            // Debug - log event yang ditemukan
            log_message('info', 'Found ' . count($events) . ' active events');
            
            // Untuk setiap event, hitung available_slots
            foreach ($events as &$event) {
                // Hitung total registrasi yang tidak ditolak
                $registeredCount = $db->table('registrations')
                    ->where('event_id', $event['event_id'])
                    ->where('is_deleted', 0)
                    ->where('status !=', 'ditolak')
                    ->countAllResults();
                
                // Hitung slot tersisa
                $event['available_slots'] = $event['capacity'] - $registeredCount;
                if ($event['available_slots'] < 0) {
                    $event['available_slots'] = 0;
                }
                
                // Ambil status pendaftaran user saat ini jika ada
                $userReg = $db->table('registrations')
                    ->where('event_id', $event['event_id'])
                    ->where('user_id', $nim)
                    ->where('is_deleted', 0)
                    ->get()->getRowArray();
                
                $event['user_status'] = $userReg ? $userReg['status'] : null;
                $event['user_registration_id'] = $userReg ? $userReg['registration_id'] : null;
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Registrasi index error: ' . $e->getMessage());
            $events = [];
        }

        $data = [
            'title' => 'Daftar Event',
            'events' => $events,
            'categories' => $this->categoryModel->where('is_active', 1)->findAll()
        ];

        return view('mahasiswa/registrasi/index', $data);
    }

    public function status()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck !== true) return $authCheck;

        $db = \Config\Database::connect();
        $nim = session()->get('nim');

        try {
            // Get registrations with event details
            $builder = $db->table('registrations r');
            $builder->select('r.*, e.title as event_title, e.start_date, e.end_date, e.location');
            $builder->join('events e', 'e.event_id = r.event_id');
            $builder->where('r.user_id', $nim);
            $builder->where('r.is_deleted', 0);
            $builder->orderBy('r.registration_date', 'DESC');
            
            $registrations = $builder->get()->getResultArray();

        } catch (\Exception $e) {
            log_message('error', 'Registration status error: ' . $e->getMessage());
            $registrations = [];
        }

        $data = [
            'title' => 'Status Pendaftaran',
            'registrations' => $registrations
        ];

        return view('mahasiswa/registrasi/status', $data);
    }

    public function daftar($event_id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck !== true) return $authCheck;

        $db = \Config\Database::connect();
        $nim = session()->get('nim');

        try {
            // Get event detail - pastikan event aktif
            $builder = $db->table('events e');
            $builder->select('e.*, c.name as category_name');
            $builder->join('categories c', 'c.category_id = e.category_id', 'left');
            $builder->where('e.event_id', $event_id);
            $builder->where('e.status', 'aktif');
            $builder->where('e.is_deleted', 0);
            
            $event = $builder->get()->getRowArray();

            if (!$event) {
                return redirect()->to('mahasiswa/registrasi')
                    ->with('error', 'Event tidak ditemukan atau tidak aktif');
            }

            // Tambahkan pengecekan registration period jika kolom ada
            if (isset($event['registration_start']) && $event['registration_start'] && strtotime($event['registration_start']) > time()) {
                return redirect()->to('mahasiswa/registrasi')
                    ->with('error', 'Pendaftaran belum dibuka. Pendaftaran akan dibuka pada ' . date('d M Y H:i', strtotime($event['registration_start'])));
            }

            if (isset($event['registration_end']) && $event['registration_end'] && strtotime($event['registration_end']) < time()) {
                return redirect()->to('mahasiswa/registrasi')
                    ->with('error', 'Pendaftaran sudah ditutup pada ' . date('d M Y H:i', strtotime($event['registration_end'])));
            }

            // Check if already registered
            $existingRegistration = $db->table('registrations')
                ->where('event_id', $event_id)
                ->where('user_id', $nim)
                ->where('is_deleted', 0)
                ->get()->getRowArray();
            
            if ($existingRegistration) {
                $event['user_registration'] = $existingRegistration;
                
                $status = $existingRegistration['status'];
                $message = '';
                switch($status) {
                    case 'pending':
                        $message = 'Anda sudah mendaftar event ini. Menunggu konfirmasi admin.';
                        break;
                    case 'diterima':
                        $message = 'Anda sudah terdaftar dalam event ini.';
                        break;
                    case 'ditolak':
                        // Boleh daftar ulang jika ditolak
                        break;
                }
                
                if ($status !== 'ditolak') {
                    return redirect()->to('mahasiswa/registrasi/status')
                        ->with('info', $message);
                }
            } else {
                $event['user_registration'] = null;
            }

            // Hitung slot tersisa secara manual
            $registeredCount = $db->table('registrations')
                ->where('event_id', $event_id)
                ->where('is_deleted', 0)
                ->where('status !=', 'ditolak')
                ->countAllResults();
            
            // Set available_slots
            $event['available_slots'] = $event['capacity'] - $registeredCount;
            if ($event['available_slots'] < 0) {
                $event['available_slots'] = 0;
            }

            if ($event['available_slots'] <= 0) {
                return redirect()->to('mahasiswa/registrasi')
                    ->with('error', 'Kapasitas event sudah penuh');
            }

            // Get user info
            $userInfo = $db->table('mahasiswa')
                ->where('nim', $nim)
                ->get()->getRowArray();

            $event['user_info'] = $userInfo;

        } catch (\Exception $e) {
            log_message('error', 'Registrasi daftar error: ' . $e->getMessage());
            return redirect()->to('mahasiswa/registrasi')
                ->with('error', 'Terjadi kesalahan sistem');
        }

        $data = [
            'title' => 'Form Pendaftaran - ' . $event['title'],
            'event' => $event
        ];

        return view('mahasiswa/registrasi/daftar', $data);
    }

    public function simpan()
    {
        // Method simpan adalah alias untuk store
        return $this->store();
    }

    private function generateRegistrasiId()
    {
        $today = date('Ymd'); // 20250620
        $prefix = "RTG" . $today;
    
        // Ambil ID terakhir yang dimulai dengan prefix hari ini
        $last = $this->registrationModel
                     ->like('registration_id', $prefix, 'after')
                     ->orderBy('registration_id', 'DESC')
                     ->first();
    
        if (!$last) {
            $number = 1;
        } else {
            // Ambil 3 digit terakhir dari ID
            $lastNumber = (int) substr($last['registration_id'], -3);
            $number = $lastNumber + 1;
        }
    
        // Gabungkan menjadi ID baru
        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT); // RTG20250620001
    }

    public function store()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck !== true) return $authCheck;

        $db = \Config\Database::connect();
        $nim = session()->get('nim');
        $event_id = $this->request->getPost('event_id');

        $regisId = $this->generateRegistrasiId();

        if (!$event_id) {
            return redirect()->back()
                ->with('error', 'Event ID tidak valid');
        }

        try {
            // Validate event is still active
            $event = $db->table('events')
                ->where('event_id', $event_id)
                ->where('status', 'aktif')
                ->where('is_deleted', 0)
                ->get()->getRowArray();

            if (!$event) {
                return redirect()->back()
                    ->with('error', 'Event tidak ditemukan atau tidak aktif');
            }

            // Upload proof_of_payment
            $proofFile = $this->request->getFile('proof_of_payment');
            $proofFilename = null;
            if ($proofFile && $proofFile->isValid() && !$proofFile->hasMoved()) {
                // Generate structured filename for payment proof
                $extension = $proofFile->getClientExtension();
                $counter = date('His'); // Jam-Menit-Detik sebagai counter (contoh: 143022)
                $proofFilename = 'payment_img' . $nim . '_' . $counter . '.' . $extension;
                
                if (!is_dir('uploads/bukti')) {
                    mkdir('uploads/bukti', 0755, true);
                }
                $proofFile->move('uploads/bukti', $proofFilename);
            } else {
                return redirect()->back()->with('error', 'Bukti pembayaran wajib diupload.');
            }

            // Check registration period jika ada
            if (isset($event['registration_start']) && $event['registration_start'] && strtotime($event['registration_start']) > time()) {
                return redirect()->back()
                    ->with('error', 'Pendaftaran belum dibuka');
            }

            if (isset($event['registration_end']) && $event['registration_end'] && strtotime($event['registration_end']) < time()) {
                return redirect()->back()
                    ->with('error', 'Pendaftaran sudah ditutup');
            }

            // Check existing registration (kecuali yang ditolak)
            $existing = $db->table('registrations')
                ->where('event_id', $event_id)
                ->where('user_id', $nim)
                ->where('is_deleted', 0)
                ->where('status !=', 'ditolak')
                ->get()->getRowArray();

            if ($existing) {
                return redirect()->to('mahasiswa/registrasi/status')
                    ->with('error', 'Anda sudah mendaftar event ini');
            }

            // Check capacity
            $registeredCount = $db->table('registrations')
                ->where('event_id', $event_id)
                ->where('is_deleted', 0)
                ->where('status !=', 'ditolak')
                ->countAllResults();

            if ($registeredCount >= $event['capacity']) {
                return redirect()->back()
                    ->with('error', 'Kapasitas event sudah penuh');
            }

            // Jika ada registrasi yang ditolak, update menjadi pending
            $rejectedRegistration = $db->table('registrations')
                ->where('event_id', $event_id)
                ->where('user_id', $nim)
                ->where('status', 'ditolak')
                ->where('is_deleted', 0)
                ->get()->getRowArray();

            if ($rejectedRegistration) {
                // Update registrasi yang ditolak
                $updateData = [
                    'status' => 'pending',
                    'registration_date' => date('Y-m-d H:i:s'),
                    'note' => $this->request->getPost('note') ?? '',
                    'proof_of_payment' => $proofFilename,
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                $result = $db->table('registrations')
                    ->where('registration_id', $rejectedRegistration['registration_id'])
                    ->update($updateData);

                if ($result) {
                    log_message('info', 'Registration updated for NIM: ' . $nim . ', Event ID: ' . $event_id);
                }
            } else {
                // Insert new registration
                $registrationData = [
                    'registration_id' => $regisId,
                    'event_id' => $event_id,
                    'user_id' => $nim,
                    'status' => 'pending',
                    'registration_date' => date('Y-m-d H:i:s'),
                    'note' => $this->request->getPost('note') ?? '',
                    'proof_of_payment' => $proofFilename,
                    'is_deleted' => 0
                ];

                $result = $db->table('registrations')->insert($registrationData);

                if ($result) {
                    log_message('info', 'New registration created for NIM: ' . $nim . ', Event ID: ' . $event_id);
                }
            }

            return redirect()->to('mahasiswa/registrasi/status')
                ->with('success', 'Pendaftaran berhasil! Menunggu konfirmasi admin.');

        } catch (\Exception $e) {
            log_message('error', 'Registration store error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mendaftar: ' . $e->getMessage());
        }
    }

    public function tiket($registration_id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck !== true) return $authCheck;

        $db = \Config\Database::connect();
        $nim = session()->get('nim');

        try {
            // Get ticket data
            $builder = $db->table('registrations r');
            $builder->select('r.*, m.name, m.nim, m.jurusan, e.title, e.location, e.start_date, e.end_date, c.name as category_name');
            $builder->join('mahasiswa m', 'm.nim = r.user_id');
            $builder->join('events e', 'e.event_id = r.event_id');
            $builder->join('categories c', 'c.category_id = e.category_id', 'left');
            $builder->where('r.registration_id', $registration_id);
            $builder->where('r.user_id', $nim);
            $builder->where('r.status', 'diterima');
            $builder->where('r.is_deleted', 0);

            $ticket = $builder->get()->getRowArray();

            if (!$ticket) {
                return redirect()->to('mahasiswa/registrasi/status')
                    ->with('error', 'Tiket tidak ditemukan atau belum disetujui');
            }

        } catch (\Exception $e) {
            log_message('error', 'Ticket error: ' . $e->getMessage());
            return redirect()->to('mahasiswa/registrasi/status')
                ->with('error', 'Terjadi kesalahan saat mengambil tiket');
        }

        $data = [
            'title' => 'E-Tiket - ' . $ticket['title'],
            'ticket' => $ticket
        ];

        return view('mahasiswa/registrasi/tiket', $data);
    }
}
