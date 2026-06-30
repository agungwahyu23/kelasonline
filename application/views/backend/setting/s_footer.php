<main>
	<div class="row">
		<div class="col-12 grid-main">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title">Footer</h4>

					<form class="form-sample" method="post" action="<?= base_url('setting/footer_store') ?>">
						<div class="row mb-4">
							<?php if($this->session->flashdata('success')): ?>
								<div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
							<?php endif; ?>
							<?php if($this->session->flashdata('error')): ?>
								<div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
							<?php endif; ?>
							<div class="col-md-6">
								<label class="col-sm-12 col-form-label">Kolom Footer</label>
								<select name="col" id="col" class="form-control">
									<option value="">Pilih Kolom Footer</option>
									<option value="1">Kolom 1</option>
									<option value="2">Kolom 2</option>
									<option value="3">Kolom 3</option>
								</select>
							</div>
							<div class="col-md-6">
								<label class="col-sm-12 col-form-label">Jenis Footer</label>
								<select name="type" id="type" class="form-control">
									<option value="">Pilih Jenis</option>
									<option value="header">Header</option>
									<option value="list">List</option>
								</select>
							</div>
							<div class="col-md-6">
								<label class="col-sm-12 col-form-label">URL Website</label>
								<input type="text" name="url" value="<?= $footers->url ?? '-' ?>" class="form-control">
							</div>
							<div class="col-md-6">
								<label class="col-sm-12 col-form-label">Teks</label>
								<input type="text" name="text" value="<?= $footers->text ?? '-' ?>" class="form-control">
							</div>
						</div>
						<div class="mt-3 mb-4">
							<button type="submit" class="btn btn-primary ml-2">
								<i class="fa fa-save"></i> Simpan Footer
							</button>
						</div>
					</form>
					
					<hr>
					<h3>Data Footer</h3>
					<div class="table-responsive">
						<table class="table table-bordered" id="footer-table">
							<thead>
								<tr>
									<th>Kolom</th>
									<th>Nama Link</th>
									<th>URL (https://...)</th>
									<th style="width: 100px;">Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php if(!empty($footers)): ?>
									<?php foreach($footers as $f): ?>
										<tr>
											<td><?= $f->col ?></td>
											<td><?= $f->text ?></td>
											<td><?= $f->url ?></td>
											<td><a href="<?= base_url('setting/footer_delete/'.$f->id) ?>" class="btn btn-danger btn-sm">Hapus</a></td>
										</tr>
									<?php endforeach; ?>
								<?php endif; ?>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>