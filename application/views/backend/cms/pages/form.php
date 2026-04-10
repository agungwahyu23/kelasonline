<main>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h4 class="card-title mb-0"><?= isset($page) ? 'Edit' : 'Tambah' ?> Page</h4>
                </div>
                <div class="card-body">
                    <form action="" method="post">
                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Judul Page</label>
                            <input type="text" name="title" placeholder="Masukkan judul page..." 
                                value="<?= set_value('title', $page->title ?? '') ?>" 
                                class="form-control form-control-lg <?= form_error('title') ? 'is-invalid' : '' ?>">
                            <?= form_error('title') ?>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Status</label>
                            <select name="status" class="form-control <?= form_error('status') ? 'is-invalid' : '' ?>">
                                <option value="draft" <?= set_select('status', 'draft', (isset($page) && $page->status == 'draft')) ?>>Draft</option>
                                <option value="publish" <?= set_select('status', 'publish', (isset($page) && $page->status == 'publish')) ?>>Publish</option>
                            </select>
                            <?= form_error('status') ?>
                        </div>

                        <div class="mt-5">
                            <button type="submit" class="btn btn-primary px-4 py-2 me-2">
                                <i class="fa fa-save me-1"></i> Simpan
                            </button>
                            <a href="<?= site_url('cms/pages') ?>" class="btn btn-light px-4 py-2">
                                <i class="fa fa-times me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <?php if(isset($page)): ?>
        <div class="col-md-12">
            <div class="card shadow-sm border-0 bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title text-white">Informasi Page</h5>
                    <p class="mb-1"><strong>Slug:</strong></p>
                    <p><?= $page->slug ?></p>
                    <p class="mb-1"><strong>Dibuat:</strong></p>
                    <p><?= date('d M Y H:i', strtotime($page->created_at)) ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</main>