<header>
	<style>
		#navigation li a {
			color: black !important;
		}
	</style>
	<!-- Header Start -->
	<div class="header-area header-transparent" style="background: #fafafa; background: linear-gradient(rgba(250, 250, 250));">
		<div class="main-header ">
			<div class="header-bottom  header-sticky" style="background: #fafafa; background: linear-gradient(rgba(250, 250, 250));">
				<div class="container-fluid">
					<div class="row align-items-center">
						<!-- Logo -->
						<div class="col-xl-2 col-lg-2">
							<div class="logo">
								<?php if(isset($setting->logo)) : ?>
									<img src="<?= base_url('upload/logo/'. $setting->logo) ?>" alt="Logo" width="300px">
								<?php else: ?>
									<a href="<?= site_url('/') ?>"><img src="<?= base_url('assets/frontend/') ?>img/logo.png" alt="" width="300px"></a>
								<?php endif ?>
							</div>
						</div>
						<div class="col-xl-10 col-lg-10">
							<div class="menu-wrapper d-flex align-items-center justify-content-end">
								<!-- Main-menu -->
								<div class="main-menu d-none d-lg-block">
									<nav>
										<ul id="navigation">
											<?php if ($this->session->userdata('roles') != "siswa"){ ?>
												<li class="active"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
											<?php } ?>

											<!-- menu dinamis dengan parent-child structure -->
											<?php 
												// Kelompokkan menu berdasarkan parent_id
												$parent_menus = [];
												$child_menus = [];
												
												foreach($menu as $m) {
													if(empty($m->parent_id) || $m->parent_id === NULL) {
														$parent_menus[] = $m;
													} else {
														if(!isset($child_menus[$m->parent_id])) {
															$child_menus[$m->parent_id] = [];
														}
														$child_menus[$m->parent_id][] = $m;
													}
												}
											?>

											<?php foreach($parent_menus as $m): ?>
												<?php if($m->url == 'course'): ?>
													<!-- Course menu dengan categories -->
													<li class="has-submenu">
														<a href="<?= site_url($m->url) ?>"><?= $m->name ?></a>
														<ul class="submenu">
															<li><a href="<?= site_url('course') ?>">All Class</a></li>
															<?php foreach($categories as $category): ?>
																<li><a href="<?= site_url('course?category='.$category->name) ?>"><?= $category->name ?></a></li>
															<?php endforeach ?>
														</ul>
													</li>
												<?php elseif(isset($child_menus[$m->id]) && !empty($child_menus[$m->id])): ?>
													<!-- Parent menu dengan sub menu -->
													<li class="has-submenu">
														<a href="<?= site_url($m->url) ?>"><?= $m->name ?></a>
														<ul class="submenu">
															<?php foreach($child_menus[$m->id] as $child): ?>
																<li><a href="<?= site_url($child->url) ?>"><?= $child->name ?></a></li>
															<?php endforeach ?>
														</ul>
													</li>
												<?php else: ?>
													<!-- Parent menu tanpa sub menu -->
													<li class="nav-item">
														<a href="<?= site_url($m->url) ?>" class="nav-link">
															<?= $m->name ?>
														</a>
													</li>
												<?php endif; ?>
											<?php endforeach; ?>

											<li><a href="<?= site_url('my-course') ?>">Kelas Saya</a></li>
											<li><a href="<?= site_url('my-certificates') ?>">Sertifikat Saya</a></li>
											<li><a href="<?= site_url('my-notifications') ?>">Notifikasi</a></li>
											<li><a href="<?= site_url('cart') ?>">Keranjang</a></li>
											<li><a href="#"><i class="fas fa-user pr-2"></i><?= $this->session->userdata('name') ?></a>
												<ul class="submenu">
													<li><a href="<?= site_url('profile') ?>">Profil</a></li>
													<li><a href="<?= site_url('logout_member') ?>">Logout</a></li>
												</ul>
											</li>
											<li style="margin: 0 10px;">
												<div id="google_translate_element" style="display:none;"></div>
												<select id="langSwitcher" class="form-control form-select" style="background: #F8F9FA;">
													<option value="">Pilih Bahasa</option>
													<option value="id|id">Indonesia</option>
													<option value="id|en">English</option>
													<option value="id|ja">日本語</option>
													<option value="id|fr">Français</option>
													<option value="id|de">Deutsch</option>
												</select>
											</li>
										</ul>
									</nav>
								</div>
							</div>
						</div>
						<!-- Mobile Menu -->
						<div class="col-12">
							<div class="mobile_menu d-block d-lg-none"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Header End -->
</header>