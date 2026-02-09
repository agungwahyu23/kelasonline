<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('discount/update/'.$discount->id) ?>">
						<div class="row">
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Nama Diskon</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="title" value="<?= $discount->title ?? '' ?>"/>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Kode</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="code" value="<?= $discount->code ?? '' ?>"/>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Tipe</label>
									<div class="col-sm-12">
										<select name="type" class="form-control form-select">
											<option value="nominal" <?= $discount->type == 'nominal' ? 'selected' : '' ?>>Nominal</option>
											<option value="persen" <?= $discount->type == 'persen' ? 'selected' : '' ?>>Persen</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Niai Diskon</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="disc_value" value="<?= $discount->disc_value ?? '' ?>"/>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Berlaku Mulai</label>
									<div class="col-sm-12">
										<input type="date" class="form-control" name="date_start" value="<?= $discount->date_start ?? '' ?>"/>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Berlaku Sampai</label>
									<div class="col-sm-12">
										<input type="date" class="form-control" name="date_end" value="<?= $discount->date_end ?? '' ?>"/>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Status</label>
									<div class="col-sm-12">
										<select name="status" class="form-control form-select">
											<option value="active" <?= $discount->status == 'active' ? 'selected' : '' ?>>Active</option>
											<option value="nonactive" <?= $discount->status == 'nonactive' ? 'selected' : '' ?>>Nonactive</option>
										</select>
									</div>
								</div>
							</div>
						</div>
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                        <a href="<?= site_url('discount') ?>" class="btn btn-light">Batal</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>