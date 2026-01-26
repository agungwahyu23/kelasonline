<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('dashboard/setting_store') ?>" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Judul Website</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="title" value="<?= $setting->title ?? null ?>"/>
									</div>
								</div>
                            </div>
                            <div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Deskripsi Website</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="description" value="<?= $setting->description ?? null ?>"/>
									</div>
								</div>
                            </div>
                            <div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Email</label>
									<div class="col-sm-12">
										<input type="email" class="form-control" name="email" value="<?= $setting->email ?? null ?>"/>
									</div>
								</div>
                            </div>
                            <div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Telepon</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="phone" value="<?= $setting->phone ?? null ?>"/>
									</div>
								</div>
							</div>
                            <div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Instagram</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="instagram" value="<?= $setting->instagram ?? null ?>"/>
									</div>
								</div>
							</div>
                            <div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Facebook</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="facebook" value="<?= $setting->facebook ?? null ?>"/>
									</div>
								</div>
							</div>
                            <div class="col-md-6">
								<div class="form-group">
									<label class="col-sm-12 col-form-label">Twitter</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="twitter" value="<?= $setting->twitter ?? null ?>"/>
									</div>
								</div>
							</div>
						</div>
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>