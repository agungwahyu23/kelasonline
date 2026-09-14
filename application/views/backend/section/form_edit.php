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

                    <!-- tambahkan id pada form -->
                    <form class="form-sample" id="form-edit" method="post" action="<?= base_url('video/update/' . $video->id) ?>" enctype="multipart/form-data">
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Judul Video <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="title" 
                                           value="<?= set_value('title', $video->title) ?>" 
                                           placeholder="Masukkan judul video" required/>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Urutan <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="sort" 
                                           value="<?= set_value('sort', $video->sort) ?>" min="1" required/>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Parent (Materi Induk) <span class="text-muted small">(Opsional)</span></label>
                                    <select name="parent_id" id="parent_id" class="form-control form-select">
                                        <option value="">-- Tidak Ada Parent --</option>
                                        <?php if (!empty($parent_options)): ?>
                                            <?php foreach ($parent_options as $option): ?>
                                                <option value="<?= $option['id'] ?>" 
                                                    <?= (isset($video->parent_id) && $video->parent_id == $option['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($option['title']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <small class="form-text text-muted">
                                        Pilih materi induk untuk membuat sub-materi
                                    </small>
                                </div>
                            </div>

                        <?php
                            $is_video_selected = set_value('is_video', isset($video->is_video) ? $video->is_video : 'N');
                            $video_url_val = set_value('video_url', isset($video->video_url) ? $video->video_url : '');
                        ?>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="">Sertakan Materi Video</label>
                                    <select name="is_video" id="is_video" class="form-control form-select">
                                        <option value="N" <?= ($is_video_selected === 'N') ? 'selected' : '' ?>>Tidak</option>
                                        <option value="Y" <?= ($is_video_selected === 'Y') ? 'selected' : '' ?>>Ya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group" id="input_video" style="<?= (trim($video_url_val) !== '' || $is_video_selected === 'Y') ? '' : 'display:none;' ?>">
                                    
                                    <label>URL Video</label>
                                    <input type="text" class="form-control" name="video_url" value="<?= $video_url_val ?>" 
                                           placeholder="https://www.youtube.com/watch?v=xxxxx atau link video lainnya" 
                                           id="video_url"
                                           <?= $is_video_selected === 'Y' ? 'required' : '' ?>/>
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
                            <label>File yang Telah Diupload</label>
                            <?php if (!empty($video_files)): ?>
                                <div class="list-group">
                                    <?php foreach ($video_files as $file): ?>
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <span><?= htmlspecialchars($file->title) ?></span>
                                            <div>
                                                <a href="<?= base_url('video/download/' . $file->id) ?>" class="btn btn-sm btn-info">
                                                    <i class="mdi mdi-download"></i> Download
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger delete-file" data-file-id="<?= $file->id ?>">
                                                    <i class="mdi mdi-delete"></i> Hapus
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">Belum ada file yang diupload</p>
                            <?php endif; ?>
                        </div>

                        <script>
                        document.querySelectorAll('.delete-file').forEach(btn => {
                            btn.addEventListener('click', function() {
                                const fileId = this.getAttribute('data-file-id');
                                Swal.fire({
                                    title: 'Hapus File?',
                                    text: 'File akan dihapus secara permanen',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonText: 'Hapus'
                                }).then(result => {
                                    if (result.isConfirmed) {
                                        fetch('<?= base_url("section/deleteFile/") ?>' + fileId, {
                                            method: 'POST',
                                            headers: {
                                                'X-Requested-With': 'XMLHttpRequest'
                                            }
                                        })
                                        .then(res => res.json())
                                        .then(data => {
                                            if (data.success) {
                                                Swal.fire({
                                                    title: 'Berhasil!',
                                                    text: data.message || 'File berhasil dihapus',
                                                    icon: 'success',
                                                    timer: 1500
                                                }).then(() => {
                                                    location.reload();
                                                });
                                            } else {
                                                Swal.fire('Gagal!', data.message || 'Gagal menghapus file', 'error');
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error:', error);
                                            Swal.fire('Error!', 'Terjadi kesalahan: ' + error.message, 'error');
                                        });
                                    }
                                });
                            });
                        });
                        </script>

                        <div class="form-group">
                            <label>Materi Text / Konten</label>
                            <textarea id="summernote" name="content"><?= set_value('content', $video->content) ?></textarea>
                            <small class="form-text text-muted">
                                Anda bisa menambahkan text, gambar, tabel, dan format lainnya menggunakan editor di atas.
                            </small>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="mdi mdi-content-save"></i> Update
                            </button>
                            <a href="<?= site_url('section/index/' . $section->class_id) ?>" class="btn btn-light">
                                <i class="mdi mdi-close"></i> Batal
                            </a>
                            <a href="<?= base_url('video/delete/' . $video->id .'?section='.$section->class_id) ?>" class="btn btn-light">
                                <i class="mdi mdi-close"></i> Hapus
                            </a>
                        </div>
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
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>
				<div class="modal-body">
                    <!-- tambahkan inputan hidden disini -->
                    <input type="hidden" name="image_id" id="image_id">
                    <input type="hidden" name="image_id_edit" id="image_id_edit">
					<div class="mb-3">
						<label>Judul Materi</label>
						<input type="text" name="title" class="form-control" id="title" required>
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