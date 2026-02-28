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
                <h1 data-animation="bounceIn" data-delay="0.2s" class="no-copy">List Kelas</h1>
                                <!-- breadcrumb Start-->
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                        <li class="breadcrumb-item"><a href="#">Services</a></li>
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
    <!-- Courses area start -->
    <div class="courses-area section-padding40 fix">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-8">
                    <div class="section-tittle text-center mb-55">
                        <h2 class="no-copy">Our featured courses</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <select name="" id="">
                        <option value="">10</option>
                        <option value="">20</option>
                        <option value="">50</option>
                    </select>
                    <a href="" class="btn btn-primary">Filter</a>
                </div>
            </div>
            <?php
                // Ambil halaman saat ini dari query string, default ke 1
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $perPage = 9;
                $total = count($classes);
                $totalPages = ceil($total / $perPage);
                $start = ($page - 1) * $perPage;
                $pagedClasses = array_slice($classes, $start, $perPage);
            ?>
            <div class="row">
                <?php foreach ($pagedClasses as $key => $value) : ?>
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
                                <p><?= $value->category_name ?></p>
                                <?php if($value->status == 'COMING_SOON'): ?>
                                    <span class="badge badge-pill badge-warning">COMING SOON</span>
                                <?php endif ?>
                                <h3><a href="#"><?= $value->title ?></a></h3>
                                <div class="properties__footer d-flex justify-content-between align-items-center">
                                    <?php if(isset($value->price_promo) && $value->price_promo): ?>
                                        <div class="price">
                                            <span style="text-decoration: line-through;">Rp. <?= $value->price_promo ?></span>
                                        </div>
                                    <?php endif ?>
                                    <div class="price">
                                        <span>Rp. <?= $value->price ?></span>
                                    </div>
                                </div>
                                <a href="<?= site_url('detail-course/'.$value->id) ?>" class="border-btn border-btn2">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach ?>
            </div>
            <!-- Pagination -->
            <div class="row justify-content-center">
                <div class="col-auto">
                    <nav>
                        <style>
                            .pagination .page-item.active .page-link {
                                background-color: orange;
                                border-color: orange;
                                color: #fff;
                            }
                            .pagination .page-link {
                                color: orange;
                                border-color: orange;
                            }
                            .pagination .page-link:hover {
                                background-color: #fff3e0;
                                color: orange;
                                border-color: orange;
                            }
                        </style>
                        <ul class="pagination">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $page-1 ?>">Previous</a>
                                </li>
                            <?php endif; ?>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            <?php if ($page < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $page+1 ?>">Next</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Courses area End -->
    <!--? top subjects Area Start -->
    <div class="topic-area">
    	<div class="container">
    		<div class="row justify-content-center">
    			<div class="col-xl-7 col-lg-8">
    				<div class="section-tittle text-center mb-55">
    					<h2 class="no-copy">Kategori Kursus</h2>
    				</div>
    			</div>
    		</div>
    		<div class="row">
    			<div class="col-lg-3 col-md-4 col-sm-6">
    				<div class="single-topic text-center mb-30">
    					<div class="topic-img">
    						<img src="<?= base_url('assets/frontend/') ?>img/gallery/topic1.png" alt="">
    						<div class="topic-content-box">
    							<div class="topic-content">
    								<h3><a href="#">Programing</a></h3>
    							</div>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-lg-3 col-md-4 col-sm-6">
    				<div class="single-topic text-center mb-30">
    					<div class="topic-img">
    						<img src="<?= base_url('assets/frontend/') ?>img/gallery/topic3.png" alt="">
    						<div class="topic-content-box">
    							<div class="topic-content">
    								<h3><a href="#">Programing</a></h3>
    							</div>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-lg-3 col-md-4 col-sm-6">
    				<div class="single-topic text-center mb-30">
    					<div class="topic-img">
    						<img src="<?= base_url('assets/frontend/') ?>img/gallery/topic4.png" alt="">
    						<div class="topic-content-box">
    							<div class="topic-content">
    								<h3><a href="#">Programing</a></h3>
    							</div>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-lg-3 col-md-4 col-sm-6">
    				<div class="single-topic text-center mb-30">
    					<div class="topic-img">
    						<img src="<?= base_url('assets/frontend/') ?>img/gallery/topic6.png" alt="">
    						<div class="topic-content-box">
    							<div class="topic-content">
    								<h3><a href="#">Programing</a></h3>
    							</div>
    						</div>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </div>
    <!-- top subjects End -->
</main>