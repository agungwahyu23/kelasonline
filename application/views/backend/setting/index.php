<main>
	<div class="row">
		<div class="col-12 grid-main">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title">Header Website</h4>
					<form class="form-sample" method="post" action="<?= base_url('setting/header_store') ?>" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Judul Website</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="title" value="<?= $setting->title ?? null ?>"/>
									</div>
								</div>
                            </div>
                            <div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Deskripsi Website</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="description" value="<?= $setting->description ?? null ?>"/>
									</div>
								</div>
                            </div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Link Facebook</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="facebook" value="<?= $setting->facebook ?? null ?>"/>
									</div>
								</div>
                            </div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Link Instagram</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="instagram" value="<?= $setting->instagram ?? null ?>"/>
									</div>
								</div>
                            </div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Phone</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="phone" value="<?= $setting->phone ?? null ?>"/>
									</div>
								</div>
                            </div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Email</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="email" value="<?= $setting->email ?? null ?>"/>
									</div>
								</div>
                            </div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Upload Logo</label>
									<div class="col-sm-12">
										<input type="file" class="form-control" name="logo" value="<?= $setting->logo ?? null ?>"/>
									</div>
								</div>
                            </div>
							<div class="col-md-6">
								<div class="form-group">
									preview logo : 
									<?php if($setting->logo != null): ?>
										<img src="<?= base_url('upload/logo/'.$setting->logo) ?>" alt="" width="100px">
									<?php else: ?>
										<img src="<?= base_url('upload/logo/no-image.png') ?>" alt="" width="100px">
									<?php endif; ?>
								</div>
                            </div>
							<div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Aktifkan Slider</label>
									<div class="col-sm-12">
										<select name="slider" id="slider" class="form-control">
											<option value="1" <?= $setting->slider == 1 ? 'selected' : '' ?>>Aktif</option>
											<option value="0" <?= $setting->slider == 0 ? 'selected' : '' ?>>Tidak Aktif</option>
										</select>
									</div>
								</div>
                            </div>
						</div>
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<div class="row mt-3">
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

	<!-- Slider -->
	<div class="row mt-3">
		<div class="col-12 grid-main">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title">Slider</h4>
					<?php if($this->session->flashdata('success_slider')): ?>
						<div class="alert alert-success"><?= $this->session->flashdata('success_slider') ?></div>
					<?php endif; ?>
					<?php if($this->session->flashdata('error_slider')): ?>
						<div class="alert alert-danger"><?= $this->session->flashdata('error_slider') ?></div>
					<?php endif; ?>
					<form class="form-sample" method="post" action="<?= base_url('setting/slider_store') ?>" enctype="multipart/form-data">
						<div class="row mb-4">
							<div class="col-md-6">
								<label class="col-sm-12 col-form-label">Upload Gambar Slider</label>
								<div class="d-flex align-items-center">
									<input type="file" name="slider" id="slider-input" class="form-control mr-3" accept="image/*">
									<div id="slider-preview">
										<img id="preview-img" src="#" alt="Preview" width="100px" style="display: none; border-radius: 5px;">
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<label class="col-sm-12 col-form-label">Urutan</label>
								<div class="d-flex align-items-center">
									<input type="number" name="sort" id="sort" class="form-control mr-3">
								</div>
							</div>
						</div>
						<div class="mb-4">
							<button type="submit" class="btn btn-primary">
								<i class="fa fa-save"></i> Simpan Slider
							</button>
						</div>
					</form>

					<hr>
					<h4 class="card-title">Data Slider</h4>
					<div class="table-responsive">
						<table class="table table-bordered">
							<thead>
								<tr>
									<th>Preview Gambar</th>
									<th style="width: 100px;">Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php if(!empty($sliders)): ?>
									<?php foreach($sliders as $s): ?>
										<tr>
											<td>
												<img src="<?= base_url('upload/slider/'.$s->name) ?>" alt="Slider" style="width: 100px; height: auto; border-radius: 5px;">
											</td>
											<td><?= $s->sort ?></td>
											<td>
												<button type="button" class="btn btn-danger btn-sm btn-delete-slider" data-id="<?= $s->id ?>">
													<i class="fa fa-trash"></i> Hapus
												</button>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="2" class="text-center">Data slider kosong</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Slider -->
</main>


<script>
	$(document).ready(function() {
		// Preview Slider
		$('#slider-input').change(function() {
			const file = this.files[0];
			if (file) {
				let reader = new FileReader();
				reader.onload = function(event) {
					$('#preview-img').attr('src', event.target.result).show();
				}
				reader.readAsDataURL(file);
			}
		});

		// SweetAlert Delete Slider
		$('.btn-delete-slider').click(function() {
			const id = $(this).data('id');
			Swal.fire({
				title: 'Hapus Slider?',
				text: "Data yang dihapus tidak dapat dikembalikan!",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Ya, Hapus!',
				cancelButtonText: 'Batal'
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href = "<?= base_url('setting/delete_slider/') ?>" + id;
				}
			})
		});

		// Apply same swal to footer delete for consistency if needed, 
		// but the user only asked for slider. 
		// Actually, I'll add it to the existing footer delete link as well if it's there.
	});
</script>