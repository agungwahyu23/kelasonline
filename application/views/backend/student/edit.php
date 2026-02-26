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
										<a href="#" class="btn btn-primary btn-sm">Detail</button>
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
