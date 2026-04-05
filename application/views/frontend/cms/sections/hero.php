<?php
$content = json_decode($section->components[0]->content);
?>

<main>
    <section class="hero-banner">
        <h1><?= $content->title ?></h1>
        <p><?= $content->description ?></p>
    
        <a href="<?= $content->button_link ?>" class="btn btn-primary">
            <?= $content->button_text ?>
        </a>
    </section>
</main>
