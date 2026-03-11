<?= $this->include('superadmin/template/header') ?>
    <?= $this->include('superadmin/template/sidebar') ?>

    <div class="container">
        <div class="header">
            <h2>📅 Manajemen Event</h2>
            <div class="btn-group">
                <a href="<?= site_url('superadmin/events/create') ?>" class="btn btn-primary">
                    + Tambah Event Baru
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section" style="margin-bottom: 20px; padding: 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; border: 1px solid #dee2e6;">
            <form method="GET" style="display: flex; gap: 20px; align-items: center; flex-wrap: wrap;">
                <!-- Filter by Role -->
                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label for="role" style="font-weight: bold; color: #495057; font-size: 14px;">Filter by Role:</label>
                    <select name="role" id="role" onchange="updateCreatorFilter()" style="padding: 10px; border: 2px solid #ced4da; border-radius: 8px; background: white; min-width: 150px;">
                        <option value="all" <?= ($currentRoleFilter === 'all') ? 'selected' : '' ?>>All Roles</option>
                        <option value="superadmin" <?= ($currentRoleFilter === 'superadmin') ? 'selected' : '' ?>>Superadmin Only</option>
                        <option value="admin" <?= ($currentRoleFilter === 'admin') ? 'selected' : '' ?>>Admin Only</option>
                    </select>
                </div>

                <!-- Filter by Creator -->
                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <label for="created_by" style="font-weight: bold; color: #495057; font-size: 14px;">Filter by Creator:</label>
                    <select name="created_by" id="created_by" style="padding: 10px; border: 2px solid #ced4da; border-radius: 8px; background: white; min-width: 180px;">
                        <option value="all" <?= ($currentFilter === 'all') ? 'selected' : '' ?>>All Creators</option>
                        <option value="superadmin" <?= ($currentFilter === 'superadmin') ? 'selected' : '' ?>>Superadmin Events</option>
                        <?php foreach ($adminList as $admin): ?>
                            <option value="<?= $admin['id'] ?>" <?= ($currentFilter == $admin['id']) ? 'selected' : '' ?>>
                                <?= esc($admin['name']) ?> (Admin)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: flex; gap: 10px; align-items: end;">
                    <button type="submit" style="padding: 10px 20px; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                        <i class="fas fa-filter"></i> Apply Filter
                    </button>
                    <a href="<?= site_url('superadmin/events') ?>" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 8px; text-decoration: none; font-weight: 600;">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <script>
        function updateCreatorFilter() {
            const roleSelect = document.getElementById('role');
            const creatorSelect = document.getElementById('created_by');
            const currentFilter = '<?= $currentFilter ?>';
            
            // Clear all options first
            creatorSelect.innerHTML = '';
            
            if (roleSelect.value === 'superadmin') {
                // Only show superadmin option
                creatorSelect.innerHTML = '<option value="superadmin" selected>Superadmin Events</option>';
                creatorSelect.disabled = true;
            } else if (roleSelect.value === 'admin') {
                // Show all admin options
                creatorSelect.innerHTML = '<option value="all"' + (currentFilter === 'all' ? ' selected' : '') + '>All Admins</option>';
                <?php foreach ($adminList as $admin): ?>
                creatorSelect.innerHTML += '<option value="<?= $admin['id'] ?>"' + (currentFilter === '<?= $admin['id'] ?>' ? ' selected' : '') + '><?= esc($admin['name']) ?> (Admin)</option>';
                <?php endforeach; ?>
                creatorSelect.disabled = false;
            } else {
                // Show all options
                creatorSelect.innerHTML = '<option value="all"' + (currentFilter === 'all' ? ' selected' : '') + '>All Creators</option>';
                creatorSelect.innerHTML += '<option value="superadmin"' + (currentFilter === 'superadmin' ? ' selected' : '') + '>Superadmin Events</option>';
                <?php foreach ($adminList as $admin): ?>
                creatorSelect.innerHTML += '<option value="<?= $admin['id'] ?>"' + (currentFilter === '<?= $admin['id'] ?>' ? ' selected' : '') + '><?= esc($admin['name']) ?> (Admin)</option>';
                <?php endforeach; ?>
                creatorSelect.disabled = false;
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCreatorFilter();
        });
        </script>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Banner</th>
                        <th>Judul Event</th>
                        <th>Kategori</th>
                        <th>Creator</th>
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
                                <span class="creator-badge" data-role="<?= isset($event['creator_role']) ? $event['creator_role'] : ($event['created_by'] ? 'admin' : 'superadmin') ?>">
                                    <?php if (isset($event['created_by']) && $event['created_by']): ?>
                                        <i class="fas fa-user-tie"></i> <?= esc($event['creator_name']) ?>
                                    <?php else: ?>
                                        <i class="fas fa-crown"></i> Superadmin
                                    <?php endif; ?>
                                </span>
                            </td>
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
                                    <a href="<?= site_url('superadmin/events/edit/' . $event['event_id']) ?>" 
                                       class="btn btn-warning btn-sm">
                                       <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="<?= site_url('superadmin/events/delete/' . $event['event_id']) ?>" 
                                        class="btn btn-danger btn-sm btn-aksi"
                                        data-url="<?= site_url('superadmin/events/delete/' . $event['event_id']) ?>" data-type="hapus">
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
        
        /* Filter Section Styles */
        .filter-section {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .filter-section:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }
        
        .filter-section select {
            transition: all 0.3s ease;
        }
        
        .filter-section select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
            outline: none;
        }
        
        .filter-section button:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }
        
        .creator-badge {
            display: inline-block;
            padding: 4px 12px;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #1976d2;
            border: 1px solid #90caf9;
            border-radius: 16px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .creator-badge[data-role="superadmin"] {
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
            color: #7b1fa2;
            border-color: #ce93d8;
        }
    </style>

    <?= $this->include('superadmin/template/footer') ?>

