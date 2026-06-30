<main>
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
	});
</script>