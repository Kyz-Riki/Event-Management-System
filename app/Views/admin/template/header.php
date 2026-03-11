<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="/assets/css/sweetalert2.min.css" rel="stylesheet">
    <style>
        :root {
            --facebook-blue: #1877f2;
            --facebook-light-blue: #42a5f5;
            --facebook-dark-blue: #166fe5;
            --facebook-bg: #f0f2f5;
            --facebook-white: #ffffff;
            --facebook-text: #1c1e21;
            --facebook-text-light: #65676b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--facebook-bg);
            color: var(--facebook-text);
        }

        .navbar-custom {
            background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-light-blue) 100%);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 12px 0;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: 700;
            color: white !important;
            text-decoration: none;
        }

        .navbar-brand i {
            margin-right: 10px;
            font-size: 28px;
        }

        .user-info {
            display: flex;
            align-items: center;
            color: white;
            margin-right: 20px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 18px;
        }

        .user-details h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }

        .user-details small {
            font-size: 12px;
            opacity: 0.8;
        }

        .btn-logout {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(255,255,255,0.3);
            color: white;
            transform: translateY(-1px);
        }

        .main-container {
            min-height: calc(100vh - 120px);
        }

        /* CSS Global untuk semua halaman admin */
        .page-header {
            margin-bottom: 24px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }

        .page-header h2 {
            color: var(--facebook-blue);
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .page-subtitle {
            color: var(--facebook-text-light);
            font-size: 14px;
            margin: 0;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: 1px solid #e4e6ea;
            overflow: hidden;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table-modern {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .table-modern th {
            background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-light-blue) 100%);
            color: white;
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            border: none;
        }

        .table-modern td {
            padding: 16px;
            border-bottom: 1px solid #f0f2f5;
            font-size: 14px;
        }

        .table-modern tr:hover {
            background-color: #f8f9fa;
        }

        .table-modern tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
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

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-diterima {
            background-color: #d4edda;
            color: #155724;
        }

        .status-ditolak {
            background-color: #f8d7da;
            color: #721c24;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 11px;
        }

        .btn-primary {
            background-color: var(--facebook-blue);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--facebook-dark-blue);
            transform: translateY(-1px);
        }

        .btn-warning {
            background-color: #ff9800;
            color: white;
        }

        .btn-warning:hover {
            background-color: #f57c00;
            transform: translateY(-1px);
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
            transform: translateY(-1px);
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
            transform: translateY(-1px);
        }

        .alert {
            padding: 16px 20px;
            margin-bottom: 24px;
            border-radius: 8px;
            font-weight: 500;
            border: 1px solid transparent;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        .empty-state {
            padding: 60px 20px !important;
            color: var(--facebook-text-light);
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
            display: block;
        }

        .empty-state p {
            margin: 0;
            font-size: 16px;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: var(--facebook-text-light) !important;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: stretch;
            }
            
            .table-responsive {
                font-size: 12px;
            }
            
            .btn {
                padding: 6px 12px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= site_url('admin/dashboard') ?>">
                <i class="fas fa-calendar-alt"></i>
                Event Management
            </a>
            
            <div class="d-flex align-items-center">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="user-details">
                        <h6><?= session()->get('name') ?: 'Admin' ?></h6>
                        <small><i class="fas fa-shield-alt"></i> Administrator</small>
                    </div>
                </div>
                <a href="<?= site_url('logout') ?>" 
                    class="btn btn-logout btn-aksi"
                    data-url="<?= site_url('logout') ?>"
                    data-type="logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>
