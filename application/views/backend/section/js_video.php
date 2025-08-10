<script>
$(document).ready(function() {
    // Event listener untuk tombol 'Upload Video'
    $(document).on('click', '.btn-upload', function() {
        // Ambil data-id dari tombol yang diklik
        var sectionId = $(this).data('id');
        
        // Set nilai section_id ke dalam input hidden di modal
        $('#uploadSectionId').val(sectionId);
        
        // Tampilkan modal
        $('#uploadVideoModal').modal('show');
    });

    // Event listener saat form upload disubmit
    $('#uploadVideoForm').on('submit', function(e) {
        e.preventDefault(); // Mencegah form submit default

        // Ambil semua data form
        var formData = $(this).serialize();

        // Kirim data via AJAX
        $.ajax({
            url: "<?= base_url('video/upload') ?>", // Ganti dengan URL endpoint di controller Anda
            method: 'POST',
            data: formData,
            success: function(response) {
                let res = JSON.parse(response);
                if (res.success) {
                    alert('Video berhasil disimpan!');
                    $('#uploadVideoModal').modal('hide'); // Tutup modal
                    location.reload();
                } else {
                    alert('Gagal menyimpan video.');
                }
            },
            error: function(xhr, status, error) {
                console.error("Error:", error);
                alert('Terjadi kesalahan saat menyimpan video.');
            }
        });
    });

    // Event listener untuk tombol Edit Video
    $(document).on('click', '.btn-edit-video', function() {
        var videoId = $(this).data('id');
        
        // Ambil data video dari server via AJAX
        $.ajax({
            url: "<?= base_url('video/get_video/') ?>" + videoId,
            method: 'GET',
            success: function(res) {
                let response = JSON.parse(res);
                console.log(response);
                
                if (response.success) {
                    var data = response.data;
                    // Isi form modal dengan data yang diterima
                    $('#videoId').val(data.id);
                    $('#videoSectionId').val(data.section_id);
                    $('#videoSort').val(data.sort);
                    $('#videoTitleEdit').val(data.title);
                    $('#videoUrlEdit').val(data.video_url);
                    $('#videoDuration').val(data.duration);
                    
                    // Tampilkan modal
                    $('#editVideoModal').modal('show');
                } else {
                    alert('Gagal mengambil data video.');
                }
            },
            error: function(xhr, status, error) {
                console.error("Error:", error);
                alert('Terjadi kesalahan saat mengambil data video.');
            }
        });
    });

    // Event listener untuk form update video
    $('#editVideoForm').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();

        $.ajax({
            url: "<?= base_url('video/update_video') ?>",
            method: 'POST',
            data: formData,
            success: function(res) {
                let response = JSON.parse(res);
                if (response.success) {
                    alert('Video berhasil diperbarui!');
                    $('#editVideoModal').modal('hide');
                    // Refresh datatable
                    location.reload();
                } else {
                    alert('Gagal memperbarui video.');
                }
            },
            error: function(xhr, status, error) {
                console.error("Error:", error);
                alert('Terjadi kesalahan saat memperbarui video.');
            }
        });
    });
    
    // Event listener untuk tombol hapus video
    $('#btnDeleteVideo').on('click', function() {
        var videoId = $('#videoId').val();
        if (confirm("Apakah Anda yakin ingin menghapus video ini?")) {
            $.ajax({
                url: "<?= base_url('video/delete_video/') ?>" + videoId,
                method: 'POST',
                success: function(response) {
                    let res = JSON.parse(response);
                    if (res.success) {
                        alert('Video berhasil dihapus!');
                        $('#editVideoModal').modal('hide');
                        // Refresh datatable
                        location.reload();
                    } else {
                        alert('Gagal menghapus video.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                    alert('Terjadi kesalahan saat menghapus video.');
                }
            });
        }
    });
});
</script>