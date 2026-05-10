<!DOCTYPE html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Aksara Edu</title>
	<!-- plugins:css -->
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/feather/feather.css">
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/ti-icons/css/themify-icons.css">
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/css/vendor.bundle.base.css">
	<!-- endinject -->
	<!-- Plugin css for this page -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/datatables.net-bs4/dataTables.bootstrap4.css">
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>vendors/ti-icons/css/themify-icons.css">
	<link rel="stylesheet" type="text/css" href="<?= base_url('assets/backend/') ?>js/select.dataTables.min.css">
	<!-- End plugin css for this page -->
	<!-- inject:css -->
	<link rel="stylesheet" href="<?= base_url('assets/backend/') ?>css/vertical-layout-light/style.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css" rel="stylesheet">
	<!-- endinject -->
	<link rel="shortcut icon" href="images/favicon.png" />
	<?php $setting = $this->db->get('setting')->row(); 
	if(isset($setting->logo)) : ?>
		<link rel="icon" type="image/x-icon" href="<?= base_url('upload/logo/'. $setting->logo) ?>">
	<?php else: ?>
		<link rel="icon" type="image/x-icon" href="images/favicon.ico">
	<?php endif ?>

	<link rel="stylesheet" href="<?= base_url('assets/backend/css/custom.css') ?>">
</head>

<body>
<div class="container-scroller">