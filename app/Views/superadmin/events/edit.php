
    <?= $this->include('superadmin/template/header') ?>
    <?= $this->include('superadmin/template/sidebar') ?>

    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2>✏️ Edit Event</h2>
            </div>
            
            <div class="form-body">
                <form action="<?= site_url('superadmin/events/update/' . $event['event_id']) ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Judul Event *</label>
                        <input type="text" name="title" class="form-control" value="<?= esc($event['title']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4"><?= esc($event['description']) ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Banner Event</label>
                        <input type="file" name="banner" class="form-control" accept="image/*">
                        <small class="form-text">Format: JPG, PNG, JPEG (Kosongkan jika tidak ingin mengganti)</small>
                        <?php if ($event['banner']): ?>
                            <div class="current-banner">
                                <p>Banner saat ini:</p>
                                <img src="<?= base_url('uploads/events/' . $event['banner']) ?>" alt="Current Banner">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>Kategori *</label>
                        <select name="category_id" class="form-control" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['category_id'] ?>" <?= $event['category_id'] == $cat['category_id'] ? 'selected' : '' ?>>
                                    <?= esc($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="location" class="form-control" value="<?= esc($event['location']) ?>">
                    </div>

                    <!-- EVENT SCHEDULE SECTION -->
                    <div class="section-divider">
                        <div class="section-title">📅 Jadwal Event</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>📅 Tanggal Mulai *</label>
                                <input type="date" name="start_date" class="form-control" 
                                       value="<?= date('Y-m-d', strtotime($event['start_date'])) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>🕐 Jam Mulai *</label>
                                <input type="time" name="start_time" class="form-control" 
                                       value="<?= date('H:i', strtotime($event['start_date'])) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>🏁 Tanggal Selesai *</label>
                                <input type="date" name="end_date" class="form-control" 
                                       value="<?= date('Y-m-d', strtotime($event['end_date'])) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>🕐 Jam Selesai *</label>
                                <input type="time" name="end_time" class="form-control" 
                                       value="<?= date('H:i', strtotime($event['end_date'])) ?>" required>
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
                                <input type="date" name="registration_start_date" class="form-control" 
                                       value="<?= isset($event['registration_start']) && $event['registration_start'] ? date('Y-m-d', strtotime($event['registration_start'])) : date('Y-m-d') ?>" required>
                                <small class="form-text">Kapan mahasiswa bisa mulai mendaftar</small>
                            </div>
                            <div class="form-group">
                                <label>🕐 Jam Mulai Pendaftaran *</label>
                                <input type="time" name="registration_start_time" class="form-control" 
                                       value="<?= isset($event['registration_start']) && $event['registration_start'] ? date('H:i', strtotime($event['registration_start'])) : '00:00' ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>⏰ Tutup Pendaftaran *</label>
                                <input type="date" name="registration_end_date" class="form-control" 
                                       value="<?= isset($event['registration_end']) && $event['registration_end'] ? date('Y-m-d', strtotime($event['registration_end'])) : date('Y-m-d', strtotime($event['start_date'] . ' -1 day')) ?>" required>
                                <small class="form-text">Kapan pendaftaran ditutup</small>
                            </div>
                            <div class="form-group">
                                <label>🕐 Jam Tutup Pendaftaran *</label>
                                <input type="time" name="registration_end_time" class="form-control" 
                                       value="<?= isset($event['registration_end']) && $event['registration_end'] ? date('H:i', strtotime($event['registration_end'])) : '23:59' ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- EVENT SETTINGS SECTION -->
                    <div class="section-divider">
                        <div class="section-title">⚙️ Pengaturan Event</div>
                    </div>

                    <div class="form-group">
                        <label>Kapasitas Peserta</label>
                        <input type="number" name="capacity" class="form-control" value="<?= esc($event['capacity']) ?>" min="1">
                    </div>

                    <div class="form-group">
                        <label>Harga Tiket (Rp) *</label>
                        <input type="number" name="harga" class="form-control" placeholder="Masukkan harga tiket" min="0" required>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="aktif" <?= $event['status'] == 'aktif' ? 'selected' : '' ?>>🟢 Aktif</option>
                            <option value="draft" <?= $event['status'] == 'draft' ? 'selected' : '' ?>>🟡 Draft</option>
                            <option value="nonaktif" <?= $event['status'] == 'nonaktif' ? 'selected' : '' ?>>🔴 Nonaktif</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <a href="<?= site_url('superadmin/events') ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">💾 Update Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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
            border: 2px solid #ddd;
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
        
        .current-banner {
            margin-top: 10px;
            padding: 10px;
            border: 1px solid #e4e6ea;
            border-radius: 6px;
            background: #f8f9fa;
        }
        
        .current-banner p {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: var(--facebook-text);
        }
        
        .current-banner img {
            max-width: 200px;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
    <?= $this->include('superadmin/template/footer') ?>

