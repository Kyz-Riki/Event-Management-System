<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori</title>

</head>
<body>
    
    <?= $this->include('admin/template/header') ?>
    <?= $this->include('admin/template/sidebar') ?>

    <div class="container">
        <div class="page-header">
            <div class="header-content">
                <div>
                    <h2>🏷️ Manajemen Kategori</h2>
                    <p class="page-subtitle">Kelola kategori event untuk mengorganisir acara</p>
                </div>
                <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-primary">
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
                                        <a href="<?= site_url('admin/categories/edit/' . $cat['category_id']) ?>" 
                                           class="btn btn-warning btn-sm">
                                           <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="<?= site_url('admin/categories/delete/' . $cat['category_id']) ?>" 
                                            class="btn btn-danger btn-sm btn-aksi"
                                            data-url="<?= site_url('admin/categories/delete/' . $cat['category_id']) ?>" data-type="hapus">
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

    <?= $this->include('admin/template/footer') ?>
</body>
</html>
