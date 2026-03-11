<div class="d-flex main-container">
    <div class="sidebar-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h5><i class="fas fa-user-tie"></i> Admin Panel</h5>
                <small>Dashboard Administrator</small>
            </div>
            
            <ul class="sidebar-menu">
                <li class="menu-item <?= (current_url() == site_url('admin/dashboard')) ? 'active' : '' ?>">
                    <a href="<?= site_url('admin/dashboard') ?>" class="menu-link">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <li class="menu-separator">
                    <span>Manajemen Event</span>
                </li>
                <li class="menu-item <?= (strpos(current_url(), 'admin/categories') !== false) ? 'active' : '' ?>">
                    <a href="<?= site_url('admin/categories') ?>" class="menu-link">
                        <i class="fas fa-tags"></i>
                        <span>Kelola Kategori</span>
                    </a>
                </li>
                <li class="menu-item <?= (strpos(current_url(), 'admin/events') !== false) ? 'active' : '' ?>">
                    <a href="<?= site_url('admin/events') ?>" class="menu-link">
                        <i class="fas fa-calendar-check"></i>
                        <span>Kelola Event</span>
                    </a>
                </li>
                

                
                <li class="menu-separator">
                    <span>Manajemen Pendaftaran</span>
                </li>
                
                <li class="menu-item <?= (strpos(current_url(), 'admin/pesanan') !== false) ? 'active' : '' ?>">
                    <a href="<?= site_url('admin/pesanan') ?>" class="menu-link">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Kelola Pendaftaran</span>
                        <?php
                        // Hitung pending registrations hanya dari event milik admin yang login
                        $db = \Config\Database::connect();
                        $adminId = session()->get('id');
                        $pendingCount = $db->table('registrations r')
                            ->join('events e', 'e.event_id = r.event_id')
                            ->where('r.status', 'pending')
                            ->where('r.is_deleted', 0)
                            ->where('e.is_deleted', 0)
                            ->where('e.created_by', $adminId)
                            ->countAllResults();
                        ?>
                        <?php if ($pendingCount > 0): ?>
                            <span class="badge bg-danger"><?= $pendingCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                
                <!-- CATATAN: Admin biasa TIDAK punya akses ke Kelola Akun Mahasiswa dan Admin -->
                <!-- Hanya Super Admin yang bisa akses fitur tersebut -->
                
                <li class="menu-separator">
                    <span>Informasi</span>
                </li>
                
                <li class="menu-item">
                    <a href="#" class="menu-link disabled" title="Akses terbatas untuk Admin">
                        <i class="fas fa-info-circle"></i>
                        <span>Akses Terbatas</span>
                        <small class="access-note">Role: Administrator</small>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    
    <div class="content-container">
        <div class="content-wrapper">

<style>
.sidebar-container {
    width: 280px;
    background: var(--facebook-white);
    box-shadow: 2px 0 4px rgba(0,0,0,0.1);
    height: calc(100vh - 76px);
    position: sticky;
    top: 0;
}

.sidebar {
    padding: 0;
    height: 100%;
}

.sidebar-header {
    background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-light-blue) 100%);
    color: white;
    padding: 20px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.sidebar-header h5 {
    margin: 0 0 4px 0;
    font-size: 18px;
    font-weight: 600;
}

.sidebar-header small {
    font-size: 12px;
    opacity: 0.9;
}

.sidebar-header i {
    margin-right: 8px;
}

.sidebar-menu {
    list-style: none;
    padding: 20px 0;
    margin: 0;
}

.menu-separator {
    padding: 12px 24px 8px;
    margin: 8px 0;
    border-top: 1px solid #f0f2f5;
}

.menu-separator span {
    font-size: 12px;
    font-weight: 600;
    color: var(--facebook-text-light);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.menu-item {
    margin-bottom: 4px;
}

.menu-link {
    display: flex;
    align-items: center;
    padding: 14px 24px;
    color: var(--facebook-text);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s;
    position: relative;
}

.menu-link:hover:not(.disabled) {
    background: rgba(24, 119, 242, 0.1);
    color: var(--facebook-blue);
    transform: translateX(4px);
}

.menu-item.active .menu-link {
    background: linear-gradient(90deg, rgba(24, 119, 242, 0.15) 0%, rgba(24, 119, 242, 0.05) 100%);
    color: var(--facebook-blue);
    border-right: 3px solid var(--facebook-blue);
    font-weight: 600;
}

.menu-link.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.menu-link i {
    width: 20px;
    margin-right: 12px;
    font-size: 16px;
    text-align: center;
}

.menu-link .badge {
    margin-left: auto;
    font-size: 11px;
    padding: 4px 8px;
}

.access-note {
    position: absolute;
    right: 24px;
    font-size: 10px;
    color: var(--facebook-text-light);
    font-style: italic;
}

.content-container {
    flex: 1;
    background: var(--facebook-bg);
    overflow-y: auto;
}

.content-wrapper {
    padding: 24px;
}

.bg-danger {
    background-color: #dc3545 !important;
    color: white;
    border-radius: 12px;
}
</style>
