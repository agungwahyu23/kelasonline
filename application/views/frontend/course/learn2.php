<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
	<div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
		<a class="navbar-brand brand-logo mr-5" href="index.html">
			<h2>Aksara Edu</h2>
			</a>
		<a class="navbar-brand brand-logo-mini" href="index.html">
			<img src="<?= base_url('assets/backend/') ?>images/logo-mini.svg" alt="logo" />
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
			<li class="nav-item dropdown">
				<a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#"
					data-toggle="dropdown">
					<i class="icon-bell mx-0"></i>
					<span class="count"></span>
				</a>
				<div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
					aria-labelledby="notificationDropdown">
					<p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p>
					<a class="dropdown-item preview-item">
						<div class="preview-thumbnail">
							<div class="preview-icon bg-success">
								<i class="ti-info-alt mx-0"></i>
							</div>
						</div>
						<div class="preview-item-content">
							<h6 class="preview-subject font-weight-normal">Application Error</h6>
							<p class="font-weight-light small-text mb-0 text-muted">
								Just now
							</p>
						</div>
					</a>
					<a class="dropdown-item preview-item">
						<div class="preview-thumbnail">
							<div class="preview-icon bg-warning">
								<i class="ti-settings mx-0"></i>
							</div>
						</div>
						<div class="preview-item-content">
							<h6 class="preview-subject font-weight-normal">Settings</h6>
							<p class="font-weight-light small-text mb-0 text-muted">
								Private message
							</p>
						</div>
					</a>
					<a class="dropdown-item preview-item">
						<div class="preview-thumbnail">
							<div class="preview-icon bg-info">
								<i class="ti-user mx-0"></i>
							</div>
						</div>
						<div class="preview-item-content">
							<h6 class="preview-subject font-weight-normal">New user registration</h6>
							<p class="font-weight-light small-text mb-0 text-muted">
								2 days ago
							</p>
						</div>
					</a>
				</div>
			</li>
			<li class="nav-item nav-profile dropdown">
				<a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
					<img src="<?= base_url('assets/backend/') ?>images/faces/face28.jpg" alt="profile" />
				</a>
				<div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
					<a class="dropdown-item">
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
<main>
	<div class="row">
		<div class="col-md-12 grid-margin">
            <div class="row">
                <div class="col">
                    <a href="<?= site_url('my-course') ?>" class="btn btn-primary mb-3">Kembali</a>
                </div>
            </div>
			<div class="row">
				<div class="col-12 col-xl-8 mb-4 mb-xl-0">
                    <h2><?= $current_video['title']; ?></h2>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
        <div class="col-md-12 grid-margin stretch-card">
			<?php
                // contoh konversi
                $youtube_url = $current_video['video_url']; // ex: https://www.youtube.com/watch?v=Xgmd06Gnkjc
                $youtube_id  = null;

                if (preg_match('/v=([^&]+)/', $youtube_url, $matches)) {
                    $youtube_id = $matches[1];
                }

                $embed_url = "https://www.youtube.com/embed/" . $youtube_id;
            ?>
            <iframe 
                width="100%" 
                height="500" 
                src="<?= $embed_url ?>?autoplay=1&rel=0" 
                title="YouTube video player" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
            </iframe>
		</div>
	</div>
    <div class="row">
        <div class="col">
            <div class="mt-3 text-right">
            <a href="<?= site_url("course/complete/{$class_id}/{$section_id}/{$video_id}") ?>"  class="btn btn-primary">
                Complete & Next
            </a>
        </div>

        </div>
    </div>
</main>