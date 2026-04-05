<?php foreach ($sections as $section): ?>

    <?php
    $this->load->view('frontend/cms/sections/' . $section->section_type, [
        'section' => $section
    ]);
    ?>

<?php endforeach; ?>