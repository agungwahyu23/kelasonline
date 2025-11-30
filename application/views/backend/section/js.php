<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">

<style>
    /* Style untuk mengatur z-index modal */
    .modal {
        z-index: 1050;
    }
    .modal-backdrop {
        z-index: 1040;
    }
    .modal.increment-z {
        z-index: 1052 !important;
    }
    .modal-backdrop.increment-z {
        z-index: 1051 !important;
    }
    
    /* Fix untuk nested modal scroll */
    .modal-open .modal {
        overflow-x: hidden;
        overflow-y: auto !important;
    }
    
    .modal-open .modal.show {
        padding-right: 0 !important;
    }
    
    body.modal-open {
        overflow: hidden;
        padding-right: 0 !important;
    }
    
    .modal-stack {
        overflow-y: auto !important;
    }
</style>

<!-- Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

<script>
$(document).ready(function() {
    // Fungsi untuk mengatur z-index modal
    $(document).on('show.bs.modal', '.modal', function () {
        var $modal = $(this);
        var zIndex = 1050 + (10 * $('.modal:visible').length);
        
        // Tambahkan class untuk increment z-index
        $('.modal:visible').addClass('increment-z');
        $('.modal-backdrop:visible').addClass('increment-z');
        
        // Tambahkan class untuk nested modal scroll
        $('body').addClass('modal-stack');
        
        // Atur z-index untuk modal baru
        $modal.css('z-index', zIndex);
        setTimeout(function() {
            $('.modal-backdrop:last').css('z-index', zIndex - 1);
        }, 0);

        // Fix untuk scroll
        $(this).css('overflow-y', 'auto');
    });

    $(document).on('hidden.bs.modal', '.modal', function () {
        // Hapus class increment-z saat modal ditutup
        $('.modal:visible:last').removeClass('increment-z');
        $('.modal-backdrop:visible:last').removeClass('increment-z');
        
        // Periksa jika masih ada modal yang visible
        if ($('.modal:visible').length) {
            $('body').addClass('modal-open');
        } else {
            $('body').removeClass('modal-stack');
        }
    });

    // Tambahan untuk memastikan scroll berfungsi pada nested modal
    $(document).on('shown.bs.modal', '.modal', function () {
        if ($('.modal:visible').length > 1) {
            $('.modal-stack .modal-dialog').css('overflow-y', 'auto');
        }
    });

    // Auto-fill sort number
    $.ajax({
        url: '<?= base_url('videos/get_next_sort/' . $section->id) ?>',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            $('#sortNumber').val(data.next_sort);
        }
    });

    // Initialize Summernote untuk mengisi data summernote di halaman (bukan modal)
    $('#summernote').summernote({
        height: 500,
        placeholder: 'Tulis materi text di sini...',
        popover: {
            image: [
                ['image', ['resizeFull', 'resizeHalf', 'resizeQuarter', 'resizeNone']],
                ['float', ['floatLeft', 'floatRight', 'floatNone']],
                ['remove', ['removeMedia']],
                ['edit', ['editImage']]
            ]
        },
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
                uploadImage(files[0], 'master');
            }
        },
        buttons: {
            editImage: editImageButton,
            audio: function (context) {
                var ui = $.summernote.ui;
                return ui.button({
                contents: '<i class="note-icon-music"></i> Audio',
                tooltip: 'Insert Audio',
                click: function () {
                    currentContext = context; // simpan editor aktif
                    $('#type').val('master');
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
                        $('#title').val('');
                        $('#file_img').val('');
                        $('#image_id').val('');
                        $('#image_id_edit').val('');
                        $('#uploadStatus').text('');
                        $('#summernoteModal').summernote('code', null);
                    $('#materiModal').modal('show');
                    }
                }).render();
            }
        }
    });

    function editImageButton(context) {
        var ui = $.summernote.ui;
        return ui.button({
            contents: '<i class="note-icon-pencil"></i>',
            tooltip: 'Edit Image',
            click: function () {
                var $img = $(context.invoke('restoreTarget'));

                $('#image_id_edit').val('edit_materi_img'); // set
                $('#image_id').val($img.attr('data-materi-id'));//set
                var img_id_type = $('#image_id_edit').val(); // get
                var img_id = $('#image_id').val();//get
                var url = '<?= base_url('video/get_materi_detail/') ?>'+img_id;
                
                if (img_id_type == 'edit_materi_img') {
                    $.ajax({
                        url: '<?= base_url('video/get_materi_detail/') ?>'+img_id,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            var res = JSON.stringify(data);
                            try {
                                
                                $('#title').val(data.title);
                                $('#summernoteModal').summernote('code', data.description); 
    
                                $('#image_id').val($img.attr('data-materi-id'));
                                // Simpan target global
                                window.currentImage = $img;
    
                                $('#materiModal').modal('show');
                            } catch (error) {
                                console.log("salah");
                            }
                        }
                    });
                }else{
                    // Isi modal
                    $('#editImageUrl').val($img.attr('src'));
                    $('#editImageAlt').val($img.attr('alt'));
                    $('#editImageWidth').val($img.width());
    
                    // $('#image_id').val($img.attr('data-materi-id'));
                    // Simpan target global
                    window.currentImage = $img;
    
                    $('#materiModal').modal('show');
                }

            }
        }).render();
    }

    // Initialize Summernote Modal untuk memproses summernote di modal tapi upload image tidak digunakan karena tidak dipakai di toolbar
    $('#summernoteModal').summernote({
        height: 100,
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
            ['insert', ['audio']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onImageUpload: function(files) {
                uploadImage(files[0], 'modal');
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
                    $('#type').val('modal');
                    $('#audioFile').val('');
                    $('#audioUploadStatus').text('');
                    setTimeout(function() {
                        $('#audioModal').modal('show');
                    }, 50); // Delay kecil untuk memastikan modal muncul di atas
                }
                }).render();
            }
        }
    });

    // Upload image function
    function uploadImage(file, type) {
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
                    if (type == 'master') {
                        $('#summernote').summernote('insertImage', res.url);
                    }else{
                        $('#summernoteModal').summernote('insertImage', res.url);
                    }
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

    // upload image modal untuk proses materi modal lalu masuk ke summernote master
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
                
                if (data.url) {
                    if (data.mode === 'edit' && window.currentImage) {
                        window.currentImage.attr('src', data.url);
                        window.currentImage.attr('data-materi-id', data.id);
                        $('#materiModal').modal('hide');
                        return;
                    }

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

    $('#form-edit').on('submit', function () {
        // Sinkronisasi konten Summernote ke textarea
        let editorContent = $('#summernote').summernote('code');
        $('#summernote').val(editorContent);
    });
});
</script>