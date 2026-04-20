<main>
    <div class="row">
        <div class="col-md-7 grid-margin stretch-card">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h4 class="card-title mb-0"><?= isset($menu) ? 'Edit' : 'Tambah' ?> Menu Navbar</h4>
                </div>
                <div class="card-body">
                    <form action="" method="post">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Nama Menu</label>
                            <input type="text" name="name" placeholder="Contoh: Beranda, Tentang Kami" 
                                value="<?= set_value('name', $menu->name ?? '') ?>" 
                                class="form-control <?= form_error('name') ? 'is-invalid' : '' ?>">
                            <?= form_error('name') ?>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold">URL / Link</label>
                            <input type="text" name="url" placeholder="Contoh: home, /about, https://google.com" 
                                value="<?= set_value('url', $menu->url ?? '') ?>" 
                                class="form-control <?= form_error('url') ? 'is-invalid' : '' ?>">
                            <small class="text-muted">Gunakan slug halaman atau URL lengkap.</small>
                            <?= form_error('url') ?>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">Parent Menu</label>
                                    <select name="parent_id" class="form-control">
                                        <option value="0">-- Main Menu --</option>
                                        <?php foreach($cms_menus as $m): ?>
                                            <?php if(isset($menu) && $m->id == $menu->id) continue; ?>
                                            <?php if($m->parent_id == 0): ?>
                                            <option value="<?= $m->id ?>" <?= set_select('parent_id', $m->id, (isset($menu) && $menu->parent_id == $m->id)) ?>>
                                                <?= $m->name ?>
                                            </option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">Urutan (Position)</label>
                                    <input type="number" name="position" value="<?= set_value('position', $menu->position ?? 0) ?>" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary px-4 py-2 me-2">
                                <i class="fa fa-save me-1"></i> Simpan Menu
                            </button>
                            <a href="<?= site_url('cms/menu') ?>" class="btn btn-light px-4 py-2">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="card shadow-sm border-0 border-left-primary">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fa fa-info-circle me-2"></i>Panduan Menu</h5>
                    <ul class="text-muted small">
                        <li class="mb-2"><strong>Main Menu:</strong> Menu utama yang akan muncul di navbar.</li>
                        <li class="mb-2"><strong>Parent Menu:</strong> Jika dipilih, menu ini akan menjadi dropdown di bawah menu induknya.</li>
                        <li class="mb-2"><strong>URL:</strong> Bisa berupa internal link (slug) atau link eksternal (http/https).</li>
                        <li class="mb-0"><strong>Posisi:</strong> Angka urutan tampilan dari kiri ke kanan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>