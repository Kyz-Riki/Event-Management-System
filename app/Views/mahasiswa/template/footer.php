        </div>
    </div>
</div>

<!-- Main Footer -->
<footer class="main-footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <strong>&copy; <?= date('Y') ?> Event Management System</strong>
                - Dashboard Mahasiswa
            </div>
            <div class="col-md-6 text-md-end">
                <i class="fas fa-heart text-danger"></i>
                Made with love for students
            </div>
        </div>
    </div>
</footer>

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


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<script>
		!function ($) {
			$(document).on("click","ul.nav li.parent > a > span.icon", function(){		  
				$(this).find('em:first').toggleClass("glyphicon-minus");	  
			}); 
			$(".sidebar span.icon").find('em:first').addClass("glyphicon-plus");
		}(window.jQuery);

		$(window).on('resize', function () {
		  if ($(window).width() > 768) $('#sidebar-collapse').collapse('show')
		})
		$(window).on('resize', function () {
		  if ($(window).width() <= 767) $('#sidebar-collapse').collapse('hide')
		})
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
