<?= $this->include('mahasiswa/template/header') ?>
<?= $this->include('mahasiswa/template/sidebar') ?>

<div class="page-header">
    <h2><i class="fas fa-calendar-plus"></i> Daftar Event Tersedia</h2>
    <p class="page-subtitle">Temukan dan daftar event menarik yang sesuai dengan minat kamu</p>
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

<!-- Filter & Search Bar -->
<div class="content-card mb-4">
    <div class="card-body-custom">
        <div class="row">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="Cari event berdasarkan nama atau lokasi..." id="searchEvent">
                </div>
            </div>
            <div class="col-md-4">
                <select class="form-select" id="filterCategory">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['category_id'] ?>"><?= esc($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Event Cards -->
<?php if (!empty($events)): ?>
    <div class="row" id="eventContainer">
        <?php foreach ($events as $event): ?>
            <div class="col-md-6 col-lg-4 mb-4 event-card" 
                 data-title="<?= strtolower(esc($event['title'])) ?>" 
                 data-category="<?= esc($event['category_id'] ?? '') ?>">
                <div class="content-card h-100">
                    <div class="event-card-header">
                        <?php if ($event['banner']): ?>
                            <img src="<?= base_url('uploads/events/' . $event['banner']) ?>" 
                                 class="event-banner" alt="<?= esc($event['title']) ?>">
                        <?php else: ?>
                            <div class="event-banner-placeholder">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="event-status-overlay">
                            <?php 
                            switch($event['user_status']) {
                                case 'pending':
                                    echo '<span class="status-badge status-pending"><i class="fas fa-clock"></i> Menunggu</span>';
                                    break;
                                case 'diterima':
                                    echo '<span class="status-badge status-diterima"><i class="fas fa-check-circle"></i> Terdaftar</span>';
                                    break;
                                case 'ditolak':
                                    echo '<span class="status-badge status-ditolak"><i class="fas fa-times-circle"></i> Ditolak</span>';
                                    break;
                            }
                            ?>
                        </div>
                    </div>
                    
                    <div class="card-body-custom">
                        <div class="event-category mb-2">
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-tag"></i> <?= esc($event['category_name'] ?? 'Umum') ?>
                            </span>
                        </div>
                        
                        <h5 class="event-title"><?= esc($event['title']) ?></h5>
                        <p class="event-description"><?= esc(substr($event['description'], 0, 100)) ?>...</p>
                        
                        <div class="event-details">
                            <div class="detail-row">
                                <i class="fas fa-calendar-alt"></i>
                                <span><?= date('d M Y, H:i', strtotime($event['start_date'])) ?></span>
                            </div>
                            <div class="detail-row">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?= esc($event['location']) ?></span>
                            </div>
                            <div class="detail-row">
                                <i class="fas fa-users"></i>
                                <span>
                                    <?= $event['available_slots'] ?>/<?= $event['capacity'] ?> slot tersisa
                                    <div class="slot-progress">
                                        <div class="slot-progress-bar" 
                                             style="width: <?= (($event['capacity'] - $event['available_slots']) / $event['capacity']) * 100 ?>%">
                                        </div>
                                    </div>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer-custom">
                        <?php if ($event['available_slots'] > 0): ?>
                            <?php if ($event['user_status'] === 'pending'): ?>
                                <button class="btn btn-warning btn-block disabled">
                                    <i class="fas fa-hourglass-half"></i> Menunggu Konfirmasi
                                </button>
                            <?php elseif ($event['user_status'] === 'diterima'): ?>
                                <button class="btn btn-success btn-block disabled">
                                    <i class="fas fa-check-circle"></i> Sudah Terdaftar
                                </button>
                            <?php elseif ($event['user_status'] === 'ditolak'): ?>
                                <a href="<?= site_url('mahasiswa/registrasi/daftar/' . $event['event_id']) ?>" 
                                   class="btn btn-primary btn-block">
                                    <i class="fas fa-redo"></i> Daftar Ulang
                                </a>
                            <?php else: ?>
                                <a href="<?= site_url('mahasiswa/registrasi/daftar/' . $event['event_id']) ?>" 
                                   class="btn btn-primary btn-block">
                                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-block disabled">
                                <i class="fas fa-ban"></i> Slot Penuh
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="content-card">
        <div class="card-body-custom text-center py-5">
            <i class="fas fa-calendar-times" style="font-size: 64px; color: var(--facebook-text-light); margin-bottom: 20px;"></i>
            <h4 class="text-muted">Belum Ada Event Tersedia</h4>
            <p class="text-muted">Saat ini belum ada event yang bisa kamu ikuti. Coba cek lagi nanti ya!</p>
        </div>
    </div>
<?php endif; ?>

<style>
.event-card-header {
    position: relative;
    overflow: hidden;
}

.event-banner {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.event-banner-placeholder {
    width: 100%;
    height: 180px;
    background: linear-gradient(135deg, var(--facebook-bg) 0%, #e8eaf0 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    color: var(--facebook-text-light);
}

.event-status-overlay {
    position: absolute;
    top: 12px;
    right: 12px;
}

.event-category {
    margin-bottom: 12px;
}

.event-title {
    color: var(--facebook-text);
    font-weight: 600;
    margin-bottom: 12px;
    font-size: 18px;
    line-height: 1.4;
}

.event-description {
    color: var(--facebook-text-light);
    font-size: 14px;
    margin-bottom: 16px;
    line-height: 1.5;
}

.event-details {
    margin-bottom: 16px;
}

.detail-row {
    display: flex;
    align-items: center;
    margin-bottom: 8px;
    font-size: 14px;
    color: var(--facebook-text-light);
}

.detail-row i {
    width: 16px;
    margin-right: 8px;
    color: var(--facebook-blue);
}

.slot-progress {
    height: 4px;
    background: #e9ecef;
    border-radius: 2px;
    margin-top: 4px;
    overflow: hidden;
}

.slot-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, var(--facebook-blue), var(--facebook-light-blue));
    transition: width 0.3s ease;
}

.card-footer-custom {
    padding: 20px 24px;
    background: var(--facebook-bg);
    border-top: 1px solid var(--facebook-border);
}

.btn-block {
    width: 100%;
}

.btn-warning {
    background: linear-gradient(135deg, var(--facebook-warning) 0%, #e67e22 100%);
    border: none;
    color: white;
    font-weight: 600;
}

.btn-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    border: none;
    color: white;
    font-weight: 600;
}

/* Search & Filter */
.input-group-text {
    background: var(--facebook-bg);
    border: 1px solid var(--facebook-border);
    color: var(--facebook-text-light);
}

.form-control, .form-select {
    border: 1px solid var(--facebook-border);
}

.form-control:focus, .form-select:focus {
    border-color: var(--facebook-blue);
    box-shadow: 0 0 0 0.2rem rgba(24, 119, 242, 0.25);
}
</style>

<script>
// Search and Filter functionality
document.getElementById('searchEvent').addEventListener('input', filterEvents);
document.getElementById('filterCategory').addEventListener('change', filterEvents);

function filterEvents() {
    const searchTerm = document.getElementById('searchEvent').value.toLowerCase();
    const categoryFilter = document.getElementById('filterCategory').value;
    const eventCards = document.querySelectorAll('.event-card');
    
    eventCards.forEach(card => {
        const title = card.getAttribute('data-title');
        const category = card.getAttribute('data-category');
        
        const matchesSearch = title.includes(searchTerm);
        const matchesCategory = categoryFilter === '' || category === categoryFilter;
        
        if (matchesSearch && matchesCategory) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

<?= $this->include('mahasiswa/template/footer') ?>
