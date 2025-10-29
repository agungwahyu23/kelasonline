<main>
	<div class="row">
		<div class="col-md-12 grid-margin">
            <div class="row">
                <div class="col">
                    <a href="<?= site_url('my-course') ?>" class="btn btn-primary mb-3">Kembali</a>
                </div>
            </div>
			<div class="row">
				<div class="col-12 col-xl-8 mb-4 mb-xl-0">
                    <h2><?= $current_video['title']; ?></h2>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
        <div class="col-md-12 grid-margin stretch-card">
			<?php
                // contoh konversi
                $youtube_url = $current_video['video_url']; // ex: https://www.youtube.com/watch?v=Xgmd06Gnkjc
                $youtube_id  = null;

                if (preg_match('/v=([^&]+)/', $youtube_url, $matches)) {
                    $youtube_id = $matches[1];
                }

                $embed_url = "https://www.youtube.com/embed/" . $youtube_id;
            ?>
            <iframe 
                width="100%" 
                height="500" 
                src="<?= $embed_url ?>?autoplay=1&rel=0" 
                title="YouTube video player" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
            </iframe>
		</div>

        <?php if (!empty($current_video['content'])): ?>
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-file-document-outline"></i> Materi Pembelajaran
                    </h5>
                </div>
                <div class="card-body content-body">
                    <!-- Output HTML dari WYSIWYG editor -->
                    <?= $current_video['content'] ?>
                </div>
            </div>
        <?php endif; ?>

	</div>
    
    <img src="https://www.angon.co.id/wp-content/uploads/2023/10/1686539179.png" alt="" width="100px" height="100px" data-bs-toggle="modal" data-bs-target="#exampleModal">

    <div class="row">
        <div class="col">
            <div class="mt-3 text-right">
            <a href="<?= site_url("course/complete/{$class_id}/{$section_id}/{$video_id}") ?>"  class="btn btn-primary">
                Complete & Next
            </a>
        </div>

        </div>
    </div>
</main>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Judul materi</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Ini teks materi
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>