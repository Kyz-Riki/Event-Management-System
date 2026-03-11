<?= $this->include('mahasiswa/template/header') ?>
<?= $this->include('mahasiswa/template/sidebar') ?>

<!-- Page Header -->
<div class="page-header">
    <h2><i class="fas fa-user-plus"></i> Form Pendaftaran Event</h2>
    <p class="page-subtitle">Lengkapi formulir di bawah untuk mendaftar event yang dipilih</p>
</div>

<!-- Flash Messages -->
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i>
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<!-- Status Info Jika Pernah Daftar -->
<?php if (isset($event['user_registration']) && $event['user_registration']): ?>
    <div class="alert alert-warning">
        <div class="alert-header">
            <i class="fas fa-info-circle"></i>
            <strong>Status Registrasi Sebelumnya</strong>
        </div>
        <?php 
        $reg = $event['user_registration'];
        switch($reg['status']) {
            case 'ditolak':
                echo '<p class="mb-2"><i class="fas fa-times-circle text-danger"></i> Registrasi sebelumnya <strong>ditolak</strong> pada ' . date('d/m/Y H:i', strtotime($reg['registration_date'])) . '</p>';
                echo '<small>Anda dapat mendaftar ulang dengan mengisi formulir di bawah ini.</small>';
                break;
        }
        ?>
    </div>
<?php endif; ?>

<!-- Event Detail Card -->
<div class="content-card mb-4">
    <div class="card-header-custom">
        <h4><i class="fas fa-calendar-alt"></i> Detail Event</h4>
    </div>
    <div class="card-body-custom">
        <div class="row">
            <div class="col-lg-8">
                <div class="event-details-grid">
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-heading"></i>
                        </div>
                        <div class="detail-content">
                            <label>Judul Event</label>
                            <p><?= esc($event['title']) ?></p>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-align-left"></i>
                        </div>
                        <div class="detail-content">
                            <label>Deskripsi</label>
                            <p><?= esc($event['description']) ?></p>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="detail-content">
                            <label>Lokasi</label>
                            <p><?= esc($event['location']) ?></p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-play-circle"></i>
                                </div>
                                <div class="detail-content">
                                    <label>Tanggal Mulai</label>
                                    <p><?= date('d/m/Y H:i', strtotime($event['start_date'])) ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-stop-circle"></i>
                                </div>
                                <div class="detail-content">
                                    <label>Tanggal Selesai</label>
                                    <p><?= date('d/m/Y H:i', strtotime($event['end_date'])) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="detail-content">
                            <label>Kapasitas</label>
                            <div class="capacity-display">
                                <span class="capacity-badge capacity-<?= (isset($event['available_slots']) && $event['available_slots'] > 5) ? 'available' : 'limited' ?>">
                                    <i class="fas fa-user-friends"></i>
                                    <?= isset($event['available_slots']) ? $event['available_slots'] : '0' ?> / <?= $event['capacity'] ?? '0' ?> slot tersisa
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <div class="detail-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="detail-content">
                            <label>Biaya Pendaftaran</label>
                            <div class="price-display">
                                <span class="price-badge">Rp <?= number_format($event['harga'],0,',','.') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="payment-qr-section">
                    <div class="qr-header">
                        <i class="fas fa-qrcode"></i>
                        <h5>QR Code Pembayaran</h5>
                    </div>
                    <div class="qr-container">
                        <img src="<?= base_url('uploads/qr/qr-code.jpg') ?>" alt="QR Code Pembayaran" class="qr-image">
                        <p class="qr-instruction">Scan QR code di atas untuk melakukan pembayaran</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Registration Form Card -->
