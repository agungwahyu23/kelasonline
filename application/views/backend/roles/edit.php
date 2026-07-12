<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('role/update/'.$roles->id) ?>">
						<div class="row">
							<div class="col-md-6">
								<label class="col-sm-12 col-form-label">Nama Role*</label>
								<div class="form-group row">
									<div class="col-sm-12">
										<input type="text" class="form-control" name="name" value="<?= $roles->name ?>" required/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<label class="col-sm-12 col-form-label">Status Aktif*</label>
								<div class="form-group row">
									<div class="col-sm-12">
										<select name="is_active" id="" class="form-control" required>
											<option value="1" <?= $roles->is_active == '1' ? 'selected' : '' ?>>Aktif</option>
											<option value="0" <?= $roles->is_active == '0' ? 'selected' : '' ?>>Tidak Aktif</option>
										</select>
									</div>
								</div>
							</div>

							<div class="col-md-12">
								<label class="col-sm-12 col-form-label">Deskripsi</label>
								<div class="form-group row">
									<div class="col-sm-12">
										<textarea name="description" id="" class="form-control" rows="5"><?= $roles->description ?></textarea>
									</div>
								</div>
							</div>
						</div>

						<div class="row mb-4">
							<div class="col-md-12">
								<label for="" class="col-12 col-form-label">Permission</label>
								<div class="table-responsive overflow-auto" style="max-height: 500px;">
									<table class="table table-striped table-bordered" width="100%">
										<thead>
											<th>
												<input type="checkbox" class="select-all"> Pilih Semua
											</th>
											<th>Nama Permission</th>
											<th>Key</th>
											<th>Deskripsi</th>
										</thead>
										<tbody>
											<?php foreach ($permission_group as $module => $permissions): ?>
												<tr class="table-primary">
													<td colspan="4">
														<strong><?= $module ?></strong>
													</td>
												</tr>
												<?php foreach ($permissions as $permission): ?>
												<tr>
													<td>
														<input type="checkbox" name="permissions[]" value="<?= $permission->id ?>" <?= in_array($permission->id, $role_permissions) ? 'checked' : '' ?>>
													</td>
													<td><?= $permission->name ?></td>
													<td><?= $permission->key ?></td>
													<td><?= $permission->description ?></td>
												</tr>
												<?php endforeach; ?>
											<?php endforeach ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                        <a href="<?= site_url('roles') ?>" class="btn btn-light">Batal</a>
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