<?php
namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{


    public function index()
    {
        // Check authentication
        $session = session();
        if (!$session->get('logged_in') || $session->get('role') !== 'mahasiswa') {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $db = \Config\Database::connect();
        $nim = $session->get('nim');

        try {
            // Get registration statistics
            $totalRegistrations = $db->table('registrations')
                ->where('user_id', $nim)
                ->where('is_deleted', 0)
                ->countAllResults();

            $pendingRegistrations = $db->table('registrations')
                ->where('user_id', $nim)
                ->where('status', 'pending')
                ->where('is_deleted', 0)
                ->countAllResults();

            $acceptedRegistrations = $db->table('registrations')
                ->where('user_id', $nim)
                ->where('status', 'diterima')
                ->where('is_deleted', 0)
                ->countAllResults();

            // Get available events count - DENGAN REGISTRATION PERIOD
            $availableEvents = $db->table('events')
                ->where('status', 'aktif')
                ->where('is_deleted', 0)
                ->groupStart()
                    ->where('registration_start IS NULL')
                    ->orWhere('(registration_start <= NOW() AND registration_end >= NOW())')
                ->groupEnd()
                ->countAllResults();

            // Get recent activities
            $builder = $db->table('registrations r');
            $builder->select('r.*, e.title as event_title');
            $builder->join('events e', 'e.event_id = r.event_id');
            $builder->where('r.user_id', $nim);
            $builder->where('r.is_deleted', 0);
            $builder->where('e.is_deleted', 0);
            $builder->orderBy('r.registration_date', 'DESC');
            $builder->limit(5);
            $recentActivities = $builder->get()->getResultArray();

            // Get popular events - HANYA YANG AKTIF
            $popularBuilder = $db->table('events e');
            $popularBuilder->select('e.*, COUNT(r.registration_id) as registered_count');
            $popularBuilder->join('registrations r', 'r.event_id = e.event_id AND r.is_deleted = 0', 'left');
            $popularBuilder->where('e.status', 'aktif');  // Event harus aktif
            $popularBuilder->where('e.is_deleted', 0);
            $popularBuilder->where('e.registration_end >=', date('Y-m-d H:i:s'));
            $popularBuilder->groupBy('e.event_id');
            $popularBuilder->orderBy('registered_count', 'DESC');
            $popularBuilder->limit(3);
            $popularEvents = $popularBuilder->get()->getResultArray();

        } catch (\Exception $e) {
            // Log error dan set default values
            log_message('error', 'Dashboard error: ' . $e->getMessage());
            
            $totalRegistrations = 0;
            $pendingRegistrations = 0;
            $acceptedRegistrations = 0;
            $availableEvents = 0;
            $recentActivities = [];
            $popularEvents = [];
        }

        $data = [
            'title' => 'Dashboard Mahasiswa',
            'totalRegistrations' => $totalRegistrations,
            'pendingRegistrations' => $pendingRegistrations,
            'acceptedRegistrations' => $acceptedRegistrations,
            'availableEvents' => $availableEvents,
            'recentActivities' => $recentActivities,
            'popularEvents' => $popularEvents
        ];


        echo view('mahasiswa/template/header', $data);
        echo view('mahasiswa/template/sidebar', $data);
        echo view('mahasiswa/dashboard', $data);
        echo view('mahasiswa/template/footer', $data);
        
    }
}