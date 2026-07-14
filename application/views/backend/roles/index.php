<style>
    .permission-scroll {
        max-height: 110px;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 0 2px;
        width: 100%;
        scrollbar-width: thin;
        scrollbar-color: #adb5bd transparent;
    }
    .permission-scroll::-webkit-scrollbar {
        width: 4px;
    }
    .permission-scroll::-webkit-scrollbar-track {
        background: transparent;
    }
    .permission-scroll::-webkit-scrollbar-thumb {
        background-color: #adb5bd;
        border-radius: 4px;
    }
    .perm-group {
        margin-bottom: 6px;
    }
    .perm-module-label {
        font-size: 1em;
        font-weight: 700;
        color: #3d5a80;
        margin-bottom: 2px;
    }
    .perm-list {
        list-style: none;
        padding: 0;
        margin: 0 0 0 8px;
    }
    .perm-list li {
        font-size: 1em;
        color: #ffffffff;
        line-height: 1.5;
        margin: 1.4px;
    }
    .perm-list li::before {
        content: "";
        color: #ffffffff;
    }
</style>

<main>
	<div class="row">
		<div class="col-md-12 grid-margin stretch-card">
			<div class="card">
				<div class="card-header">
					<div class="d-flex align-items-center">
						<h4 class="card-title">Data Roles</h4><br><br>

					</div>
				</div>
				<div class="card-body">
                    <?php if(can('create.roles')): ?>
                        <div class="card-title">
                            <a class="btn btn-primary btn-round ms-auto" href="<?= site_url('roles/create') ?>">
                                <i class="fa fa-plus"></i>
                                Tambah Data
                            </a>
                        </div>
                    <?php endif ?>

                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php elseif ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
					<div class="row">
						<div class="col-12">
							<div class="table-responsive">
								<table id="dataTable" class="display expandable-table table-striped" style="width:100%">
									<thead>
										<tr>
											<th width="7%">No</th>
											<th width="15%">Role</th>
											<th width="55%">Permission</th>
											<th width="23%">Aksi</th>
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
                "url": "<?php echo site_url('roles/list') ?>",
                "type": "POST"

            },

            //Set column definition initialisation properties.
            "columnDefs": [{
                    "targets": [-1], //last column
                    "orderable": false, //set not orderable
                },
                {
                    "targets": [2], // Permission column
                    "width": "55%",
                    "createdCell": function(td, cellData, rowData, row, col) {
                        $(td).css({
                            'vertical-align': 'top',
                            'max-width': '0',     // force DataTable to respect width
                            'overflow': 'hidden'
                        });
                    }
                },
                {
                    "targets": [1], // Role column
                    "createdCell": function(td, cellData, rowData, row, col) {
                        $(td).css('vertical-align', 'top');
                        if (cellData == '-' || cellData == '') {
                            $(td).css('text-align', 'center');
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
                    url: "<?php echo base_url('role/delete/'); ?>" + id,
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
                reload_table();
            }
        });
    }

    function reload_table() {
        table.ajax.reload(null, false); //reload datatable ajax 
    }
</script>