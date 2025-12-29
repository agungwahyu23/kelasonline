 <!-- partial:partials/_sidebar.html -->
 <nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <!-- Looping Section -->
        <?php if (!empty($nested_sections)): ?>
            <?php foreach ($nested_sections as $index => $section): ?>
                <?php $collapse_id = "section-" . $section['id']; ?>
                <li class="nav-item">
                    <a class="nav-link collapsed" data-toggle="collapse" data-target="#<?= $collapse_id ?>" 
                       aria-expanded="false" aria-controls="<?= $collapse_id ?>">
                        <span class="menu-title"><?= htmlspecialchars($section['title']); ?></span>
                        <i class="menu-arrow"></i>
                    </a>
                    
                    <div class="collapse <?= ($section['id'] == $section_id) ? 'show' : '' ?>" id="<?= $collapse_id ?>">
                        <ul class="nav flex-column sub-menu">
                            <?php 
                            // Gunakan recursive partial untuk render contents dengan multi-level support
                            $items = $section['contents'];
                            include('sidebar_recursive.php'); 
                            ?>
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