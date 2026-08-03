<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="#">
						<div class="row">
							<div class="col-md-6 mb-3">
								<label class="form-label">User</label>
								<input type="text" class="form-control" name="name" value="<?= $log_history->user_name ?>" readonly/>
							</div>
							<div class="col-md-6 mb-3">
								<label class="form-label">IP Addres</label>
								<input type="text" class="form-control" name="name" value="<?= $log_history->ip_address ?>" readonly/>
							</div>
							<div class="col-md-6 mb-3">
								<label class="form-label">Modul</label>
								<input type="text" class="form-control" name="name" value="<?= $log_history->module ?>" readonly/>
							</div>
							<div class="col-md-6 mb-3">
								<label class="form-label">Aksi</label>
								<input type="text" class="form-control" name="name" value="<?= $log_history->action ?>" readonly/>
							</div>
							<div class="col-md-12 mb-3">
								<label class="form-label">Deskripsi</label>
								<textarea name="desc" class="form-control" id="desc" readonly><?= $log_history->description ?></textarea>
							</div>
							<div class="col-md-12 mb-3">
								<?php
									if (isset($log_history->old_data)) {
										$data = json_decode($log_history->old_data);
										$text = "ID : " .($data->id ?? '-'). "\n";
										$text .= "Name : " .($data->name ?? '-'). "\n";
										$text .= "Description : " .($data->description ?? '-');
									}else{
										$text = 'Tidak ada data';
									}
								?>
								<label class="form-label">Data Awal</label>
								<textarea name="old_data" class="form-control auto-height" style="overflow-y: hidden;" id="old_data" readonly><?= htmlspecialchars($text) ?></textarea>
							</div>
							<div class="col-md-12 mb-3">
								<?php 
									if (isset($log_history->new_data)) {
										$data = json_decode($log_history->new_data);
										$text = "ID : " .($data->id ?? '-'). "\n";
										$text .= "Name : " .($data->name ?? '-'). "\n";
										$text .= "Description : " .($data->description ?? '-');
									}else{
										$text = 'Tidak ada data';
									}
								?>
								<label class="form-label">Data Baru</label>
								<textarea name="new_data" class="form-control  auto-height" style="overflow-y: hidden;" id="new_data" readonly><?= htmlspecialchars($text) ?></textarea>
							</div>
						</div>
                        <a href="<?= site_url('log-history') ?>" class="btn btn-light">Kembali</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>