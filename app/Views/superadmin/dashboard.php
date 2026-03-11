<?= $this->include('superadmin/template/header') ?>
<?= $this->include('superadmin/template/sidebar') ?>

<?php
// Helper function to display time ago
if (!function_exists('time_ago')) {
    function time_ago($datetime) {
        $timestamp = is_numeric($datetime) ? $datetime : strtotime($datetime);
        $diff = time() - $timestamp;

        if ($diff < 60) {
            return $diff . ' detik lalu';
        } elseif ($diff < 3600) {
            return floor($diff / 60) . ' menit lalu';
        } elseif ($diff < 86400) {
            return floor($diff / 3600) . ' jam lalu';
        } elseif ($diff < 2592000) {
            return floor($diff / 86400) . ' hari lalu';
        } elseif ($diff < 31536000) {
            return floor($diff / 2592000) . ' bulan lalu';
        } else {
            return floor($diff / 31536000) . ' tahun lalu';
        }
    }
}
?>

<div class="dashboard-header">
    <h2><i class="fas fa-tachometer-alt"></i> Dashboard Overview</h2>
    <p class="dashboard-subtitle">Selamat datang kembali, <strong><?= session()->get('name') ?: 'Super Admin' ?></strong>! Kelola sistem event management Anda.</p>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card stats-primary">
            <div class="stats-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stats-content">
                <div class="stats-number"><?= $totalEvents ?></div>
                <div class="stats-label">Total Event</div>
                <div class="stats-sublabel"><?= $activeEvents ?> aktif</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card stats-success">
            <div class="stats-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stats-content">
                <div class="stats-number"><?= $totalRegistrations ?></div>
                <div class="stats-label">Total Registrasi</div>
                <div class="stats-sublabel"><?= $acceptedRegistrations ?> diterima</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card stats-warning">
            <div class="stats-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stats-content">
                <div class="stats-number"><?= $pendingRegistrations ?></div>
                <div class="stats-label">Perlu Review</div>
                <div class="stats-sublabel">Menunggu persetujuan</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card stats-info">
            <div class="stats-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="stats-content">
                <div class="stats-number"><?= $totalMahasiswa ?></div>
                <div class="stats-label">Total Mahasiswa</div>
                <div class="stats-sublabel">Terdaftar di sistem</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="quick-actions-card">
            <div class="card-header">
                <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="quick-actions-grid">
                    <a href="<?= site_url('superadmin/events/create') ?>" class="quick-action-btn quick-btn-primary">
                        <i class="fas fa-plus-circle"></i>
                        <span>Tambah Event Baru</span>
                    </a>
                    <a href="<?= site_url('superadmin/pesanan') ?>" class="quick-action-btn quick-btn-warning">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Review Registrasi</span>
                        <?php if ($pendingRegistrations > 0): ?>
                            <div class="action-badge"><?= $pendingRegistrations ?></div>
                        <?php endif; ?>
                    </a>
                    <a href="<?= site_url('superadmin/categories/create') ?>" class="quick-action-btn quick-btn-success">
                        <i class="fas fa-tags"></i>
                        <span>Tambah Kategori</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities & Upcoming Events -->
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="activity-card">
            <div class="card-header">
                <h5><i class="fas fa-history"></i> Registrasi Terbaru</h5>
                <a href="<?= site_url('superadmin/pesanan') ?>" class="view-all-link">Lihat Semua</a>
            </div>
            <div class="card-body">
                <?php if (!empty($recentRegistrations)): ?>
                    <div class="activity-list">
                        <?php foreach ($recentRegistrations as $reg): ?>
                            <div class="activity-item">
                                <div class="activity-avatar">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-text">
                                        <strong><?= esc($reg['mahasiswa_name']) ?></strong> mendaftar event 
                                        <strong><?= esc($reg['event_title']) ?></strong>
                                    </div>
                                    <div class="activity-time">
                                        <i class="fas fa-clock"></i> <?= time_ago($reg['registration_date']) ?>
                                    </div>
                                </div>
                                <div class="activity-status">
                                    <span class="badge badge-<?= $reg['status'] ?>">
                                        <?= ucfirst($reg['status']) ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada registrasi terbaru</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="upcoming-events-card">
            <div class="card-header">
                <h5><i class="fas fa-calendar-alt"></i> Event Mendatang</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($upcomingEvents)): ?>
                    <div class="upcoming-events-list">
                        <?php foreach ($upcomingEvents as $event): ?>
                            <div class="upcoming-event-item">
                                <div class="event-date">
                                    <div class="event-day"><?= date('d', strtotime($event['start_date'])) ?></div>
                                    <div class="event-month"><?= date('M', strtotime($event['start_date'])) ?></div>
                                </div>
                                <div class="event-details">
                                    <div class="event-title"><?= esc($event['title']) ?></div>
                                    <div class="event-time">
                                        <i class="fas fa-clock"></i> <?= date('H:i', strtotime($event['start_date'])) ?>
                                    </div>
                                    <div class="event-location">
                                        <i class="fas fa-map-marker-alt"></i> <?= esc($event['location']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <p>Tidak ada event mendatang</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
/* Dashboard Header dengan warna Facebook Blue */
.dashboard-header {
    margin-bottom: 30px;
    background: linear-gradient(135deg, #1877f2 0%, #42a5f5 100%);
    padding: 30px;
    border-radius: 16px;
    color: white;
    box-shadow: 0 8px 32px rgba(24, 119, 242, 0.3);
}

.dashboard-header h2 {
    color: white;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 8px;
}

.dashboard-header h2 i {
    margin-right: 12px;
}

.dashboard-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 16px;
    margin: 0;
}

.dashboard-subtitle strong {
    color: white;
    font-weight: 600;
}

/* Statistics Cards */
.stats-card {
    background: white;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border: 1px solid #e4e6ea;
    height: 100%;
    display: flex;
    align-items: center;
    transition: transform 0.2s, box-shadow 0.2s;
}

.stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-right: 20px;
}

