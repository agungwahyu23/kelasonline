<?php
/**
 * Partial view untuk render menu items secara rekursif
 * Parameter yang dibutuhkan (diwariskan dari scope pemanggil):
 * - $items            : array of items (dengan 'children' untuk sub-items)
 * - $class_id         : untuk membuat URL
 * - $section_id       : section aktif saat ini (dari URL)
 * - $video_id         : content id aktif saat ini (dari URL)
 * - $current_video    : array data konten aktif (dipakai untuk $active_type)
 * - $progress_ids     : array video_id yang sudah diselesaikan
 * - $completed_quiz_ids: array quiz_id yang sudah lulus
 *
 * CATATAN: Jangan overwrite $items sebelum foreach selesai!
 * Gunakan save/restore $items untuk rekursi yang aman.
 */

if (empty($items)) {
    echo '<li class="nav-item"><span class="nav-link text-muted px-3">Belum ada konten</span></li>';
    return;
}

$active_content_id   = $video_id ?? 0;
$active_content_type = isset($current_video['content_type']) ? $current_video['content_type'] : 'video';
?>

<?php foreach ($items as $item): ?>
    <?php
        // Item aktif jika id DAN type cocok dengan yang sedang dibuka
        $is_active = ($item['id'] == $active_content_id && $item['type'] == $active_content_type);

        // URL selalu pakai $section_id dari scope luar (section yang sedang di-loop di sidebar.php)
        $url = site_url("course/learn/{$class_id}/{$section['id']}/{$item['type']}/{$item['id']}");

        // Icon & completion flag
        if ($item['type'] === 'video') {
            $icon    = '<i class="mdi mdi-play-circle-outline mr-1"></i>';
            $is_done = in_array($item['id'], $progress_ids);
        } else {
            $icon    = '<i class="mdi mdi-clipboard-text-outline mr-1"></i>';
            $is_done = in_array($item['id'], $completed_quiz_ids);
        }

        $has_children = !empty($item['children']);
        $collapse_id  = 'nav-item-' . $item['id'];

        // Helper closure: cek apakah ada descendant yang aktif
        $has_active_descendant = function($nodes) use (&$has_active_descendant, $active_content_id, $active_content_type) {
            foreach ($nodes as $node) {
                if ($node['id'] == $active_content_id && $node['type'] == $active_content_type) return true;
                if (!empty($node['children']) && $has_active_descendant($node['children'])) return true;
            }
            return false;
        };

        $subtree_active = $has_children && $has_active_descendant($item['children']);
        $should_open    = $is_active || $subtree_active;
    ?>

    <li class="nav-item">
        <?php if ($has_children): ?>
            <!-- Parent item: toggle collapse -->
            <a class="nav-link <?= $should_open ? '' : 'collapsed' ?>"
               data-toggle="collapse"
               data-target="#<?= $collapse_id ?>"
               aria-expanded="<?= $should_open ? 'true' : 'false' ?>"
               aria-controls="<?= $collapse_id ?>"
               href="javascript:void(0)">
                <?= $icon ?>
                <span class="menu-title"><?= htmlspecialchars($item['title']) ?></span>
                <?php if ($is_done): ?>
                    <span class="text-success ml-2" title="Selesai">&#10003;</span>
                <?php endif; ?>
                <i class="menu-arrow"></i>
            </a>

            <div class="collapse <?= $should_open ? 'show' : '' ?>" id="<?= $collapse_id ?>">
                <ul class="nav flex-column sub-menu">
                    <?php
                    // Simpan $items lama, ganti sementara dengan children, lalu kembalikan
                    // Ini penting agar loop foreach di atas tidak rusak
                    $__saved_items = $items;
                    $items = $item['children'];
                    include(__FILE__);   // Rekursi ke file ini sendiri
                    $items = $__saved_items;
                    ?>
                </ul>
            </div>

        <?php else: ?>
            <!-- Leaf item: direct link -->
            <a class="nav-link <?= $is_active ? 'active' : '' ?>" href="<?= $url ?>">
                <?= $icon ?>
                <?= htmlspecialchars($item['title']) ?>
                <?php if ($is_done): ?>
                    <span class="text-success ml-2" title="Selesai">&#10003;</span>
                <?php endif; ?>
            </a>
        <?php endif; ?>
    </li>
<?php endforeach; ?>