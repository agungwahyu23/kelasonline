<?php 
    $comp = $section->components[0] ?? null;
    $content = json_decode($comp ? $comp->content : '{}', true);
?>
<style>
    .section-padding40{
        padding-top: 20%;
    }
</style>
<section class="about-area3 section-padding40 fix">
    <div class="support-wrapper align-items-center">
        <div class="right-content3">
            <div class="right-img">
                <img src="<?= base_url($content['image'] ?? 'assets/frontend/img/gallery/about3.png') ?>" alt="">
            </div>
        </div>
        <div class="left-content3">
            <div class="section-tittle section-tittle2 mb-20">
                <div class="front-text">
                    <h2 class=""><?= $content['title'] ?? 'Kenapa harus belajar di Aksara Edu?' ?></h2>
                </div>
            </div>
            <div class="single-features mb-3">
                <?= nl2br($content['description'] ?? '') ?>
            </div>
            <?php if(!empty($content['button_text'])): ?>
                <a href="<?= site_url($content['button_link'] ?? '#') ?>" class="btn-custom-primary mt-5"><?= $content['button_text'] ?></a>
            <?php endif; ?>
        </div>
    </div>
</section>
