 <!-- partial:partials/_sidebar.html -->
 <nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <!-- Looping Section → Video -->
        <?php if (!empty($nested_sections)): ?>
            <?php foreach ($nested_sections as $index => $section): ?>
                <?php $collapse_id = "section-" . $section['id']; ?>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="collapse" href="#<?= $collapse_id ?>" 
                       aria-expanded="false" aria-controls="<?= $collapse_id ?>">
                        <span class="menu-title"><?= htmlspecialchars($section['title']); ?></span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse <?= ($section['id'] == $section_id) ? 'show' : '' ?>" id="<?= $collapse_id ?>">
                        <ul class="nav flex-column sub-menu">
                            <?php if (!empty($section['videos'])): ?>
                                <?php foreach ($section['videos'] as $video): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= ($video['id'] == $video_id) ? '' : '' ?>"
                                           href="<?= site_url("course/learn/$class_id/{$section['id']}/{$video['id']}") ?>">
                                           <?= htmlspecialchars($video['title']); ?>
										   <?php if (in_array($video['id'], $progress_ids)): ?>
												<span class="text-white" style="font-size: 20px;">✔</span>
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