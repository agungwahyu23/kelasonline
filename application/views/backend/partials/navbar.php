<!-- partial:partials/_navbar.html -->
<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
	<div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
		<a class="navbar-brand brand-logo mr-5" href="<?= base_url('/') ?>">
			<?php
			$setting = $this->db->get('setting')->row();
			if(isset($setting->logo)) : ?>
				<img src="<?= base_url('upload/logo/'. $setting->logo) ?>" alt="Logo" class="mr-2">
			<?php else: ?>
				<img src="<?= base_url('assets/backend/') ?>images/logo.svg" class="mr-2" alt="logo" />
			<?php endif ?>
		</a>
		<a class="navbar-brand brand-logo-mini" href="<?= base_url('/') ?>">
			<?php
			$setting = $this->db->get('setting')->row();
			if(isset($setting->logo)) : ?>
				<img src="<?= base_url('upload/logo/'. $setting->logo) ?>" alt="Logo" class="mr-2">
			<?php else: ?>
				<img src="<?= base_url('assets/backend/') ?>images/logo-mini.svg" alt="logo" />
			<?php endif ?>
		</a>
	</div>
	<div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
		<button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
			<span class="icon-menu"></span>
		</button>
		<ul class="navbar-nav mr-lg-2">
			<li class="nav-item nav-search d-none d-lg-block">
				<div class="input-group">
					<div class="input-group-prepend hover-cursor" id="navbar-search-icon">
						<span class="input-group-text" id="search">
							<i class="icon-search"></i>
						</span>
					</div>
					<input type="text" class="form-control" id="navbar-search-input" placeholder="Search now"
						aria-label="search" aria-describedby="search">
				</div>
			</li>
		</ul>
		<ul class="navbar-nav navbar-nav-right">
			<?php
			$allowed_roles = ['master', 'admin', 'superadmin'];
			$role_name = strtolower((string) $this->session->userdata('role_name'));
			if (in_array($role_name, $allowed_roles, true)):
			?>
			<li class="nav-item dropdown">
				<a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown"
					aria-expanded="false">
					<i class="icon-bell mx-0"></i>
					<span class="count bg-danger" id="notif-count-badge" style="display: none; position: absolute; top: -8px; right: -8px; min-width: 20px; height: 20px; border-radius: 50%; font-size: 12px; line-height: 20px; text-align: center; color: white;">0</span>
				</a>

				<div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
					aria-labelledby="notificationDropdown" style="width: 320px; max-height: 400px; overflow-y: auto;">

					<!-- Header Dropdown -->
					<div class="dropdown-header d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
						<p class="mb-0 font-weight-bold text-dark">Notifikasi</p>
						<small class="text-primary" style="cursor: pointer;" id="mark-all-read-btn">Tandai semua dibaca</small>
					</div>

					<!-- List Notifikasi (Akan di-render via AJAX) -->
					<div id="notification-list-container">
						<div class="dropdown-item preview-item text-center text-muted py-3">
							Memuat notifikasi...
						</div>
					</div>

				</div>
			</li>
			<?php endif; ?>
			<li class="nav-item nav-profile dropdown">
				<a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
					<img src="<?= base_url('assets/backend/') ?>images/faces/face28.jpg" alt="profile" />
				</a>
				<div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
					<a class="dropdown-item" href="<?= site_url('profile') ?>">
						<i class="ti-user text-primary"></i>
						Profil
					</a>
					<a class="dropdown-item" href="<?= site_url('setting') ?>">
						<i class="ti-settings text-primary"></i>
						Settings
					</a>
					<a class="dropdown-item" href="<?= site_url('logout') ?>">
						<i class="ti-power-off text-primary"></i>
						Logout
					</a>
				</div>
			</li>
		</ul>
		
	</div>
</nav>
<!-- partial -->
<div class="container-fluid page-body-wrapper">