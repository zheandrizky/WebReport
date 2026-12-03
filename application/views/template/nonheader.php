<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>LBB SSC SDA</title>
	<link rel="icon" href="<?php echo base_url() . "assets/logo.png"; ?>">

	<!--Import Google Icon Font-->
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<!-- Compiled and minified CSS -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
	<!-- Compiled and minified JavaScript -->
	<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
	<script>
		$(document).ready(function() {
			$('.materialboxed').materialbox();
			$('.slider').slider({
				full_width: true
			});

			$('.sidenav').sidenav();
			$('.carousel.carousel-slider').carousel({
				fullWidth: true,
				indicators: true,
			});
			autoplay();

			function autoplay() {
				$('.carousel.carousel-slider').carousel('next');
				setTimeout(autoplay, 4500);
			}
		});
	</script>
	<style>
		.row.counter {
			background-image: url('http://lbbsscsidoarjo.com/assets/map.png');
			background-size: cover;
			height: 500px;
		}

		/*body {
		background: url(<?php echo base_url('assets/images/layout_user.png'); ?>);
		background-size: cover;
		background-repeat: no-repeat;
		color: #616161;
		display: flex;
		height: auto;
		width: 100%;
		min-height: 100vh;
		flex-direction: column;
		font-family: GillSans, Calibri, Trebuchet, sans-serif;
		background-color: #eceff1;
		}
		main {
		flex: 1 0 auto;
		}*/
	</style>
</head>

<body>

	<header>
		<div class="navbar-fixed">
			<nav class="nav-wrapper" style="background-color: #3c8dbc;">
				<div class="container">


					<!-- <a href="<?php echo base_url(); ?>" class="" style="font-size: 20px;">APLIKASI LBB</a> -->
					<!-- <a href="<?php echo base_url(); ?>" class="" style="font-size: 20px;">SSC SIDOARJO</a> -->
					<a href="#"><img src="<?php echo base_url(); ?>assets/logo23.png" alt="" class="brand-logo" style="padding: 2px; width: 100px; height: 60px;"></a>
					<a href="#" data-target="mobile-demo" class="sidenav-trigger"><i class="material-icons">menu</i></a>
					<ul class="right hide-on-med-and-down">

						<li><a href="<?php echo base_url('/'); ?>"><b>Home</b></a></li>
						<li class="white-text hide-on-med-and-down" style=""> | </li>
						<!-- <li><a href="<?php echo base_url('homepage/informasi'); ?>">Tentang</a></li> -->
						<li><a href="<?php echo base_url('homepage/program'); ?>"><b>Program</b></a></li>
						<li class="white-text hide-on-med-and-down" style=""> | </li>
						<!-- <li><a href="<?php echo base_url('homepage/artikel'); ?>">Artikel</a></li> -->
						<li><a href="<?php echo base_url('homepage/galeri'); ?>"><b>Gallery</b></a></li>
						<li class="white-text hide-on-med-and-down" style=""> | </li>
						<li><a href="<?php echo base_url('homepage/video'); ?>"><b>Video</b></a></li>
						<li class="white-text hide-on-med-and-down" style=""> | </li>
						<li><a href="<?php echo base_url('dashboard'); ?>"><b>Login</b></a></li>

					</ul>


				</div>
			</nav>