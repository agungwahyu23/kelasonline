<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Reset Password - Skydash Admin</title>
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
              <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <?= $this->session->flashdata('error'); ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              <?php endif; ?>
              <?php if (validation_errors()): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <?= validation_errors(); ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              <?php endif; ?>
              <h4>Reset Password</h4>
              <h6 class="font-weight-light">Masukkan password baru Anda.</h6>
              <form class="pt-3" method="post" action="<?= base_url('auth/process_reset_password') ?>">
                <input type="hidden" name="token" value="<?= isset($token) ? $token : '' ?>">
                <div class="form-group">
                  <input type="password" class="form-control form-control-lg" id="password" placeholder="Password Baru" name="password" required>
                  <small class="text-danger"><?= form_error('password') ?></small>
                </div>
                <div class="form-group">
                  <input type="password" class="form-control form-control-lg" id="retype_password" placeholder="Ulangi Password Baru" name="retype_password" required>
                  <small class="text-danger"><?= form_error('retype_password') ?></small>
                </div>
                <div class="mt-3">
                  <button type="submit" style="background: red;" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">UBAH PASSWORD</button>
                </div>
                <div class="text-center mt-4 font-weight-light">
                  <a href="<?= site_url('login') ?>" class="text-primary">Kembali ke Login</a>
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