.stats-primary .stats-icon { background: rgba(24, 119, 242, 0.1); color: #1877f2; }
.stats-success .stats-icon { background: rgba(40, 167, 69, 0.1); color: #28a745; }
.stats-warning .stats-icon { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
.stats-info .stats-icon { background: rgba(23, 162, 184, 0.1); color: #17a2b8; }

.stats-number {
    font-size: 32px;
    font-weight: 700;
    color: #1c1e21;
    line-height: 1;
}

.stats-label {
    font-size: 16px;
    font-weight: 600;
    color: #1c1e21;
    margin-top: 4px;
}

.stats-sublabel {
    font-size: 14px;
    color: #65676b;
    margin-top: 2px;
}

/* Quick Actions Card dan Grid */
.quick-actions-card, .activity-card, .upcoming-events-card {
    background: white;
    border-radius: 12px;
    border: 1px solid #e4e6ea;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.card-header {
    padding: 20px 24px 16px;
    border-bottom: 1px solid #e4e6ea;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h5 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #1c1e21;
}

.card-body {
    padding: 24px;
}

.view-all-link {
    color: #1877f2;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
}

.view-all-link:hover {
    color: #166fe5;
}

/* Quick Actions Styling - FIX UNTUK SUPERADMIN */
.quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
}

.quick-action-btn {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 24px 20px !important;
    border-radius: 12px !important;
    text-decoration: none !important;
    color: white !important;
    font-weight: 600 !important;
    transition: all 0.3s ease !important;
    position: relative !important;
    min-height: 120px !important;
    text-align: center !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
}

.quick-action-btn i {
    font-size: 28px !important;
    margin-bottom: 12px !important;
    display: block !important;
}

.quick-action-btn span {
    font-size: 14px !important;
    font-weight: 600 !important;
    display: block !important;
    color: inherit !important;
}

.quick-action-btn:hover {
    transform: translateY(-4px) !important;
    color: white !important;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

/* Quick Actions Button Colors */
.quick-btn-primary {
    background: linear-gradient(135deg, #1877f2 0%, #42a5f5 100%) !important;
}

.quick-btn-primary:hover {
    background: linear-gradient(135deg, #166fe5 0%, #1976d2 100%) !important;
}

.quick-btn-warning {
    background: linear-gradient(135deg, #ff9800 0%, #ffb74d 100%) !important;
}

.quick-btn-warning:hover {
    background: linear-gradient(135deg, #f57c00 0%, #ff9800 100%) !important;
}

.quick-btn-success {
    background: linear-gradient(135deg, #4caf50 0%, #81c784 100%) !important;
}

.quick-btn-success:hover {
    background: linear-gradient(135deg, #388e3c 0%, #4caf50 100%) !important;
}

/* Badge untuk notification */
.action-badge {
    position: absolute !important;
    top: 8px !important;
    right: 8px !important;
    background: #dc3545 !important;
    color: white !important;
    border-radius: 50% !important;
    width: 24px !important;
    height: 24px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 12px !important;
    font-weight: 700 !important;
}

/* Activity List */
.activity-list {
    max-height: 400px;
    overflow-y: auto;
}

.activity-item {
    display: flex;
    align-items: center;
    padding: 16px 0;
    border-bottom: 1px solid #f0f2f5;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-avatar {
    width: 40px;
    height: 40px;
    background: rgba(24, 119, 242, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1877f2;
    margin-right: 16px;
}

.activity-content {
    flex: 1;
}

.activity-text {
    font-size: 14px;
    color: #1c1e21;
    margin-bottom: 4px;
}

.activity-time {
    font-size: 12px;
    color: #65676b;
}

.badge-pending { background: #ffc107; }
.badge-diterima { background: #28a745; }
.badge-ditolak { background: #dc3545; }

/* Upcoming Events */
.upcoming-events-list {
    max-height: 400px;
    overflow-y: auto;
}

.upcoming-event-item {
    display: flex;
    align-items: center;
    padding: 16px 0;
    border-bottom: 1px solid #f0f2f5;
}

.upcoming-event-item:last-child {
    border-bottom: none;
}

.event-date {
    width: 50px;
    text-align: center;
    margin-right: 16px;
}

.event-day {
    font-size: 20px;
    font-weight: 700;
    color: #1877f2;
    line-height: 1;
}

.event-month {
    font-size: 12px;
    color: #65676b;
    text-transform: uppercase;
}

.event-details {
    flex: 1;
}

.event-title {
    font-size: 14px;
    font-weight: 600;
    color: #1c1e21;
    margin-bottom: 4px;
}

.event-time, .event-location {
    font-size: 12px;
    color: #65676b;
    margin-bottom: 2px;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #65676b;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 16px;
    opacity: 0.5;
}

/* Responsive */
@media (max-width: 768px) {
    .quick-actions-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    
    .quick-action-btn {
        min-height: 100px !important;
        padding: 16px 12px !important;
    }
    
    .quick-action-btn i {
        font-size: 24px !important;
        margin-bottom: 8px !important;
    }
    
    .quick-action-btn span {
        font-size: 12px !important;
    }
}

@media (max-width: 576px) {
    .quick-actions-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?= $this->include('superadmin/template/footer') ?>