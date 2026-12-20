<main>
    <!--? slider Area Start-->
    <section class="hero-banner">
        <!-- Animated Shapes -->

            <?php if (isset($setting->slider) && $setting->slider == 1 && !empty($sliders)): ?>
                <style>
                    .hero-banner{
                        background: none !important;
                        /* min-height: auto !important;
                        margin-top: 7%; */
                    }
                    /* carousel indicator as circular bullets; force override of Bootstrap defaults */
                    /* .hero-banner .carousel-indicators { bottom: 12px !important; display: flex !important; justify-content: center !important; gap: 8px !important; }
                    .hero-banner .carousel-indicators li,
                    .hero-banner .carousel-indicators button {
                        width: 12px !important;
                        height: 12px !important;
                        border-radius: 50% !important;
                        background-color: rgba(255,255,255,0.6) !important;
                        margin: 0 !important;
                        border: none !important;
                        background-image: none !important;
                        padding: 0 !important;
                        opacity: 1 !important;
                        display: inline-block !important;
                    }
                    .hero-banner .carousel-indicators li.active,
                    .hero-banner .carousel-indicators button.active {
                        background-color: #ffffff !important;
                        width: 14px !important;
                        height: 14px !important;
                    } */
                </style>
                <div id="heroCarousel" class="carousel slide w-100" data-interval="false">
                    <?php if (!empty($sliders)): ?>
                        <ol class="carousel-indicators">
                            <?php foreach ($sliders as $i => $s): ?>
                                <li data-target="#heroCarousel" data-slide-to="<?= $i ?>" class="<?= $i == 0 ? 'active' : '' ?>"></li>
                            <?php endforeach; ?>
                        </ol>
                    <?php endif; ?>
                    <div class="carousel-inner" style="border-radius: 5px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        <?php foreach ($sliders as $index => $slider): ?>
                            <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                                <img src="<?= base_url('upload/slider/' . $slider->name) ?>" class="d-block w-100" alt="Slider Image" style="height: 90vh; max-height: auto; min-height: 300px; object-fit: fill; object-position: center; padding-top:5%;">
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
            <div class="container">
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
    </section>

    <!-- ? services-area -->
    <!-- <div class="services-area">
        <div class="container">
            <div class="row justify-content-sm-center">
                <div class="col-lg-4 col-md-6 col-sm-8">
                    <div class="single-services mb-30">
                        <div class="features-icon">
                            <img src="<?= base_url('assets/frontend/') ?>img/icon/icon1.svg" alt="">
                        </div>
                        <div class="features-caption">
                            <h3>60+ Kelas Online</h3>
                            <p>Lebih dari 60 kelas premium dengan harga terjangkau untuk meningkatkan skill.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-8">
                    <div class="single-services mb-30">
                        <div class="features-icon">
                            <img src="<?= base_url('assets/frontend/') ?>img/icon/icon2.svg" alt="">
                        </div>
                        <div class="features-caption">
                            <h3>Tentor Ahli</h3>
                            <p>Ikuti kelas premium dengan bimbingan tentor yang ahli dalam bidangnya.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-8">
                    <div class="single-services mb-30">
                        <div class="features-icon">
                            <img src="<?= base_url('assets/frontend/') ?>img/icon/icon3.svg" alt="">
                        </div>
                        <div class="features-caption">
                            <h3>Akses Selamanya</h3>
                            <p>Cukup sekali bayar dan dapatkan akses kelas selamanya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!--? top subjects Area Start -->
    <div class="topic-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-8">
                    <div class="section-tittle text-center mb-55">
                        <h2>Kategori Kursus</h2>
                    </div>
                </div>
            </div>
            <div class="row">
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
            </div>
        </div>
    </div>
    <!-- top subjects End -->

    <!-- Courses area start -->
    <div class="courses-area section-padding40 fix">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-8">
                    <div class="section-tittle text-center mb-55">
                        <h2>Kelas Unggulan Terlaris</h2>
                    </div>
                </div>
            </div>
            <div class="courses-actives">
                <?php foreach ($classes as $key => $value) : ?>
                <!-- Single -->
                <div class="properties pb-20">
                    <div class="properties__card">
                        <div class="properties__img overlay1">
                            <a href="#">
                                <img src="<?= base_url('upload/classes/'.$value->thumbnail) ?>" alt="" style="height: 250px; object-fit: cover;">
                            </a>
                        </div>
                        <div class="properties__caption">
                            <p><?= $value->category_name ?></p>
                            <h3><a href="#"><?= $value->title ?></a></h3>
                            <div class="properties__footer d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span>Rp <?= isset($value->price) ? number_format((float)$value->price, 0, ',', '.') : '0' ?></span>
                                </div>
                            </div>
                            <a href="<?= site_url('detail-course/'.$value->id) ?>" class="border-btn border-btn2">Detail</a>
                        </div>

                    </div>
                </div>
                <!-- Single -->
                <?php endforeach ?>
            </div>
        </div>
    </div>
    <!-- Courses area End -->
    
    <!--? About Area-3 Start -->
    <section class="about-area3 section-padding40 fix">
        <div class="support-wrapper align-items-center">
            <div class="right-content3">
                <!-- img -->
                <div class="right-img">
                    <img src="<?= base_url('assets/frontend/') ?>img/gallery/about3.png" alt="">
                </div>
            </div>
            <div class="left-content3">
                <!-- section tittle -->
                <div class="section-tittle section-tittle2 mb-20">
                    <div class="front-text">
                        <h2 class="">Kenapa harus belajar di Aksara Edu?</h2>
                    </div>
                </div>
                <div class="single-features">
                    Kamu dapat menciptakan personal brand-mu, mendapatkan extra income, memberikan dampak positif, dan juga kesempatan untuk lebih berkembang!
                </div>
                <a href="#" class="btn-custom-primary mt-5" data-animation="fadeInLeft" data-delay="0.7s">Jelajahi Kelas</a>
            </div>
        </div>
    </section>
    <!-- About Area End -->

    <!--? About Area-2 Start -->
     <section class="about-area3 section-padding40 fix">
     	<div class="container">
     		<div class="row justify-content-center">
     			<div class="col-xl-7 col-lg-8">
     				<div class="section-tittle text-center mb-55">
     					<h3 style="color: orange;">FaQ</h3>
     					<h2>Yang Sering Ditanyakan</h2>
     				</div>
     			</div>
     		</div>
            <div class="accordion" id="accordionExample">
            	<div class="card">
            		<div class="card-header" id="headingOne">
            			<h2 class="mb-0">
            				<button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse"
            					data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            					Apa itu Aksara Edu?
            				</button>
            			</h2>
            		</div>

            		<div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
            			data-parent="#accordionExample">
            			<div class="card-body">
                            Aksara Edu adalah platform online course yang menyediakan berbagai kelas berkualitas untuk membantu kamu meningkatkan skill dan pengetahuan di berbagai bidang. Dengan bimbingan tentor ahli, materi yang up-to-date, serta akses belajar yang fleksibel dan dapat diakses kapan saja, Aksara Edu siap mendukung pengembangan karirmu secara optimal.
            			</div>
            		</div>
            	</div>
            	<div class="card">
            		<div class="card-header" id="headingTwo">
            			<h2 class="mb-0">
            				<button class="btn btn-link btn-block text-left collapsed" type="button"
            					data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false"
            					aria-controls="collapseTwo">
            					Bagaimana cara belajar di Aksara edu
            				</button>
            			</h2>
            		</div>
            		<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
            			<div class="card-body">
                            Berikut langkah-langkah belajar di Aksara Edu:
                            <ol>
                                <li><strong>Daftar</strong>: Buat akun baru dengan mengisi data diri pada halaman pendaftaran.</li>
                                <li><strong>Login</strong>: Masuk ke akun Anda menggunakan email dan password yang telah didaftarkan.</li>
                                <li><strong>Pilih Kelas</strong>: Jelajahi dan pilih kelas yang sesuai dengan minat atau kebutuhan Anda.</li>
                                <li><strong>Pembayaran</strong>: Lakukan pembayaran sesuai instruksi untuk mengakses kelas premium.</li>
                                <li><strong>Mulai Belajar</strong>: Setelah pembayaran terverifikasi, Anda dapat langsung mengakses materi dan mulai belajar kapan saja.</li>
                            </ol>
            			</div>
            		</div>
            	</div>
            	<div class="card">
            		<div class="card-header" id="headingThree">
            			<h2 class="mb-0">
            				<button class="btn btn-link btn-block text-left collapsed" type="button"
            					data-toggle="collapse" data-target="#collapseThree" aria-expanded="false"
            					aria-controls="collapseThree">
            					Bagaimana jika terjadi kendala saat proses registrasi atau mengakses kelas?
            				</button>
            			</h2>
            		</div>
            		<div id="collapseThree" class="collapse" aria-labelledby="headingThree"
            			data-parent="#accordionExample">
            			<div class="card-body">
            				Jika terjadi kendala anda dapat menghubungi admin  melalui kontak whatsApp berikut <a href="#" style="color: black;"><u>Hubungi tim</u></a>
            			</div>
            		</div>
            	</div>
            </div>
     	</div>
     </section>
     <!-- About Area End -->
</main>