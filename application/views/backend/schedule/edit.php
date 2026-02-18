<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('schedule/update/'.$schedule->id) ?>">
						<div class="row">
							<?php if ($this->session->userdata('roles') != "siswa"){ ?>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Pilih Pengguna</label>
									<div class="col-sm-12">
										<select name="user_id" class="form-control form-select">
											<?php foreach ($student as $key => $st) : ?>
												<option value="<?= $st->id ?>" <?= $st->id == $schedule->user_id ? 'selected' : '' ; ?>>
													<?= $st->name ?>
												</option>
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
											<option value="MENUNGGU" <?= $schedule->status == 'MENUNGGU' ? 'selected' : '' ?>>Menunggu</option>
											<option value="DISETUJUI" <?= $schedule->status == 'DISETUJUI' ? 'selected' : '' ?>>Disetujui</option>
											<option value="DITOLAK" <?= $schedule->status == 'DITOLAK' ? 'selected' : '' ?>>Ditolak</option>
										</select>
									</div>
								</div>
							</div>
							<?php } ?>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Pilih Kelas</label>
									<div class="col-sm-12">
										<select name="class_id" class="form-control form-select">
											<?php foreach ($classes as $key => $class) : ?>
												<option value="<?= $class->id ?>" <?= $class->id == $schedule->class_id ? 'selected' : '' ; ?>>
													<?= ucwords($class->title) ?>
												</option>
											<?php endforeach ?>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Title</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="title" value="<?= $schedule->title ?? '' ?>"/>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Tanggal</label>
									<div class="col-sm-12">
										<input type="date" class="form-control" name="date" value="<?= $schedule->date ?? '' ?>">
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Jam</label>
									<div class="col-sm-12">
										<input type="time" class="form-control" name="time" value="<?= $schedule->time ?? '' ?>" id="myTime" value="16:32:55"/>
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
										<textarea name="description" rows="10" class="form-control" id=""><?= $schedule->description ?? '' ?></textarea>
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