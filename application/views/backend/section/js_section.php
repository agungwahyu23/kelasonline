<script>
	// Ajax edit
    $(document).on("click", ".btn-edit", function() {
        var id = $(this).data('id');
        
        $.ajax({
            url: "<?php echo base_url('section/edit/'); ?>" + id,
            method: 'POST',
            data: { id: id },
            success: function(response) {
                let res = JSON.parse(response);
                
                // Isi form dalam modal dengan data yang diterima
                $("#id_edit").val(res.data.sections.id);
                $("#no_edit").val(res.data.sections.no);
                $("#title_edit").val(res.data.sections.title);
                $('#editModal').modal('show'); // Tampilkan modal
            }
        });
    });

    // Ajax Update, Event listener saat form disubmit
    $('#editForm').on('submit', function(e) {
        const id = $('#id_edit').val();
        e.preventDefault(); // Mencegah form dari submit biasa (page reload)

        var formData = $(this).serialize();

        // Kirim data via AJAX
        $.ajax({
            url: "<?php echo base_url('section/update/') ?>" + id,
            method: 'POST',
            data: formData,
            // contentType: 'application/json',
            success: function(response) {
                let res = JSON.parse(response);
                
                if (res.status == true) {
                    alert('Data berhasil disimpan!');
                    $('#editModal').modal('hide');
                    location.reload();
                } else {
                    alert('Gagal menyimpan data: ' + (res.message || 'Terjadi kesalahan.'));
                }
            },
            error: function(xhr, status, error) {
                console.error("Error saving data:", error);
                alert('Terjadi kesalahan saat menyimpan data.');
            }
        });
    });

    // Ajax delete
    $(document).on("click", ".delete", function() {
        var id = $(this).attr("data-id");
        Swal.fire({
            title: 'Hapus data?',
            text: "Yakin anda akan menghapus data?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    method: "POST",
                    url: "<?php echo base_url('section/delete/'); ?>" + id,
                    data: "id=" + id,
                    success: function(data) {
                        location.reload();
                    }
                });
            }
        })
    });
</script>