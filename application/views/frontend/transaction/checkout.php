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
					<div class="card">
						<div class="card-body p-4">
							<form action="<?= site_url('transaction/checkout') ?>" method="post" enctype="multipart/form-data">
								<div class="row">
									<div class="col-lg-7">
										<div class="d-flex justify-content-between align-items-center mb-4">
											<div>
												<h2 class="mb-1">Shopping cart</h2>
											</div>
										</div>

										<?php foreach ($cart_items as $key => $value) : ?>
											<div class="card mb-3">
												<div class="card-body">
													<div class="d-flex align-items-center">
														<div class="d-flex flex-grow-1 align-items-center ml-5">
															<input type="hidden" name="class_id[]" value="<?= $value->class_id ?>">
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
															<input type="hidden" name="price[]" value="<?= $value->price ?>">
															<input type="hidden" name="qty[]" value="<?= $value->qty ?>">
															<div class="mb-0"><?= indo_currency($value->price) ?></div>
														</div>
													</div>
												</div>
											</div>
										<?php endforeach ?>
									</div>
									<div class="col-lg-5">
										<div class="card bg-primary rounded-3">
											<div class="card-body">
												<div class="d-flex justify-content-between align-items-center mb-4">
													<h2 class="mb-0 text-white">Detail Pembayaran</h2>
												</div>
												<h3 class="mb-2 text-white">Pilih Metode Bayar</h3>
												<div class="p-30 text-white">
													<div class="form-group">
														<input type="radio" class="btn-check" name="payment_type" id="QRIS" value="QRIS">
														<label class="label" for="qris">Qris</label>
													</div>
													<div class="form-group mb-4">
														<input type="radio" class="btn-check" name="payment_type" id="bank" value="bank">
														<label class="label" for="bank">Bank Transfer</label>
													</div>
													<div class="form-group mb-4" id="payment_proof" style="display: none;">
														<input type="file" name="attachment">
													</div>
													<div class="form-group mb-4">
														<div style="font-size: small;">
															*Untuk metode bayar bank transfer silahkan melakukan transfer ke rekening berikut:
															<br>BNI: 00012190 AN Tokoonline
															<br>BRI: 00121222 AN Tokoonline
														</div>
													</div>
												</div>
												<hr class="my-4">
												<div class="d-flex justify-content-between">
													<p class="mb-2 text-white">Subtotal</p>
													<input type="hidden" name="amount" value="<?= $total_after_disc ?>">
													<p class="mb-2 text-white"><?= indo_currency($total_after_disc) ?></p>
												</div>
												
												<!-- Voucher Input Section -->
												<div class="d-flex justify-content-between">
													<p class="mb-2 text-white">Kode Voucher</p>
												</div>
												<div class="d-flex justify-content-between">
													<input type="text" class="form-control" id="voucher_code" name="voucher_code" placeholder="Masukkan kode voucher" autocomplete="off" style="height:45px; margin-right: 5px;">
													
													<a href="#" class="btn-custom-primary">Apply</a>
												</div>
												<div class="d-flex justify-content-between mb-4">
													<small class="text-white-50 d-block mt-2" id="voucher_message">Sukses</small>
												</div>
												
												<!-- Voucher Discount Display -->
												<div id="voucher_discount_section" style="display: none;">
													<div class="d-flex justify-content-between mb-3">
														<p class="mb-0 text-white">Diskon Voucher</p>
														<p class="mb-0 text-white text-danger">-<?= indo_currency(0) ?></p>
														<input type="hidden" name="voucher_discount" id="voucher_discount" value="0">
													</div>
													<hr class="my-3">
												</div>

												<div class="d-flex justify-content-between mb-4">
													<p class="mb-2 text-white">Total(Incl. taxes)</p>
													<input type="hidden" name="grand_total" id="grand_total" value="<?= $final_price ?>">
													<p class="mb-2 text-white" id="grand_total_display"><?= indo_currency($final_price) ?></p>
												</div>
												<button type="submit" data-mdb-button-init data-mdb-ripple-init
													class="btn btn-info btn-block btn-lg">
													<div class="d-flex justify-content-center">
														<span class="text-white">Checkout</span>
													</div>
												</button>
											</div>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
</main>

<script>

	$(document).ready(function () {
		// Masukkan kode Anda di sini
		const radioIpaymu = document.getElementById('ipaymu');
		const radioBank = document.getElementById('bank');
		const paymentProof = document.getElementById('payment_proof');

		// Fungsi untuk mengontrol tampilan upload proof
		function togglePaymentProof() {
			if (radioBank.checked) {
				paymentProof.style.display = 'block';
			} else {
				paymentProof.style.display = 'none';
			}
		}

		radioIpaymu.addEventListener('change', togglePaymentProof);
		radioBank.addEventListener('change', togglePaymentProof);

		// ========== VOUCHER HANDLING ==========
		const subtotal = <?= $total_after_disc ?>;
		const initialTotal = <?= $final_price ?>;

		$('#apply_voucher_btn').on('click', function() {
			const voucherCode = $('#voucher_code').val().trim();
			const messageEl = $('#voucher_message');

			if (!voucherCode) {
				messageEl.text('Silakan masukkan kode voucher').addClass('text-danger').removeClass('text-success');
				return;
			}

			// Loading state
			$(this).prop('disabled', true).text('Validating...');

			// AJAX validation
			$.ajax({
				url: '<?= site_url('transaction/validate_voucher') ?>',
				type: 'POST',
				data: {
					voucher_code: voucherCode,
					subtotal: subtotal
				},
				dataType: 'json',
				success: function(response) {
					if (response.status === 'success') {
						// Voucher valid
						messageEl.text(response.message).removeClass('text-danger').addClass('text-success');
						
						// Update diskon
						const discount = response.discount;
						const newTotal = subtotal - discount;

						// Tampilkan diskon
						$('#voucher_discount_section').show();
						$('#voucher_discount').val(discount);
						
						// Update display
						$('#voucher_discount_section .text-danger').text('-' + formatCurrency(discount));
						$('#grand_total').val(newTotal);
						$('#grand_total_display').text(formatCurrency(newTotal));

						// Disable input dan button
						$('#voucher_code').prop('disabled', true);
						$('#apply_voucher_btn').prop('disabled', true).text('Applied ✓');

					} else {
						// Voucher invalid
						messageEl.text(response.message).addClass('text-danger').removeClass('text-success');
						$('#voucher_discount_section').hide();
						$('#voucher_discount').val(0);
					}
				},
				error: function() {
					messageEl.text('Terjadi kesalahan, silakan coba lagi').addClass('text-danger').removeClass('text-success');
				},
				complete: function() {
					$('#apply_voucher_btn').prop('disabled', false).text('Apply');
				}
			});
		});

		// Allow Enter key to apply voucher
		$('#voucher_code').on('keypress', function(e) {
			if (e.which === 13) {
				e.preventDefault();
				$('#apply_voucher_btn').click();
			}
		});

		// Format currency helper
		function formatCurrency(amount) {
			return new Intl.NumberFormat('id-ID', {
				style: 'currency',
				currency: 'IDR',
				minimumFractionDigits: 0
			}).format(amount);
		}
	});
</script>