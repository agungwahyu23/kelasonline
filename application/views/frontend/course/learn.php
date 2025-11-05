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
            <?php if (!empty($current_video['video_url'])): ?>
            <iframe 
                width="100%" 
                height="500" 
                src="<?= $embed_url ?>?autoplay=1&rel=0" 
                title="YouTube video player" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
            </iframe>
            <?php endif; ?>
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

        <?php if (!empty($download_materials)): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="mdi mdi-file-download-outline"></i> Materi Download
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($download_materials as $material): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <div class="category" style="background: #fff; border-radius: 10px; transition: all 0.3s ease; box-shadow: 0px 5px 15px 0px rgba(0, 0, 0, 0.05);">
                                <div class="category-content-box" style="padding: 30px 20px; text-align: center;">
                                    <div class="topic-content" style="position: relative;">
                                        <a href="<?= base_url('upload/materi_download/' . $material->attachment) ?>" target="_blank" class="text-decoration-none">
                                            <?php
                                            // Get file extension
                                            $file_ext = pathinfo($material->attachment, PATHINFO_EXTENSION);
                                            // Show appropriate icon based on file type
                                            $icon_class = 'mdi-file-document';
                                            if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                                $icon_class = 'mdi-file-image';
                                            } elseif (in_array($file_ext, ['pdf'])) {
                                                $icon_class = 'mdi-file-pdf';
                                            } elseif (in_array($file_ext, ['doc', 'docx'])) {
                                                $icon_class = 'mdi-file-word';
                                            } elseif (in_array($file_ext, ['ppt', 'pptx'])) {
                                                $icon_class = 'mdi-file-powerpoint';
                                            }
                                            ?>
                                            <div style="margin-bottom: 15px;">
                                                <i class="mdi <?= $icon_class ?>" style="font-size: 3rem; color: #2d3092;"></i>
                                            </div>
                                            <h5 style="font-size: 16px; font-weight: 600; margin-bottom: 5px; color: #222222;">
                                                <?= pathinfo($material->title, PATHINFO_FILENAME) ?>
                                            </h5>
                                            <span style="display: inline-block; padding: 4px 10px; background: #f9f9ff; border-radius: 4px; font-size: 12px; color: #555;">
                                                <?= strtoupper($file_ext) ?>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

	</div>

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

<!-- Modal Detail Materi -->
<div class="modal fade" id="materiDetailModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="materiTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="materiDescription"></div>
    </div>
  </div>
</div>

