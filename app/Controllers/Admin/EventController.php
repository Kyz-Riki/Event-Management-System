<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\CategoryModel;

class EventController extends BaseController
{
    protected $eventModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->eventModel = new EventModel();
        $this->categoryModel = new CategoryModel();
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
        $builder = $db->table('events e');
        $builder->select('e.*, c.name as category_name');
        $builder->join('categories c', 'c.category_id = e.category_id', 'left');
        $builder->where('e.is_deleted', 0);
        // Admin hanya bisa melihat event yang dibuat sendiri
        $builder->where('e.created_by', session()->get('id'));
        $events = $builder->get()->getResultArray();
        $data['events'] = $events;
        return view('admin/events/index', $data);
    }

    public function create()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $data['categories'] = $this->categoryModel->where('is_active', 1)->findAll();
        return view('admin/events/create', $data);
    }

    private function generateEventId()
    {
        // Ambil kategori terakhir berdasarkan ID
        $lastEvt = $this->eventModel->orderBy('event_id', 'DESC')->first();
        
        if (!$lastEvt) {
            return 'EVT001';
        }
        
        // Extract nomor dari ID terakhir (contoh: ADM001 -> 001)
        $lastNumber = (int) substr($lastEvt['event_id'], 3);
        $newNumber = $lastNumber + 1;
        
        // Format dengan leading zero (001, 002, dst)
        return 'EVT' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    public function store()
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        try {
            $file = $this->request->getFile('banner');
            $filename = null;
            $eventId = $this->generateEventId();
            
            
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Generate structured filename for event banner
                $extension = $file->getClientExtension();
                $counter = date('His'); // Jam-Menit-Detik sebagai counter
                $filename = 'event_' . $eventId . '_' . $counter . '.' . $extension;
                
                // Pastikan folder exists
                if (!is_dir('uploads/events')) {
                    mkdir('uploads/events', 0755, true);
                }
                
                $file->move('uploads/events', $filename);
            }
            
            // Gabungkan tanggal dan waktu untuk start_date
            $startDate = $this->request->getPost('start_date');
            $startTime = $this->request->getPost('start_time');
            $startDateTime = $startDate . ' ' . $startTime . ':00';
            
            // Gabungkan tanggal dan waktu untuk end_date
            $endDate = $this->request->getPost('end_date');
            $endTime = $this->request->getPost('end_time');
            $endDateTime = $endDate . ' ' . $endTime . ':00';

            // Registration period
            $regStartDate = $this->request->getPost('registration_start_date') ?: date('Y-m-d');
            $regStartTime = $this->request->getPost('registration_start_time') ?: '00:00';
            $regStartDateTime = $regStartDate . ' ' . $regStartTime . ':00';

            $regEndDate = $this->request->getPost('registration_end_date') ?: $startDate;
            $regEndTime = $this->request->getPost('registration_end_time') ?: '23:59';
            $regEndDateTime = $regEndDate . ' ' . $regEndTime . ':59';
            
            $result = $this->eventModel->insert([
                'event_id'           => $eventId,
                'title'              => $this->request->getPost('title'),
                'description'        => $this->request->getPost('description'),
                'category_id'        => $this->request->getPost('category_id'),
                'location'           => $this->request->getPost('location'),
                'start_date'         => $startDateTime,
                'end_date'           => $endDateTime,
                'registration_start' => $regStartDateTime,
                'registration_end'   => $regEndDateTime,
                'capacity'           => $this->request->getPost('capacity'),
                'status'             => $this->request->getPost('status'),
                'banner'             => $filename,
                'harga'              => $this->request->getPost('harga'),
                'created_by'         => session()->get('id'),
            ]);
            if ($result !== false) {
                return redirect()->to('/admin/events')->with('success', 'Event berhasil ditambahkan!');
            } else {
                return redirect()->back()->with('error', 'Gagal menambahkan event');
            }

        } catch (\Exception $e) {
            log_message('error', 'Event store error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Cek apakah event milik admin yang sedang login
        $event = $this->eventModel->where('created_by', session()->get('id'))->find($id);
        if (!$event) {
            return redirect()->to('/admin/events')->with('error', 'Event tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $data['event'] = $event;
        $data['categories'] = $this->categoryModel->where('is_active', 1)->findAll();
        return view('admin/events/edit', $data);
    }

    public function update($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Cek apakah event milik admin yang sedang login
        $event = $this->eventModel->where('created_by', session()->get('id'))->find($id);
        if (!$event) {
            return redirect()->to('/admin/events')->with('error', 'Event tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $filename = $event['banner'];

        $file = $this->request->getFile('banner');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus file lama
            if ($filename && file_exists('uploads/events/' . $filename)) {
                unlink('uploads/events/' . $filename);
            }

            // Generate structured filename for event banner
            $extension = $file->getClientExtension();
            $counter = date('His'); // Jam-Menit-Detik sebagai counter
            $filename = 'event_' . $id . '_' . $counter . '.' . $extension;
            $file->move('uploads/events', $filename);
        }

        // Gabungkan tanggal dan waktu untuk start_date
        $startDate = $this->request->getPost('start_date');
        $startTime = $this->request->getPost('start_time');
        $startDateTime = $startDate . ' ' . $startTime . ':00';

        // Gabungkan tanggal dan waktu untuk end_date
        $endDate = $this->request->getPost('end_date');
        $endTime = $this->request->getPost('end_time');
        $endDateTime = $endDate . ' ' . $endTime . ':00';

        // TAMBAHAN BARU: Registration period
        $regStartDate = $this->request->getPost('registration_start_date') ?: date('Y-m-d');
        $regStartTime = $this->request->getPost('registration_start_time') ?: '00:00';
        $regStartDateTime = $regStartDate . ' ' . $regStartTime . ':00';

        $regEndDate = $this->request->getPost('registration_end_date') ?: $startDate;
        $regEndTime = $this->request->getPost('registration_end_time') ?: '23:59';
        $regEndDateTime = $regEndDate . ' ' . $regEndTime . ':59';

        $this->eventModel->update($id, [
            'title'              => $this->request->getPost('title'),
            'description'        => $this->request->getPost('description'),
            'category_id'        => $this->request->getPost('category_id'),
            'location'           => $this->request->getPost('location'),
            'start_date'         => $startDateTime,
            'end_date'           => $endDateTime,
            'registration_start' => $regStartDateTime,  // BARU
            'registration_end'   => $regEndDateTime,    // BARU
            'capacity'           => $this->request->getPost('capacity'),
            'status'             => $this->request->getPost('status'),
            'banner'             => $filename,
            'harga'              => $this->request->getPost('harga'),
            'updated_by'         => session()->get('id'),
        ]);

        return redirect()->to('/admin/events')->with('success', 'Event berhasil diupdate!');
    }

    public function delete($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        // Cek apakah event milik admin yang sedang login
        $event = $this->eventModel->where('created_by', session()->get('id'))->find($id);
        if (!$event) {
            return redirect()->to('/admin/events')->with('error', 'Event tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $this->eventModel->update($id, [
            'is_deleted' => 1,
            'updated_by' => session()->get('id')
        ]);
        
        return redirect()->to('/admin/events')->with('success', 'Event berhasil dihapus!');
    }
}