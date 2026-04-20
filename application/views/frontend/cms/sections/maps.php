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
            <!-- <?= $content['badge'] ?> -->
            <div class="col-12">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.887480416148!2d112.74828287319053!3d-7.253645192752965!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f97478eccbfd%3A0x94eb769e12060f8e!2sSurabaya%20Expo%20Center%20(SUBEC)!5e0!3m2!1sid!2sid!4v1776251425367!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</div>
