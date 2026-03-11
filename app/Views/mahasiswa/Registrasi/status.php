<?= $this->include('mahasiswa/template/header') ?>
<?= $this->include('mahasiswa/template/sidebar') ?>

<div class="page-header">
    <h2><i class="fas fa-history"></i> Status Pendaftaran</h2>
    <p class="page-subtitle">Pantau status pendaftaran event yang telah kamu ajukan</p>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('info')): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> <?= session()->getFlashdata('info') ?>
    </div>
<?php endif; ?>

<?php if (!empty($registrations)): ?>
    <div class="content-card">
        <div class="status-summary mb-4">
            <?php 
            $pending = 0; $diterima = 0; $ditolak = 0;
            foreach ($registrations as $reg) {
                if ($reg['status'] === 'pending') $pending++;
                elseif ($reg['status'] === 'diterima') $diterima++;
                elseif ($reg['status'] === 'ditolak') $ditolak++;
            }
            ?>
            <div class="row">
                <div class="col-md-4">
                    <div class="status-card pending">
                        <div class="status-icon">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div class="status-info">
                            <h3><?= $pending ?></h3>
                            <p>Menunggu Konfirmasi</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="status-card accepted">
                        <div class="status-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="status-info">
                            <h3><?= $diterima ?></h3>
                            <p>Diterima</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="status-card rejected">
                        <div class="status-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="status-info">
                            <h3><?= $ditolak ?></h3>
                            <p>Ditolak</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><i class="fas fa-calendar-alt"></i> Event</th>
                        <th><i class="fas fa-clock"></i> Tanggal Daftar</th>
                        <th><i class="fas fa-info-circle"></i> Status</th>
                        <th><i class="fas fa-cogs"></i> Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $reg): ?>
                        <tr class="registration-row <?= $reg['status'] ?>">
                            <td>
                                <div class="event-info">
                                    <h6 class="event-title"><?= esc($reg['event_title']) ?></h6>
                                    <div class="event-details">
                                        <span class="detail-item">
                                            <i class="fas fa-calendar-alt"></i> 
                                            <?= date('d M Y', strtotime($reg['start_date'])) ?>
                                        </span>
                                        <span class="detail-item">
                                            <i class="fas fa-map-marker-alt"></i> 
                                            <?= esc($reg['location']) ?>
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="registration-date">
                                    <?= date('d M Y', strtotime($reg['registration_date'])) ?>
                                    <div class="registration-time">
                                        <?= date('H:i', strtotime($reg['registration_date'])) ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if ($reg['status'] === 'pending'): ?>
                                    <div class="status-badge pending">
                                        <i class="fas fa-hourglass-half"></i>
                                        <span>Menunggu Konfirmasi</span>
                                    </div>
                                <?php elseif ($reg['status'] === 'diterima'): ?>
                                    <div class="status-badge accepted">
                                        <i class="fas fa-check-circle"></i>
                                        <span>Pendaftaran Diterima</span>
                                    </div>
                                <?php elseif ($reg['status'] === 'ditolak'): ?>
                                    <div class="status-badge rejected">
                                        <i class="fas fa-times-circle"></i>
                                        <span>Pendaftaran Ditolak</span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($reg['status'] === 'diterima'): ?>
                                        <a href="<?= site_url('mahasiswa/registrasi/tiket/' . $reg['registration_id']) ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-ticket-alt"></i> Lihat e-Tiket
                                        </a>
                                    <?php elseif ($reg['status'] === 'ditolak'): ?>
                                        <a href="<?= site_url('mahasiswa/registrasi/daftar/' . $reg['event_id']) ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-redo"></i> Daftar Ulang
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-secondary" disabled>
                                            <i class="fas fa-clock"></i> Menunggu
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="content-card">
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-calendar-times"></i>
            </div>
            <h4>Belum Ada Pendaftaran</h4>
            <p>Kamu belum mendaftar ke event apapun. Yuk daftar event menarik!</p>
            <a href="<?= site_url('mahasiswa/registrasi') ?>" class="btn btn-primary">
                <i class="fas fa-list"></i> Lihat Daftar Event
            </a>
        </div>
    </div>
<?php endif; ?>

<style>
/* Status Summary Cards */
.status-summary {
    margin-bottom: 2rem;
}

.status-card {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    border-left: 4px solid;
    transition: transform 0.2s ease;
}

.status-card:hover {
    transform: translateY(-2px);
}

.status-card.pending {
    border-left-color: #ffc107;
}

.status-card.accepted {
    border-left-color: #28a745;
}

.status-card.rejected {
    border-left-color: #dc3545;
}

.status-icon {
    font-size: 2rem;
    margin-right: 1rem;
    width: 60px;
    text-align: center;
}

.status-card.pending .status-icon {
    color: #ffc107;
}

.status-card.accepted .status-icon {
    color: #28a745;
}

.status-card.rejected .status-icon {
    color: #dc3545;
}

.status-info h3 {
    margin: 0;
    font-size: 2rem;
    font-weight: bold;
    color: #333;
}

.status-info p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

/* Table Improvements */
.table {
    margin-bottom: 0;
}

.table th {
    background-color: #f8f9fa;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    color: #495057;
    padding: 1rem 0.75rem;
}

.table th i {
    margin-right: 0.5rem;
    color: #6c757d;
}

.table td {
    vertical-align: middle;
    padding: 1rem 0.75rem;
}

/* Event Info */
.event-info {
    max-width: 300px;
}

.event-title {
    margin: 0 0 0.5rem 0;
    font-weight: 600;
    color: #333;
    line-height: 1.3;
}

.event-details {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.detail-item {
    font-size: 0.85rem;
    color: #6c757d;
    display: flex;
    align-items: center;
}

.detail-item i {
    width: 14px;
    margin-right: 0.5rem;
    color: #6c757d;
}

/* Registration Date */
.registration-date {
    text-align: center;
}

.registration-time {
    font-size: 0.8rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

/* Status Badges */
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 0.8rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
    white-space: nowrap;
}

.status-badge i {
    margin-right: 0.5rem;
}

.status-badge.pending {
    background-color: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-badge.accepted {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-badge.rejected {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.btn-sm {
    padding: 0.4rem 0.8rem;
    font-size: 0.85rem;
    border-radius: 5px;
}

/* Row Styling */
.registration-row {
    transition: background-color 0.2s ease;
}

.registration-row:hover {
    background-color: #f8f9fa;
}

.registration-row.diterima {
    border-left: 3px solid #28a745;
}

.registration-row.ditolak {
    border-left: 3px solid #dc3545;
}

.registration-row.pending {
    border-left: 3px solid #ffc107;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-icon {
    font-size: 4rem;
    color: #6c757d;
    margin-bottom: 1.5rem;
}

.empty-state h4 {
    color: #495057;
    margin-bottom: 1rem;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 2rem;
}

/* Responsive */
@media (max-width: 768px) {
    .status-card {
        margin-bottom: 1rem;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .event-info {
        max-width: 200px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .status-badge {
        font-size: 0.8rem;
        padding: 0.4rem 0.6rem;
    }
}
</style>

<?= $this->include('mahasiswa/template/footer') ?>