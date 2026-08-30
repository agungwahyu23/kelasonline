<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('chatbot/store') ?>">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Pertanyaan</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="question" placeholder="Ex: Bagaimana cara login"/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Jawaban</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="answer" placeholder="Ex: Cara untuk login sudah ada dipanduan"/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Kata Kunci</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="keywords" placeholder="Ex: login, username, password"/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Status</label>
									<div class="col-sm-9">
										<select name="is_active" id="" class="form-control form-select">
											<option value="1">Aktif</option>
											<option value="0">Tidak Aktif</option>
										</select>
									</div>
								</div>
							</div>
						</div>
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                        <a href="<?= site_url('chatbot') ?>" class="btn btn-light">Batal</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>