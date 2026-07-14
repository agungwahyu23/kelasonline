<main>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="card-title mb-0">Kelola Pages</h4>
                        <?php if(can('create.cms_pages')): ?>
                            <a class="btn btn-primary btn-round" href="<?= site_url('cms/pages/create') ?>">
                                <i class="fa fa-plus me-1"></i> Tambah Page
                            </a>
                        <?php endif ?>
                    </div>
                </div>
                <div class="card-body">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table id="dataTable" class="table table-hover expandable-table" style="width:100%">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Judul Page</th>
                                    <th>Slug</th>
                                    <th>Status</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($pages)): ?>
                                    <?php $no = 1; foreach ($pages as $row) : ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <div class="font-weight-bold text-dark"><?= $row->title ?></div>
                                                <small class="text-muted">Dibuat pada: <?= date('d M Y H:i', strtotime($row->created_at)) ?></small>
                                            </td>
                                            <td><code><?= $row->slug ?></code></td>
                                            <td>
                                                <?php if ($row->status == 'publish'): ?>
                                                    <span class="badge badge-success px-3">Published</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary px-3">Draft</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?= site_url('cms/pages/sections/' . $row->id) ?>" class="btn btn-sm btn-info" title="Atur Layout">
                                                    Layout
                                                </a>
                                                <a href="<?= site_url('cms/pages/edit/' . $row->id) ?>" class="btn btn-sm btn-warning">
                                                    Edit
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger delete" data-id="<?= $row->id ?>">
                                                    Hapus
                                                </button>
                                        </td>
                                        </tr>
                                    <?php endforeach ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <div class="text-muted">Belum ada data page</div>
                                        </td>
                                    </tr>
                                <?php endif ?>
                            </tbody>
                        </table>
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
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    method: "POST",
                    url: "<?php echo base_url('cms/pages/delete/'); ?>" + id,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            Swal.fire({
                                title: "Berhasil!",
                                text: "Data berhasil dihapus.",
                                icon: "success",
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire("Gagal!", "Data gagal dihapus.", "error");
                        }
                    }
                });
            }
        })
    });
</script>