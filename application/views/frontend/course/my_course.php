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
                                <h1 data-animation="bounceIn" data-delay="0.2s">Kelas Saya</h1> 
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
                <div class="col-lg-4"> 
                    <div class="properties properties2 mb-30"> 
                        <div class="properties__card"> 
 
 
 
 
                            <div class="properties__img overlay1"> 
                                <a href="#"> 
                                    <?php if (isset($value->thumbnail)) : ?> 
                                        <img src="<?= base_url('upload/classes/'.$value->thumbnail) ?>" alt="" style="height: 300px;"> 
                                    <?php else : ?> 
                                        <img src="<?= base_url('assets/tambahan/tidak-ada.png') ?>" alt="" style="height: 300px;"> 
                                    <?php endif ?> 
                                </a> 
                            </div> 
                            <div class="properties__caption"> 
                                <h3>
                                    <a href="#">
                                        <?= $value->title ?>
                                    </a>
                                    <?php if ($value->status == 'complete') :?>
                                        <span class="badge bg-success text-white">Selesai</span>
                                    <?php endif ?>
                                </h3> 
                                <p><?= substr($value->description, 0, 100) ?>...</p> 
                                <div class="properties__footer d-flex justify-content-between align-items-center"> 
                                    <div class="price"> 
                                        <span>Rp <?= number_format($value->price, 0, '.') ?></span> 
                                    </div> 
                                </div> 
                                <a href="<?= site_url('course/learn/'.$value->class_id) ?>" class="border-btn border-btn2">Belajar</a> 
                            </div> 
                        </div> 
                    </div> 
                </div> 
                <?php endforeach ?> 
            </div> 
        </div> 
    </div> 
</main> 