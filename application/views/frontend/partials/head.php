<!doctype html>
<html class="no-js" lang="zxx">
    
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Courses | Education</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <?php if(isset($setting->logo)) : ?>
		<link rel="icon" type="image/x-icon" href="<?= base_url('upload/logo/'. $setting->logo) ?>">
	<?php else: ?>
		<link rel="icon" type="image/x-icon" href="images/favicon.ico">
	<?php endif ?>

    <!-- CSS here -->
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/slicknav.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/flaticon.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/progressbar_barfiller.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/gijgo.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/animate.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/animated-headline.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/magnific-popup.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/fontawesome-all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/themify-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/slick.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/nice-select.css">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/') ?>css/style.css">
    <script src="<?= base_url('assets/frontend/js/vendor/jquery-1.12.4.min.js') ?>"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/css/custom.css?v=1.0') ?>">
    <?= get_head_content(); ?>
    <style>
        .no-copy {
            -webkit-user-select: none; /* Safari */
            -ms-user-select: none; /* IE 10+ */
            user-select: none; /* Standard */
        }
        .slider-area.slider-area2, .slider-area2.slider-area2{
            background: linear-gradient(90deg, rgba(155, 42, 42, 1) 0%, rgba(237, 83, 83, 1) 100%)
        }
        
        .btn-custom-primary{
            background: #ff5e00ff;
            border-radius: 50px;
            padding: 10px;
        }
        .btn-custom-primary:hover{
            background: #b04100ff;
        }

        /* .slicknav_btn{
            background-color: #f0cece !important;
            padding: 10px !important;
        }

        .mobile_menu .slicknav_menu .slicknav_nav{
            background: white !important;
        } */

        #scrollUp, #back-top{
            background: red !important;
        }
    </style>
    <style>
        /* Strong override for carousel indicators to ensure circular bullets across hosts */
        .hero-banner .carousel-indicators,
        .carousel .carousel-indicators {
            bottom: 12px !important;
            display: flex !important;
            justify-content: center !important;
            gap: 8px !important;
        }
        .hero-banner .carousel-indicators li,
        .hero-banner .carousel-indicators button,
        .carousel .carousel-indicators li,
        .carousel .carousel-indicators button {
            width: 12px !important;
            height: 12px !important;
            border-radius: 50% !important;
            background-color: rgba(255,255,255,0.65) !important;
            background-image: none !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            opacity: 1 !important;
            display: inline-block !important;
        }
        .hero-banner .carousel-indicators li.active,
        .hero-banner .carousel-indicators button.active,
        .carousel .carousel-indicators li.active,
        .carousel .carousel-indicators button.active {
            width: 14px !important;
            height: 14px !important;
            background-color: #ffffff !important;
        }
    </style>
</head>

<body>
    <!-- ? Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="assets/img/logo/loder.png" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader Start -->