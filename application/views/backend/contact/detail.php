<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="#">
						<div class="row">
							<div class="col-md-6 mb-4">
								<label class="form-label">Nama</label>
								<input type="text" class="form-control" name="name" value="<?= $contact->name ?>" readonly/>
							</div>
								
							<div class="col-md-6 mb-4">
								<label class="form-label">Telepon</label>
								<input type="text" class="form-control" name="phone" value="<?= $contact->phone ?>" readonly/>
							</div>
								
							<div class="col-md-6 mb-4">
								<label class="form-label">Email</label>
								<input type="text" class="form-control" name="email" value="<?= $contact->email ?>" readonly/>
							</div>
								
							<div class="col-md-12 mb-4">
								<label class="form-label">Pesan</label>
								<textarea name="content" id="content" class="form-control" rows="15" readonly style="line-height: 1.5; text-align: justify;"><?= $contact->content ?></textarea>
							</div>
						</div>
                        <a href="<?= site_url('contact') ?>" class="btn btn-light">Kembali</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>