<div class="container">
    <?php if (isset($setting->slider) && $setting->slider == 1 && !empty($sliders)): ?>
        <style>
            .hero-banner{
                background: none !important;
            }
        </style>
        <div id="heroCarousel" class="carousel slide" data-ride="carousel" data-interval="3000">
            <div class="carousel-inner" style="border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <?php foreach ($sliders as $index => $slider): ?>
                    <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                        <img src="<?= base_url('upload/slider/' . $slider->name) ?>" class="d-block w-100" alt="Slider Image" style="height: 60vh; max-height: 500px; min-height: 300px; object-fit: cover;">
                    </div>
                <?php endforeach; ?>
            </div>
            <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    <?php else: ?>
        <div class="hero-content">
            <!-- Text Content -->
            <div class="hero-text">
                <span class="hero-badge">✨ Platform Pembelajaran Terpercaya</span>
                <h1>Tingkatkan Skill dengan Kelas Online Profesional</h1>
                <p>Belajar dari instruktur berpengalaman dengan materi berkualitas. Pilih kelas terbaik dan  tingkatkan skill untuk pengembangan karirmu!</p>
                
                <div class="cta-buttons">
                    <a href="<?= site_url('course') ?>" class="btn btn-primary">Lihat Kelas</a>
                </div>
            </div>

            <!-- Visual Content -->
            <div class="hero-visual">
                <div class="illustration-card">
                    <div class="video-placeholder">
                        <img src="<?= base_url('assets/frontend/img/teaching.svg') ?>" alt="" height="250rem">
                        <!-- <div class="play-button"></div> -->
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>