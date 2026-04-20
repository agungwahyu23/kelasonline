<?php 
    $comp = $section->components[0] ?? null;
    $content = json_decode($comp ? $comp->content : '{}', true);
?>
<section class="about-area3 section-padding40 fix">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8">
                <div class="section-tittle text-center mb-55">
                    <h3 style="color: orange;"><?= $content['subtitle'] ?? 'FaQ' ?></h3>
                    <h2><?= $content['title'] ?? 'Yang Sering Ditanyakan' ?></h2>
                </div>
            </div>
        </div>
        <div class="accordion" id="accordionExample-<?= $section->id ?>">
            <?php for($i=1; $i<=3; $i++): ?>
                <?php if(!empty($content['faq_'.$i.'_q'])): ?>
                <div class="card border mb-2">
                    <div class="card-header bg-white" id="heading-<?= $section->id ?>-<?= $i ?>">
                        <h2 class="mb-0">
                            <button class="btn btn-link btn-block text-left <?= $i > 1 ? 'collapsed' : '' ?>" type="button" data-toggle="collapse"
                                data-target="#collapse-<?= $section->id ?>-<?= $i ?>" aria-expanded="<?= $i == 1 ? 'true' : 'false' ?>" aria-controls="collapse-<?= $section->id ?>-<?= $i ?>">
                                <?= $content['faq_'.$i.'_q'] ?>
                            </button>
                        </h2>
                    </div>

                    <div id="collapse-<?= $section->id ?>-<?= $i ?>" class="collapse <?= $i == 1 ? 'show' : '' ?>" aria-labelledby="heading-<?= $section->id ?>-<?= $i ?>"
                        data-parent="#accordionExample-<?= $section->id ?>">
                        <div class="card-body">
                            <?= nl2br($content['faq_'.$i.'_a'] ?? '') ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    </div>
</section>
