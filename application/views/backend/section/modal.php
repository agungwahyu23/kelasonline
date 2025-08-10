<!-- Modal -->
<div class="modal fade" id="formAddModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog">
        <form action="<?= base_url('section/store') ?>" method="post" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Section</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="class_id" value="<?= $classes->id ?>">
                    <div class="mb-3">
                        <label for="no">Nomor Urut</label>
                        <input type="number" class="form-control" id="no" name="no">
                    </div>

                    <div class="mb-3">
                        <label for="title">Nama Section</label>
                        <input type="text" class="form-control" id="title" name="title">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
	</div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog">
        <form method="post" enctype="multipart/form-data" id="editForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Section</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id_edit" name="id" value="">
                    <input type="hidden" id="class_id" name="class_id" value="<?= $classes->id ?>">
                    <div class="mb-3">
                        <label for="no">Nomor Urut</label>
                        <input type="number" class="form-control" id="no_edit" name="no">
                    </div>

                    <div class="mb-3">
                        <label for="title">Nama Section</label>
                        <input type="text" class="form-control" id="title_edit" name="title">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
	</div>
</div>

<!-- Modal Upload -->
<div class="modal fade" id="uploadVideoModal" tabindex="-1" role="dialog" aria-labelledby="uploadVideoModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="uploadVideoModalLabel">Upload Video</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form id="uploadVideoForm">
				<div class="modal-body">
					<input type="hidden" name="section_id" id="uploadSectionId">
					<div class="form-group">
						<label for="videoTitle">Judul Video</label>
						<input type="text" class="form-control" id="videoTitle" name="title" required>
					</div>
					<div class="form-group">
						<label for="videoUrl">URL Video</label>
						<input type="url" class="form-control" id="videoUrl" name="video_url" required>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-primary">Simpan Video</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal Update Video -->
<div class="modal fade" id="editVideoModal" tabindex="-1" role="dialog" aria-labelledby="editVideoModalLabel"
	aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="editVideoModalLabel">Edit Video</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form id="editVideoForm">
				<div class="modal-body">
					<input type="hidden" name="id" id="videoId">
					<input type="hidden" name="section_id" id="videoSectionId">
					<div class="form-group">
						<label for="videoSort">Urutan</label>
						<input type="number" class="form-control" id="videoSort" name="sort">
					</div>
					<div class="form-group">
						<label for="videoTitleEdit">Judul Video</label>
						<input type="text" class="form-control" id="videoTitleEdit" name="title" required>
					</div>
					<div class="form-group">
						<label for="videoUrlEdit">URL Video</label>
						<input type="url" class="form-control" id="videoUrlEdit" name="video_url" required>
					</div>
					<div class="form-group">
						<label for="videoDuration">Duration (menit)</label>
						<input type="text" class="form-control" id="videoDuration" name="duration">
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
					<button type="button" class="btn btn-danger" id="btnDeleteVideo">Hapus</button>
					<button type="submit" class="btn btn-primary">Update</button>
				</div>
			</form>
		</div>
	</div>
</div>