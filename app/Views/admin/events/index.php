
<body>
    <?= $this->include('admin/template/header') ?>
    <?= $this->include('admin/template/sidebar') ?>

    <div class="container">
        <div class="page-header">
            <div class="header-content">
                <div>
                    <h2>📅 Manajemen Event</h2>
                    <p class="page-subtitle">Kelola semua event yang tersedia di sistem</p>
                </div>
                <a href="<?= site_url('admin/events/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Event Baru
                </a>
            </div>
        </div>

        <div class="content-card">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Banner</th>
                            <th>Judul Event</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Kapasitas</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($events)): ?>
                            <?php foreach ($events as $event): ?>
                            <tr>
                                <td>
                                    <?php if ($event['banner']): ?>
                                        <img src="<?= base_url('uploads/events/' . $event['banner']) ?>" 
                                             class="event-banner" alt="Banner">
                                    <?php else: ?>
                                        <div class="no-banner">
                                            <i class="fas fa-image"></i>
                                            <span>No Image</span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="event-info">
                                        <strong><?= esc($event['title']) ?></strong>
                                        <small><?= esc($event['location']) ?></small>
                                    </div>
                                </td>
                                <td><?= esc($event['category_name'] ?? $event['category_id']) ?></td>
                                <td>
                                    <div class="date-info">
                                        <div><?= date('d/m/Y', strtotime($event['start_date'])) ?></div>
                                        <small><?= date('H:i', strtotime($event['start_date'])) ?> - <?= date('H:i', strtotime($event['end_date'])) ?></small>
                                    </div>
                                </td>
                                <td>
                                    <span class="capacity-badge">
                                        <?= $event['capacity'] ?> orang
                                    </span>
                                </td>
                                <td>
                                    Rp <?= number_format($event['harga'],0,',','.') ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?= $event['status'] ?>">
                                        <?php
                                        switch($event['status']) {
                                            case 'aktif':
                                                echo '🟢 Aktif';
                                                break;
                                            case 'nonaktif':
                                                echo '🔴 Nonaktif';
                                                break;
                                            case 'draft':
                                                echo '🟡 Draft';
                                                break;
                                            default:
                                                echo ucfirst($event['status']);
                                        }
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= site_url('admin/events/edit/' . $event['event_id']) ?>" 
                                           class="btn btn-warning btn-sm">
                                           <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="<?= site_url('admin/events/delete/' . $event['event_id']) ?>" 
                                            class="btn btn-danger btn-sm btn-aksi"
                                            data-url="<?= site_url('admin/events/delete/' . $event['event_id']) ?>" data-type="hapus">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center empty-state">
                                    <i class="fas fa-calendar-alt"></i>
                                    <p>Belum ada event yang dibuat</p>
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
        
        .status-draft {
            background-color: #fff3e0;
            color: #ef6c00;
        }
        
        .banner-img {
            border-radius: 4px;
            max-width: 80px;
            height: 60px;
            object-fit: cover;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .event-banner {
            width: 80px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .no-banner {
            width: 80px;
            height: 60px;
            background: #f0f2f5;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--facebook-text-light);
            font-size: 10px;
        }

        .no-banner i {
            font-size: 20px;
            margin-bottom: 4px;
        }

        .event-info strong {
            display: block;
            margin-bottom: 4px;
        }

        .event-info small {
            color: var(--facebook-text-light);
            font-size: 12px;
        }

        .date-info {
            font-size: 14px;
        }

        .date-info small {
            color: var(--facebook-text-light);
            display: block;
            margin-top: 2px;
        }

        .capacity-badge {
            background: rgba(24, 119, 242, 0.1);
            color: var(--facebook-blue);
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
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

        .header-content h2 {
            margin-bottom: 4px;
            font-size: 24px;
            font-weight: 600;
            color: #1877f2;
        }

        .header-content .page-subtitle {
            font-size: 14px;
            color: #606770;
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
            padding: 20px;
            text-align: center;
            color: #606770;
        }

        .empty-state i {
            font-size: 40px;
            margin-bottom: 10px;
            color: #1877f2;
        }
    </style>
    <?= $this->include('admin/template/footer') ?>

