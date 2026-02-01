 <!-- partial:partials/_sidebar.html -->
 <nav class="sidebar sidebar-offcanvas" id="sidebar">
	<?php if ($this->session->userdata('roles') != "siswa"){ ?>
 	<ul class="nav">
 		<li class="nav-item">
 			<a class="nav-link" href="<?= site_url('/') ?>">
 				<i class="icon-grid menu-icon"></i>
 				<span class="menu-title">Dashboard</span>
 			</a>
 		</li>
 		<li class="nav-item">
 			<a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
 				<i class="icon-box menu-icon"></i>
 				<span class="menu-title">Master</span>
 				<i class="menu-arrow"></i>
 			</a>
 			<div class="collapse" id="ui-basic">
 				<ul class="nav flex-column sub-menu">
 					<li class="nav-item"> <a class="nav-link" href="<?= site_url('categories') ?>">Kategori</a></li>
 					<li class="nav-item"> <a class="nav-link" href="<?= site_url('classes') ?>">Kelas</a></li>
 					<li class="nav-item"> <a class="nav-link" href="<?= site_url('user') ?>">User</a></li>
 					<li class="nav-item"> <a class="nav-link" href="<?= site_url('student') ?>">Student</a></li>
 					<li class="nav-item"> <a class="nav-link" href="<?= site_url('discount') ?>">Diskon</a></li>
 				</ul>
 			</div>
 		</li>
     <li class="nav-item">
 			<a class="nav-link" href="<?= site_url('quiz') ?>">
       <i class="bi bi-journal-text menu-icon"></i>
 				<span class="menu-title">Quis</span>
 			</a>
 		</li>
     <li class="nav-item">
 			<a class="nav-link" href="<?= site_url('transaction') ?>">
       <i class="bi bi-currency-dollar menu-icon"></i>
 				<span class="menu-title">Transaksi</span>
 			</a>
 		</li>
     <li class="nav-item">
 			<a class="nav-link" href="<?= site_url('report') ?>">
       <i class="bi bi-journal-check menu-icon"></i>
 				<span class="menu-title">Laporan</span>
 			</a>
 		</li>
 		<li class="nav-item">
 			<a class="nav-link" href="pages/documentation/documentation.html">
 				<i class="icon-paper menu-icon"></i>
 				<span class="menu-title">Documentation</span>
 			</a>
 		</li>
 	</ul>
	<?php } ?>
 </nav>
 <!-- partial -->
 <div class="main-panel">
 	<div class="content-wrapper">