<div class="content-card">
    <div class="card-header-custom">
        <h4>
            <i class="fas fa-edit"></i>
            <?= (isset($event['user_registration']) && $event['user_registration']['status'] === 'ditolak') ? 'Form Pendaftaran Ulang' : 'Form Pendaftaran' ?>
        </h4>
    </div>
    <div class="card-body-custom">
        <form action="<?= site_url('mahasiswa/registrasi/simpan') ?>" method="post" enctype="multipart/form-data" class="registration-form">
            <?= csrf_field() ?>
            <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">

            <div class="form-group-modern">
                <label for="event_title" class="form-label-modern">
                    <i class="fas fa-calendar-check"></i>
                    Event yang Dipilih
                </label>
                <input type="text" id="event_title" class="form-control-modern" value="<?= esc($event['title']) ?>" readonly>
            </div>

            <div class="form-group-modern">
                <label for="note" class="form-label-modern">
                    <i class="fas fa-sticky-note"></i>
                    Catatan Tambahan <span class="optional-text">(opsional)</span>
                </label>
                <textarea name="note" id="note" class="form-control-modern" rows="4" 
                          placeholder="Masukkan catatan tambahan jika diperlukan..."><?= isset($event['user_registration']) ? esc($event['user_registration']['note']) : '' ?></textarea>
                <small class="form-help">Catatan ini akan dilihat oleh admin saat memverifikasi pendaftaran Anda</small>
            </div>

            <div class="form-group-modern">
                <label for="proof_of_payment" class="form-label-modern">
                    <i class="fas fa-receipt"></i>
                    Upload Bukti Pembayaran <span class="required-text">*</span>
                </label>
                <div class="file-upload-container">
                    <input type="file" name="proof_of_payment" id="proof_of_payment" class="form-control-file" accept="image/*,application/pdf" required>
                    <div class="file-upload-info">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>Pilih file atau drag & drop di sini</span>
                        <small>Format: JPG, PNG, JPEG, atau PDF. Maksimal 2MB</small>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= site_url('mahasiswa/registrasi') ?>" class="btn btn-secondary-modern">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
                <button type="submit" class="btn btn-primary-modern">
                    <i class="fas fa-paper-plane"></i>
                    <?= (isset($event['user_registration']) && $event['user_registration']['status'] === 'ditolak') ? 'Kirim Ulang Pendaftaran' : 'Kirim Pendaftaran' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Event Details Grid */
.event-details-grid {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.detail-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 16px;
    background: var(--facebook-bg);
    border-radius: 8px;
    border-left: 4px solid var(--facebook-blue);
}

.detail-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-light-blue) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
    flex-shrink: 0;
}

.detail-content {
    flex: 1;
}

.detail-content label {
    font-size: 12px;
    font-weight: 600;
    color: var(--facebook-text-light);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
    display: block;
}

.detail-content p {
    margin: 0;
    font-size: 14px;
    font-weight: 500;
    color: var(--facebook-text);
    line-height: 1.4;
}

/* Capacity Display */
.capacity-display {
    margin-top: 4px;
}

.capacity-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.capacity-available {
    background: linear-gradient(135deg, var(--facebook-success) 0%, #27ae60 100%);
    color: white;
}

.capacity-limited {
    background: linear-gradient(135deg, var(--facebook-warning) 0%, #e67e22 100%);
    color: white;
}

/* Price Display */
.price-display {
    margin-top: 4px;
}

.price-badge {
    display: inline-block;
    background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-light-blue) 100%);
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 0.5px;
}

/* Payment QR Section */
.payment-qr-section {
    background: var(--facebook-bg);
    border-radius: 12px;
    padding: 24px;
    text-align: center;
    height: fit-content;
    position: sticky;
    top: 20px;
}

.qr-header {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 20px;
    color: var(--facebook-blue);
}

.qr-header i {
    font-size: 24px;
}

.qr-header h5 {
    margin: 0;
    font-weight: 600;
}

