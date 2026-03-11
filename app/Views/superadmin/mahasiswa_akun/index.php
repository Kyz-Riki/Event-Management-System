
    <?= $this->include('superadmin/template/header') ?>
    <?= $this->include('superadmin/template/sidebar') ?>

    <div class="container">
        <div class="page-header">
            <div class="header-content">
                <div>
                    <h2>🎓 Manajemen Akun Mahasiswa</h2>
                    <p class="page-subtitle">Kelola data akun mahasiswa yang terdaftar di sistem</p>
                </div>
                <a href="<?= site_url('superadmin/mahasiswa_akun/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Mahasiswa
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                ✅ <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="content-card">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Jurusan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($mahasiswa)): ?>
                            <?php foreach ($mahasiswa as $mhs): ?>
                            <tr>
                                <td><strong><?= esc($mhs['nim']) ?></strong></td>
                                <td><?= esc($mhs['name']) ?></td>
                                <td><?= esc($mhs['email']) ?></td>
                                <td><?= esc($mhs['phone']) ?></td>
                                <td><?= esc($mhs['jurusan']) ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= site_url('superadmin/mahasiswa_akun/edit/' . $mhs['nim']) ?>" 
                                           class="btn btn-warning btn-sm">
                                           <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="<?= site_url('superadmin/mahasiswa_akun/delete/' . $mhs['nim']) ?>" 
                                            class="btn btn-danger btn-sm btn-aksi"
                                            data-url="<?= site_url('superadmin/mahasiswa_akun/delete/' . $mhs['nim']) ?>" data-type="hapus">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>

                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center empty-state">
                                    <i class="fas fa-user-graduate"></i>
                                    <p>Belum ada data mahasiswa</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h2 {
            color: #1877f2;
            font-size: 24px;
            font-weight: 600;
        }
        
        .btn-group {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 14px;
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
        
        .btn-danger {
            background-color: #f44336;
            color: white;
            font-size: 12px;
            padding: 5px 10px;
        }
        
        .btn-danger:hover {
            background-color: #d32f2f;
        }
        
        .btn-warning {
            background-color: #ff9800;
            color: white;
            font-size: 12px;
            padding: 5px 10px;
        }
        
        .btn-warning:hover {
            background-color: #f57c00;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-weight: 500;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background-color: #1877f2;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #e4e6ea;
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .page-header {
            margin-bottom: 20px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .page-subtitle {
            font-size: 14px;
            color: #65676b;
        }

        .content-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 20px;
        }

        .table-modern {
            width: 100%;
            border-collapse: collapse;
        }

        .table-modern th {
            background-color: #1877f2;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .table-modern td {
            padding: 15px;
            border-bottom: 1px solid #e4e6ea;
        }

        .table-modern tr:hover {
            background-color: #f8f9fa;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #65676b;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
    </style>
    <?= $this->include('superadmin/template/footer') ?>

