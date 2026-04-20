<?php 
    $comp = $section->components[0] ?? null;
    $content = json_decode($comp ? $comp->content : '{}', true);
?>
<div class="services-area">
    <div class="container">
        <div class="row justify-content-sm-center">
            <?php for($i=1; $i<=3; $i++): ?>
                <?php if(!empty($content['service_'.$i.'_title'])): ?>
                <div class="col-lg-4 col-md-6 col-sm-8">
                    <div class="single-services mb-30">
                        <div class="features-icon">
                            <img src="<?= base_url($content['service_'.$i.'_icon'] ?? 'assets/frontend/img/icon/icon'.$i.'.svg') ?>" alt="">
                        </div>
                        <div class="features-caption">
                            <h3><?= $content['service_'.$i.'_title'] ?></h3>
                            <p><?= $content['service_'.$i.'_desc'] ?? '' ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    </div>
</div>
