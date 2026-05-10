<main>
	<div class="row">
		<div class="col-md-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-header">
					<h4 class="card-title">Filter Laporan</h4>
				</div>
				<div class="card-body">
					<form id="filterForm">
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label>Jenis Laporan <span class="text-danger">*</span></label>
									<select class="form-control" name="type" id="reportType" required>
										<option value="">-- Pilih Jenis --</option>
										<option value="transaksi">Transaksi</option>
										<option value="user">Data User</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Tanggal Mulai</label>
									<input type="date" class="form-control" name="start_date" id="startDate" required>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Tanggal Selesai</label>
									<input type="date" class="form-control" name="end_date" id="endDate" required>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Urutkan</label>
									<select class="form-control" name="order" id="orderSort">
										<option value="ASC">A-Z</option>
										<option value="DESC">Z-A</option>
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-12">
								<button type="button" id="btnFilter" class="btn btn-primary">Filter</button>
								<button type="reset" id="btnReset" class="btn btn-secondary">Reset</button>
								<button type="button" id="btnPrint" class="btn btn-info"><i class="fa fa-print"></i> Print</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>

		<div class="col-md-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-body">
					<div class="table-responsive">
						<table id="dataTable" class="display expandable-table" style="width:100%">
							<thead id="tableHead">
								<tr>
									<th>No</th>
									<th>Data</th>
								</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>

<script type="text/javascript">
    var table;
    var isFiltered = false;

    $(document).ready(function() {
        initDataTable();
    });

    function initDataTable() {
        var type = $('#reportType').val();

        if ($.fn.DataTable.isDataTable('#dataTable')) {
            $('#dataTable').DataTable().destroy();
            $('#dataTable tbody').empty();
        }
        
        var headHtml = '<tr>';
        if (type === 'transaksi') {
            headHtml += '<th>No</th><th>Kode</th><th>User</th><th>Total</th><th>Tanggal</th><th>Status</th>';
        } else if (type === 'user') {
            headHtml += '<th>No</th><th>Nama</th><th>Email</th><th>Phone</th><th>Status</th>';
        } else {
            headHtml += '<th width="7%">No</th><th>Data</th>';
        }
        headHtml += '</tr>';
        $('#tableHead').html(headHtml);

        table = $('#dataTable').DataTable({
            "processing": true,
            "serverSide": false,
            "order": [],
            "oLanguage": {
                "sProcessing": "<img src='<?= base_url(); ?>assets/tambahan/loading.gif' width='30px'>",
                "sEmptyTable": isFiltered ? "Data tidak ditemukan" : "silahkan pilih fileter"
            },
            "ajax": {
                "url": "<?= site_url('report/list') ?>",
                "type": "POST",
                "data": function(d) {
                    d.type = $('#reportType').val();
                    d.start_date = $('#startDate').val();
                    d.end_date = $('#endDate').val();
                    d.order = $('#orderSort').val();
                }
            },
            "columnDefs": [{
                "targets": [0],
                "orderable": false
            }]
        });
    }

    $('#btnFilter').click(function() {
        var type = $('#reportType').val();
        console.log(type);
        
        if (type === '') {
            Swal.fire('Peringatan', 'Silahkan pilih jenis laporan terlebih dahulu', 'warning');
            return;
        }
        isFiltered = true;
        initDataTable();
    });

    $('#btnReset').click(function() {
        isFiltered = false;
        $('#filterForm')[0].reset();
        initDataTable();
    });

    $('#btnPrint').click(function() {
        if (!isFiltered || table.data().count() === 0) {
            Swal.fire('Peringatan', 'Silahkan filter data terlebih dahulu atau pastikan data tersedia', 'warning');
            return;
        }

        var type = $('#reportType option:selected').text();
        var startDate = $('#startDate').val();
        var endDate = $('#endDate').val();
        var tableHtml = $('#dataTable').prop('outerHTML');
        
        var printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>Cetak Laporan</title>');
        printWindow.document.write('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">');
        printWindow.document.write('<style>body{padding: 20px;} .header-report{text-align: center; margin-bottom: 30px;} .table th, .table td{ font-size: 12px; } @media print { .no-print { display: none; } }</style>');
        printWindow.document.write('</head><body>');
        
        // Header
        printWindow.document.write('<div class="header-report">');
        printWindow.document.write('<?= $setting->title ?? "LAPORAN" ?>');
        printWindow.document.write('<h3><?= $setting->title ?? "LAPORAN" ?></h3>');
        printWindow.document.write('<p><?= $setting->address ?? "" ?></p>');
        printWindow.document.write('<hr>');
        printWindow.document.write('<h4>LAPORAN ' + type.toUpperCase() + '</h4>');
        printWindow.document.write('<p>Periode: ' + startDate + ' s/d ' + endDate + '</p>');
        printWindow.document.write('</div>');

        // Table
        printWindow.document.write('<div class="table-responsive">');
        printWindow.document.write(tableHtml);
        printWindow.document.write('</div>');

        printWindow.document.write('</body></html>');
        printWindow.document.close();
        
        // Wait for styles to load before printing
        setTimeout(function() {
            printWindow.focus();
            printWindow.print();
            printWindow.close();
        }, 500);
    });
</script>
