<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardAdmin extends BaseController
{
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
        $adminId = session()->get('id');

        try {
            // Statistik Event milik admin yang login
            $totalEvents = $db->table('events')
                ->where('created_by', $adminId)
                ->where('is_deleted', 0)
                ->countAllResults();

            $activeEvents = $db->table('events')
                ->where('created_by', $adminId)
                ->where('status', 'aktif')
                ->where('is_deleted', 0)
                ->countAllResults();

            $inactiveEvents = $db->table('events')
                ->where('created_by', $adminId)
                ->where('status', 'nonaktif')
                ->where('is_deleted', 0)
                ->countAllResults();

            // Statistik Pendaftaran dari event milik admin
            $totalRegistrations = $db->table('registrations r')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('e.created_by', $adminId)
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->countAllResults();

            $pendingRegistrations = $db->table('registrations r')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('e.created_by', $adminId)
                ->where('r.status', 'pending')
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->countAllResults();

            $acceptedRegistrations = $db->table('registrations r')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('e.created_by', $adminId)
                ->where('r.status', 'diterima')
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->countAllResults();

            $rejectedRegistrations = $db->table('registrations r')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('e.created_by', $adminId)
                ->where('r.status', 'ditolak')
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->countAllResults();

            // Event terbaru milik admin (5 terakhir)
            $recentEvents = $db->table('events e')
                ->select('e.*, c.name as category_name')
                ->join('categories c', 'c.category_id = e.category_id', 'left')
                ->where('e.created_by', $adminId)
                ->where('e.is_deleted', 0)
                ->orderBy('e.created_at', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            // Event mendatang milik admin (5 terdekat)
            $upcomingEvents = $db->table('events e')
                ->select('e.*, c.name as category_name')
                ->join('categories c', 'c.category_id = e.category_id', 'left')
                ->where('e.created_by', $adminId)
                ->where('e.is_deleted', 0)
                ->where('e.start_date >', date('Y-m-d H:i:s'))
                ->orderBy('e.start_date', 'ASC')
                ->limit(5)
                ->get()->getResultArray();

            // Pendaftaran terbaru untuk event milik admin (5 terakhir)
            $recentRegistrations = $db->table('registrations r')
                ->select('r.*, m.name as mahasiswa_name, m.nim, e.title as event_title')
                ->join('mahasiswa m', 'm.nim = r.user_id')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('e.created_by', $adminId)
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->orderBy('r.registration_date', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            // Hitung total pendapatan dari event yang sudah diterima
            $totalRevenue = $db->table('registrations r')
                ->select('SUM(e.harga) as total_revenue')
                ->join('events e', 'e.event_id = r.event_id')
                ->where('e.created_by', $adminId)
                ->where('r.status', 'diterima')
                ->where('r.is_deleted', 0)
                ->where('e.is_deleted', 0)
                ->get()->getRowArray();

            $data = [
                'title' => 'Dashboard Admin',
                'totalEvents' => $totalEvents,
                'activeEvents' => $activeEvents,
                'inactiveEvents' => $inactiveEvents,
                'totalRegistrations' => $totalRegistrations,
                'pendingRegistrations' => $pendingRegistrations,
                'acceptedRegistrations' => $acceptedRegistrations,
                'rejectedRegistrations' => $rejectedRegistrations,
                'recentEvents' => $recentEvents,
                'upcomingEvents' => $upcomingEvents,
                'recentRegistrations' => $recentRegistrations,
                'totalRevenue' => $totalRevenue['total_revenue'] ?? 0,
                'adminName' => session()->get('name')
            ];

        } catch (\Exception $e) {
            log_message('error', 'Admin Dashboard error: ' . $e->getMessage());
            $data = [
                'title' => 'Dashboard Admin',
                'totalEvents' => 0,
                'activeEvents' => 0,
                'inactiveEvents' => 0,
                'totalRegistrations' => 0,
                'pendingRegistrations' => 0,
                'acceptedRegistrations' => 0,
                'rejectedRegistrations' => 0,
                'recentEvents' => [],
                'upcomingEvents' => [],
                'recentRegistrations' => [],
                'totalRevenue' => 0,
                'adminName' => session()->get('name')
            ];
        }

        return view('admin/dashboard', $data);
    }
}
