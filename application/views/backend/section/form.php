<main>
    <div class="row">
        <div class="col-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title"><?= $title ?></h4>
                    <p class="text-muted">Section: <?= $section->title ?></p>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <form class="form-sample" method="post" action="<?= base_url('video/store/' . $section->id) ?>" enctype="multipart/form-data">
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Judul Video <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="title" 
                                           value="<?= set_value('title') ?>" 
                                           placeholder="Masukkan judul video" required/>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Urutan <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="sort" id="sortNumber"
                                           value="<?= set_value('sort') ?>" min="1" required/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Durasi <span class="text-danger"></span></label>
                                    <input type="number" class="form-control" name="duration" value="<?= set_value('duration') ?>"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Parent (Materi Induk) <span class="text-muted small">(Opsional)</span></label>
                                    <select name="parent_id" id="parent_id" class="form-control form-select">
                                        <option value="">-- Tidak Ada Parent --</option>
                                        <?php if (!empty($parent_options)): ?>
                                            <?php foreach ($parent_options as $option): ?>
                                                <option value="<?= $option['id'] ?>">
                                                    <?= htmlspecialchars($option['title']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <small class="form-text text-muted">
                                        Pilih materi induk untuk membuat sub-materi (opsional)
                                    </small>
                                </div>
                            </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="">Sertakan Materi Video</label>
                                    <select name="is_video" id="is_video" class="form-control form-select">
                                        <option value="N">Tidak</option>
                                        <option value="Y">Ya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                            	<div class="form-group" id="input_video">
                            		<label>URL Video</label>
                            		<input type="url" class="form-control" name="video_url"
                            			value="<?= set_value('video_url') ?>"
                            			placeholder="https://www.youtube.com/watch?v=xxxxx atau link video lainnya" />
                            		<small class="form-text text-muted">
                            			Support: YouTube, Vimeo, atau link video langsung. Kosongkan jika hanya materi
                            			text.
                            		</small>
                            	</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Upload File</label>
                            <input type="file" class="form-control" name="file_download[]" 
                                   value="<?= set_value('file_download') ?>" 
                                   placeholder="Upload File" multiple/>
                            <small class="form-text text-muted">
                                Support: pdf, docx, xls, ppt
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Materi Text / Konten</label>
                            <textarea id="summernote" name="content"><?= set_value('content') ?></textarea>
                            <small class="form-text text-muted">
                                Anda bisa menambahkan text, gambar, tabel, dan format lainnya menggunakan editor di atas.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="mdi mdi-content-save"></i> Simpan
                        </button>
                        <a href="<?= site_url('section/index/' . $section->id) ?>" class="btn btn-light" id="btnCancel">
                            <i class="mdi mdi-close"></i> Batal
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal Upload Audio -->
<div class="modal fade" id="audioModal" tabindex="-1" aria-labelledby="audioModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<form id="audioUploadForm" enctype="multipart/form-data">
            <input class="form-control" type="hidden" id="type" name="type" required>
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="audioModalLabel">Upload Audio</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label for="audioFile" class="form-label">Pilih file audio (MP3/WAV)</label>
						<input class="form-control" type="file" id="audioFile" name="audio" accept="audio/*" required>
					</div>
					<div id="audioUploadStatus" class="text-muted small"></div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary">Upload</button>
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
				</div>
			</div>
		</form>
	</div>
</div>

<!-- Modal Upload Materi -->
<div class="modal fade" id="materiModal" tabindex="-1" aria-labelledby="materiModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<form id="materiUploadForm" enctype="multipart/form-data">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Upload Materi Gambar</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal">X</button>
				</div>
				<div class="modal-body">
                    <input type="hidden" name="image_id" id="image_id">
					<div class="mb-3">
						<label>Judul Materi</label>
						<input type="text" name="title" id="title_m" class="form-control" required> <!-- tambah id title_m disini -->
					</div>
					<div class="mb-3">
						<label>Deskripsi</label>
						<textarea name="description" class="form-control" rows="2" id="summernoteModal" required></textarea>
					</div>
					<div class="mb-3">
						<label>Pilih Gambar</label>
						<input type="file" name="file" class="form-control" accept="image/*" required>
					</div>
					<div id="uploadStatus"></div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary">Upload</button>
				</div>
			</div>
		</form>
	</div>
</div>

<?php include('js.php') ?>