<main>
	<div class="row">
		<div class="col-12 grid-margin">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title"><?= $title ?></h4>
					<form class="form-sample" method="post" action="<?= base_url('classes/update/'.$classes->id) ?>" enctype="multipart/form-data">
						<input type="hidden" class="form-control" name="id" value="<?= $classes->id ?>"/>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Nama Kelas</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="title" value="<?= $classes->title ?>"/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Kategori</label>
									<div class="col-sm-9">
										<select name="category_id" id="category_id" class="form-control form-select select2">
											<?php foreach($categories as $dt) : ?>
												<option value="<?= $dt->id ?>" <?= $classes->category_id == $dt->id ? 'selected' : '' ; ?>><?= $dt->name ?></option>
											<?php endforeach ?>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-lg-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Gambar</label>
									<div class="col-sm-9">
										<input type="file" class="form-control" name="thumbnail" id="image" onchange="return fileValidation()" />
										<p style='color: red; font-size: 14px;'> *Maksimal File Foto 2 MB</p>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-lg-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label"></label>
									<div class="col-sm-9">
										<div id="slider">
											<?php if (isset($classes->thumbnail)) : ?>
												<img class="img-thumbnail" width="200px" height="200px" src="<?php echo base_url('./upload/classes/'.$classes->thumbnail); ?>" alt="your image" />
												<button type="button" id="delete-thumbnail-btn" class="btn btn-danger btn-sm mt-2">Hapus Gambar</button>
											<?php else : ?>
												<img class="img-thumbnail" width="200px" height="200px" src="<?php echo base_url(); ?>/assets/tambahan/tidak-ada.png" alt="your image" />
											<?php endif ?>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Harga Coret</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" value="<?= $classes->price_promo ?? 0 ?>" name="price_promo"/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Harga</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="price" value="<?= $classes->price ?>"/>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Status</label>
									<div class="col-sm-9">
										<select name="status" class="form-control form-select">
											<option value="PUBLISH" <?= $classes->status == 'PUBLISH' ? 'selected' : '' ; ?>>PUBLISH</option>
											<option value="COMING_SOON" <?= $classes->status == 'COMING_SOON' ? 'selected' : '' ; ?>>COMING_SOON</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-12 col-lg-12">
								<div class="form-group">
									<label for="description">Deskripsi</label>
									<textarea class="form-control" id="description" name="description"><?= $classes->description ?></textarea>
								</div>
							</div>
						</div>
                        <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                        <a href="<?= site_url('classes') ?>" class="btn btn-light">Batal</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<script>
$(document).ready(function() {
	$('#delete-thumbnail-btn').on('click', function() {
		if(confirm('Yakin ingin menghapus gambar?')) {
			$.ajax({
				url: "<?= base_url('classes/delete_thumbnail/'.$classes->id) ?>",
				type: "POST",
				dataType: "json",
				success: function(response) {
					if(response.status === 'success') {
						$('#slider').html('<img class="img-thumbnail" width="200px" height="200px" src="<?= base_url(); ?>/assets/tambahan/tidak-ada.png" alt="your image" />');
					} else {
						alert('Gagal menghapus gambar.');
					}
				},
				error: function() {
					alert('Terjadi kesalahan.');
				}
			});
		}
	});
});
</script>

<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>

<script type="text/javascript">
function fileValidation() {
    var fileInput = document.getElementById('image');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
   
        //Image preview
        if (fileInput.files && fileInput.files[0].size > 2007200) {
            toastr.error('File harus maksimal 2 MB', 'Warning', {
                timeOut: 5000
            }, toastr.options = {
                "closeButton": true
            });
            fileInput.value = '';
            return false;
        } else if (fileInput.files && fileInput.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('slider').innerHTML = '<img width="400px" heiht="300px"  src="' + e.target
                    .result + '"/>';
            };
            reader.readAsDataURL(fileInput.files[0]);
        }
    
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/4.9.2/tinymce.min.js" referrerpolicy="origin"></script>
<script src="https://cdn.jsdelivr.net/npm/@tinymce/tinymce-jquery@1/dist/tinymce-jquery.min.js"></script>
<script>
      $('textarea#description').tinymce({
        height: 500,
        menubar: false,
        plugins: [
          'advlist', 'anchor', 'autolink', 'autosave',
          'charmap', 'code', 'codesample', 'directionality', 'emoticons', 'fullscreen', 'help', 'image', 'importcss',
          'insertdatetime', 'link', 'lists', 'media', 'nonbreaking',
          'pagebreak', 'preview', 'save', 'searchreplace', 'table',
          'visualblocks', 'visualchars', 'wordcount'
        ],
        toolbar: 'undo redo | accordion accordionremove | ' +
          'importword exportword | math | ' +
          'blocks fontfamily fontsize | bold italic underline strikethrough | ' +
          'align numlist bullist | link image | table media | ' +
          'lineheight outdent indent | forecolor backcolor removeformat | ' +
          'charmap emoticons | code fullscreen preview | save print | ' +
          'pagebreak anchor codesample | ltr rtl',
        menubar: 'file edit view insert format tools table help'
      });
    </script>