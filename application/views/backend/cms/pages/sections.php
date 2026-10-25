<main>
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-1 text-primary">Layout Builder: <?= $page->title ?></h4>
                            <p class="mb-0 text-muted small">Kelola urutan dan konten section untuk halaman ini.</p>
                        </div>
                        <a href="<?= site_url('cms/pages') ?>" class="btn btn-light btn-sm">
                            <i class="fa fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">Urutan Sections</h5>
                </div>
                <div class="card-body">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                    <?php endif; ?>

                    <div id="section-list">
                        <?php if(!empty($sections)): ?>
                            <?php foreach($sections as $s): ?>
                                <div class="card border mb-3 section-item">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary text-white p-2 rounded me-3">
                                                    <i class="fa fa-layer-group"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 font-weight-bold text-uppercase"><?= str_replace('_', ' ', $s->section_type) ?></h6>
                                                    <small class="text-muted">Section ID: #<?= $s->id ?></small>
                                                </div>
                                            </div>
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-info" data-bs-toggle="collapse" data-bs-target="#edit-<?= $s->id ?>">
                                                    <i class="fa fa-edit me-1"></i> Edit Konten
                                                </button>
                                                <a href="<?= site_url('cms/pages/delete_section/' . $s->id . '/' . $page->id) ?>" 
                                                   class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus section ini?')">
                                                    Hapus
                                                </a>
                                            </div>
                                        </div>

                                        <div class="collapse mt-3" id="edit-<?= $s->id ?>">
                                            <hr>
                                            <form action="<?= site_url('cms/pages/update_section_content/' . $s->id . '/' . $page->id) ?>" method="post">
                                                <?php 
                                                    $comp = $s->components[0] ?? null;
                                                    $content = json_decode($comp ? $comp->content : '{}', true);
                                                    $partial_path = "backend/cms/pages/sections/" . $s->section_type;
                                                    
                                                    // Check if partial exists, otherwise use default
                                                    if (!file_exists(APPPATH . 'views/' . $partial_path . '.php')) {
                                                        $partial_path = "backend/cms/pages/sections/default";
                                                    }
                                                    
                                                    $this->load->view($partial_path, ['content' => $content]);
                                                ?>
                                                <input type="hidden" name="component_id" value="<?= $comp ? $comp->id : '' ?>">

                                                <button type="submit" class="btn btn-primary btn-sm mt-2">Update Konten</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-5 border rounded bg-light">
                                <p class="text-muted mb-0">Belum ada section yang ditambahkan.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="card-title mb-0 text-white">Tambah Section Baru</h5>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('cms/pages/add_section/' . $page->id) ?>" method="post">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Pilih Tipe Section</label>
                            <select name="section_type" class="form-control" required>
                                <option value="">-- Pilih Tipe --</option>
                                <option value="hero-banner">Hero Banner</option>
                                <option value="services-area">Services Area</option>
                                <option value="topic-area">Kategori Kursus (Topic Area)</option>
                                <option value="courses-area">Kelas Unggulan (Courses Area)</option>
                                <option value="about-area">About Area</option>
                                <option value="faq">FaQ Section</option>
                                <option value="maps">Maps</option>
                                <option value="contact">Kontak</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fa fa-plus me-1"></i> Tambah ke Layout
                        </button>
                    </form>

                    <hr>
                    <div class="alert alert-info border-0 p-3 small mb-0">
                        <i class="fa fa-lightbulb me-2"></i><strong>Tips:</strong><br>
                        Anda bisa menambahkan section yang sama berkali-kali (misal: Banner di atas dan di bawah).
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
