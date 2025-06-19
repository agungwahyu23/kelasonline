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
								<h1 data-animation="bounceIn" data-delay="0.2s">Keranjang Belanja</h1>
								<!-- breadcrumb Start-->
								<nav aria-label="breadcrumb">
									<ol class="breadcrumb">
										<li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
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
	<div class="container mb-4">
		<!--Cart Section-->
		<section class="mt-5">
			<div class="container">
				<div class="cart">
					<div class="table-responsive">
						<table class="table">
							<thead class="thead-dark">
								<tr>
									<th scope="col" class="text-white"></th>
									<th scope="col" class="text-white">Product</th>
									<th scope="col" class="text-white">Price</th>
									<th scope="col" class="text-white">Quantity</th>
									<th scope="col" class="text-white">Total</th>
								</tr>
							</thead>
							<tbody>
                                <?php foreach ($cart as $key => $value) : ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="cart_item[]" value="<?= $value->id ?>">
                                        </td>
                                        <td>
                                            <div class="main">
                                                <div class="d-flex">
                                                    <!--W=145 H=98--> <img src="images/cart-1.jpg" alt="">
                                                </div>
                                                <div class="des">
                                                    <p><?= $value->class_title ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= indo_currency($value->price) ?></td>
                                        <td><?= $value->qty ?></td>
                                        <td><?= indo_currency($value->price * $value->qty) ?></td>
                                    </tr>
                                <?php endforeach ?>
							</tbody>
						</table>
					</div>
				</div>
                <div class="text-right">
                    <button type="button" class="btn btn-primary" onclick="window.location.href='<?= site_url('checkout') ?>'">Checkout</button>
                </div>
			</div>
		</section>
	</div>
</main>