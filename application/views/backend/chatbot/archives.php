<main>
	<div class="row">
		<div class="col-md-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-header">
					<div class="d-flex align-items-center">
						<h4 class="card-title">Arsip Percakapan Chatbot</h4>
					</div>
				</div>
				<div class="card-body">
					<?php if ($this->session->flashdata('success')): ?>
						<div class="alert alert-success alert-dismissible fade show" role="alert">
							<?= $this->session->flashdata('success'); ?>
							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						</div>
					<?php endif; ?>
					<?php if ($this->session->flashdata('error')): ?>
						<div class="alert alert-danger alert-dismissible fade show" role="alert">
							<?= $this->session->flashdata('error'); ?>
							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						</div>
					<?php endif; ?>

					<div class="row">
						<div class="col-12">
							<div class="table-responsive">
								<table id="archiveTable" class="display expandable-table" style="width:100%">
									<thead>
										<tr>
											<th width="7%">No</th>
											<th>Tanggal</th>
											<th>Aksi</th>
										</tr>
									</thead>
									<tbody>
										<?php if (!empty($archives)): ?>
											<?php $no = 1; foreach ($archives as $archive): ?>
												<tr>
													<td><?= $no++; ?></td>
													<td><?= date('d-m-Y H:i:s', strtotime($archive['created_at'])); ?></td>
													<td>
														<a href="<?= site_url('chatbot/download_archive/' . $archive['id'] . '?format=txt'); ?>" 
															class="btn btn-sm btn-info" 
															title="Download TXT">
															<i class="fa fa-download"></i> TXT
														</a>
														<a href="<?= site_url('chatbot/download_archive/' . $archive['id'] . '?format=json'); ?>" 
															class="btn btn-sm btn-success" 
															title="Download JSON">
															<i class="fa fa-download"></i> JSON
														</a>
														<a href="<?= site_url('chatbot/email_archive/' . $archive['id']); ?>" 
															class="btn btn-sm btn-warning" 
															title="Kirim ke Email">
															<i class="fa fa-envelope"></i> Email
														</a>
														<button class="btn btn-sm btn-danger delete-archive" 
															data-id="<?= $archive['id']; ?>" 
															title="Hapus">
															<i class="fa fa-trash"></i> Hapus
														</button>
													</td>
												</tr>
											<?php endforeach; ?>
										<?php else: ?>
											<tr>
												<td colspan="3" class="text-center">Tidak ada arsip percakapan.</td>
											</tr>
										<?php endif; ?>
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

<script type="text/javascript">
	$(document).ready(function() {
		// Initialize DataTable
		$('#archiveTable').DataTable({
			scrollX: true,
			fixedHeader: true,
			scrollCollapse: true,
			"order": [[1, 'desc']], // Order by date descending
			oLanguage: {
				"oPaginate": {
					"sPrevious": "Prev"
				},
				"sEmptyTable": "Tidak ada arsip percakapan"
			}
		});

		// Handle delete archive
		$(document).on("click", ".delete-archive", function() {
			var id = $(this).attr("data-id");
			Swal.fire({
				title: 'Hapus arsip?',
				text: "Yakin anda akan menghapus arsip percakapan ini?",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Hapus',
				cancelButtonText: 'Batal'
			}).then((result) => {
				if (result.isConfirmed) {
					$.ajax({
						method: "POST",
						url: "<?php echo base_url('chatbot/delete_archive/'); ?>" + id,
						success: function(response) {
							var data = JSON.parse(response);
							if (data.status === 'berhasil') {
								Swal.fire({
									title: "Berhasil!",
									text: "Arsip berhasil dihapus!",
									icon: "success",
									button: "Ok",
								}).then((result) => {
									if (result.isConfirmed) {
										location.reload();
									}
								});
							} else {
								Swal.fire({
									title: "Gagal!",
									text: "Gagal menghapus arsip.",
									icon: "error",
									button: "Ok",
								});
							}
						},
						error: function() {
							Swal.fire({
								title: "Error!",
								text: "Terjadi kesalahan saat menghapus arsip.",
								icon: "error",
								button: "Ok",
							});
						}
					});
				}
			});
		});
	});
</script>
