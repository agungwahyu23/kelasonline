<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('user/store') ?>" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Nama Lengkap*</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="name" required/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Email*</label>
									<div class="col-sm-9">
										<input type="email" class="form-control" name="email" required/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Username*</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="username" required/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Password*</label>
									<div class="col-sm-9">
										<input type="password" class="form-control" name="password" required/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Role</label>
									<div class="col-sm-9">
										<select name="role" id="role" class="form-control form-select">
											<option value="student">Siswa</option>
											<option value="admin">Admin</option>
										</select>
									</div>
								</div>
							</div>
						</div>
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                        <a href="<?= site_url('user') ?>" class="btn btn-light">Batal</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>