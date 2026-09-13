<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('schedule/store') ?>" enctype="multipart/form-data">
						<div class="row">
							<?php if ($this->session->userdata('roles') != "siswa"){ ?>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Pilih Pengguna</label>
									<div class="col-sm-12">
										<select name="user_id" class="form-control form-select">
											<?php foreach ($student as $key => $st) : ?>
												<option value="<?= $st->id ?>"><?= $st->name ?></option>
											<?php endforeach ?>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Status</label>
									<div class="col-sm-12">
										<select name="status" class="form-control form-select">
											<option value="MENUNGGU">Menunggu</option>
											<option value="DISETUJUI">Disetujui</option>
											<option value="DITOLAK">Ditolak</option>
										</select>
									</div>
								</div>
							</div>
							<?php } ?>
							<div class="col-md-12 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Pilih Kelas</label>
									<div class="col-sm-12">
										<select id="class_id" name="class_id" class="form-control form-select">
											<option value="">Pilih Kelas</option>
											<?php foreach ($classes as $key => $class) : ?>
												<option value="<?= $class->id ?>"><?= ucwords($class->title) ?></option>
											<?php endforeach ?>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-12 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Pilih Jadwal</label>
									<div class="col-sm-12">
										<select id="availability_id" name="availability_id" class="form-control form-select">
											<option value="">Pilih Jadwal</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-12 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Title</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="title" value="<?= $schedule->title ?? '' ?>"/>
									</div>
								</div>
							</div>
							<?php if ($this->session->userdata('roles') != "siswa"){ ?>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Url Zoom</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="url_zoom" value="<?= $schedule->url_zoom ?? '' ?>"/>
									</div>
								</div>
							</div>
							<?php } ?>
							<div class="col-md-12 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Keterangan</label>
									<div class="col-sm-12">
										<textarea name="description" rows="10" class="form-control" id=""></textarea>
									</div>
								</div>
							</div>
							<div class="col-md-12 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Kartu Identitas (Maksimal 2MB)</label>
									<div class="col-sm-12">
										<input type="file" class="form-control" name="attachment" accept=".pdf,.jpg,.jpeg,.png" id="attachment_file"/>
										<small class="text-muted">Format: PDF, JPG, JPEG, PNG. Maksimal ukuran: 2MB</small>
									</div>
								</div>
							</div>
						</div>
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                        <a href="<?= site_url('schedule') ?>" class="btn btn-light">Batal</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
	const classSelect = document.getElementById('class_id');
	const availabilitySelect = document.getElementById('availability_id');

	classSelect.addEventListener('change', function() {
		const classId = this.value;

		if (!classId) {
			availabilitySelect.innerHTML = '<option value="">Pilih Jadwal</option>';
			return;
		}

		// Show loading state
		availabilitySelect.innerHTML = '<option value="">Memuat jadwal...</option>';
		availabilitySelect.disabled = true;

		// Send AJAX request
		fetch('<?= base_url('schedule/get_availabilities_by_class') ?>', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/x-www-form-urlencoded',
			},
			body: 'class_id=' + encodeURIComponent(classId)
		})
		.then(response => response.json())
		.then(data => {
			if (data.status === 'success') {
				availabilitySelect.innerHTML = data.options;
				availabilitySelect.disabled = false;
			} else {
				availabilitySelect.innerHTML = '<option value="">Error: ' + data.message + '</option>';
				availabilitySelect.disabled = false;
			}
		})
		.catch(error => {
			console.error('Error:', error);
			availabilitySelect.innerHTML = '<option value="">Error loading schedules</option>';
			availabilitySelect.disabled = false;
		});
	});

	// Validasi ukuran file
	const attachmentFile = document.getElementById('attachment_file');
	const maxSize = 2 * 1024 * 1024; // 2MB in bytes

	attachmentFile.addEventListener('change', function() {
		if (this.files.length > 0) {
			const file = this.files[0];
			const fileSize = file.size;

			if (fileSize > maxSize) {
				alert('Ukuran file maksimal 2MB. File Anda: ' + (fileSize / (1024 * 1024)).toFixed(2) + 'MB');
				this.value = '';
				return false;
			}

			const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
			const fileExtension = file.name.split('.').pop().toLowerCase();
			
			if (!allowedExtensions.includes(fileExtension)) {
				alert('Format file harus: PDF, JPG, JPEG, atau PNG');
				this.value = '';
				return false;
			}
		}
	});
});
</script>