<?php

namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;

class DashboardSuperadmin extends BaseController
{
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

        try {
            // Statistik Event (semua)
            $totalEvents = $db->table('events')
                ->where('is_deleted', 0)
                ->countAllResults();

            $activeEvents = $db->table('events')
                ->where('status', 'aktif')
                ->where('is_deleted', 0)
                ->countAllResults();

            $inactiveEvents = $db->table('events')
                ->where('status', 'nonaktif')
                ->where('is_deleted', 0)
                ->countAllResults();

            // Event berdasarkan creator
            $superadminEvents = $db->table('events')
                ->where('created_by IS NULL')
                ->where('is_deleted', 0)
                ->countAllResults();

            $adminEvents = $db->table('events')
                ->where('created_by IS NOT NULL')
                ->where('is_deleted', 0)
                ->countAllResults();

            // Statistik Pendaftaran (semua)
            $totalRegistrations = $db->table('registrations r')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->countAllResults();

            $pendingRegistrations = $db->table('registrations r')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('r.status', 'pending')
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->countAllResults();

            $acceptedRegistrations = $db->table('registrations r')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('r.status', 'diterima')
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->countAllResults();

            $rejectedRegistrations = $db->table('registrations r')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('r.status', 'ditolak')
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->countAllResults();

            // Statistik Admin
            $totalAdmins = $db->table('admin')
                ->where('is_deleted', 0)
                ->countAllResults();

            $totalMahasiswa = $db->table('mahasiswa')
                ->countAllResults();

            // Event terbaru (semua, 5 terakhir)
            $recentEvents = $db->table('events e')
                ->select('e.*, c.name as category_name, 
                         CASE 
                           WHEN e.created_by IS NULL THEN "Superadmin" 
                           ELSE COALESCE(a.name, "Unknown") 
                         END as creator_name')
                ->join('categories c', 'c.category_id = e.category_id', 'left')
                ->join('admin a', 'a.id = e.created_by', 'left')
                ->where('e.is_deleted', 0)
                ->orderBy('e.created_at', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            // Pendaftaran terbaru (semua, 5 terakhir)
            $recentRegistrations = $db->table('registrations r')
                ->select('r.*, m.name as mahasiswa_name, m.nim, e.title as event_title,
                         CASE 
                           WHEN e.created_by IS NULL THEN "Superadmin" 
                           ELSE COALESCE(a.name, "Unknown") 
                         END as event_creator_name')
                ->join('mahasiswa m', 'm.nim = r.user_id')
                ->join('events e', 'e.event_id = r.event_id')
                ->join('admin a', 'a.id = e.created_by', 'left')
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->orderBy('r.registration_date', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            // Hitung total pendapatan dari semua event yang sudah diterima
            $totalRevenue = $db->table('registrations r')
                ->select('SUM(e.harga) as total_revenue')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('r.status', 'diterima')
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->get()->getRowArray();

            // Statistik event per kategori
            $eventsByCategory = $db->table('events e')
                ->select('c.name as category_name, COUNT(*) as total')
                ->join('categories c', 'c.category_id = e.category_id', 'left')
                ->where('e.is_deleted', 0)
                ->groupBy('e.category_id')
                ->orderBy('total', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            // Admin dengan event terbanyak
            $topAdmins = $db->table('admin a')
                ->select('a.name, COUNT(e.event_id) as total_events')
                ->join('events e', 'e.created_by = a.id', 'left')
                ->where('a.is_deleted', 0)
                ->where('(e.is_deleted = 0 OR e.is_deleted IS NULL)')
                ->groupBy('a.id')
                ->orderBy('total_events', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            $data = [
                'title' => 'Dashboard Superadmin',
                'totalEvents' => $totalEvents,
                'activeEvents' => $activeEvents,
                'inactiveEvents' => $inactiveEvents,
                'superadminEvents' => $superadminEvents,
                'adminEvents' => $adminEvents,
                'totalRegistrations' => $totalRegistrations,
                'pendingRegistrations' => $pendingRegistrations,
                'acceptedRegistrations' => $acceptedRegistrations,
                'rejectedRegistrations' => $rejectedRegistrations,
                'totalAdmins' => $totalAdmins,
                'totalMahasiswa' => $totalMahasiswa,
                'recentEvents' => $recentEvents,
                'recentRegistrations' => $recentRegistrations,
                'totalRevenue' => $totalRevenue['total_revenue'] ?? 0,
                'eventsByCategory' => $eventsByCategory,
                'topAdmins' => $topAdmins,
                'superadminName' => session()->get('name')
            ];

        } catch (\Exception $e) {
            log_message('error', 'Superadmin Dashboard error: ' . $e->getMessage());
            $data = [
                'title' => 'Dashboard Superadmin',
                'totalEvents' => 0,
                'activeEvents' => 0,
                'inactiveEvents' => 0,
                'superadminEvents' => 0,
                'adminEvents' => 0,
                'totalRegistrations' => 0,
                'pendingRegistrations' => 0,
                'acceptedRegistrations' => 0,
                'rejectedRegistrations' => 0,
                'totalAdmins' => 0,
                'totalMahasiswa' => 0,
                'recentEvents' => [],
                'recentRegistrations' => [],
                'totalRevenue' => 0,
                'eventsByCategory' => [],
                'topAdmins' => [],
                'superadminName' => session()->get('name')
            ];
        }

        return view('superadmin/dashboard', $data);
    }
}
