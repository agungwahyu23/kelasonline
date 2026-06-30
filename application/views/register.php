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
              <?php if (validation_errors()): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <strong>Registrasi gagal!</strong> Silakan periksa kembali data Anda.
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              <?php endif; ?>
							<h4>Pengguna Baru?</h4>
							<h6 class="font-weight-light">Daftar dengan mudah. Hanya perlu beberapa langkah</h6>
							<form class="pt-3" method="post" action="<?= base_url('auth/process_register') ?>">
							<div class="form-group">
								<input type="text" class="form-control form-control-lg" id="name" placeholder="Nama lengkap" name="name" value="<?= set_value('name') ?>">
								<small class="text-danger"><?= form_error('name') ?></small>
							</div>
							<div class="form-group">
								<input type="email" class="form-control form-control-lg" id="email" placeholder="Email" name="email" value="<?= set_value('email') ?>">
								<small class="text-danger"><?= form_error('email') ?></small>
							</div>
							<div class="form-group">
								<div class="input-group">
									<select class="form-control form-control-lg" name="phone_code" id="phone_code" style="max-width: 120px;">
										<option value="+62" <?= set_select('phone_code', '+62', TRUE) ?>>+62 🇮🇩</option>
										<option value="+60" <?= set_select('phone_code', '+60') ?>>+60 🇲🇾</option>
										<option value="+65" <?= set_select('phone_code', '+65') ?>>+65 🇸🇬</option>
										<option value="+66" <?= set_select('phone_code', '+66') ?>>+66 🇹🇭</option>
										<option value="+63" <?= set_select('phone_code', '+63') ?>>+63 🇵🇭</option>
										<option value="+84" <?= set_select('phone_code', '+84') ?>>+84 🇻🇳</option>
										<option value="+81" <?= set_select('phone_code', '+81') ?>>+81 🇯🇵</option>
										<option value="+82" <?= set_select('phone_code', '+82') ?>>+82 🇰🇷</option>
										<option value="+86" <?= set_select('phone_code', '+86') ?>>+86 🇨🇳</option>
										<option value="+91" <?= set_select('phone_code', '+91') ?>>+91 🇮🇳</option>
										<option value="+61" <?= set_select('phone_code', '+61') ?>>+61 🇦🇺</option>
										<option value="+1" <?= set_select('phone_code', '+1') ?>>+1 🇺🇸</option>
										<option value="+44" <?= set_select('phone_code', '+44') ?>>+44 🇬🇧</option>
									</select>
									<input type="text" class="form-control form-control-lg" id="phone" placeholder="Nomor Telepon/WA" name="phone" value="<?= set_value('phone') ?>">
								</div>
								<small class="text-danger"><?= form_error('phone') ?></small>
							</div>
                			<div class="form-group">
								<select class="form-control form-control-lg" id="gender" name="gender">
									<option value="0" <?= set_select('gender', '0') ?>>Perempuan</option>
									<option value="1" <?= set_select('gender', '1') ?>>Laki-laki</option>
								</select>
							</div>
							<div class="form-group">
								<input type="text" class="form-control form-control-lg" id="username" placeholder="Username" name="username" value="<?= set_value('username') ?>">
								<small class="text-danger"><?= form_error('username') ?></small>
							</div>
							<div class="form-group">
								<input type="password" class="form-control form-control-lg" id="password" placeholder="Password" name="password">
								<small class="text-danger"><?= form_error('password') ?></small>
							</div>
							<div class="form-group">
								<input type="password" class="form-control form-control-lg" id="retype_password" placeholder="Ulangi Password" name="retype_password">
								<small class="text-danger"><?= form_error('retype_password') ?></small>
							</div>
								<div class="mt-3">
									<input type="checkbox" name="syarat_ketentuan" id="syarat_ketentuan" required>Saya menyetujui <a href="<?= site_url('syarat-ketentuan') ?>" target="_blank">Syarat Ketentuan</a> dan <a href="<?= site_url('kebijakan-privasi') ?>" target="_blank">Kebijakan Privasi</a>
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

