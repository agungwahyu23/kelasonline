<?php 
    $comp = $section->components[0] ?? null;
    $content = json_decode($comp ? $comp->content : '{}', true);
?>
<div class="courses-area section-padding40 fix">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8">
                <div class="section-tittle text-center mb-55">
                    <h2><?= $content['title'] ?? 'Kelas Unggulan Terlaris' ?></h2>
                </div>
            </div>
        </div>
        <div class="row">
            <?php if(isset($classes)): ?>
                <?php foreach ($classes as $key => $value) : ?>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="properties pb-20">
                        <div class="properties__card">
                            <div class="properties__img overlay1">
                                <a href="<?= site_url('detail-course/'.$value->id) ?>">
                                    <img src="<?= base_url('upload/classes/'.$value->thumbnail) ?>" alt="" style="height: 250px; width: 100%; object-fit: cover;">
                                </a>
                            </div>
                            <div class="properties__caption">
                                <p><?= $value->category_name ?></p>
                                <h3><a href="<?= site_url('detail-course/'.$value->id) ?>"><?= $value->title ?></a></h3>
                                <div class="properties__footer d-flex justify-content-between align-items-center">
                                    <div class="price">
                                        <span>Rp <?= isset($value->price) ? number_format((float)$value->price, 0, ',', '.') : '0' ?></span>
                                    </div>
                                </div>
                                <a href="<?= site_url('detail-course/'.$value->id) ?>" class="border-btn border-btn2">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach ?>
            <?php endif; ?>
        </div>
    </div>
</div>
