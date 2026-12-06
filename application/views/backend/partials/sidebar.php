 <!-- partial:partials/_sidebar.html -->
 <?php  
 $role_name = $this->session->userdata('role_name');
 ?>
 <nav class="sidebar sidebar-offcanvas" id="sidebar">
 	<ul class="nav">
		<?php if ($this->session->userdata('roles') != "siswa"): ?>
 		<li class="nav-item">
 			<a class="nav-link" href="<?= site_url('dashboard') ?>">
 				<i class="icon-grid menu-icon"></i>
 				<span class="menu-title">Dashboard</span>
 			</a>
 		</li>
		<?php endif ?>
		
		<?php if (
			(isset($role_name) && strtolower($role_name) == "master") || 
			(isset($role_name) && strtolower($role_name) == "superadmin")): 
		?>
 		<li class="nav-item">
 			<a class="nav-link" href="<?= site_url('approval-request') ?>">
 				<i class="icon-grid menu-icon"></i>
 				<span class="menu-title">Persetujuan</span>
 			</a>
 		</li>
		<?php endif ?>
 		<li class="nav-item">
			<?php if(
				(isset($role_name) && strtolower($role_name) == "master") || 
				(isset($role_name) && strtolower($role_name) == "superadmin")): 
			?>
 			<a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
 				<i class="icon-box menu-icon"></i>
 				<span class="menu-title">Master</span>
 				<i class="menu-arrow"></i>
 			</a>
			<?php endif ?>
 			<div class="collapse" id="ui-basic">
 				<ul class="nav flex-column sub-menu">
					<?php if (can('read.categories')): ?>
 					<li class="nav-item"> <a class="nav-link" href="<?= site_url('categories') ?>">Kategori</a></li>
					<?php endif ?>
					<?php if (can('read.classes')): ?>
						<li class="nav-item"> <a class="nav-link" href="<?= site_url('classes') ?>">Kelas</a></li>
					<?php endif ?>
					<?php if (can('read.users')): ?>
						<li class="nav-item"> <a class="nav-link" href="<?= site_url('user') ?>">User</a></li>
					<?php endif ?>
					<?php if (can('read.student')): ?>
						<li class="nav-item"> <a class="nav-link" href="<?= site_url('student') ?>">Student</a></li>
					<?php endif ?>
					<?php if (can('read.discount')): ?>
						<li class="nav-item"> <a class="nav-link" href="<?= site_url('discount') ?>">Diskon</a></li>
					<?php endif ?>
 				</ul>
 			</div>
 		</li>

		<?php if (can('read.cms')): ?>
			<li class="nav-item">
				 <a class="nav-link" data-toggle="collapse" href="#ui-basic-cms" aria-expanded="false" aria-controls="ui-basic-cms">
					 <i class="icon-box menu-icon"></i>
					 <span class="menu-title">CMS</span>
					 <i class="menu-arrow"></i>
				 </a>
				 <div class="collapse" id="ui-basic-cms">
					 <ul class="nav flex-column sub-menu">
						<?php if (can('read.cms_menu')): ?>
							<li class="nav-item"> <a class="nav-link" href="<?= site_url('cms/menu') ?>">Menu</a></li>
						<?php endif ?>
						<?php if (can('read.cms_pages')): ?>
							<li class="nav-item"> <a class="nav-link" href="<?= site_url('cms/pages') ?>">Pages</a></li>
						<?php endif ?>
					 </ul>
				 </div>
			 </li>
		<?php endif ?>

		<?php if (can('read.quiz')): ?>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('quiz') ?>">
					<i class="bi bi-journal-text menu-icon"></i>
					<span class="menu-title">Quis</span>
				</a>
			</li>
		<?php endif ?>

		<?php if (can('read.certificates')): ?>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('admin/certificate_controller') ?>">
					<i class="bi bi-file-earmark-pdf menu-icon"></i>
					<span class="menu-title">Sertifikat</span>
				</a>
			</li>
		<?php endif ?>

		<?php if (
			(isset($role_name) && strtolower($role_name) == "master") || 
			(isset($role_name) && strtolower($role_name) == "superadmin") ||
			(isset($role_name) && strtolower($role_name) == "admin") ||
			$this->session->userdata('roles') == "siswa"
		): 
		?>
		<li class="nav-item">
			<a class="nav-link" href="<?= site_url('admin/notification_controller') ?>">
				<i class="bi bi-bell menu-icon"></i>
				<span class="menu-title">Notifikasi</span>
			</a>
		</li>
		<?php endif ?>

		<?php if (can('read.transactions')): ?>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('transaction') ?>">
					<i class="bi bi-currency-dollar menu-icon"></i>
					<span class="menu-title">Transaksi</span>
				</a>
			</li>
		<?php endif ?>

		<?php if (can('read.mentor_availabilities')): ?>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('available_schedule') ?>">
					<i class="bi bi-calendar-check menu-icon"></i>
					<span class="menu-title">Master Jadwal</span>
				</a>
			</li>
		<?php endif ?>

		<?php if (can('read.appoinments')): ?>
			<li class="nav-item">
				 <a class="nav-link" href="<?= site_url('appointment') ?>">
					 <i class="bi bi-calendar-check menu-icon"></i>
					 <span class="menu-title">Permohonan Meeting</span>
				 </a>
			 </li>
		<?php endif ?>

		<?php if (can('read.report')): ?>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('report') ?>">
					<i class="bi bi-journal-check menu-icon"></i>
					<span class="menu-title">Laporan</span>
				</a>
			</li>
		<?php endif ?>

		<!-- MANAGEMEN ROLES -->
		<?php if (can('read.manajemen_role')): ?>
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
						<?php endif ?>
						<?php if (can('read.permissions')): ?>
							<li class="nav-item"> <a class="nav-link" href="<?= site_url('permissions') ?>">Permissions</a></li>
						<?php endif ?>
						<?php if (can('read.user_roles')): ?>
							<li class="nav-item"> <a class="nav-link" href="<?= site_url('user-roles') ?>">User Role</a></li>
						<?php endif ?>
					 </ul>
				 </div>
			 </li>
		<?php endif ?>
		<!-- END MANAGEMEN ROLES -->

		<?php if (can('read.setting')): ?>
			<li class="nav-item">
				 <a class="nav-link" data-toggle="collapse" href="#ui-basic-setting" aria-expanded="false" aria-controls="ui-basic-setting">
					 <i class="bi bi-gear menu-icon"></i>
					 <span class="menu-title">Settings</span>
					 <i class="menu-arrow"></i>
				 </a>
				 <div class="collapse" id="ui-basic-setting">
					 <ul class="nav flex-column sub-menu">
						<?php if (can('read.setting')): ?>
							<li class="nav-item"> <a class="nav-link" href="<?= site_url('settings') ?>">Header</a></li>
						<?php endif ?>
						<?php if (can('read.setting_footer')): ?>
							<li class="nav-item"> <a class="nav-link" href="<?= site_url('settings/footer') ?>">Footer</a></li>
						<?php endif ?>
						<?php if (can('read.setting_slider')): ?>
							<li class="nav-item"> <a class="nav-link" href="<?= site_url('settings/slider') ?>">Slider</a></li>
						<?php endif ?>
					 </ul>
				 </div>
			 </li>
		<?php endif ?>

		<?php if(
			(isset($role_name) && strtolower($role_name) == "master") || 
			(isset($role_name) && strtolower($role_name) == "superadmin")): 
		?>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('log-history') ?>">
					<i class="bi bi-journal-text menu-icon"></i>
					<span class="menu-title">Log History</span>
				</a>
			</li>
			
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('chatbot') ?>">
					<i class="bi bi-chat menu-icon"></i>
					<span class="menu-title">Chatbot</span>
				</a>
			</li>
		<?php endif ?>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('chatbot/archives') ?>">
					<i class="bi bi-folder menu-icon"></i>
					<span class="menu-title">Arsip Chat</span>
				</a>
			</li>

		<?php if(
			(isset($role_name) && strtolower($role_name) == "master") || 
			(isset($role_name) && strtolower($role_name) == "superadmin") ||
			(isset($role_name) && strtolower($role_name) == "admin")
		): 
		?>
		<li class="nav-item">
			<a class="nav-link" href="<?= site_url('admin/live_chat_controller') ?>">
				<i class="bi bi-chat-left-dots menu-icon"></i>
				<span class="menu-title">Live Chat</span>
			</a>
		</li>
		<?php endif ?>
		
		<?php if (can('read.contact')): ?>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('contact') ?>">
					<i class="bi bi-person-rolodex menu-icon"></i>
					<span class="menu-title">Saran & Masukan </span>
				</a>
			</li>
		<?php endif ?>

		<?php if (can('read.profile') || $this->session->userdata('roles') == "siswa"): ?>
			<li class="nav-item mt-3">
				<a class="nav-link" href="<?= site_url('profile') ?>">
					<i class="bi bi-person menu-icon"></i>
					<span class="menu-title">Profil</span>
				</a>
			</li>
		<?php endif ?>

		<?php if (can('read.appointments') || $this->session->userdata('roles') == "siswa"): ?>
			<li class="nav-item">
				<a class="nav-link" href="<?= site_url('schedule') ?>">
					<i class="bi bi-calendar-check menu-icon"></i>
					<span class="menu-title">Penjadwalan</span>
				</a>
			</li>
		<?php endif ?>

 	</ul>
 </nav>
 <!-- partial -->
 <div class="main-panel">
 	<div class="content-wrapper">