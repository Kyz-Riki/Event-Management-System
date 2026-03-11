<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Akun Admin</title>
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
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 14px;
            display: inline-block;
        }
        
        .btn-primary {
            background-color: #1877f2;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #166fe5;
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
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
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

        .header-content h2 {
            color: #1877f2;
            font-size: 24px;
            font-weight: 600;
            margin: 0;
        }

        .page-subtitle {
            font-size: 14px;
            color: #65676b;
            margin-top: 5px;
        }

        .content-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 20px;
        }

        .table-responsive {
            overflow-x: auto;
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

        .admin-info {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .badge-self {
            background: rgba(24, 119, 242, 0.1);
            color: #1877f2;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
        }

        .role-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .role-superadmin {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .role-admin {
            background-color: #e8f5e8;
            color: #2e7d32;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #65676b;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 10px;
            display: block;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: #65676b;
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
                    <h2>👥 Manajemen Akun Admin</h2>
                    <p class="page-subtitle">Kelola akun admin dan super admin sistem</p>
                </div>
                <a href="<?= site_url('superadmin/admin_akun/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Admin Baru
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
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($admins)): ?>
                            <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td><strong><?= esc($admin['id']) ?></strong></td>
                                <td>
                                    <div class="admin-info">
                                        <?= esc($admin['name']) ?>
                                        <?php if ($admin['id'] == session()->get('id')): ?>
                                            <span class="badge-self">Anda</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?= esc($admin['email']) ?></td>
                                <td><?= esc($admin['phone']) ?></td>
                                <td>
                                    <span class="role-badge role-<?= $admin['role'] ?>">
                                        <?= $admin['role'] == 'superadmin' ? '👑 Super Admin' : '👤 Admin' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= site_url('superadmin/admin_akun/edit/' . $admin['id']) ?>" 
                                           class="btn btn-warning btn-sm">
                                           <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <?php if ($admin['id'] != session()->get('id')): ?>
                                            <a href="<?= site_url('superadmin/admin_akun/delete/' . $admin['id']) ?>" 
                                                class="btn btn-danger btn-sm btn-aksi"
                                                data-url="<?= site_url('superadmin/admin_akun/delete/' . $admin['id']) ?>" data-type="hapus">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center empty-state">
                                    <i class="fas fa-users"></i>
                                    <p>Belum ada data admin</p>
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