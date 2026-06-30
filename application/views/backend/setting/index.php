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

							<div class="col-md-12">
								<div class="form-group">
									<div class="col-sm-12 col-form-label">Deskripsi Syarat & Ketentuan</div>
									<div class="col-sm-12">
										<textarea class="form-control" id="syarat_ketentuan" name="syarat_ketentuan"><?= $setting->syarat_ketentuan ?></textarea>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<div class="col-sm-12 col-form-label">Deskripsi Kebijakan Privasi</div>
									<div class="col-sm-12">
										<textarea class="form-control" id="privacy_policy" name="privacy_policy"><?= $setting->privacy_policy ?></textarea>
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
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/4.9.2/tinymce.min.js" referrerpolicy="origin"></script>
<script src="https://cdn.jsdelivr.net/npm/@tinymce/tinymce-jquery@1/dist/tinymce-jquery.min.js"></script>
<script>
	var config = {
		height: 300,
		menubar: false,
		content_style: "body { color: #000; } a { color: #000; }",
		plugins: [
			'advlist', 'anchor', 'autolink', 'autosave',
			'charmap', 'code', 'codesample', 'directionality', 'emoticons', 'fullscreen', 'help', 'image', 'importcss',
			'insertdatetime', 'link', 'lists', 'media', 'nonbreaking',
			'pagebreak', 'preview', 'save', 'searchreplace', 'table',
			'visualblocks', 'visualchars', 'wordcount'
		],
		toolbar: 'undo redo | accordion accordionremove | ' +
			'importword exportword | math | ' +
			'blocks fontfamily fontsize | bold italic underline strikethrough | ' +
			'align numlist bullist | link image | table media | ' +
			'lineheight outdent indent | forecolor backcolor removeformat | ' +
			'charmap emoticons | code fullscreen preview | save print | ' +
			'pagebreak anchor codesample | ltr rtl',
		menubar: 'file edit view insert format tools table help'
	}

	$('textarea#syarat_ketentuan').tinymce(config);
	$('textarea#privacy_policy').tinymce(config);
</script>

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