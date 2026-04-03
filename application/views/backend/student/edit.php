<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('student/update') ?>" enctype="multipart/form-data">
					<input type="hidden" class="form-control" name="id" value="<?= $student->id ?>" required/>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Nama Lengkap*</label>
									<input type="text" class="form-control" name="name" value="<?= $student->name ?>" required/>
								</div>
								<div class="form-group">
									<label>Telepon*</label>
									<input type="text" class="form-control" name="phone" value="<?= $student->phone ?>" required/>
								</div>
								<div class="form-group">
									<label>Tempat Lahir</label>
									<input type="text" class="form-control" name="place_of_birth" value="<?= $student->place_of_birth ?>"/>
								</div>
								<div class="form-group">
									<label>Tanggal Lahir</label>
									<input type="date" class="form-control" name="date_of_birth" value="<?= $student->date_of_birth ?>"/>
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Email*</label>
									<input type="email" class="form-control" name="email" value="<?= $student->email ?>" required/>
								</div>
								<div class="form-group">
									<label>Jenis Kelamin</label>
									<select name="gender" id="gender" class="form-control form-select">
										<option value="male" <?= $student->gender == 'male' ? 'selected' : '' ?>>Laki-laki</option>
										<option value="female" <?= $student->gender == 'female' ? 'selected' : '' ?>>Perempuan</option>
									</select>
								</div>
								<div class="form-group">
									<label>Pekerjaan</label>
									<input type="text" class="form-control" name="job" value="<?= $student->job ?>"/>
								</div>
								<div class="form-group">
									<label>Unggah KTP</label>
									<input type="file" class="form-control" name="ktp"/>
									<small>Kosongkan jika tidak diperbarui</small>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label>Alamat</label>
									<textarea name="address" id="address" class="form-control"><?= $student->address ?></textarea>
								</div>
							</div>
						</div>
						<button type="submit" class="btn btn-primary mr-2">Simpan</button>
						<a href="<?= site_url('student') ?>" class="btn btn-light">Batal</a>
					</form>
				</div>
			</div>

			<hr>
			<div class="card">
				<div class="card-body">
					<h3 class="card-title">Data Kelas</h3>
					<table class="expandable-table" style="width:100%">
						<thead>
							<tr>
								<th>Nama Kelas</th>
								<th>Status</th>
								<th>Aksi</th>
							</tr>
							<?php foreach ($user_classes as $key => $uc) :?>
								<tr>
									<td><?= $uc->title ?></td>
									<td><?= $uc->status ?></td>
									<td>
										<a href="#" class="btn btn-primary btn-sm btn-progress" data-id="<?= $uc->user_id ?>" data-class="<?= $uc->class_id ?>">Detail</button>
									</td>
								</tr>
							<?php endforeach ?>
							
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</main>

<!-- Progress modal -->
<div class="modal fade" id="progressModal" tabindex="-1" aria-labelledby="progressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="progressModalLabel">Daftar Progress Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered" id="progressTable">
                    <thead>
                        <tr>
                            <th>Section</th>
                            <th>Materi / Kuis</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
	// button progress - show student progress modal
    $(document).on("click", ".btn-progress", function() {
        var studentId = $(this).attr('data-id');
        var classId   = $(this).attr('data-class');
        // request progress list via AJAX
        $.ajax({
            url: "<?php echo site_url('schedule/progress') ?>",
            type: 'POST',
            dataType: 'json',
            data: { student_id: studentId, class_id: classId },
            success: function(resp) {
                if (resp.status === 'success') {
                    var rows = '';
                    $.each(resp.data, function(i, rec) {
                        var status = rec.status ? rec.status : 'not_started';
                        var contentType = rec.content_type ? rec.content_type : 'video';
                        
                        // Tentukan icon & badge class berdasarkan tipe konten
                        var icon = '';
                        var badgeClass = 'secondary';
                        var label = '';
                        
                        if (contentType === 'video') {
                            icon = '<i class="mdi mdi-play-circle-outline mr-1"></i>';
                            if (status === 'complete' || status === 'completed') {
                                badgeClass = 'success';
                                label = 'Selesai';
                            } else if (status === 'in_progress') {
                                badgeClass = 'warning';
                                label = 'Sedang Berlangsung';
                            } else {
                                badgeClass = 'secondary';
                                label = 'Belum Dimulai';
                            }
                        } else if (contentType === 'quiz') {
                            icon = '<i class="mdi mdi-clipboard-text-outline mr-1"></i>';
                            if (status === 'complete' || status === 'completed') {
                                badgeClass = 'success';
                                // Tampilkan score jika ada
                                var scoreText = '';
                                if (rec.quiz_score !== null && rec.quiz_max_score !== null) {
                                    scoreText = ' (' + Math.round(rec.quiz_score) + '/' + Math.round(rec.quiz_max_score) + ')';
                                } else if (rec.quiz_percentage !== null) {
                                    scoreText = ' (' + Math.round(rec.quiz_percentage) + '%)';
                                }
                                label = 'Selesai' + scoreText;
                            } else if (status === 'in_progress') {
                                badgeClass = 'warning';
                                label = 'Sedang Berlangsung';
                            } else {
                                badgeClass = 'secondary';
                                label = 'Belum Dikerjakan';
                            }
                        }
                        
                        rows += '<tr>' +
                                '<td>' + icon + rec.section_title + '</td>' +
                                '<td>' + rec.content_title + '</td>' +
                                '<td><span class="badge bg-' + badgeClass + '">' + label + '</span></td>' +
                                '</tr>';
                    });
                    $('#progressTable tbody').html(rows);
                    $('#progressModal').modal('show');
                } else {
                    Swal.fire('Error', resp.message || 'Tidak dapat mengambil data', 'error');
                }
            }
        });
    });
</script>