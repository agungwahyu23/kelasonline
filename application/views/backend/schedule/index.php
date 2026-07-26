<main>
	<div class="row">
		<div class="col-md-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-header">
					<div class="d-flex align-items-center">
						<h4 class="card-title">Data Penjadwalan</h4><br><br>

					</div>
				</div>
				<div class="card-body">
                    <?php if(can('create.mentor_availabilities') || $this->session->userdata('roles') == "siswa"): ?>
                        <div class="card-title">
                            <a class="btn btn-primary btn-round ms-auto"
                                href="<?= site_url('schedule/create') ?>">
                                <i class="fa fa-plus"></i>
                                Tambah Data
                            </a>
                        </div>
                    <?php endif ?>
					<div class="row">
						<div class="col-12">
							<div class="table-responsive">
								<table id="dataTable" class="display expandable-table" style="width:100%">
									<thead>
										<tr>
											<th width="7%">No</th>
											<th>Judul</th>
											<th>Tanggal / Jam</th>
											<th>Status</th>
											<th>Aksi</th>
										</tr>
									</thead>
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

    var save_method; //for save method string
    var table;

    $(document).ready(function() {

        //datatables
        table = $('#dataTable').DataTable({
            scrollX: true, // Pagination and other in head and footer fixed 
            fixedHeader: true,
            //scrollY: '500px',
            scrollCollapse: true,
            //paging: false,
            "processing": true, //Feature control the processing indicator.
            "order": [], //Initial no order.
            oLanguage: {
                sProcessing: "<img src='<?php base_url(); ?>assets/tambahan/loading.gif' width='30px'>",
                "oPaginate": {
                    "sPrevious": "Prev"
                },
                "sEmptyTable": "Data tidak ada di server"
            },

            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "<?php echo site_url('schedule/list') ?>",
                "type": "POST"

            },

            //Set column definition initialisation properties.
            "columnDefs": [{
                    "targets": [-1], //last column
                    "orderable": false, //set not orderable
                },
                {
                    "targets": [1],
                    "createdCell": function(td, cellData, rowData, row, col) {
                        if (cellData == '-') {
                            $(td).css('text-align', 'center')
                        }
                    }
                }
            ],

            "createdRow": function(row, data, dataIndex) {
                if (data[2] == '' || data[2] == '-') {
                    $(row).addClass('table-danger');
                }
            }

        });

    });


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
                    url: "<?php echo base_url('schedule/delete/'); ?>" + id,
                    data: "id=" + id,
                    success: function(data) {
                        hapus_berhasil();
                    }
                });
            }
        })
    });

    // button progress - show student progress modal
    $(document).on("click", ".btn-progress", function() {
        var studentId = $(this).attr('data-id');
        var classId   = $(this).attr('data-class');
        // request progress list via AJAX
        $.ajax({
            url: "<?php echo site_url('schedule/progress') ?>",
            type: 'POST',
            dataType: 'json',
            data: { student_id: studentId, class_id: classId },
            success: function(resp) {
                if (resp.status === 'success') {
                    var rows = '';
                    $.each(resp.data, function(i, rec) {
                        var status = rec.status ? rec.status : 'not_started';
                        var contentType = rec.content_type ? rec.content_type : 'video';
                        
                        // Tentukan icon & badge class berdasarkan tipe konten
                        var icon = '';
                        var badgeClass = 'secondary';
                        var label = '';
                        
                        if (contentType === 'video') {
                            icon = '<i class="mdi mdi-play-circle-outline mr-1"></i>';
                            if (status === 'complete' || status === 'completed') {
                                badgeClass = 'success';
                                label = 'Selesai';
                            } else if (status === 'in_progress') {
                                badgeClass = 'warning';
                                label = 'Sedang Berlangsung';
                            } else {
                                badgeClass = 'secondary';
                                label = 'Belum Dimulai';
                            }
                        } else if (contentType === 'quiz') {
                            icon = '<i class="mdi mdi-clipboard-text-outline mr-1"></i>';
                            if (status === 'complete' || status === 'completed') {
                                badgeClass = 'success';
                                // Tampilkan score jika ada
                                var scoreText = '';
                                if (rec.quiz_score !== null && rec.quiz_max_score !== null) {
                                    scoreText = ' (' + Math.round(rec.quiz_score) + '/' + Math.round(rec.quiz_max_score) + ')';
                                } else if (rec.quiz_percentage !== null) {
                                    scoreText = ' (' + Math.round(rec.quiz_percentage) + '%)';
                                }
                                label = 'Selesai' + scoreText;
                            } else if (status === 'in_progress') {
                                badgeClass = 'warning';
                                label = 'Sedang Berlangsung';
                            } else {
                                badgeClass = 'secondary';
                                label = 'Belum Dikerjakan';
                            }
                        }
                        
                        rows += '<tr>' +
                                '<td>' + icon + rec.section_title + '</td>' +
                                '<td>' + rec.content_title + '</td>' +
                                '<td><span class="badge bg-' + badgeClass + '">' + label + '</span></td>' +
                                '</tr>';
                    });
                    $('#progressTable tbody').html(rows);
                    $('#progressModal').modal('show');
                } else {
                    Swal.fire('Error', resp.message || 'Tidak dapat mengambil data', 'error');
                }
            }
        });
    });

    function hapus_berhasil() {
        Swal.fire({
            title: "Data berhasil dihapus!",
            text: "Klik tombol Ok untuk melanjutkan!",
            icon: "success",
            button: "Ok",
        }).then((result) => {
            if (result.isConfirmed) {
                reload_table();
            }
        });
    }

    function reload_table() {
        table.ajax.reload(null, false); //reload datatable ajax 
    }
</script>

<!-- Progress modal -->
<div class="modal fade" id="progressModal" tabindex="-1" aria-labelledby="progressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="progressModalLabel">Daftar Progress Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered" id="progressTable">
                    <thead>
                        <tr>
                            <th>Section</th>
                            <th>Materi / Kuis</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>