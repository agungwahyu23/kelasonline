<main>
	<div class="row">
		<div class="col-md-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-header">
					<div class="d-flex align-items-center">
						<h4 class="card-title">Data Menu</h4><br><br>

					</div>
				</div>
				<div class="card-body">
					<div class="card-title"><a class="btn btn-primary btn-round ms-auto"
							href="<?= site_url('cms/menu/create') ?>">
							<i class="fa fa-plus"></i>
							Tambah Data
						</a></div>
					<div class="row">
						<div class="col-12">
							<div class="table-responsive">
								<table id="dataTable" class="display expandable-table" style="width:100%">
									<thead>
										<tr>
											<th width="7%">No</th>
											<th>Nama</th>
											<th>Urutan</th>
											<th>Aksi</th>
										</tr>
									</thead>
									<tbody>
										<?php if(isset($menu)): ?>
											<?php $no = 1; foreach ($menu as $key => $value) : ?>
												<tr>
													<td><?= $no++ ?></td>
													<td><?= $value->name ?></td>
													<td><?= $value->position ?></td>
													<td>
														<a href="<?= site_url('cms/menu/edit/' . $value->id) ?>" class="btn btn-sm btn-warning">
															<i class="fa fa-edit"></i> Edit
														</a>
														<button type="button" class="btn btn-sm btn-danger delete" data-id="<?= $value->id ?>">
															<i class="fa fa-trash"></i> Hapus
														</button>
													</td>
												</tr>
											<?php endforeach ?>
										<?php else : ?>
											<tr>
												<td colspan="4" class="text-center">Tidak ada data</td>
											</tr>
										<?php endif ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>

<script>
	$(document).on("click", ".delete", function() {
        var id = $(this).attr("data-id");
        Swal.fire({
            title: 'Hapus data?',
            text: "Yakin anda akan menghapus data?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    method: "POST",
                    url: "<?php echo base_url('cms/menu/delete/'); ?>" + id,
                    data: "id=" + id,
                    success: function(data) {
                        hapus_berhasil();
                    }
                });
            }
        })
    });

    function hapus_berhasil() {
        Swal.fire({
            title: "Data berhasil dihapus!",
            text: "Klik tombol Ok untuk melanjutkan!",
            icon: "success",
            button: "Ok",
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.reload();
            }
        });
    }
</script>