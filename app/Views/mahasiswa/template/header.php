<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Event Management - Mahasiswa' ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/sweetalert2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --facebook-blue: #1877f2;
            --facebook-light-blue: #42a5f5;
            --facebook-dark-blue: #166fe5;
            --facebook-white: #ffffff;
            --facebook-bg: #f0f2f5;
            --facebook-text: #1c1e21;
            --facebook-text-light: #65676b;
            --facebook-border: #dadde1;
            --facebook-success: #42b883;
            --facebook-warning: #f39c12;
            --facebook-danger: #e74c3c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: var(--facebook-bg);
            color: var(--facebook-text);
            line-height: 1.6;
        }

        .main-navbar {
            background: var(--facebook-white);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid var(--facebook-border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .main-navbar .container-fluid {
            padding: 0 20px;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 24px;
            color: var(--facebook-blue) !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-brand i {
            font-size: 28px;
        }

        .navbar-brand:hover {
            color: var(--facebook-dark-blue) !important;
        }

        .navbar-nav {
            align-items: center;
            gap: 15px;
        }

        .nav-user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--facebook-bg);
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 500;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-light-blue) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-logout {
            background: linear-gradient(135deg, var(--facebook-danger) 0%, #c0392b 100%);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-logout:hover {
            background: linear-gradient(135deg, #c0392b 0%, var(--facebook-danger) 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
            color: white;
        }

        /* Main Layout */
        .main-container {
            display: flex;
            min-height: calc(100vh - 76px);
        }

        /* Content Styles */
        .content-container {
            flex: 1;
            background: var(--facebook-bg);
        }

        .content-wrapper {
            padding: 24px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Card Styles */
        .content-card {
            background: var(--facebook-white);
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--facebook-border);
            overflow: hidden;
        }

        .card-header-custom {
            background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-light-blue) 100%);
            color: white;
            padding: 20px 24px;
            border-bottom: none;
        }

        .card-header-custom h4 {
            margin: 0;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body-custom {
            padding: 24px;
        }

        /* Page Header */
        .page-header {
            background: var(--facebook-white);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--facebook-border);
        }

        .page-header h2 {
            color: var(--facebook-text);
            margin: 0 0 8px 0;
            font-weight: 700;
            font-size: 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-subtitle {
            color: var(--facebook-text-light);
            margin: 0;
            font-size: 16px;
        }

        /* Alert Styles */
        .alert {
            border: none;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid var(--facebook-success);
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid var(--facebook-danger);
        }

        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border-left: 4px solid var(--facebook-warning);
        }

        .alert-info {
            background: #cce7ff;
            color: #004085;
            border-left: 4px solid var(--facebook-blue);
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-light-blue) 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--facebook-dark-blue) 0%, var(--facebook-blue) 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(24, 119, 242, 0.3);
            color: white;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--facebook-success) 0%, #27ae60 100%);
            border: none;
            color: white;
            font-weight: 600;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #27ae60 0%, var(--facebook-success) 100%);
            color: white;
        }

        /* Table Styles */
        .table-modern {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .table-modern thead {
            background: linear-gradient(135deg, var(--facebook-blue) 0%, var(--facebook-light-blue) 100%);
            color: white;
        }

        .table-modern thead th {
            border: none;
            padding: 16px 20px;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-modern tbody td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--facebook-border);
            vertical-align: middle;
        }

        .table-modern tbody tr:hover {
            background-color: #f8f9ff;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-diterima {
            background: #d4edda;
            color: #155724;
        }

        .status-ditolak {
            background: #f8d7da;
            color: #721c24;
        }

        /* Footer */
        .main-footer {
            background: var(--facebook-white);
            border-top: 1px solid var(--facebook-border);
            padding: 20px 0;
            text-align: center;
            color: var(--facebook-text-light);
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }
            
            .content-wrapper {
                padding: 16px;
            }
            
            .page-header {
                padding: 16px;
            }
            
            .page-header h2 {
                font-size: 24px;
            }
            
            .nav-user-info {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Main Navbar -->
    <nav class="navbar main-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= site_url('mahasiswa/dashboard') ?>">
                <i class="fas fa-graduation-cap"></i>
                Event Management
            </a>
            
            <div class="navbar-nav flex-row">
                <div class="nav-user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr(session()->get('name'), 0, 1)) ?>
                    </div>
                    <div>
                        <div style="font-size: 14px; font-weight: 600;"><?= session()->get('name') ?></div>
                        <div style="font-size: 12px; color: var(--facebook-text-light);">NIM: <?= session()->get('nim') ?></div>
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
