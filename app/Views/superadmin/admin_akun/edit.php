<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin</title>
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
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .form-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .form-header {
            background: #1877f2;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .form-header h2 {
            font-size: 24px;
            font-weight: 600;
        }
        
        .form-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1c1e21;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #1877f2;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 14px;
            margin-right: 10px;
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
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            padding-top: 20px;
            border-top: 1px solid #e4e6ea;
        }
        
        .admin-id {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #1877f2;
        }
    </style>
</head>
<body>
    <?= $this->include('superadmin/template/header') ?>
    <?= $this->include('superadmin/template/sidebar') ?>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2>✏️ Edit Admin</h2>
            </div>
            
            <div class="form-body">
                <div class="admin-id">
                    <strong>ID Admin: <?= esc($admin['id']) ?></strong>
                </div>
                
                <form action="<?= site_url('superadmin/admin_akun/update/' . $admin['id']) ?>" method="post">
                    <div class="form-group">
                        <label for="name">Nama Lengkap *</label>
                        <input type="text" name="name" id="name" class="form-control" 
                               value="<?= esc($admin['name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" name="email" id="email" class="form-control" 
                               value="<?= esc($admin['email']) ?>" required>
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
                        <label for="phone">Nomor Telepon *</label>
                        <input type="text" name="phone" id="phone" class="form-control" 
                               value="<?= esc($admin['phone']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="role">Role *</label>
                        <select name="role" id="role" class="form-control" required>
                            <option value="admin" <?= $admin['role'] == 'admin' ? 'selected' : '' ?>>
                                👤 Admin
                            </option>
                            <option value="superadmin" <?= $admin['role'] == 'superadmin' ? 'selected' : '' ?>>
                                👑 Super Admin
                            </option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <a href="<?= site_url('superadmin/admin_akun') ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">💾 Update Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?= $this->include('superadmin/template/footer') ?>
</body>
</html>
