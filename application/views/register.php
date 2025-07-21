<!DOCTYPE html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Skydash Admin</title>
	<!-- plugins:css -->
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/feather/feather.css">
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/ti-icons/css/themify-icons.css">
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/css/vendor.bundle.base.css">
	<!-- endinject -->
	<!-- Plugin css for this page -->
	<!-- End plugin css for this page -->
	<!-- inject:css -->
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>css/vertical-layout-light/style.css">
	<!-- endinject -->
	<link rel="shortcut icon" href="<?= base_url('assets/backend/') ?>images/favicon.png" />
</head>

<body>
	<div class="container-scroller">
		<div class="container-fluid page-body-wrapper full-page-wrapper">
			<div class="content-wrapper d-flex align-items-center auth px-0">
				<div class="row w-100 mx-0">
					<div class="col-lg-4 mx-auto">
						<div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <?php if ($this->session->flashdata('message')): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <?= $this->session->flashdata('message'); ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              <?php endif; ?>
							<h4>Pengguna Baru?</h4>
							<h6 class="font-weight-light">Daftar dengan mudah. Hanya perlu beberapa langkah</h6>
							<form class="pt-3" method="post" action="<?= base_url('auth/process_register') ?>">
								<div class="form-group">
									<input type="text" class="form-control form-control-lg" id="name" placeholder="Nama lengkap" name="name">
								</div>
								<div class="form-group">
									<input type="email" class="form-control form-control-lg" id="email" placeholder="Email" name="email">
								</div>
								<div class="form-group">
									<input type="text" class="form-control form-control-lg" id="phone" placeholder="Nomor Telepon/WA" name="phone">
								</div>
                				<div class="form-group">
									<select class="form-control form-control-lg" id="gender" name="gender">
										<option value="0">Perempuan</option>
										<option value="1">Laki-laki</option>
									</select>
								</div>
								<div class="form-group">
									<input type="text" class="form-control form-control-lg" id="username" placeholder="Username" name="username">
								</div>
								<div class="form-group">
									<input type="password" class="form-control form-control-lg" id="password" placeholder="Password" name="password">
								</div>
								<div class="mt-3">
                					<button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">Daftar</button>
								</div>
								<div class="text-center mt-4 font-weight-light">
									Sudah punya akun? <a href="<?= site_url('login') ?>" class="text-primary">Login</a>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
			<!-- content-wrapper ends -->
		</div>
		<!-- page-body-wrapper ends -->
	</div>
	<!-- container-scroller -->
	<!-- plugins:js -->
	<script src="<?= base_url('assets/backend/') ?>vendors/js/vendor.bundle.base.js"></script>
	<!-- endinject -->
	<!-- Plugin js for this page -->
	<!-- End plugin js for this page -->
	<!-- inject:js -->
	<script src="<?= base_url('assets/backend/') ?>js/off-canvas.js"></script>
	<script src="<?= base_url('assets/backend/') ?>js/hoverable-collapse.js"></script>
	<script src="<?= base_url('assets/backend/') ?>js/template.js"></script>
	<script src="<?= base_url('assets/backend/') ?>js/settings.js"></script>
	<script src="<?= base_url('assets/backend/') ?>js/todolist.js"></script>
	<!-- endinject -->
</body>

</html>
