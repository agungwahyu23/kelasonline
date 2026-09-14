<div class="row">
        <div class="col-12">
            <div class="card" id="no-copy">
                <div class="card-body">
                    <!-- Cek apakah ini Video atau Quiz -->
                    <?php if (isset($current_video['content_type']) && $current_video['content_type'] == 'quiz'): ?>
                        
                        <!-- ========== QUIZ CONTENT ========== -->
                        <h3 class="mb-3">
                            <i class="mdi mdi-clipboard-text text-info"></i> 
                            <?= htmlspecialchars($current_video['title']) ?>
                        </h3>

                        <?php if (!empty($current_video['description'])): ?>
                            <div class="alert alert-info">
                                <?= nl2br(htmlspecialchars($current_video['description'])) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Quiz Info Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h6>Passing Score</h6>
                                        <h4><?= $current_video['passing_score'] ?>%</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h6>Durasi</h6>
                                        <h4><?= $current_video['duration'] ? $current_video['duration'] . ' menit' : 'Unlimited' ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h6>Max Attempts</h6>
                                        <h4><?= $current_video['max_attempts'] ?: 'Unlimited' ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h6>Status</h6>
                                        <?php if (in_array($current_video['id'], $completed_quiz_ids)): ?>
                                            <h4 class="text-success"><i class="mdi mdi-check-circle"></i> Lulus</h4>
                                        <?php else: ?>
                                            <h4 class="text-muted">Belum</h4>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quiz Action Button -->
                        <a href="<?= site_url('quiz/take/' . $current_video['id']) . '?class=' . $class_id . '&section=' . $section_id ?>" target="_blank" 
                           class="btn btn-primary btn-lg">
                            <i class="mdi mdi-play"></i> Mulai Quiz
                        </a>

                    <?php else: ?>
                        
                        <!-- ========== VIDEO CONTENT (Original) ========== -->
                        <h3 class="mb-3">
                            <i class="mdi mdi-play-circle text-primary"></i> 
                            <?= htmlspecialchars($current_video['title']) ?>
                        </h3>
                        
                        <!-- Video Player -->
                        <?php if (!empty($current_video['video_url'])): ?>
                            <div class="video-container mb-4">
                                <div class="embed-responsive embed-responsive-16by9">
                                    <?php
                                    $video_url = $current_video['video_url'];
                                    if (strpos($video_url, 'youtube.com') !== false || strpos($video_url, 'youtu.be') !== false):
                                        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $video_url, $match);
                                        $youtube_id = $match[1] ?? '';
                                    ?>
                                        <iframe src="https://www.youtube.com/embed/<?= $youtube_id ?>" 
                                                frameborder="0" 
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                                allowfullscreen>
                                        </iframe>
                                    <?php else: ?>
                                        <video controls class="w-100">
                                            <source src="<?= $video_url ?>" type="video/mp4">
                                            Browser Anda tidak mendukung video player.
                                        </video>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Materi Text Content -->
                        <?php if (!empty($current_video['content'])): ?>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5>Materi</h5>
                                </div>
                                <div class="card-body content-body">
                                    <?php
                                    $content = $current_video['content'];
                                    $content = preg_replace('/<audio([^>]*)><\/audio>/i', '<audio$1 controlsList="nodownload"></audio>', $content);
                                    echo $content;
                                    ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Download Materials -->
                        <?php if (!empty($download_materials)): ?>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5>Materi Download</h5>
                                </div>
                                <div class="card-body">
                                    <?php foreach ($download_materials as $file): ?>
                                        <a href="<?= base_url('upload/materi_download/' . $file->attachment) ?>" 
                                           class="btn btn-outline-primary mb-2" download>
                                            <i class="mdi mdi-download"></i> <?= htmlspecialchars($file->title) ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Mark as Complete -->
                        <?php if (!in_array($current_video['id'], $progress_ids)): ?>
                            <button type="button" class="btn btn-success" id="markCompleteBtn">
                                <i class="mdi mdi-check"></i> Tandai Selesai
                            </button>
                        <?php else: ?>
                            <span class="badge badge-success">
                                <i class="mdi mdi-check"></i> Sudah Selesai
                            </span>
                        <?php endif; ?>

                    <?php endif; ?>

                    <!-- Navigation Buttons -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <?php if ($prev_video): ?>
                            <a href="<?= site_url("course/learn/$class_id/{$prev_video['section_id']}/{$prev_video['type']}/{$prev_video['id']}") ?>" 
                               class="btn btn-outline-secondary">
                                <i class="mdi mdi-arrow-left"></i>
                                <?php if ($prev_video['type'] == 'video'): ?>
                                    <i class="mdi mdi-play-circle"></i>
                                <?php else: ?>
                                    <i class="mdi mdi-clipboard-text"></i>
                                <?php endif; ?>
                                Sebelumnya: <?= htmlspecialchars($prev_video['title']) ?>
                            </a>
                        <?php else: ?>
                            <span></span>
                        <?php endif; ?>

                        <?php if ($next_video): ?>
                             <a href="<?= site_url("course/learn/$class_id/{$next_video['section_id']}/{$next_video['type']}/{$next_video['id']}") ?>" 
                                class="btn btn-info">
                                <?php if ($next_video['type'] == 'video'): ?>
                                    <i class="mdi mdi-play-circle"></i>
                                <?php else: ?>
                                    <i class="mdi mdi-clipboard-text"></i>
                                <?php endif; ?>
                                Lanjut: <?= htmlspecialchars($next_video['title']) ?> 
                                <i class="mdi mdi-arrow-right"></i>
                            </a>
                        <?php else: ?>
                            <span class="badge badge-success">
                                <i class="mdi mdi-trophy"></i> Kelas Selesai
                            </span>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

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

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
$(document).ready(function() {
    $('#markCompleteBtn').click(function() {
        var btn = $(this);
        btn.prop('disabled', true);
        btn.html('<i class="mdi mdi-loading mdi-spin"></i> Menyimpan...');
        
        $.ajax({
            url: '<?= base_url('course/mark_complete') ?>',
            type: 'POST',
            data: {
                video_id: <?= $video_id ?>,
                content_type: '<?= $current_video['content_type'] ?>',
                class_id: <?= $class_id ?>,
                section_id: <?= $section_id ?>
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    location.reload();
                } else {
                    alert(response.message);
                    btn.prop('disabled', false);
                    btn.html('<i class="mdi mdi-check"></i> Tandai Selesai');
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat menyimpan progress');
                btn.prop('disabled', false);
                btn.html('<i class="mdi mdi-check"></i> Tandai Selesai');
            }
        });
    });
});
</script>