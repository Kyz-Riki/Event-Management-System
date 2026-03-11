<?= $this->include('superadmin/template/header') ?>
<?= $this->include('superadmin/template/sidebar') ?>

<!-- Page Header -->
<div class="page-header-modern">
    <div class="header-content">
        <div class="header-text">
            <h1><i class="fas fa-clipboard-list"></i> Kelola Pendaftaran Mahasiswa</h1>
            <p>Review dan verifikasi pendaftaran event dari mahasiswa</p>
        </div>
    </div>
</div>

<!-- Flash Messages -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i>
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<!-- Filter Section -->
<div class="filter-section" style="margin-bottom: 20px; padding: 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; border: 1px solid #dee2e6;">
    <form method="GET" style="display: flex; gap: 20px; align-items: center; flex-wrap: wrap;">
        <!-- Filter by Role -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label for="role" style="font-weight: bold; color: #495057; font-size: 14px;">Filter by Role:</label>
            <select name="role" id="role" onchange="updateCreatorFilter()" style="padding: 10px; border: 2px solid #ced4da; border-radius: 8px; background: white; min-width: 150px;">
                <option value="all" <?= ($currentRoleFilter === 'all') ? 'selected' : '' ?>>All Roles</option>
                <option value="superadmin" <?= ($currentRoleFilter === 'superadmin') ? 'selected' : '' ?>>Superadmin Only</option>
                <option value="admin" <?= ($currentRoleFilter === 'admin') ? 'selected' : '' ?>>Admin Only</option>
            </select>
        </div>

        <!-- Filter by Event Creator -->
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label for="created_by" style="font-weight: bold; color: #495057; font-size: 14px;">Filter by Event Creator:</label>
            <select name="created_by" id="created_by" style="padding: 10px; border: 2px solid #ced4da; border-radius: 8px; background: white; min-width: 180px;">
                <option value="all" <?= ($currentFilter === 'all') ? 'selected' : '' ?>>All Creators</option>
                <option value="superadmin" <?= ($currentFilter === 'superadmin') ? 'selected' : '' ?>>Superadmin Events</option>
                <?php foreach ($adminList as $admin): ?>
                    <option value="<?= $admin['id'] ?>" <?= ($currentFilter == $admin['id']) ? 'selected' : '' ?>>
                        <?= esc($admin['name']) ?> (Admin)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display: flex; gap: 10px; align-items: end;">
            <button type="submit" style="padding: 10px 20px; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                <i class="fas fa-filter"></i> Apply Filter
            </button>
            <a href="<?= site_url('superadmin/pesanan') ?>" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 8px; text-decoration: none; font-weight: 600;">
                <i class="fas fa-times"></i> Reset
            </a>
        </div>
    </form>
</div>

<script>
function updateCreatorFilter() {
    const roleSelect = document.getElementById('role');
    const creatorSelect = document.getElementById('created_by');
    const currentFilter = '<?= $currentFilter ?>';
    
    // Clear all options first
    creatorSelect.innerHTML = '';
    
    if (roleSelect.value === 'superadmin') {
        // Only show superadmin option
        creatorSelect.innerHTML = '<option value="superadmin" selected>Superadmin Events</option>';
        creatorSelect.disabled = true;
    } else if (roleSelect.value === 'admin') {
        // Show all admin options
        creatorSelect.innerHTML = '<option value="all"' + (currentFilter === 'all' ? ' selected' : '') + '>All Admins</option>';
        <?php foreach ($adminList as $admin): ?>
        creatorSelect.innerHTML += '<option value="<?= $admin['id'] ?>"' + (currentFilter === '<?= $admin['id'] ?>' ? ' selected' : '') + '><?= esc($admin['name']) ?> (Admin)</option>';
        <?php endforeach; ?>
        creatorSelect.disabled = false;
    } else {
        // Show all options
        creatorSelect.innerHTML = '<option value="all"' + (currentFilter === 'all' ? ' selected' : '') + '>All Creators</option>';
        creatorSelect.innerHTML += '<option value="superadmin"' + (currentFilter === 'superadmin' ? ' selected' : '') + '>Superadmin Events</option>';
        <?php foreach ($adminList as $admin): ?>
        creatorSelect.innerHTML += '<option value="<?= $admin['id'] ?>"' + (currentFilter === '<?= $admin['id'] ?>' ? ' selected' : '') + '><?= esc($admin['name']) ?> (Admin)</option>';
        <?php endforeach; ?>
        creatorSelect.disabled = false;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCreatorFilter();
});
</script>

