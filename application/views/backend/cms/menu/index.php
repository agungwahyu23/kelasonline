<main>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="card-title mb-0">Kelola Menu Navbar</h4>
                        <?php if(can('create.cms_menu')): ?>
                            <a class="btn btn-primary btn-round" href="<?= site_url('cms/menu/create') ?>">
                                <i class="fa fa-plus me-1"></i> Tambah Menu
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
                        <table id="dataTable" class="table table-hover" style="width:100%">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%">Pos</th>
                                    <th>Nama Menu</th>
                                    <th>URL / Link</th>
                                    <th>Parent</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($menu)): ?>
                                    <?php foreach ($menu as $row) : ?>
                                        <tr>
                                            <td><span class="badge badge-light border"><?= $row->position ?></span></td>
                                            <td><strong><?= $row->name ?></strong></td>
                                            <td><code><?= $row->url ?></code></td>
                                            <td>
                                                <?php 
                                                    if($row->parent_id == 0) {
                                                        echo '<span class="text-muted">Main Menu</span>';
                                                    } else {
                                                        foreach($menu as $m) {
                                                            if($m->id == $row->parent_id) echo $m->name;
                                                        }
                                                    }
                                                ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="<?= site_url('cms/menu/edit/' . $row->id) ?>" class="btn btn-sm btn-outline-warning">
                                                        Edit
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-outline-danger delete" data-id="<?= $row->id ?>">
                                                        Hapus
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada menu</td>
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
            title: 'Hapus menu?',
            text: "Menu akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    method: "POST",
                    url: "<?php echo base_url('cms/menu/delete/'); ?>" + id,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            Swal.fire("Berhasil!", "Menu berhasil dihapus.", "success").then(() => {
                                window.location.reload();
                            });
                        }
                    }
                });
            }
        })
    });
</script>