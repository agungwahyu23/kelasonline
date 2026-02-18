<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('available_schedule/store') ?>">
						<div class="row">
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Pilih Kelas</label>
									<div class="col-sm-12">
										<select name="class_id" class="form-control form-select">
											<?php foreach ($classes as $key => $class) : ?>
												<option value="<?= $class->id ?>"><?= ucwords($class->title) ?></option>
											<?php endforeach ?>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Tanggal</label>
									<div class="col-sm-12">
										<input type="date" class="form-control" name="date">
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Jam Mulai</label>
									<div class="col-sm-12">
										<input type="time" class="form-control" name="start_time" value="<?= $schedule->start_time ?? '' ?>" id="myTime" value="16:32:55"/>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Jam Akhir</label>
									<div class="col-sm-12">
										<input type="time" class="form-control" name="end_time" value="<?= $schedule->end_time ?? '' ?>" id="myTime" value="16:32:55"/>
									</div>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<div class="form-group">
									<label class="col-sm-12">Status</label>
									<div class="col-sm-12">
										<select name="is_active" class="form-control form-select">
											<option value="0">Non Aktif</option>
											<option value="1">Aktif</option>
										</select>
									</div>
								</div>
							</div>
						</div>
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                        <a href="<?= site_url('available_schedule') ?>" class="btn btn-light">Batal</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>