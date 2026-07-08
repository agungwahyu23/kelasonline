<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('user_role/update/'.$user_roles[0]->id) ?>">
						<div class="row">
							<div class="col-md-12">
								<label class="col-sm-12 col-form-label">Nama User*</label>
								<div class="form-group row">
									<div class="col-sm-12">
										<input type="text" class="form-control" name="name" value="<?= $user_roles[0]->name ?>" required readonly/>
										<input type="text" class="form-control" name="user_id" value="<?= $user_roles[0]->id ?>" readonly/>
									</div>
								</div>
							</div>
						</div>

						<div class="row mb-4">
							<div class="col-md-12">
								<label for="" class="col-12 col-form-label">Role</label>
								<div class="table-responsive overflow-auto" style="max-height: 500px;">
									<table class="table table-striped table-bordered" width="100%">
										<thead>
											<th>
												<input type="checkbox" class="select-all"> Pilih Semua
											</th>
											<th>Nama Role</th>
										</thead>
										<tbody>
											<?php 
											$active_role_ids = array_column($user_roles, 'ur_role_id');
											foreach ($roles as $key => $role): ?>
												<tr>
													<td>
														<input type="checkbox" name="user_roles[]" value="<?= $role->id ?>" <?= in_array($role->id, $active_role_ids) ? 'checked' : '' ?>>
													</td>
													<td><?= $role->name ?></td>
												</tr>
											<?php endforeach ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                        <a href="<?= site_url('user-roles') ?>" class="btn btn-light">Batal</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>

<script>
	$('.select-all').on('click', function() {
    if(this.checked) {
        // checkboxChecked
        $(this).parents('table').find('input[type="checkbox"]').each(function(){
            this.checked = true;                        
        });
    } else {
        // checkboxUnChecked
        $(this).parents('table').find('input[type="checkbox"]').each(function(){
            this.checked = false;                        
        });
    }
});

</script>