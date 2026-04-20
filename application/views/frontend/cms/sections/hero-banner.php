<?php 
    $comp = $section->components[0] ?? null;
    $content = json_decode($comp ? $comp->content : '{}', true);
?>
<section class="hero-banner">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <?php if(!empty($content['badge'])): ?>
                    <span class="hero-badge"><?= $content['badge'] ?></span>
                <?php endif; ?>
                <h1><?= $content['title'] ?? 'Tingkatkan Skill dengan Kelas Online Profesional' ?></h1>
                <p><?= $content['description'] ?? 'Belajar dari instruktur berpengalaman dengan materi berkualitas.' ?></p>
                
                <?php if(!empty($content['button_text'])): ?>
                <div class="cta-buttons">
                    <a href="<?= site_url($content['button_link'] ?? '#') ?>" class="btn btn-primary"><?= $content['button_text'] ?></a>
                </div>
                <?php endif; ?>
            </div>

            <div class="hero-visual">
                <div class="illustration-card">
                    <div class="video-placeholder">
                        <img src="<?= base_url($content['image'] ?? 'assets/frontend/img/teaching.svg') ?>" alt="" height="250rem">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
