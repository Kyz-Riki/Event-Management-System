        </div>
    </div>
</div>

<footer class="footer-custom">
    <div class="container-fluid">
        <div class="footer-content">
            <div class="footer-left">
                <span><i class="fas fa-copyright"></i> <?= date('Y') ?> Event Management System</span>
                <span class="footer-separator">|</span>
                <span>Powered by CodeIgniter 4</span>
            </div>
            <div class="footer-right">
                <span>Version 1.0.0</span>
                <span class="footer-separator">|</span>
                <span><i class="fas fa-heart text-danger"></i> Made with Love</span>
            </div>
        </div>
    </div>
</footer>

<style>
.footer-custom {
    background: var(--facebook-white);
    border-top: 1px solid #e4e6ea;
    padding: 16px 0;
    margin-top: auto;
    box-shadow: 0 -2px 4px rgba(0,0,0,0.05);
}

.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
    color: var(--facebook-text-light);
}

.footer-left, .footer-right {
    display: flex;
    align-items: center;
}

.footer-separator {
    margin: 0 12px;
    opacity: 0.5;
}

@media (max-width: 768px) {
    .footer-content {
        flex-direction: column;
        gap: 8px;
        text-align: center;
    }
    
    .footer-separator {
        display: none;
    }
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const actionButtons = document.querySelectorAll('.btn-aksi');

        actionButtons.forEach(function (button) {
            button.addEventListener('click', function (e) {
                e.preventDefault();

                const url = this.getAttribute('data-url');
                const type = this.getAttribute('data-type'); // hapus, tolak, terima
                let pesan = "";
                let tombol = "";

                switch (type) {
                    case 'hapus':
                        pesan = "Yakin ingin menghapus ini?";
                        tombol = "Ya, hapus!";
                        break;
                    case 'tolak':
                        pesan = "Yakin ingin menolak registrasi ini?";
                        tombol = "Ya, tolak!";
                        break;
                    case 'terima':
                        pesan = "Yakin ingin menerima registrasi ini?";
                        tombol = "Ya, terima!";
                        break;
                    case 'logout':
                        pesan = "Yakin ingin Logout?";
                        tombol = "Ya, Logout!";
                        break;
                    default:
                        pesan = "Yakin ingin melakukan aksi ini?";
                        tombol = "Lanjutkan";
                }

                Swal.fire({
                    text: pesan,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: tombol,
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });
    });
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 5000);
    });
});
</script>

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

<?php if (session()->getFlashdata('error')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= session()->getFlashdata('error') ?>',
                confirmButtonText: 'Coba Lagi'
            });
        });
    </script>
<?php endif; ?>


</body>
</html>
