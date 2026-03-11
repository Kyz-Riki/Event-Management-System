<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Mahasiswa</title>
    <link rel="stylesheet" href="/assets/css/login.css">
    <link rel="stylesheet" href="/assets/css/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="floating-elements">
        <div class="floating-circle"></div>
        <div class="floating-circle"></div>
        <div class="floating-circle"></div>
    </div>

    <div class="login-container">
        <div class="logo">
            <h1>Login</h1>
            <p>Masuk ke akun Anda</p>
        </div>

        
        <?php if (session()->getFlashdata('gagal_log')): ?>
            <div class="error-message">
                <?= session()->getFlashdata('gagal_log') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Akses Ditolak',
                        text: 'Anda Tidak Punya Akses',
                        confirmButtonText: 'OK'
                    });
                });
            </script>
        <?php endif; ?>

        <?php $success = session()->getFlashdata('success'); ?>
        <?php if ($success): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: '<?= $success ?>',
                        confirmButtonText: 'OK'
                    });
                });
            </script>
        <?php endif; ?>

        <form method="post" action="/login">
            <div class="form-group">
                <input type="email" name="email" class="form-input" placeholder="Email atau nomor ponsel" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" class="form-input" placeholder="Kata Sandi" required>
            </div>
            
            <button type="submit" class="login-btn">Masuk</button>
        </form>
    </div>

<script src="/assets/js/login.js"></script>
</body>
</html>