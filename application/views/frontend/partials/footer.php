<footer>
	<style>
		.footer-area, .footer-area h4, .footer-area p, .footer-area a{
			text-align: center!important;
		}
	</style>
	<div class="footer-wrappper footer-bg" style="background: #4d0904;">
		<!-- Footer Start-->
		<div class="footer-area footer-padding">
			<div class="container">
				<div class="row justify-content-between">
					<div class="col-xl-4 col-lg-5 col-md-4 col-sm-6">
						<div class="single-footer-caption mb-50">
							<div class="single-footer-caption mb-30">
								<!-- logo -->
								<div class="footer-logo mb-25">
									<a href="<?= site_url('/') ?>"><img src="<?= base_url('upload/logo/'. $setting->logo) ?>" alt="" width="50px"></a>
								</div>
								<div class="footer-tittle">
									<div class="footer-pera">
										<p><?= $setting->description ?? '' ?></p>
									</div>
								</div>
								<!-- social -->
								<div class="footer-social">
									<a href="<?= $setting->facebook ?? '' ?>"><i class="fab fa-facebook-f"></i></a>
									<a href="<?= $setting->instagram ?? '' ?>"><i class="fab fa-instagram"></i></a>
									<a href="<?= $setting->twitter ?? '' ?>"><i class="fab fa-twitter"></i></a>
									<a href="<?= $setting->phone ?? '' ?>"><i class="fab fa-whatsapp"></i></a>
									<a href="mailto:<?= $setting->email ?? '' ?>"><i class="fa fa-envelope"></i></a>
								</div>
							</div>
						</div>
					</div>
					
					<?php
					$all_footers = $this->db->order_by('col', 'ASC')->get('setting_footer')->result();
					$grouped_footers = [];
					foreach ($all_footers as $f) {
						$grouped_footers[$f->col][] = $f;
					}

					foreach ($grouped_footers as $col => $items):
						$header = null;
						$lists = [];
						foreach ($items as $item) {
							if ($item->type == 'header') {
								$header = $item;
							} else {
								$lists[] = $item;
							}
						}
					?>
					<div class="col-xl-2 col-lg-4 col-md-4 col-sm-5">
						<div class="single-footer-caption mb-50">
							<div class="footer-tittle">
								<h4><?= $header ? $header->text : '' ?></h4>
								<ul>
									<?php foreach($lists as $l): ?>
										<li><a href="<?= $l->url ?>"><?= $l->text ?></a></li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					</div>
					<?php endforeach; ?>

					<!-- <div class="col-xl-2 col-lg-4 col-md-4 col-sm-5">
						<div class="single-footer-caption mb-50">
							<div class="footer-tittle">
								<h4>Our solutions</h4>
								<ul>
									<li><a href="#">Design & creatives</a></li>
									<li><a href="#">Telecommunication</a></li>
									<li><a href="#">Programing</a></li>
									<li><a href="#">Architecture</a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-xl-2 col-lg-4 col-md-4 col-sm-6">
						<div class="single-footer-caption mb-50">
							<div class="footer-tittle">
								<h4>Contact</h4>
								<ul>
									<li><a href="#">Phone: 021-123456</a></li>
									<li><a href="#">Email: help@gmail.com</a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-xl-2 col-lg-4 col-md-4 col-sm-6">
						<div class="single-footer-caption mb-50">
							<div class="footer-tittle">
								<h4>Usefull Link</h4>
								<ul>
									<li><a href="<?= site_url('/') ?>">Home</a></li>
									<li><a href="<?= site_url('about') ?>">About Us</a></li>
									<li><a href="#">Katalog Kelas</a></li>
								</ul>
							</div>
						</div>
					</div> -->
				</div>
			</div>
		</div>
		<!-- footer-bottom area -->
		<div class="footer-bottom-area">
			<div class="container">
				<div class="footer-border">
					<div class="row d-flex align-items-center">
						<div class="col-xl-12 ">
							<div class="footer-copy-right text-center">
								<p>
									<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
									Copyright &copy;<script>
										document.write(new Date().getFullYear());
									</script> All rights reserved 
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Footer End-->
	</div>
</footer>

<!-- Scroll Up -->
<?php $this->load->view('frontend/partials/widget'); ?>

<div id="back-top" >
    <a title="Go to Top" href="#"> <i class="fas fa-level-up-alt"></i></a>
</div>