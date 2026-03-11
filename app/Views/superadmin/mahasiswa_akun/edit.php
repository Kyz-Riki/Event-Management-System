
    <?= $this->include('superadmin/template/header') ?>
    <?= $this->include('superadmin/template/sidebar') ?>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2>✏️ Edit Mahasiswa</h2>
            </div>
            
            <div class="form-body">
                <div class="nim-display">
                    <strong>NIM: <?= esc($mahasiswa['nim']) ?></strong>
                </div>
                
                <form action="<?= site_url('superadmin/mahasiswa_akun/update/' . $mahasiswa['nim']) ?>" method="post">
                    <div class="form-group">
                        <label for="name">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" 
                               value="<?= esc($mahasiswa['name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <input type="email" name="email" id="email" class="form-control" 
                               value="<?= esc($mahasiswa['email']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input type="password" name="password" id="password" class="form-control" 
                               placeholder="Kosongkan jika tidak ingin mengubah password">
                        <small style="color: #65676b; font-size: 12px;">
                            💡 Biarkan kosong jika tidak ingin mengubah password
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="phone">Nomor Telepon</label>
                        <input type="text" name="phone" id="phone" class="form-control" 
                               value="<?= esc($mahasiswa['phone']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="jurusan">Jurusan</label>
                        <input type="text" name="jurusan" id="jurusan" class="form-control" 
                               value="<?= esc($mahasiswa['jurusan']) ?>">
                    </div>

                    <div class="form-actions">
                        <a href="<?= site_url('superadmin/mahasiswa_akun') ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">💾 Update Mahasiswa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?= $this->include('superadmin/template/footer') ?>