<!-- Statistics Cards -->
<div class="stats-container">
    <?php
    $totalPending = 0;
    $totalDiterima = 0;
    $totalDitolak = 0;
    $totalAll = count($registrations ?? []);
    
    foreach ($registrations ?? [] as $reg) {
        if ($reg['status'] === 'pending') $totalPending++;
        elseif ($reg['status'] === 'diterima') $totalDiterima++;
        elseif ($reg['status'] === 'ditolak') $totalDitolak++;
    }
    ?>
    
    <div class="stat-card warning">
        <div class="stat-icon">
            <i class="fas fa-hourglass-half"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?= $totalPending ?></div>
            <div class="stat-label">PENDING</div>
        </div>
    </div>
    
    <div class="stat-card success">
        <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?= $totalDiterima ?></div>
            <div class="stat-label">DITERIMA</div>
        </div>
    </div>
    
    <div class="stat-card danger">
        <div class="stat-icon">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?= $totalDitolak ?></div>
            <div class="stat-label">DITOLAK</div>
        </div>
    </div>
    
    <div class="stat-card info">
        <div class="stat-icon">
            <i class="fas fa-chart-bar"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number"><?= $totalAll ?></div>
            <div class="stat-label">TOTAL</div>
        </div>
    </div>
</div>

<!-- Main Table -->
<div class="content-card">
    <div class="card-header">
        <h3><i class="fas fa-list"></i> Daftar Registrasi Mahasiswa</h3>
    </div>
    
    <?php if (!empty($registrations)): ?>
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Event</th>
                        <th>Creator</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Kapasitas Info</th>
                        <th>Catatan</th>
                        <th>Bukti Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $reg): ?>
                        <tr>
                            <td>
                                <div class="nim-display">
                                    <?= esc($reg['nim']) ?>
                                </div>
                            </td>
                            <td>
                                <div class="student-info">
                                    <strong><?= esc($reg['mahasiswa_name']) ?></strong>
                                </div>
                            </td>
                            <td>
                                <div class="event-info">
                                    <div class="event-title"><?= esc($reg['event_title']) ?></div>
                                    <small class="event-date">
                                        <i class="fas fa-calendar-alt"></i> 
                                        <?= date('d M Y H:i', strtotime($reg['event_start_date'])) ?>
                                    </small>
                                </div>
                            </td>
                            <td>
                                <span class="creator-badge" data-role="<?= isset($reg['creator_role']) ? $reg['creator_role'] : ($reg['event_created_by'] ? 'admin' : 'superadmin') ?>">
                                    <?php if (isset($reg['event_created_by']) && $reg['event_created_by']): ?>
                                        <i class="fas fa-user-tie"></i> <?= esc($reg['event_creator_name']) ?>
                                    <?php else: ?>
                                        <i class="fas fa-crown"></i> Superadmin
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td>
                                <div class="date-info">
                                    <div><?= date('d M Y', strtotime($reg['registration_date'])) ?></div>
                                    <small><?= date('H:i', strtotime($reg['registration_date'])) ?></small>
                                </div>
                            </td>
                            <td>
                                <?php if ($reg['status'] === 'pending'): ?>
                                    <span class="badge badge-warning">
                                        <i class="fas fa-hourglass-half"></i> Menunggu
                                    </span>
                                <?php elseif ($reg['status'] === 'diterima'): ?>
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle"></i> Diterima
                                    </span>
                                    <?php if (isset($reg['verified_by_display'])): ?>
                                        <br><small class="text-muted">oleh: <?= esc($reg['verified_by_display']) ?></small>
                                    <?php endif; ?>
                                <?php elseif ($reg['status'] === 'ditolak'): ?>
                                    <span class="badge badge-danger">
                                        <i class="fas fa-times-circle"></i> Ditolak
                                    </span>
                                    <?php if (isset($reg['verified_by_display'])): ?>
                                        <br><small class="text-muted">oleh: <?= esc($reg['verified_by_display']) ?></small>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="capacity-info">
                                    <?php 
                                    $percentage = $reg['capacity'] > 0 ? ($reg['accepted_count'] / $reg['capacity']) * 100 : 0;
                                    $remaining = $reg['capacity'] - $reg['accepted_count'];
                                    ?>
                                    <div class="capacity-bar">
                                        <div class="capacity-fill" style="width: <?= $percentage ?>%"></div>
                                    </div>
                                    <div class="capacity-text">
                                        <strong><?= $reg['accepted_count'] ?> / <?= $reg['capacity'] ?> orang</strong>
                                        <br><small>Sisa: <?= $remaining ?> slot</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="note-text">
                                    <?= $reg['note'] ? esc($reg['note']) : '-' ?>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($reg['proof_of_payment'])): ?>
                                    <a href="<?= base_url('uploads/bukti/' . $reg['proof_of_payment']) ?>" target="_blank" class="btn btn-info btn-sm">Cek Bukti</a>
                                <?php else: ?>
                                    <span class="text-muted">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($reg['status'] === 'pending'): ?>

                                        <a href="<?= site_url('superadmin/pesanan/verifikasi/' . $reg['registration_id'] . '/diterima') ?>" 
                                            class="btn btn-success btn-sm btn-aksi"
                                            data-url="<?= site_url('superadmin/pesanan/verifikasi/' . $reg['registration_id'] . '/diterima') ?>"
                                            data-type="terima">
                                            <i class="fas fa-check"></i> Terima
                                        </a>

                                        <a href="<?= site_url('superadmin/pesanan/verifikasi/' . $reg['registration_id'] . '/ditolak') ?>" 
                                            class="btn btn-danger btn-sm btn-aksi"
                                            data-url="<?= site_url('superadmin/pesanan/verifikasi/' . $reg['registration_id'] . '/ditolak') ?>"
                                            data-type="tolak">
                                            <i class="fas fa-times"></i> Tolak
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">
                                            <i class="fas fa-check-circle"></i> Sudah diverifikasi
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-clipboard-list empty-icon"></i>
            <h4>Belum Ada Registrasi</h4>
            <p>Tidak ada registrasi mahasiswa yang perlu diverifikasi saat ini.</p>
        </div>
    <?php endif; ?>
