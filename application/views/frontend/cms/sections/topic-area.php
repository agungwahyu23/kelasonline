<?php 
    $comp = $section->components[0] ?? null;
    $content = json_decode($comp ? $comp->content : '{}', true);
?>
<div class="topic-area mt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8">
                <div class="section-tittle text-center mb-55">
                    <h2><?= $content['title'] ?? 'Kategori Kursus' ?></h2>
                </div>
            </div>
        </div>
        <div class="row">
            <?php if(isset($categories)): ?>
                <?php foreach ($categories as $key => $value) : ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="category">
                            <div class="category-content-box">
                                <div class="topic-content">
                                    <h3><a href="#"><?= $value->name ?></a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>
            <?php endif; ?>
        </div>
    </div>
</div>
