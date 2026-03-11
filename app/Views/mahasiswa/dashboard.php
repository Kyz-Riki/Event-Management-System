

<div class="page-header">
    <h2><i class="fas fa-tachometer-alt"></i> Dashboard Mahasiswa</h2>
    <p class="page-subtitle">Selamat datang kembali, <?= session()->get('name') ?>! Kelola pendaftaran event kamu dengan mudah.</p>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="content-card">
            <div class="card-body-custom text-center">
                <div class="stat-icon mb-3">
                    <i class="fas fa-calendar-check" style="font-size: 48px; color: var(--facebook-blue);"></i>
                </div>
                <h3 class="mb-1" style="color: var(--facebook-blue);"><?= $totalRegistrations ?? 0 ?></h3>
                <p class="text-muted mb-0">Total Pendaftaran</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="content-card">
            <div class="card-body-custom text-center">
                <div class="stat-icon mb-3">
                    <i class="fas fa-clock" style="font-size: 48px; color: var(--facebook-warning);"></i>
                </div>
                <h3 class="mb-1" style="color: var(--facebook-warning);"><?= $pendingRegistrations ?? 0 ?></h3>
                <p class="text-muted mb-0">Menunggu Konfirmasi</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="content-card">
            <div class="card-body-custom text-center">
                <div class="stat-icon mb-3">
                    <i class="fas fa-check-circle" style="font-size: 48px; color: var(--facebook-success);"></i>
                </div>
                <h3 class="mb-1" style="color: var(--facebook-success);"><?= $acceptedRegistrations ?? 0 ?></h3>
                <p class="text-muted mb-0">Diterima</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="content-card">
            <div class="card-body-custom text-center">
                <div class="stat-icon mb-3">
                    <i class="fas fa-calendar-alt" style="font-size: 48px; color: var(--facebook-light-blue);"></i>
                </div>
                <h3 class="mb-1" style="color: var(--facebook-light-blue);"><?= $availableEvents ?? 0 ?></h3>
                <p class="text-muted mb-0">Event Tersedia</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="content-card">
            <div class="card-header-custom">
                <h4><i class="fas fa-rocket"></i> Quick Actions</h4>
            </div>
            <div class="card-body-custom">
                <div class="d-grid gap-3">
                    <a href="<?= site_url('mahasiswa/registrasi') ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-calendar-plus me-2"></i>
                        Cari & Daftar Event Baru
                    </a>
                    
                    <a href="<?= site_url('mahasiswa/registrasi/status') ?>" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-clipboard-list me-2"></i>
                        Cek Status Pendaftaran
                        <?php if (($pendingRegistrations ?? 0) > 0): ?>
                            <span class="badge bg-warning ms-2"><?= $pendingRegistrations ?> Pending</span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="content-card">
            <div class="card-header-custom">
                <h4><i class="fas fa-user-circle"></i> Info Profil</h4>
            </div>
            <div class="card-body-custom">
                <table class="table table-borderless">
                    <tr>
                        <td width="100"><strong>Nama:</strong></td>
                        <td><?= session()->get('name') ?></td>
                    </tr>
                    <tr>
                        <td><strong>NIM:</strong></td>
                        <td><?= session()->get('nim') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Jurusan:</strong></td>
                        <td><?= session()->get('jurusan') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td><span class="status-badge status-diterima">✅ Mahasiswa Aktif</span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="row">
    <div class="col-md-8">
        <div class="content-card">
            <div class="card-header-custom">
                <h4><i class="fas fa-history"></i> Aktivitas Terbaru</h4>
            </div>
            <div class="card-body-custom">
                <?php if (!empty($recentActivities)): ?>
                    <div class="activity-list">
                        <?php foreach ($recentActivities as $activity): ?>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <?php
                                    switch($activity['status']) {
                                        case 'pending':
                                            echo '<i class="fas fa-clock text-warning"></i>';
                                            break;
                                        case 'diterima':
                                            echo '<i class="fas fa-check-circle text-success"></i>';
                                            break;
                                        case 'ditolak':
                                            echo '<i class="fas fa-times-circle text-danger"></i>';
                                            break;
                                    }
                                    ?>
                                </div>
                                <div class="activity-content">
                                    <p class="mb-1">
                                        <strong><?= esc($activity['event_title']) ?></strong>
                                        <span class="status-badge status-<?= $activity['status'] ?>">
                                            <?= ucfirst($activity['status']) ?>
                                        </span>
                                    </p>
                                    <small class="text-muted">
                                        <?= date('d M Y, H:i', strtotime($activity['registration_date'])) ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-inbox" style="font-size: 48px; color: var(--facebook-text-light);"></i>
                        <p class="mt-3 text-muted">Belum ada aktivitas terbaru</p>
                        <a href="<?= site_url('mahasiswa/registrasi') ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Daftar Event Pertama
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="content-card">
            <div class="card-header-custom">
                <h4><i class="fas fa-fire"></i> Event Populer</h4>
            </div>
            <div class="card-body-custom">
                <?php if (!empty($popularEvents)): ?>
                    <?php foreach ($popularEvents as $event): ?>
                        <div class="popular-event-item mb-3">
                            <h6 class="mb-1"><?= esc($event['title']) ?></h6>
                            <small class="text-muted d-block mb-2">
                                <i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($event['start_date'])) ?>
                            </small>
                            <div class="progress mb-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: <?= ($event['registered_count'] / $event['capacity']) * 100 ?>%"></div>
                            </div>
                            <small class="text-muted">Harga: Rp <?= number_format($event['harga'],0,',','.') ?></small><br>
                            <small class="text-muted"><?= $event['registered_count'] ?>/<?= $event['capacity'] ?> peserta</small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-3">
                        <i class="fas fa-calendar-alt" style="font-size: 32px; color: var(--facebook-text-light);"></i>
                        <p class="mt-2 text-muted mb-0">Tidak ada event populer</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.activity-list {
    max-height: 400px;
    overflow-y: auto;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    padding: 12px 0;
    border-bottom: 1px solid var(--facebook-border);
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 40px;
    display: flex;
    justify-content: center;
    margin-right: 12px;
    font-size: 18px;
}

.activity-content {
    flex: 1;
}

.popular-event-item {
    padding: 12px 0;
    border-bottom: 1px solid var(--facebook-border);
}

.popular-event-item:last-child {
    border-bottom: none;
}

.progress {
    background-color: #e9ecef;
    border-radius: 3px;
}

.progress-bar {
    background: linear-gradient(90deg, var(--facebook-blue), var(--facebook-light-blue));
}
</style>

