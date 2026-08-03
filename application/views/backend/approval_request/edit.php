<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('approval_request/update/'.$approval_request->id) ?>">
						<div class="row">
							<div class="col-md-6 mb-3">
								<label class="form-label">Nama Modul</label>
								<input type="text" class="form-control" name="module" value="<?= $approval_request->module ?>" readonly/>
							</div>
							<div class="col-md-6 mb-3">
								<label class="form-label">Aksi</label>
								<input type="text" class="form-control" name="action" value="<?= $approval_request->action ?>" readonly/>
							</div>
							<div class="col-md-6 mb-3">
								<label class="form-label">Status</label>
								<input type="text" class="form-control" name="name" value="<?= $approval_request->status ?>" readonly/>
							</div>
							<div class="col-md-12 mb-3">
								<label class="form-label">Data Awal</label>
								<textarea name="old_data" class="form-control auto-height" style="overflow-y: hidden;" id="old_data" readonly><?=html_escape(json_encode(json_decode($approval_request->old_data ?? ""), JSON_PRETTY_PRINT)) ?></textarea>
							</div>
							<div class="col-md-12 mb-3">
								<label class="form-label">Data Baru</label>
								<textarea name="new_data" class="form-control  auto-height" style="overflow-y: hidden;" id="new_data" readonly><?=html_escape(json_encode(json_decode($approval_request->new_data ?? ""), JSON_PRETTY_PRINT)) ?></textarea>
							</div>
						</div>
                        <a href="<?= site_url('approval_request') ?>" class="btn btn-light">Batal</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>