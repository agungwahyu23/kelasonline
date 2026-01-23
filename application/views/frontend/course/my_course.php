<main> 
    <!--? slider Area Start--> 
    <section class="slider-area slider-area2"> 
        <div class="slider-active"> 
            <!-- Single Slider --> 
            <div class="single-slider slider-height2"> 
                <div class="container"> 
                    <div class="row"> 
                        <div class="col-xl-8 col-lg-11 col-md-12"> 
                            <div class="hero__caption hero__caption2"> 
                                <h1 data-animation="bounceIn" data-delay="0.2s" id="no-copy">Kelas Saya</h1> 
                                <!-- breadcrumb Start--> 
                                <nav aria-label="breadcrumb"> 
                                    <ol class="breadcrumb"> 
                                        <li class="breadcrumb-item"><a href="index.html">Home</a></li> 
                                        <li class="breadcrumb-item"><a href="#">Kelas Saya</a></li> 
                                    </ol> 
                                </nav> 
                                <!-- breadcrumb End --> 
                            </div> 
                        </div> 
                    </div> 
                </div> 
            </div> 
        </div> 
    </section> 
    <div class="courses-area section-padding40 fix" style="padding-top: 120px;"> 
        <div class="container">
            <div class="row">
                <?php foreach ($classes as $key => $value) :?> 
                <div class="col-md-3 col-lg-3">
                    <div class="card">
                        <?php if (isset($value->thumbnail)) : ?>
                            <img src="<?= base_url('upload/classes/'.$value->thumbnail) ?>" class="card-img-top" style="height: 200px; object-fit: contain;">
                        <?php else : ?> 
                            <img src="<?= base_url('assets/tambahan/tidak-ada.png') ?>" class="card-img-top" style="height: 200px; object-fit: contain;">
                        <?php endif ?>
                        <div class="card-body">
                            <h3 class="card-title"><?= $value->title ?></h3>
                            <p class="card-text"><span>Rp <?= number_format($value->price, 0, '.') ?></span> </p>
                            <a href="<?= site_url('course/learn/'.$value->class_id) ?>" class="btn-custom-primary">Belajar</a>
                        </div>
                    </div>
                </div>
                <?php endforeach ?> 
            </div>
        </div>
    </div>
</main> 