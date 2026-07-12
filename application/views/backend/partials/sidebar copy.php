  <!-- partial:partials/_sidebar.html -->
  <nav class="sidebar sidebar-offcanvas" id="sidebar">
	<?php if ($this->session->userdata('roles') != "siswa"){ ?>
  	<ul class="nav">
		<?php if (can('read.dashboard')): ?>
  		<li class="nav-item">
  			<a class="nav-link" href="<?= site_url('dashboard') ?>">
  				<i class="icon-grid menu-icon"></i>
  				<span class="menu-title">Dashboard</span>
  			</a>
  		</li>
		<?php endif; ?>

		<?php 
		$show_master = can('read.categories') || can('read.classes') || can('read.users') || can('read.discount');
		if ($show_master): 
		?>
  		<li class="nav-item">
  			<a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
  				<i class="icon-box menu-icon"></i>
  				<span class="menu-title">Master</span>
  				<i class="menu-arrow"></i>
  			</a>
  			<div class="collapse" id="ui-basic">
  				<ul class="nav flex-column sub-menu">
					<?php if (can('read.categories')): ?>
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('categories') ?>">Kategori</a></li>
					<?php endif; ?>
					<?php if (can('read.classes')): ?>
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('classes') ?>">Kelas</a></li>
					<?php endif; ?>
					<?php if (can('read.users')): ?>
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('user') ?>">User</a></li>
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('student') ?>">Student</a></li>
					<?php endif; ?>
					<?php if (can('read.discount')): ?>
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('discount') ?>">Diskon</a></li>
					<?php endif; ?>
  				</ul>
  			</div>
  		</li>
		<?php endif; ?>

		<?php 
		$show_cms = can('read.permissions'); // Sesuai mapping module_list() menu & pages menggunakan permissions/roles CMS
		if ($show_cms): 
		?>
		<li class="nav-item">
  			<a class="nav-link" data-toggle="collapse" href="#ui-basic-cms" aria-expanded="false" aria-controls="ui-basic-cms">
  				<i class="icon-box menu-icon"></i>
  				<span class="menu-title">CMS</span>
  				<i class="menu-arrow"></i>
  			</a>
  			<div class="collapse" id="ui-basic-cms">
  				<ul class="nav flex-column sub-menu">
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('cms/menu') ?>">Menu</a></li>
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('cms/pages') ?>">Pages</a></li>
  				</ul>
  			</div>
  		</li>
		<?php endif; ?>

		<?php if (can('read.quiz')): ?>
  		<li class="nav-item">
  			<a class="nav-link" href="<?= site_url('quiz') ?>">
  				<i class="bi bi-journal-text menu-icon"></i>
  				<span class="menu-title">Quis</span>
  			</a>
  		</li>
		<?php endif; ?>

		<?php if (can('read.transactions')): ?>
  		<li class="nav-item">
  			<a class="nav-link" href="<?= site_url('transaction') ?>">
  				<i class="bi bi-currency-dollar menu-icon"></i>
  				<span class="menu-title">Transaksi</span>
  			</a>
  		</li>
		<?php endif; ?>

		<?php if (can('read.mentor_availabilities')): ?>
  		<li class="nav-item">
  			<a class="nav-link" href="<?= site_url('available_schedule') ?>">
  				<i class="bi bi-calendar-check menu-icon"></i>
  				<span class="menu-title">Master Jadwal</span>
  			</a>
  		</li>
		<?php endif; ?>

		<?php if (can('read.appoinments')): ?>
		<li class="nav-item">
  			<a class="nav-link" href="<?= site_url('appointment') ?>">
  				<i class="bi bi-calendar-check menu-icon"></i>
  				<span class="menu-title">Permohonan Meeting</span>
  			</a>
  		</li>
		<?php endif; ?>

		<?php if (can('read.transactions')): // Laporan menggunakan basis data transaksi ?>
  		<li class="nav-item">
  			<a class="nav-link" href="<?= site_url('report') ?>">
  				<i class="bi bi-journal-check menu-icon"></i>
  				<span class="menu-title">Laporan</span>
  			</a>
  		</li>
		<?php endif; ?>

		<?php 
		$show_rbac = can('read.roles') || can('read.permissions') || can('read.user_roles');
		if ($show_rbac): 
		?>
		<!-- MANAGEMEN ROLES -->
		<li class="nav-item">
  			<a class="nav-link" data-toggle="collapse" href="#ui-manajemen-role" aria-expanded="false" aria-controls="ui-manajemen-role">
  				<i class="bi bi-person-gear menu-icon"></i>
  				<span class="menu-title">Manajemen Role</span>
  				<i class="menu-arrow"></i>
  			</a>
  			<div class="collapse" id="ui-manajemen-role">
  				<ul class="nav flex-column sub-menu">
					<?php if (can('read.roles')): ?>
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('roles') ?>">Roles</a></li>
					<?php endif; ?>
					<?php if (can('read.permissions')): ?>
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('permissions') ?>">Permissions</a></li>
					<?php endif; ?>
					<?php if (can('read.user_roles')): ?>
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('user-roles') ?>">User Role</a></li>
					<?php endif; ?>
  				</ul>
  			</div>
		</li>
		<!-- END MANAGEMEN ROLES -->
		<?php endif; ?>

		<?php if (can('read.setting')): ?>
		<li class="nav-item">
  			<a class="nav-link" data-toggle="collapse" href="#ui-basic-setting" aria-expanded="false" aria-controls="ui-basic-setting">
  				<i class="bi bi-gear menu-icon"></i>
  				<span class="menu-title">Settings</span>
  				<i class="menu-arrow"></i>
  			</a>
  			<div class="collapse" id="ui-basic-setting">
  				<ul class="nav flex-column sub-menu">
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('settings') ?>">Header</a></li>
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('settings/footer') ?>">Footer</a></li>
  					<li class="nav-item"> <a class="nav-link" href="<?= site_url('settings/slider') ?>">Slider</a></li>
  				</ul>
  			</div>
  		</li>
		<?php endif; ?>
  		</ul>
  		<?php }elseif ($this->session->userdata('roles') == "siswa") {?>
  		<li class="nav-item mt-3">
  			<a class="nav-link" href="<?= site_url('profile') ?>">
  				<i class="bi bi-person menu-icon"></i>
  				<span class="menu-title">Profil</span>
  			</a>
  		</li>
  		<li class="nav-item">
  			<a class="nav-link" href="<?= site_url('schedule') ?>">
  				<i class="bi bi-calendar-check menu-icon"></i>
  				<span class="menu-title">Penjadwalan</span>
  			</a>
  		</li>
	<?php } ?>
  </nav>

 <!-- partial -->
 <div class="main-panel">
 	<div class="content-wrapper">