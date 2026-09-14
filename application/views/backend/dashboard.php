<main>
	<div class="row">
		<div class="col-md-12 grid-margin">
			<div class="row">
				<div class="col-12 col-xl-8 mb-4 mb-xl-0">
                    <h3 class="font-weight-bold">Halo <?php echo $this->session->userdata('name'); ?></h3>
					<h6 class="font-weight-normal mb-0">Selamat datang di dashboard</h6>
				</div>
			</div>
		</div>
	</div>
	<?php if ($this->session->userdata('roles') != "siswa") : ?>
	<div class="row">
		<div class="col-md-12 grid-margin transparent">
			<div class="row">
				<div class="col-md-4 mb-4 stretch-card transparent">
					<div class="card card-tale">
						<div class="card-body">
							<p class="mb-4">Transaksi Bulan Ini</p>
							<p class="fs-30 mb-2"><?= $total_data['transactions'] ?></p>
						</div>
					</div>
				</div>
				<div class="col-md-4 mb-4 stretch-card transparent">
					<div class="card card-dark-blue">
						<div class="card-body">
							<p class="mb-4">Total Kelas</p>
							<p class="fs-30 mb-2"><?= $total_data['classes'] ?></p>
						</div>
					</div>
				</div>
				<div class="col-md-4 mb-4 stretch-card transparent">
					<div class="card card-tale">
						<div class="card-body">
							<p class="mb-4">Total Siswa</p>
							<p class="fs-30 mb-2"><?= $total_data['users'] ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					<p class="card-title mb-0">10 Kelas Terlaris</p>
					<div class="table-responsive">
						<table class="table table-striped table-borderless">
							<thead>
								<tr>
									<th>Nama Kelas</th>
									<th>Harga</th>
									<th>Total Siswa</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($top_class as $key => $tc):?>
									<tr>
										<td><?= $tc->title ?></td>
										<td class="font-weight-bold"><?= $tc->price ?></td>
										<td><?= $tc->total ?></td>
									</tr>
								<?php endforeach ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php endif ?>
</main>