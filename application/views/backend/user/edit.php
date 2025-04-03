<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('user/update/'.$user->id) ?>" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Nama Lengkap*</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="name" value="<?= $user->name ?>" required/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Email*</label>
									<div class="col-sm-9">
										<input type="email" class="form-control" name="email" value="<?= $user->email ?>" required/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Username*</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="username" value="<?= $user->username ?>" required/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Password*</label>
									<div class="col-sm-9">
										<div class="input-group">
											<input type="password" class="form-control" name="password" id="password"/>
											<div class="input-group-append">
												<button type="button" class="btn btn-outline-secondary" id="togglePassword">Hint</button>
											</div>
										</div>

										<script>
											document.getElementById('togglePassword').addEventListener('click', function () {
												const passwordField = document.getElementById('password');
												if (passwordField.type === 'password') {
													passwordField.type = 'text';
													this.textContent = 'Hide';
												} else {
													passwordField.type = 'password';
													this.textContent = 'Hint';
												}
											});
										</script>
										<small>*Kosongi jika tidak diubah</small>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Role</label>
									<div class="col-sm-9">
										<select name="role" id="role" class="form-control form-select">
											<option value="student" <?php if($user->role == 'student' ? 'selected' : '') ?>>Siswa</option>
											<option value="admin" <?php if($user->role == 'admin' ? 'selected' : '') ?>>Admin</option>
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