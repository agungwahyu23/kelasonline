<?php
/**
 * Partial view untuk render menu items secara rekursif
 * Parameter:
 * - $items: array of items (dengan 'children' untuk sub-items)
 * - $class_id: untuk membuat URL
 * - $section_id: untuk menandai section aktif
 * - $video_id: untuk menandai item aktif
 * - $progress_ids: array video yang sudah diselesaikan
 * - $completed_quiz_ids: array quiz yang sudah lulus
 */

if (empty($items)) {
    echo '<li class="nav-item"><span class="nav-link text-muted">Belum ada konten</span></li>';
    return;
}
?>

<?php foreach ($items as $item): ?>
    <?php 
        $is_active = ($item['id'] == $video_id);
        $url = site_url("course/learn/{$class_id}/{$section_id}/{$item['type']}/{$item['id']}");
        
        // Icon berdasarkan type
        if ($item['type'] == 'video') {
            $icon = '<i class="mdi mdi-play-circle-outline mr-1"></i>';
            $is_completed = in_array($item['id'], $progress_ids);
        } else {
            $icon = '<i class="mdi mdi-clipboard-text-outline mr-1"></i>';
            $is_completed = in_array($item['id'], $completed_quiz_ids);
        }
        
        // Tentukan apakah item ini punya children
        $has_children = !empty($item['children']) && count($item['children']) > 0;
        $collapse_id = "item-" . $item['id'];
    ?>

    <li class="nav-item">
        <?php if ($has_children): ?>
            <!-- Item dengan children: gunakan toggle collapse -->
            <a class="nav-link collapsed" 
               data-toggle="collapse" 
               data-target="#<?= $collapse_id ?>" 
               aria-expanded="false" 
               aria-controls="<?= $collapse_id ?>">
                <?= $icon ?>
                <span class="menu-title"><?= htmlspecialchars($item['title']); ?></span>
                <?php if ($is_completed): ?>
                    <span class="text-success ml-2">✓</span>
                <?php endif; ?>
                <i class="menu-arrow"></i>
            </a>
            
            <!-- Collapse untuk children -->
            <div class="collapse" id="<?= $collapse_id ?>">
                <ul class="nav flex-column sub-menu">
                    <?php 
                    // PENTING: Update $items menjadi children sebelum include recursive!
                    $items = $item['children'];
                    include('sidebar_recursive.php'); 
                    ?>
                </ul>
            </div>
        <?php else: ?>
            <!-- Item tanpa children: direct link -->
            <a class="nav-link <?= $is_active ? 'active' : '' ?>" href="<?= $url ?>">
                <?= $icon ?>
                <?= htmlspecialchars($item['title']); ?>
                <?php if ($is_completed): ?>
                    <span class="text-success ml-2">✓</span>
                <?php endif; ?>
            </a>
        <?php endif; ?>
    </li>
<?php endforeach; ?>
