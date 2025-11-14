 <!-- partial:partials/_sidebar.html -->
 <nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <!-- Looping Section → Video -->
        <?php if (!empty($nested_sections)): ?>
            <?php foreach ($nested_sections as $index => $section): ?>
                <?php $collapse_id = "section-" . $section['id']; ?>
                <li class="nav-item">
                    <a class="nav-link collapsed" data-toggle="collapse" data-target="#<?= $collapse_id ?>" 
                       aria-expanded="false" aria-controls="<?= $collapse_id ?>">
                        <span class="menu-title"><?= htmlspecialchars($section['title']); ?></span>
                        <i class="menu-arrow"></i>
                    </a>
                    <!-- Hapus class 'show' agar collapse tertutup saat load -->
                    <div class="collapse <?= ($section['id'] == $section_id) ? '' : '' ?>" id="<?= $collapse_id ?>">
                        <ul class="nav flex-column sub-menu">
                            <?php if (!empty($section['contents'])): ?>
                                <?php foreach ($section['contents'] as $content): ?>
                                    <li class="nav-item">
                                        <?php 
                                        // Tentukan apakah content ini aktif
                                        $is_active = ($content['id'] == $video_id);
                                        // URL dengan type - SOLUSI 2
                                        $url = site_url("course/learn/$class_id/{$section['id']}/{$content['type']}/{$content['id']}");
                                        
                                        // Icon dan status berdasarkan type
                                        if ($content['type'] == 'video') {
                                            $icon = '<i class="mdi mdi-play-circle-outline mr-1"></i>';
                                            $is_completed = in_array($content['id'], $progress_ids);
                                        } else {
                                            $icon = '<i class="mdi mdi-clipboard-text-outline mr-1"></i>';
                                            $is_completed = in_array($content['id'], $completed_quiz_ids);
                                        }
                                        ?>

                                        <!-- Hapus class 'active' agar tidak ada yang aktif saat load -->
                                        <a class="nav-link" href="<?= $url ?>">
                                            <?= $icon ?>
                                            <?= htmlspecialchars($content['title']); ?>
                                            <?php if ($is_completed): ?>
                                                <span class="text-success ml-2">✓</span>
                                            <?php endif; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="nav-item"><span class="nav-link text-muted">Belum ada video</span></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li class="nav-item"><span class="nav-link text-muted">Belum ada section</span></li>
        <?php endif; ?>

    </ul>
</nav>

 <!-- partial -->
 <div class="main-panel">
 	<div class="content-wrapper">