</div>
<style>
    .page-header-modern {
  background: linear-gradient(135deg, #166fe5 0%, #1877f2 100%);
  border-radius: 16px;
  padding: 30px;
  margin-bottom: 30px;
  color: white;
  box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
}

.header-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.header-text h1 {
  font-size: 28px;
  font-weight: 700;
  margin: 0 0 8px 0;
}

.header-text p {
  margin: 0;
  opacity: 0.9;
  font-size: 16px;
}

/* Statistics Cards */
.stats-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.stat-card {
  background: white;
  border-radius: 16px;
  padding: 24px;
  display: flex;
  align-items: center;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  border: 1px solid #e4e6ea;
  transition: all 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
}

.stat-icon {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  margin-right: 20px;
}

.stat-card.warning .stat-icon {
  background: rgba(255, 193, 7, 0.2);
  color: #ffc107;
}

.stat-card.success .stat-icon {
  background: rgba(40, 167, 69, 0.2);
  color: #28a745;
}

.stat-card.danger .stat-icon {
  background: rgba(220, 53, 69, 0.2);
  color: #dc3545;
}

.stat-card.info .stat-icon {
  background: rgba(23, 162, 184, 0.2);
  color: #17a2b8;
}

.stat-content {
  flex: 1;
}

.stat-number {
  font-size: 36px;
  font-weight: 800;
  color: #1c1e21;
  line-height: 1;
  margin-bottom: 4px;
}

.stat-label {
  font-size: 12px;
  color: #65676b;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
}

/* Content Card */
.content-card {
  background: white;
  border-radius: 16px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  border: 1px solid #e4e6ea;
  overflow: hidden;
}

.card-header {
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  padding: 20px 24px;
  border-bottom: 1px solid #e4e6ea;
}

.card-header h3 {
  margin: 0;
  font-size: 18px;
  font-weight: 700;
  color: #495057;
}

/* Table Styles */
.table-responsive {
  overflow-x: auto;
}

.table-modern {
  width: 100%;
  border-collapse: collapse;
  margin: 0;
}

.table-modern th {
  background: #f8f9fa;
  color: #495057;
  padding: 16px;
  text-align: left;
  font-weight: 700;
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  border-bottom: 2px solid #dee2e6;
}

.table-modern td {
  padding: 16px;
  border-bottom: 1px solid #e9ecef;
  vertical-align: middle;
}

.table-modern tr:hover {
  background-color: #f8f9fa;
}

/* Specific Cell Styles */
.nim-display {
  font-weight: 700;
  color: #1877f2;
  font-size: 14px;
}

.student-info strong {
  color: #1c1e21;
  font-size: 14px;
}

.event-info .event-title {
  font-weight: 600;
  color: #1c1e21;
  margin-bottom: 4px;
}

.event-info .event-date {
  color: #65676b;
  font-size: 12px;
}

.date-info {
  color: #65676b;
  font-size: 13px;
}

.date-info div:first-child {
  font-weight: 600;
  color: #1c1e21;
}

/* Badges */
.badge {
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
  display: inline-flex;
  align-items: center;
  gap: 4px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.badge-warning {
  background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
  color: #856404;
  border: 1px solid #ffeaa7;
}

.badge-success {
  background: linear-gradient(135deg, #d4edda 0%, #a3d977 100%);
  color: #155724;
  border: 1px solid #a3d977;
}

.badge-danger {
  background: linear-gradient(135deg, #f8d7da 0%, #ff7675 100%);
  color: #721c24;
  border: 1px solid #ff7675;
}

/* Capacity Info */
.capacity-info {
  min-width: 140px;
}

.capacity-bar {
  width: 100%;
  height: 8px;
  background: #e9ecef;
  border-radius: 4px;
  overflow: hidden;
  margin-bottom: 8px;
}

.capacity-fill {
  height: 100%;
  background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
  transition: width 0.3s ease;
}

.capacity-text {
  font-size: 12px;
  line-height: 1.4;
}

/* Note Text */
.note-text {
  max-width: 120px;
  font-size: 12px;
  color: #65676b;
  background: #f8f9fa;
  padding: 6px 10px;
  border-radius: 6px;
  border-left: 3px solid #1877f2;
}

/* Action Buttons */
.action-buttons {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.btn {
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 600;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 4px;
  transition: all 0.2s ease;
  cursor: pointer;
}

.btn-success {
  background: #28a745;
  color: white;
}

.btn-success:hover {
  background: #218838;
  transform: translateY(-1px);
}

.btn-danger {
  background: #dc3545;
  color: white;
}

.btn-danger:hover {
  background: #c82333;
  transform: translateY(-1px);
}

.btn-sm {
  padding: 4px 8px;
  font-size: 11px;
}

/* Empty State */
.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #65676b;
}

.empty-icon {
  font-size: 48px;
  color: #bcc0c4;
  margin-bottom: 16px;
}

.empty-state h4 {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 8px;
  color: #495057;
}

.empty-state p {
  font-size: 14px;
  color: #6c757d;
}

/* Creator Badge Styling */
.creator-badge {
    display: inline-block;
    padding: 4px 8px;
    background: #e3f2fd;
    color: #1976d2;
    border: 1px solid #bbdefb;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
}

.creator-badge:contains("Superadmin") {
    background: #f3e5f5;
    color: #7b1fa2;
    border-color: #ce93d8;
}

/* Responsive */
@media (max-width: 768px) {
  .stats-container {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }

  .stat-card {
    padding: 16px;
  }

  .stat-number {
    font-size: 28px;
  }

  .table-modern th,
  .table-modern td {
    padding: 12px 8px;
    font-size: 12px;
  }
}

@media (max-width: 576px) {
  .stats-container {
    grid-template-columns: 1fr;
  }

  .action-buttons {
    flex-direction: column;
  }
}

</style>


<?= $this->include('superadmin/template/footer') ?>