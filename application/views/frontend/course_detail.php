<main>
	<!--? slider Area Start-->
	<section class="slider-area slider-area2">
		<div class="slider-active">
			<!-- Single Slider -->
			<div class="single-slider slider-height2" style="background: linear-gradient(to right, #ff0000, #ff9900);">
				<div class="container">
					<div class="row">
						<div class="col-xl-8 col-lg-11 col-md-12">
							<div class="hero__caption hero__caption2">
								<h1 data-animation="bounceIn" data-delay="0.2s">Our courses</h1>
								<!-- breadcrumb Start-->
								<nav aria-label="breadcrumb">
									<ol class="breadcrumb">
										<li class="breadcrumb-item"><a href="index.html">Home</a></li>
										<li class="breadcrumb-item"><a href="#">Services</a></li>
									</ol>
								</nav>
								<!-- breadcrumb End -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<div class="container mb-4">
		<!-- Detail Product-->
		<div class="row no-gutters mt-4">
			<!--picture product-->
			<div class="col-12 col-md-7">
				<div class="row no-gutters w-100">
					<!--  Main picture-->
					<div class="col-12 col-lg-10 flex-lg-last border-full-1px-solid border-color-a0">
						<div class="d-flex justify-content-center align-items-center w-100 px-5">
							<?php if (isset($detail->thumbnail)) : ?>
								<img src="<?= base_url('upload/classes/'.$detail->thumbnail) ?>" class="img-fluid" id="main-image" style="max-height:600px;">
								<?php else : ?>
									<img src="<?= base_url('assets/tambahan/tidak-ada.png') ?>" class="img-fluid" id="main-image">
							<?php endif ?>
						</div>
					</div>
					<!--side picture-->
					<!-- <div class=" col-12 col-lg-2 flex-lg-first mb-md-0 mb-4" style="display:block">
						<div class="row no-gutters ">

							<div class="col-4 col-sm-3 col-lg-12 border-full-1px-solid border-color-a0 justify-content-center side-picture active"
								role="button" data-target="side-1">
								<div class="p-2 w-75">
									<img src="https://dummyimage.com/400x600/e85de8/fff" class="img-fluid ">
								</div>
							</div>

							<div class="col-4 col-sm-3 col-lg-12 border-full-1px-solid border-color-a0 justify-content-center side-picture"
								role="button" data-target="side-2">
								<div class="p-2 w-75">
									<img src="https://dummyimage.com/400x600/6e5fe6/fff" class="img-fluid ">
								</div>
							</div>
							<div class="col-4 col-sm-3 col-lg-12 border-full-1px-solid border-color-a0 justify-content-center side-picture"
								role="button" data-target="side-3">
								<div class="p-2 w-75">
									<img src="https://dummyimage.com/400x600/61e66c/fff" class="img-fluid ">
								</div>
							</div>
						</div>
					</div> -->
				</div>
			</div>
			<!-- Options Product-->
			<div class="col-12 col-md-5">
				<div class="pt-0 pr-2 pb-2 pl-1 pl-md-5">
					<!--  Judul-->
					<div
						class="mb-4 border-full-2px-solid border-top-0 border-left-0 border-right-0 border-color-inverse">
						<h1><?= $detail->title ?></h1>
					</div>
					
					<!--Price-->
					<div class="mb-5 ">
						<h6 class="text-muted font-size-08 text-uppercase ">PRICE:</h6>
						<h4><?= indo_currency($detail->price) ?></h4>
					</div>
					<!-- Size-->
					<!--Button-->
					<?php if($detail->status != 'COMING_SOON'): ?>
						<div class=" ">
							<a href="#" class="mb-1 btn py-3 px-5 bg-inverse text-color-a0 text-uppercase font-weight-bold " style="border-radius:0px; " id="add_cart_btn" data-id="<?= $detail->id ?>">Tambah Keranjang</a>
						</div>
					<?php endif ?>
				</div>
			</div>
		</div>
	</div>
	<!-- Description / Details / shipping -->
	<div class="container">
		<div class="my-5">
			<ul class="nav nav-tabs" role="tablist">
				<li class="nav-item">
					<a class="nav-link text-color-a1  active" data-toggle="tab" href="#deskripsi"
						role="tab">Description</a>
				</li>
			</ul>
			<!-- Tab panes -->
			<div class="tab-content font-size-09" style="background-color:#fafafa">
				<div class="tab-pane fade show active px-3 py-4 text-color-a2" id="deskripsi" role="tabpanel">
					<?= $detail->description ?>
				</div>
			</div>
		</div>
	</div>
</main>
	
<script>

	$(document).ready(function () {

		$('#burger').click(function () {
			$('#nava').slideToggle();
			$('#searchform').slideUp();
			$('#mega-menu').slideUp();
		});

		$('#search-click').click(function () {
			$('#mega-menu').slideUp();
			$('#nava').slideUp();
			$('#searchform').slideToggle();
		});

		$('#search-click-list').click(function () {
			$('#mega-menu').slideUp();
			$('#searchform').slideToggle();
		});

		$('#mega-menu-btn').click(function () {
			$('#searchform').slideUp();
			$('#mega-menu').slideToggle();
		});

		$('#myTab a').click(function (e) {
			e.preventDefault();
			$(this).tab('show');
		});

		$("#main-image").elevateZoom({
			scrollZoom: true
		});

		$('.side-picture').click(function () {
			var showing = $(this).find("img").attr("src");
			$('.side-picture').removeClass('active');
			$(this).addClass('active');
			$('#main-image').fadeOut(function () {
				$(this).attr('src', showing);
				$(this).fadeIn();
				$(this).elevateZoom({
					scrollZoom: true
				});
			});
		});

		$(document).on('click', '#add_cart_btn', function(e) {
			e.preventDefault();
			var classID = $(this).data('id');
			Swal.fire({
				title: 'Tambah ke Keranjang?',
				text: "Apakah Anda ingin menambahkan item ini ke keranjang?",
				icon: 'question',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Ya, tambahkan!',
				cancelButtonText: 'Batal'
			}).then((result) => {
				if (result.isConfirmed) {
					$.ajax({
						url: '<?= base_url('Transaction/add_cart') ?>',
						type: 'POST',
						data: { class_id: classID },
						dataType: 'json',
						success: function(response) {
							console.log(response);
							
							if(response.status == true) {
								Swal.fire(
									'Berhasil!',
									response.message,
									'success'
								);
							} else {
								Swal.fire(
									'Gagal!',
									response.message,
									'error'
								);
							}
						},
						error: function(xhr) {
							let msg = 'Terjadi kesalahan saat menambahkan item.';
							if(xhr.responseJSON && xhr.responseJSON.message) {
								msg = xhr.responseJSON.message;
							}
							Swal.fire(
								'Gagal!',
								msg,
								'error'
							);
						}
					});
				}
			});
		});
	});

</script>