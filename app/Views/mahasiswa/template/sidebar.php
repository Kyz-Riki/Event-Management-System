<div class="main-container">
    <div class="sidebar-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h5><i class="fas fa-user-graduate"></i> Student Panel</h5>
                <small>Dashboard Mahasiswa</small>
            </div>
            
            <ul class="sidebar-menu">
                <li class="menu-item <?= (current_url() == site_url('mahasiswa/dashboard')) ? 'active' : '' ?>">
                    <a href="<?= site_url('mahasiswa/dashboard') ?>" class="menu-link">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <li class="menu-separator">
                    <span>Event Management</span>
                </li>
                
                <li class="menu-item <?= (strpos(current_url(), 'mahasiswa/registrasi') !== false && !strpos(current_url(), 'status')) ? 'active' : '' ?>">
                    <a href="<?= site_url('mahasiswa/registrasi') ?>" class="menu-link">
                        <i class="fas fa-calendar-plus"></i>
                        <span>Daftar Event</span>
                    </a>
                </li>
                
                <li class="menu-item <?= (strpos(current_url(), 'mahasiswa/registrasi/status') !== false) ? 'active' : '' ?>">
                    <a href="<?= site_url('mahasiswa/registrasi/status') ?>" class="menu-link">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Status Pendaftran</span>
                        <?php
                        // Hitung pending registrations untuk user ini
                        $db = \Config\Database::connect();
                        $pendingCount = $db->table('registrations')
                            ->where('user_id', session()->get('nim'))
                            ->where('status', 'pending')
                            ->where('is_deleted', 0)
                            ->countAllResults();
                        ?>
                        <?php if ($pendingCount > 0): ?>
                            <span class="badge bg-warning"><?= $pendingCount ?></span>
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
    border-right: 1px solid var(--facebook-border);
    height: calc(100vh - 76px);
    position: sticky;
    top: 0;
}

.sidebar {
    height: 100%;
    overflow-y: auto;
}

.sidebar-header {
    background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-light-blue) 100%);
    color: white;
    padding: 24px 20px;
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

.sidebar-menu {
    list-style: none;
    padding: 20px 0;
    margin: 0;
}

.menu-separator {
    padding: 12px 24px 8px;
    margin: 8px 0;
    border-top: 1px solid var(--facebook-border);
}

.menu-separator:first-child {
    border-top: none;
}

.menu-separator span {
    font-size: 11px;
    font-weight: 600;
    color: var(--facebook-text-light);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.menu-item {
    margin-bottom: 2px;
}

.menu-link {
    display: flex;
    align-items: center;
    padding: 12px 24px;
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
    font-size: 10px;
    padding: 4px 8px;
    border-radius: 10px;
}

.bg-warning {
    background-color: var(--facebook-warning) !important;
    color: white;
}
</style>

<script>
function showProfile() {
    alert('Profile: <?= session()->get('name') ?>\nNIM: <?= session()->get('nim') ?>\nJurusan: <?= session()->get('jurusan') ?>');
}
</script>
