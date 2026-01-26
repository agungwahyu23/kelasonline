<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('user/update_profile/'.$user->id) ?>" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Nama Lengkap*</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="name" value="<?= $user->name ?>" required/>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Email*</label>
									<div class="col-sm-9">
										<input type="email" class="form-control" name="email" value="<?= $user->email ?>" required/>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Telepon</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="phone" value="<?= $user->phone ?>"/>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Jenis Kelamin</label>
									<div class="col-sm-9">
										<select name="gener" id="" class="form-select form-control">
											<option value="male" <?= $user->gender == 'male' ? 'selected' : null ?>>Laki-laki</option>
											<option value="female" <?= $user->gender == 'female' ? 'selected' : null ?>>Perempuan</option>
										</select>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Tempat Lahir</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="place_of_birth" value="<?= $user->place_of_birth ?>"/>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Tanggal Lahir</label>
									<div class="col-sm-9">
										<input type="date" class="form-control" name="date_of_birth" value="<?= $user->date_of_birth ?>"/>
									</div>
								</div>
							</div>

							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Status Aktif</label>
									<div class="col-sm-9">
										<select name="is_active" id="" class="form-select form-control" readonly>
											<option value="1" <?= $user->is_active == '1' ? 'selected' : null ?>>Aktif</option>
											<option value="0" <?= $user->is_active == '0' ? 'selected' : null ?>>Non Aktif</option>
										</select>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Username*</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="username" value="<?= $user->username ?>" required/>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Password*</label>
									<div class="col-sm-9">
										<div class="input-group">
											<input type="password" class="form-control" name="password" id="password" autocomplete="off" value="<?= '' ?>"/>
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
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Role</label>
									<div class="col-sm-9">
										<select name="role_id" id="role_id" class="form-control form-select" readonly>
												<?php foreach ($role as $key => $value) : ?>
													<option value="<?= $value->id ?>" <?= $user->role_id == $value->id ? 'selected' : '' ?>><?= $value->name ?></option>
												<?php endforeach ?>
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