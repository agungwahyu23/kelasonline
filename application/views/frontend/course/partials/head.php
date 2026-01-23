<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Aksara Edu</title>
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/feather/feather.css">
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/ti-icons/css/themify-icons.css">
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/css/vendor.bundle.base.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/datatables.net-bs4/dataTables.bootstrap4.css">
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/ti-icons/css/themify-icons.css">
	<link rel="stylesheet" type="text/css" href="<?= base_url('assets/backend/') ?>js/select.dataTables.min.css">
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>css/vertical-layout-light/style.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css" rel="stylesheet">
	<link rel="shortcut icon" href="images/favicon.png" />
	<link rel="stylesheet" href="<?= base_url('assets/backend/css/custom.css') ?>">
	<style>
		#no-copy {
            -webkit-user-select: none; /* Safari */
            -ms-user-select: none; /* IE 10+ */
            user-select: none; /* Standard */
        }
		.sidebar{
			width: auto!important;
		}
		.sidebar .nav-link,
		.sidebar .menu-title {
			white-space: normal !important;   
			word-wrap: break-word;            
			overflow-wrap: break-word;        
			line-height: 1.3;                 
		}
		.sidebar .nav .nav-item .nav-link i.menu-arrow{
			color: white;
		}
	</style>

	<style>
		.quiz-container {
			max-width: 1200px;
			margin: 0 auto;
		}

		.question-nav {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(50px, 1fr));
			gap: 8px;
			margin-bottom: 20px;
		}

		.question-nav-item {
			aspect-ratio: 1;
			display: flex;
			align-items: center;
			justify-content: center;
			border: 2px solid #ddd;
			border-radius: 8px;
			cursor: pointer;
			font-weight: 600;
			transition: all 0.3s;
		}

		.question-nav-item:hover {
			transform: scale(1.05);
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		}

		.question-nav-item.active {
			background: #007bff;
			color: white;
			border-color: #007bff;
		}

		.question-nav-item.answered {
			background: #28a745;
			color: white;
			border-color: #28a745;
		}

		.answer-option {
			border: 2px solid #ddd;
			border-radius: 8px;
			padding: 15px;
			margin-bottom: 10px;
			cursor: pointer;
			transition: all 0.3s;
		}

		.answer-option:hover {
			background: #f8f9fa;
			border-color: #007bff;
		}

		.answer-option.selected {
			background: #007bff;
			color: white;
			border-color: #007bff;
		}

		.timer {
			position: fixed;
			top: 80px;
			right: 20px;
			background: #fff;
			padding: 15px 20px;
			border-radius: 8px;
			box-shadow: 0 2px 10px rgba(0,0,0,0.1);
			z-index: 1000;
		}

		.timer.warning {
			background: #ffc107;
			color: #000;
		}

		.timer.danger {
			background: #dc3545;
			color: #fff;
			animation: pulse 1s infinite;
		}

		@keyframes pulse {
			0%, 100% { opacity: 1; }
			50% { opacity: 0.7; }
		}
	</style>
</head>
<body>
<div class="container-scroller">