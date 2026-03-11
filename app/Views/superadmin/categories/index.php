<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori</title>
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
            max-width: 1000px;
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
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-aktif {
            background-color: #e8f5e8;
            color: #2e7d32;
        }
        
        .status-nonaktif {
            background-color: #ffebee;
            color: #c62828;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .page-header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-subtitle {
            color: #65676b;
            font-size: 14px;
            margin-top: 5px;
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
            padding: 40px;
            color: #65676b;
            text-align: center;
        }

        .empty-state i {
            font-size: 36px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <?= $this->include('superadmin/template/header') ?>
    <?= $this->include('superadmin/template/sidebar') ?>

    <div class="container">
        <div class="page-header">
            <div class="header-content">
                <div>
                    <h2>🏷️ Manajemen Kategori</h2>
                    <p class="page-subtitle">Kelola kategori event untuk mengorganisir acara</p>
                </div>
                <a href="<?= site_url('superadmin/categories/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Kategori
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
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($cat['name']) ?></strong>
                                </td>
                                <td>
                                    <span style="color: #65676b;"><?= esc($cat['description']) ?: 'Tidak ada deskripsi' ?></span>
                                </td>
                                <td>
                                    <span class="status-badge <?= $cat['is_active'] ? 'status-aktif' : 'status-nonaktif' ?>">
                                        <?= $cat['is_active'] ? '🟢 Aktif' : '🔴 Nonaktif' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= site_url('superadmin/categories/edit/' . $cat['category_id']) ?>" 
                                           class="btn btn-warning btn-sm">
                                           <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="<?= site_url('superadmin/categories/delete/' . $cat['category_id']) ?>" 
                                            class="btn btn-danger btn-sm btn-aksi"
                                            data-url="<?= site_url('superadmin/categories/delete/' . $cat['category_id']) ?>" data-type="hapus">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center empty-state">
                                    <i class="fas fa-tags"></i>
                                    <p>Belum ada kategori yang dibuat</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?= $this->include('superadmin/template/footer') ?>
</body>
</html>
