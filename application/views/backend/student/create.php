<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('student/store') ?>" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>Nama Lengkap*</label>
									<input type="text" class="form-control" name="name" required/>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Email*</label>
									<input type="email" class="form-control" name="email" required/>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Telepon*</label>
									<input type="text" class="form-control" name="phone" required/>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Jenis Kelamin</label>
									<select name="gender" id="gender" class="form-control form-select">
										<option value="male">Laki-laki</option>
										<option value="female">Perempuan</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Tempat Lahir</label>
									<input type="text" class="form-control" name="place_of_birth"/>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Tanggal Lahir</label>
									<input type="date" class="form-control" name="date_of_birth"/>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Pekerjaan</label>
									<input type="text" class="form-control" name="job"/>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Unggah KTP</label>
									<input type="file" class="form-control" name="ktp"/>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label>Alamat</label>
									<textarea name="address" id="address" class="form-control"></textarea>
								</div>
							</div>
						</div>
						<button type="submit" class="btn btn-primary mr-2">Simpan</button>
						<a href="<?= site_url('student') ?>" class="btn btn-light">Batal</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>
