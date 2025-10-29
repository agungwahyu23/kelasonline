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

                    <form class="form-sample" method="post" action="<?= base_url('video/store/' . $section->id) ?>">
                        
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
                        </div>

                        <div class="form-group">
                            <label>URL Video</label>
                            <input type="url" class="form-control" name="video_url" 
                                   value="<?= set_value('video_url') ?>" 
                                   placeholder="https://www.youtube.com/watch?v=xxxxx atau link video lainnya"/>
                            <small class="form-text text-muted">
                                Support: YouTube, Vimeo, atau link video langsung. Kosongkan jika hanya materi text.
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
                        <a href="<?= site_url('video/index/' . $section->id) ?>" class="btn btn-light">
                            <i class="mdi mdi-close"></i> Batal
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>


<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">

<!-- Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

<script>
$(document).ready(function() {
    // Auto-fill sort number
    $.ajax({
        url: '<?= base_url('videos/get_next_sort/' . $section->id) ?>',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            $('#sortNumber').val(data.next_sort);
        }
    });

    // Initialize Summernote
    $('#summernote').summernote({
        height: 500,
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
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onImageUpload: function(files) {
                uploadImage(files[0]);
            }
        }
    });

    // Upload image function
    function uploadImage(file) {
        var data = new FormData();
        data.append("file", file);
        
        $.ajax({
            url: '<?= base_url('video/upload_image') ?>',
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
});
</script>