.qr-container {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.qr-image {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin-bottom: 16px;
}

.qr-instruction {
    margin: 0;
    font-size: 13px;
    color: var(--facebook-text-light);
    font-weight: 500;
}

/* Modern Form Styles */
.registration-form {
    max-width: 600px;
}

.form-group-modern {
    margin-bottom: 28px;
}

.form-label-modern {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    font-weight: 600;
    color: var(--facebook-text);
    margin-bottom: 12px;
}

.form-label-modern i {
    color: var(--facebook-blue);
    font-size: 16px;
}

.required-text {
    color: var(--facebook-danger);
    font-weight: 700;
}

.optional-text {
    color: var(--facebook-text-light);
    font-weight: 400;
    font-size: 12px;
}

.form-control-modern {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid var(--facebook-border);
    border-radius: 8px;
    font-size: 14px;
    background: var(--facebook-white);
    transition: all 0.2s ease;
    font-family: inherit;
}

.form-control-modern:focus {
    outline: none;
    border-color: var(--facebook-blue);
    box-shadow: 0 0 0 3px rgba(24, 119, 242, 0.1);
}

.form-control-modern:read-only {
    background: var(--facebook-bg);
    color: var(--facebook-text-light);
    cursor: not-allowed;
}

.form-help {
    display: block;
    font-size: 12px;
    color: var(--facebook-text-light);
    margin-top: 6px;
    font-style: italic;
}

/* File Upload Container */
.file-upload-container {
    position: relative;
}

.form-control-file {
    position: absolute;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
    z-index: 2;
}

.file-upload-info {
    border: 2px dashed var(--facebook-border);
    border-radius: 8px;
    padding: 32px 20px;
    text-align: center;
    background: var(--facebook-bg);
    transition: all 0.2s ease;
}

.file-upload-info i {
    font-size: 32px;
    color: var(--facebook-blue);
    margin-bottom: 12px;
    display: block;
}

.file-upload-info span {
    display: block;
    font-weight: 600;
    color: var(--facebook-text);
    margin-bottom: 8px;
}

.file-upload-info small {
    color: var(--facebook-text-light);
    font-size: 12px;
}

.file-upload-container:hover .file-upload-info {
    border-color: var(--facebook-blue);
    background: rgba(24, 119, 242, 0.05);
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 16px;
    justify-content: flex-end;
    padding-top: 24px;
    border-top: 1px solid var(--facebook-border);
    margin-top: 32px;
}

.btn-secondary-modern {
    background: var(--facebook-border);
    color: var(--facebook-text);
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.btn-secondary-modern:hover {
    background: #bdc3c7;
    color: var(--facebook-text);
    transform: translateY(-1px);
}

.btn-primary-modern {
    background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-light-blue) 100%);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    cursor: pointer;
}

.btn-primary-modern:hover {
    background: linear-gradient(135deg, var(--facebook-dark-blue) 0%, var(--facebook-blue) 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 16px rgba(24, 119, 242, 0.3);
}

/* Alert Header */
.alert-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
}

.alert-header i {
    font-size: 18px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .event-details-grid {
        gap: 16px;
    }
    
    .detail-item {
        padding: 12px;
        gap: 12px;
    }
    
    .detail-icon {
        width: 36px;
        height: 36px;
        font-size: 14px;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 12px;
    }
    
    .btn-secondary-modern,
    .btn-primary-modern {
        justify-content: center;
        width: 100%;
    }
    
    .payment-qr-section {
        margin-top: 20px;
        position: static;
    }
}

@media (max-width: 576px) {
    .price-badge {
        padding: 8px 16px;
        font-size: 14px;
    }
    
    .capacity-badge {
        padding: 6px 12px;
        font-size: 12px;
    }
}
</style>

<script>
// File upload functionality
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('proof_of_payment');
    const fileInfo = document.querySelector('.file-upload-info');
    
    fileInput.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            const file = this.files[0];
            const fileName = file.name;
            const fileSize = (file.size / 1024 / 1024).toFixed(2); // Convert to MB
            
            fileInfo.innerHTML = `
                <i class="fas fa-check-circle" style="color: var(--facebook-success);"></i>
                <span style="color: var(--facebook-success);">File terpilih: ${fileName}</span>
                <small>Ukuran: ${fileSize} MB</small>
            `;
        }
    });
    
    // Form validation
    const form = document.querySelector('.registration-form');
    form.addEventListener('submit', function(e) {
        const fileInput = document.getElementById('proof_of_payment');
        
        if (!fileInput.files || fileInput.files.length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Bukti Pembayaran Diperlukan',
                text: 'Silakan upload bukti pembayaran terlebih dahulu.',
                confirmButtonText: 'OK'
            });
            return false;
        }
        
        // Check file size (max 2MB)
        const file = fileInput.files[0];
        if (file.size > 2 * 1024 * 1024) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'File Terlalu Besar',
                text: 'Ukuran file maksimal 2MB. Silakan pilih file yang lebih kecil.',
                confirmButtonText: 'OK'
            });
            return false;
        }
        
        // Show loading
        Swal.fire({
            title: 'Mengirim Pendaftaran...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    });
});
</script>

<?= $this->include('mahasiswa/template/footer') ?>
