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

                    <form class="form-sample" method="post" action="<?= base_url('video/update/' . $video->id) ?>" enctype="multipart/form-data">
                        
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
                            <label>Materi Text / Konten</label>
                            <textarea id="summernote" name="content"><?= set_value('content', $video->content) ?></textarea>
                            <small class="form-text text-muted">
                                Anda bisa menambahkan text, gambar, tabel, dan format lainnya menggunakan editor di atas.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="mdi mdi-content-save"></i> Update
                        </button>
                        <a href="<?= site_url('section/index/' . $section->id) ?>" class="btn btn-light">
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
					<div class="mb-3">
						<label>Judul Materi</label>
						<input type="text" name="title" class="form-control" required>
					</div>
					<div class="mb-3">
						<label>Deskripsi</label>
						<textarea name="description" class="form-control" rows="2" required></textarea>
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

<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">

<!-- Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Summernote
    $('#summernote').summernote({
        height: 300,
        placeholder: 'Tulis materi text di sini...',
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video', 'audio', 'insertMateri']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onImageUpload: function(files) {
                uploadImage(files[0]);
            }
        },
        buttons: {
            audio: function (context) {
                var ui = $.summernote.ui;
                return ui.button({
                contents: '<i class="note-icon-music"></i> Audio',
                tooltip: 'Insert Audio',
                click: function () {
                    currentContext = context; // simpan editor aktif
                    $('#audioFile').val('');
                    $('#audioUploadStatus').text('');
                    $('#audioModal').modal('show'); // tampilkan modal bootstrap
                }
                }).render();
            },
            insertMateri: function(context) {
                var ui = $.summernote.ui;
                return ui.button({
                    contents: '<i class="note-icon-picture"></i> Materi Gambar',
                    tooltip: 'Upload Materi Gambar',
                    click: function() {
                    $('#materiModal').modal('show');
                    }
                }).render();
            }
        }
    });

    // Upload image function
    function uploadImage(file) {
        var data = new FormData();
        data.append("file", file);
        
        $.ajax({
            url: '<?= base_url('videos/upload_image') ?>',
            cache: false,
            contentType: false,
            processData: false,
            data: data,
            type: "POST",
            success: function(response) {
                var res = JSON.parse(response);
                if (res.url) {
                    $('#summernote').summernote('insertImage', res.url);
                } else {
                    alert('Upload gagal: ' + res.error);
                }
            },
            error: function(data) {
                alert('Upload gagal');
            }
        });
    }

    // upload audio
    $('#audioUploadForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $('#audioUploadStatus').text('Mengunggah audio...');

        $.ajax({
        url: '<?= base_url('video/upload_audio') ?>',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            var res = JSON.parse(response);
            if (res.url) {
                var audioEl = document.createElement('audio');
                audioEl.controls = true;
                audioEl.src = res.url;
                currentContext.invoke('editor.insertNode', audioEl);
                $('#audioModal').modal('hide');
            } else {
                $('#audioUploadStatus').text('Gagal: URL tidak ditemukan di respon.');
            }
        },
        error: function(xhr) {
            $('#audioUploadStatus').text('Upload gagal. Pastikan format audio benar.');
        }
        });
    });

    // upload image modal
    $('#materiUploadForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $('#uploadStatus').text('Mengunggah...');

        $.ajax({
            url: '<?= base_url('video/upload_materi_temp') ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
            try {
                var data = JSON.parse(res);
                console.log(data);
                
                
                if (data.url) {
                    // Tambahkan gambar ke editor dengan atribut data-id
                    var img = $('<img>')
                        .attr('src', data.url)
                        .attr('data-materi-id', data.id)
                        .addClass('materi-gambar')
                        .css('cursor', 'pointer')
                        .css('max-width', '100%');

                    $('#summernote').summernote('insertNode', img[0]);
                    $('#materiModal').modal('hide');
                } else {
                    $('#uploadStatus').text('Gagal: ' + data.error);
                }
            } catch (e) {
                $('#uploadStatus').text('Respon tidak valid.');
            }
            },
            error: function() {
                $('#uploadStatus').text('Upload gagal.');
            }
        });
    });

    $('#btnCancel').on('click', function() {
        $.get('<?= base_url('video/discard_temp_files') ?>');
    });

    // show/hide input_video based on video_url content and is_video select
    function updateInputVideoVisibility() {
        var videoVal = $.trim($('#video_url').val());
        var selectVal = $('#is_video').val();

        if (videoVal.length > 0) {
            // If there's a URL, always show the input and set select to 'Y'
            $('#input_video').show();
            $('#is_video').val('Y');
        } else {
            // Otherwise follow the select's value
            if (selectVal === 'Y') {
                $('#input_video').show();
            } else {
                $('#input_video').hide();
            }
        }
    }

    // initial check on load
    updateInputVideoVisibility();

    // when select changes, update visibility and required attribute
    $('#is_video').on('change', function(){
        var val = $(this).val();
        var $videoUrl = $('#video_url');
        
        if (val === 'Y') {
            $('#input_video').show();
            $videoUrl.prop('required', true);
        } else {
            $('#input_video').hide();
            $videoUrl.prop('required', false);
            $videoUrl.val(''); // Clear the value when hidden
        }
    });

    // if video_url is edited by user, update visibility dynamically
    $('#video_url').on('input paste change', function() {
        updateInputVideoVisibility();
    });
});
</script>