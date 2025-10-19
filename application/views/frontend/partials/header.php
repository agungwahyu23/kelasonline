<header>
	<!-- Header Start -->
	<div class="header-area header-transparent" style="background: #9b2a2a;
background: linear-gradient(90deg, rgba(155, 42, 42, 1) 0%, rgba(237, 83, 83, 1) 100%);">
		<div class="main-header ">
			<div class="header-bottom  header-sticky" style="background: #9b2a2a;
background: linear-gradient(90deg, rgba(155, 42, 42, 1) 0%, rgba(237, 83, 83, 1) 100%);">
				<div class="container-fluid">
					<div class="row align-items-center">
						<!-- Logo -->
						<div class="col-xl-2 col-lg-2">
							<div class="logo">
								<a href="<?= site_url('/') ?>"><img src="<?= base_url('assets/frontend/') ?>img/logo.png" alt="" width="50px"></a>
							</div>
						</div>
						<div class="col-xl-10 col-lg-10">
							<div class="menu-wrapper d-flex align-items-center justify-content-end">
								<!-- Main-menu -->
								<div class="main-menu d-none d-lg-block">
									<nav>
										<ul id="navigation">
											<li><a href="<?= site_url('course') ?>">Flash Sale</a></li>
											<li class="active"><a href="<?= site_url('/') ?>">Home</a></li>
											<li><a href="<?= site_url('course') ?>">Kelas</a></li>
											<li><a href="about.html">Tentang Kami</a></li>
											<li><a href="contact.html">Kontak</a></li>
											<!-- Button -->
											<li class="button-header margin-left "><a href="<?= base_url('register') ?>" class="btn">Sign Up</a></li>
											<li class="button-header"><a href="<?= base_url('login') ?>" class="btn btn3">Log in</a>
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