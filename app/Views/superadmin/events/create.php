<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Event Baru</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: #1c1e21;
        }
        
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .form-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .form-header {
            background: #1877f2;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .form-header h2 {
            font-size: 24px;
            font-weight: 600;
        }
        
        .form-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1c1e21;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #e4e6ea;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #1877f2;
        }
        
        .form-text {
            font-size: 12px;
            color: #65676b;
            margin-top: 4px;
        }
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 14px;
            margin-right: 10px;
        }
        
        .btn-primary {
            background-color: #1877f2;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #166fe5;
        }
        
        .btn-secondary {
            background-color: #42a5f5;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #1e88e5;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 20px;
            border-top: 1px solid #e4e6ea;
            margin-top: 20px;
        }
        
        .row {
            display: flex;
            margin: 0 -12px;
        }
        
        .col-md-6 {
            flex: 0 0 50%;
            max-width: 50%;
            padding: 0 12px;
        }

        .section-divider {
            border-top: 2px solid #e4e6ea;
            margin: 30px 0 20px 0;
            padding-top: 20px;
        }

        .section-title {
            color: #1877f2;
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .row {
                flex-direction: column;
            }
            
            .col-md-6 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <?= $this->include('superadmin/template/header') ?>
    <?= $this->include('superadmin/template/sidebar') ?>

    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2>📝 Tambah Event Baru</h2>
            </div>
            
            <div class="form-body">
                <!-- FIX: Form tag yang hilang -->
                <form action="<?= site_url('superadmin/events/store') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="form-group">
                        <label>Judul Event *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Masukkan deskripsi event..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Banner Event</label>
                        <input type="file" name="banner" class="form-control" accept="image/*">
                        <small class="form-text">Format: JPG, PNG, JPEG (Maksimal 2MB)</small>
                    </div>

                    <div class="form-group">
                        <label>Kategori *</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['category_id'] ?>"><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="location" class="form-control" placeholder="Masukkan lokasi event">
                    </div>

                    <!-- EVENT SCHEDULE SECTION -->
                    <div class="section-divider">
                        <div class="section-title">📅 Jadwal Event</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>📅 Tanggal Mulai Event *</label>
                                <input type="date" name="start_date" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>🕐 Jam Mulai *</label>
                                <input type="time" name="start_time" class="form-control" value="08:00" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>🏁 Tanggal Selesai Event *</label>
                                <input type="date" name="end_date" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>🕐 Jam Selesai *</label>
                                <input type="time" name="end_time" class="form-control" value="17:00" required>
                            </div>
                        </div>
                    </div>

                    <!-- REGISTRATION PERIOD SECTION -->
                    <div class="section-divider">
                        <div class="section-title">📝 Periode Pendaftaran</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>📝 Mulai Pendaftaran *</label>
                                <input type="date" name="registration_start_date" class="form-control" required>
                                <small class="form-text">Kapan mahasiswa bisa mulai mendaftar</small>
                            </div>
                            <div class="form-group">
                                <label>🕐 Jam Mulai Pendaftaran *</label>
                                <input type="time" name="registration_start_time" class="form-control" value="00:00" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>⏰ Tutup Pendaftaran *</label>
                                <input type="date" name="registration_end_date" class="form-control" required>
                                <small class="form-text">Kapan pendaftaran ditutup</small>
                            </div>
                            <div class="form-group">
                                <label>🕐 Jam Tutup Pendaftaran *</label>
                                <input type="time" name="registration_end_time" class="form-control" value="23:59" required>
                            </div>
                        </div>
                    </div>

                    <!-- EVENT SETTINGS SECTION -->
                    <div class="section-divider">
                        <div class="section-title">⚙️ Pengaturan Event</div>
                    </div>

                    <div class="form-group">
                        <label>Kapasitas Peserta *</label>
                        <input type="number" name="capacity" class="form-control" placeholder="Jumlah maksimal peserta" min="1" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Tiket (Rp) *</label>
                        <input type="number" name="harga" class="form-control" placeholder="Masukkan harga tiket" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Status Event</label>
                        <select name="status" class="form-control">
                            <option value="draft" selected>🟡 Draft (Belum Tampil)</option>
                            <option value="aktif">🟢 Aktif (Tampil & Bisa Didaftar)</option>
                            <option value="nonaktif">🔴 Nonaktif (Tampil Tapi Tidak Bisa Didaftar)</option>
                        </select>
                        <small class="form-text">Pilih "Aktif" agar event muncul di halaman mahasiswa</small>
                    </div>

                    <div class="form-actions">
                        <a href="<?= site_url('superadmin/events') ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">💾 Simpan Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Auto-set default registration dates
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.querySelector('input[name="start_date"]');
            const regStartDateInput = document.querySelector('input[name="registration_start_date"]');
            const regEndDateInput = document.querySelector('input[name="registration_end_date"]');

            // Set default registration start to today
            if (!regStartDateInput.value) {
                regStartDateInput.value = new Date().toISOString().split('T')[0];
            }

            // When event date changes, auto-update registration end date
            startDateInput.addEventListener('change', function() {
                if (this.value && !regEndDateInput.value) {
                    // Set registration end to 1 day before event start
                    const eventDate = new Date(this.value);
                    eventDate.setDate(eventDate.getDate() - 1);
                    regEndDateInput.value = eventDate.toISOString().split('T')[0];
                }
            });
        });
    </script>

    <?= $this->include('superadmin/template/footer') ?>
</body>
</html>
