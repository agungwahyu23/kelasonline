<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('transaction/update/'.$transaction->id) ?>" enctype="multipart/form-data">
					<input type="hidden" class="form-control" name="id" value="<?= $transaction->id ?>" required/>
						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label>Kode</label>
									<input type="text" class="form-control" name="code" value="<?= $transaction->code ?>" readonly/>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label>Pengguna</label>
									<input type="text" class="form-control" name="user_id" value="<?= $transaction->name ?>" readonly/>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label>Jatuh Tempo</label>
									<input type="text" class="form-control" name="due_date" value="<?= $transaction->due_date ?>" readonly/>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label>Tanggal Pembayaran</label>
									<input type="text" class="form-control" name="payment_date" value="<?= $transaction->payment_date ?>" readonly/>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label>Metode Pembayaran</label>
									<input type="text" class="form-control" name="payment_method" value="<?= $transaction->payment_method ?>" readonly/>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label>Status</label>
									<select name="status" id="" class="form-control form-select">
										<option value="pending" <?= $transaction->status == 'pending' ? 'selected' : '' ?>>Pending</option>
										<option value="paid" <?= $transaction->status == 'paid' ? 'selected' : '' ?>>Terbayar</option>
										<option value="failed" <?= $transaction->status == 'failed' ? 'selected' : '' ?>>Gagal</option>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<label>Bukti Bayar</label>
								<div class="form-group">
									<?php if (isset($transaction->attachment)) : ?>
										<img src="<?= base_url('assets/tambahan/tidak-ada.png') ?>" alt="">
									<?php else : ?>
										<img src="<?= base_url('assets/tambahan/tidak-ada.png') ?>" alt="">
									<?php endif ?>
								</div>
							</div>
						</div>

						<hr>
						<h4>Detail Item</h4>
						<div class="table-responsive mb-4">
							<table class="table table-striped table-bordered">
								<thead>
									<tr>
										<th width="5%">No</th>
										<th>Nama Kelas</th>
										<th>Harga Kelas</th>
									</tr>
								</thead>
								<tbody>
									<?php if (isset($transaction_detail) && count($transaction_detail) > 0) : ?>
										<?php foreach ($transaction_detail as $key => $value) : ?>
											<tr>
												<td>1</td>
												<td>Kelas 1</td>
												<td>1000000</td>
											</tr>
										<?php endforeach ?>
									<?php endif ?>
								</tbody>
							</table>
						</div>

						<div class="row">
							<div class="col-lg-9 col-md-9 col-sm-6 text-right">
								<h4>Total:</h4>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-6 text-right">
								<h4><?= $transaction->amount ?? '-' ?></h4>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-9 col-md-9 col-sm-6 text-right">
								<h4>Diskon:</h4>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-6 text-right">
								<h4><?= $transaction->disc ?? '-' ?></h4>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-9 col-md-9 col-sm-6 text-right">
								<h4>Grand Total:</h4>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-6 text-right">
								<h4><?= $transaction->grand_total ?? '-' ?></h4>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-9 col-md-9 col-sm-6 text-right">
								<h4>Total Bayar:</h4>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-6 text-right">
								<h4><?= $transaction->amount_paid ?? '-' ?></h4>
							</div>
						</div>
						<button type="submit" class="btn btn-primary mr-2">Simpan</button>
						<a href="<?= site_url('transaction') ?>" class="btn btn-light">Batal</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>
