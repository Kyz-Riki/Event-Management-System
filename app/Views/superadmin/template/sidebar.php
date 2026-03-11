<div class="d-flex main-container">
    <div class="sidebar-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h5><i class="fas fa-tachometer-alt"></i> Super Admin Panel</h5>
            </div>
            
            <ul class="sidebar-menu">
                <li class="menu-item <?= (current_url() == site_url('superadmin/dashboard')) ? 'active' : '' ?>">
                    <a href="<?= site_url('superadmin/dashboard') ?>" class="menu-link">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-item <?= (strpos(current_url(), 'categories') !== false) ? 'active' : '' ?>">
                    <a href="<?= site_url('superadmin/categories') ?>" class="menu-link">
                        <i class="fas fa-tags"></i>
                        <span>Kelola Kategori</span>
                    </a>
                </li>
                <li class="menu-item <?= (strpos(current_url(), 'events') !== false) ? 'active' : '' ?>">
                    <a href="<?= site_url('superadmin/events') ?>" class="menu-link">
                        <i class="fas fa-calendar-check"></i>
                        <span>Kelola Event</span>
                    </a>
                </li>
                

                
                <li class="menu-item <?= (strpos(current_url(), 'admin_akun') !== false) ? 'active' : '' ?>">
                    <a href="<?= site_url('superadmin/admin_akun') ?>" class="menu-link">
                        <i class="fas fa-user-tie"></i>
                        <span>Kelola Admin</span>
                    </a>
                </li>
                
                <li class="menu-item <?= (strpos(current_url(), 'mahasiswa_akun') !== false) ? 'active' : '' ?>">
                    <a href="<?= site_url('superadmin/mahasiswa_akun') ?>" class="menu-link">
                        <i class="fas fa-user-graduate"></i>
                        <span>Kelola Mahasiswa</span>
                    </a>
                </li>
                
                <li class="menu-item <?= (strpos(current_url(), 'pesanan') !== false) ? 'active' : '' ?>">
                    <a href="<?= site_url('superadmin/pesanan') ?>" class="menu-link">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Kelola Pendaftaran</span>
                        <?php
                        // Hitung pending registrations
                        $db = \Config\Database::connect();
                        $pendingCount = $db->table('registrations')
                            ->where('status', 'pending')
                            ->where('is_deleted', 0)
                            ->countAllResults();
                        ?>
                        <?php if ($pendingCount > 0): ?>
                            <span class="badge bg-danger"><?= $pendingCount ?></span>
                        <?php endif; ?>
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
    margin: 0;
    font-size: 18px;
    font-weight: 600;
}

.sidebar-header i {
    margin-right: 8px;
}

.sidebar-menu {
    list-style: none;
    padding: 20px 0;
    margin: 0;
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

.menu-link:hover {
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

.content-container {
    flex: 1;
    background: var(--facebook-bg);
    overflow-y: auto;
}

.content-wrapper {
    padding: 24px;
}
</style>
