<main>
	<!--? slider Area Start-->
	<section class="slider-area slider-area2">
		<div class="slider-active">
			<!-- Single Slider -->
			<div class="single-slider slider-height2">
				<div class="container">
					<div class="row">
						<div class="col-xl-8 col-lg-11 col-md-12">
							<div class="hero__caption hero__caption2">
								<h1 data-animation="bounceIn" data-delay="0.2s">Keranjang</h1>
								<!-- breadcrumb Start-->
								<nav aria-label="breadcrumb">
									<ol class="breadcrumb">
										<li class="breadcrumb-item"><a href="index.html">Home</a></li>
										<li class="breadcrumb-item"><a href="#">Cart</a></li>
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
	<div class="container mb-4 py-5 h-100">
		<section class="h-100 h-custom" style="background-color: #eee;">
			<div class="row d-flex justify-content-center align-items-center h-100">
				<div class="col">
					<form action="<?= site_url('transaction/process_to_checkout') ?>" method="post">
						<div class="card">
							<div class="card-body p-4">
								<div class="row">
									<div class="col-lg-12">
										<div class="d-flex justify-content-between align-items-center mb-4">
											<div>
												<h2 class="mb-1">Shopping cart</h2>
											</div>
										</div>
	
										<div class="card mb-3" style="border: none;">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div style="width: 40px;">#</div>
	
													<div class="d-flex flex-grow-1 align-items-center ml-5">
														<div>Gambar</div>
														<div class="ms-3 ml-5">
															<div>Keterangan</div>
														</div>
													</div>
													<div style="width: 200px;" class="text-end">
														<div class="mb-0">Harga</div>
													</div>
													<div style="width: 40px;" class="text-end">
														Aksi
													</div>
												</div>
											</div>
										</div>
										<?php foreach ($cart as $key => $value) : ?>
											<div class="card mb-3">
												<div class="card-body">
													<div class="d-flex align-items-center">
														<div style="width: 40px;">
															<input type="checkbox" name="cart_id[]" value="<?= $value->id ?>">
														</div>
														<div class="d-flex flex-grow-1 align-items-center ml-5">
															<div>
																<?php if (isset($value->thumbnail)) : ?>
																	<img src="<?= base_url('upload/classes/'.$value->thumbnail) ?>" class="img-fluid rounded-3" alt="Shopping item" style="width: 65px;">
																<?php else : ?>
																	<img src="<?= base_url('assets/tambahan/tidak-ada.png') ?>" class="img-fluid rounded-3"
																		alt="Shopping item" style="width: 65px;">
																<?php endif ?>
															</div>
															<div class="ms-3 ml-5">
																<div><?= $value->class_title ?></div>
															</div>
														</div>
														<div style="width: 200px;" class="text-end">
															<div class="mb-0"><?= $value->price ?></div>
														</div>
														<div style="width: 40px;" class="text-end">
															<a href="<?= base_url('Transaction/delete_cart/'.$value->id) ?>" style="color: #cecece;" id="delete_cart_btn" data-id="<?= $value->id ?>">
																<i class="fas fa-trash-alt"></i>
															</a>
														</div>
													</div>
												</div>
											</div>
										<?php endforeach ?>
									</div>
								</div>
								<div class="row">
									<div class="col d-flex justify-content-end">
										<button class="btn btn-success" type="submit">Proses</button>
									</div>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</section>
	</div>
</main>

<script>
$(document).ready(function() {
	$(document).on('click', '#delete_cart_btn', function(e) {
		e.preventDefault();
		var cartId = $(this).data('id');
		var $card = $(this).closest('.card.mb-3');
		Swal.fire({
			title: 'Apakah Anda yakin?',
			text: "Item akan dihapus dari keranjang.",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Ya, hapus!',
			cancelButtonText: 'Batal'
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					url: '<?= base_url('Transaction/delete_cart/') ?>' + cartId,
					type: 'GET',
					success: function(response) {
						console.log(response);
						
						Swal.fire(
							'Dihapus!',
							'Item berhasil dihapus dari keranjang.',
							'success'
						);
						$card.remove();
					},
					error: function() {
						Swal.fire(
							'Gagal!',
							'Terjadi kesalahan saat menghapus item.',
							'error'
						);
					}
				});
			}
		});
	});
});
</script>