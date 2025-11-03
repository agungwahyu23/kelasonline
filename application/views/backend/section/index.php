<main>
	<div class="row">
		<div class="col-md-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-header">
					<div class="d-flex align-items-center">
						<h4 class="card-title"><?= $title ?></h4><br><br>
					</div>
				</div>
				<div class="card-body">
                    <label for="">Nama Kelas</label>
                    <input type="text" value="<?= $classes->title ?? "" ?>" class="form-control mb-3" readonly>
					<div class="card-title">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        	data-bs-target="#formAddModal">
                        	Tambah Data
                        </button>
                        <input type="hidden" id="class_id" value="<?= $classes->id ?>">
                    </div>
					<div class="row">
						<div class="col-12">
							<div class="table-responsive">
								<table id="dataTable" class="display expandable-table" style="width:100%">
									<thead>
										<tr>
											<th width="7%">No</th>
											<th>Urutan</th>
											<th>Nama Kelas</th>
											<th width="30%">Video</th>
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

<?php require 'modal.php'; ?>

<script type="text/javascript">

    var save_method; //for save method string
    var table;

    $(document).ready(function() {
        //datatables
        var class_id = $('#class_id').val();
        console.log(class_id);
        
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
                "url": "<?php echo site_url('section/list/') ?>" + class_id,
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

        // Event listener untuk tombol 'Upload Video'
        // $(document).on('click', '.btn-upload', function() {
        //     // Ambil data-id dari tombol yang diklik
        //     var sectionId = $(this).data('id');
            
        //     // Set nilai section_id ke dalam input hidden di modal
        //     $('#uploadSectionId').val(sectionId);
            
        //     // Tampilkan modal
        //     $('#uploadVideoModal').modal('show');
        // });

        // Event listener saat form upload disubmit
        // $('#uploadVideoForm').on('submit', function(e) {
        //     e.preventDefault(); // Mencegah form submit default

        //     // Ambil semua data form
        //     var formData = $(this).serialize();

        //     // Kirim data via AJAX
        //     $.ajax({
        //         url: "<?= base_url('video/upload') ?>", // Ganti dengan URL endpoint di controller Anda
        //         method: 'POST',
        //         data: formData,
        //         success: function(response) {
        //             let res = JSON.parse(response);
        //             if (res.success) {
        //                 alert('Video berhasil disimpan!');
        //                 $('#uploadVideoModal').modal('hide'); // Tutup modal
        //                 location.reload();
        //             } else {
        //                 alert('Gagal menyimpan video.');
        //             }
        //         },
        //         error: function(xhr, status, error) {
        //             console.error("Error:", error);
        //             alert('Terjadi kesalahan saat menyimpan video.');
        //         }
        //     });
        // });
    });
</script>

<?php require 'js_section.php' ?>
<?php require 'js_video.php' ?>