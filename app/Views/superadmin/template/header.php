<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Superadmin - Event Management</title>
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
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= site_url('superadmin/dashboard') ?>">
                <i class="fas fa-calendar-alt"></i>
                Event Management
            </a>
            
            <div class="d-flex align-items-center">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="user-details">
                        <h6><?= session()->get('name') ?: 'Super Admin' ?></h6>
                        <small><i class="fas fa-crown"></i> Super Administrator</small>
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
