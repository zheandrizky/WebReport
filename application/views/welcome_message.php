<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
		<title>LBB SSC SDA</title>
		<link rel="stylesheet" href="">
		
		<!--Import Google Icon Font-->
		<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
		<!-- Compiled and minified CSS -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
		<!-- Compiled and minified JavaScript -->
		<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
		<script>
			$(document).ready(function(){
			$('.slider').slider();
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
				background-image: url('https://lbbsscsidoarjo.com/assets/map.png');
				background-size: cover;
				height: 500px;
			}
		</style>
	</head>
	<body>
		
		<header>
			<nav>
				<div class="container">
					
					<div class="nav-wrapper">
						<a href="#!" class="brand-logo">Logo</a>
						<a href="#" data-target="mobile-demo" class="sidenav-trigger"><i class="material-icons">menu</i></a>
						<ul class="right hide-on-med-and-down">
							<li><a href="#">Home</a></li>
							<li><a href="#">Tentang</a></li>
							<li><a href="#">Program</a></li>
							<li><a href="#">Artikel</a></li>
							<li><a href="#">Gallery</a></li>
							<li><a href="#">Karir</a></li>
							<li><a href="<?php echo base_url('auth/login'); ?>">Login</a></li>
							
						</ul>
					</div>
					
				</div>
			</nav>
			
			<ul class="sidenav" id="mobile-demo">
				<li><a href="#">Home</a></li>
				<li><a href="#">Tentang</a></li>
				<li><a href="#">Gallery</a></li>
				<li><a href="#">Kontak</a></li>
				<li><a href="<?php echo base_url('auth/login'); ?>">Login</a></li>
			</ul>
		</header>
		
		<div class="carousel carousel-slider center">
			<!--  <div class="carousel-fixed-item center">
										<a class="btn waves-effect white grey-text darken-text-2">button</a>
			</div> -->
			<?php $no=0; foreach ($slider as $key): ?>
				<?php echo $key->file; ?>
			
			<div class="carousel-item red white-text" href="#<?php echo ++$no; ?>" style="background-image: url(<?php echo base_url(); ?>uploads/slider/<?php echo $key->file; ?>);">
				<!-- <img src="<?php echo base_url(); ?>uploads/slider/<?php echo $key->file; ?>" alt=""> -->
				<!-- <h2>First Panel</h2>
				<p class="white-text">This is your first panel</p> -->
			</div>
			<!-- <div class="carousel-item amber white-text" href="#two!">
				<h2>Second Panel</h2>
				<p class="white-text">This is your second panel</p>
			</div>
			<div class="carousel-item green white-text" href="#three!">
				<h2>Third Panel</h2>
				<p class="white-text">This is your third panel</p>
			</div>
			<div class="carousel-item blue white-text" href="#four!">
				<h2>Fourth Panel</h2>
				<p class="white-text">This is your fourth panel</p>
			</div> -->
			<?php endforeach ?>
		</div>
		
		<div class="row" style="margin-top: 40px;">
			<div class="col s12">
				<div class="right" style="margin-right: 2%;">
					<h4 align="center">Mengapa Memilih Kami ?</h4>
					<hr class="divider">
				</div>
			</div>
			<div class="col s12">
				<div class="row center" style="margin-top: 60px; width: 90%; margin-left: auto; margin-right: auto;display: block;">
					<div class="col s6 m4 l4">
						<i class="material-icons large">add_a_photo</i>
						<p><b>ACADEMIC & PSYCHOLOGICAL ASPECTS</b></p>
					</div>
					<div class="col s6 m4 l4">
						<i class="material-icons large">add_a_photo</i>
						<p><b>ACADEMIC & PSYCHOLOGICAL ASPECTS</b></p>
					</div>
					<div class="col s6 m4 l4">
						<i class="material-icons large">add_a_photo</i>
						<p><b>ACADEMIC & PSYCHOLOGICAL ASPECTS</b></p>
					</div>
					<div class="col s6 m4 l4">
						<i class="material-icons large" >add_a_photo</i>
						<p><b>ACADEMIC & PSYCHOLOGICAL ASPECTS</b></p>
					</div>
					<div class="col s6 m4 l4">
						<i class="material-icons large">add_a_photo</i>
						<p><b>ACADEMIC & PSYCHOLOGICAL ASPECTS</b></p>
					</div>
					<div class="col s6 m4 l4">
						<i class="material-icons large">add_a_photo</i>
						<p><b>ACADEMIC & PSYCHOLOGICAL ASPECTS</b></p>
					</div>
				</div>
				
			</div>
		</div>
		<div class="row counter">
			<!-- <div style="background-color: blue; height: 300px;"></div> -->
			
				<div class="col s3 center white-text" style="margin-top: 250px; font-size: 25px;">
					<h4><b>1000</b></h4>
					<p>ALUMNI</p>
				</div>
				<div class="col s3 center white-text" style="margin-top: 250px; font-size: 25px;">
					<h4><b>1000</b></h4>
					<p>ALUMNI</p>
				</div>
				<div class="col s3 center white-text" style="margin-top: 250px; font-size: 25px;">
					<h4><b>1000</b></h4>
					<p>ALUMNI</p>
				</div>
				<div class="col s3 center white-text" style="margin-top: 250px; font-size: 25px;">
					<h4><b>1000</b></h4>
					<p>ALUMNI</p>
				</div>
			
		</div>
		<div class="row">
			<div class="col s12">
				<div class="left" style="margin-left: 2%;">
					<h4 align="center">Young & Talented Teachers</h4>
					<hr class="divider">
				</div>
			</div>
			<div class="col s12" style="margin-top: 40px;">
				
				<img class="col s12 m3 l3 responsive-img" src="https://materializecss.com/images/sample-1.jpg" alt="">
				
				
				<img class="col s12 m3 l3 responsive-img " src="https://materializecss.com/images/sample-1.jpg" alt="">
				
				
				<img class="col s12 m3 l3 responsive-img " src="https://materializecss.com/images/sample-1.jpg" alt="">
				
				
				<img class="col s12 m3 l3 responsive-img" src="https://materializecss.com/images/sample-1.jpg" alt="">
				
			</div>
		</div>
		<div class="row">
			<div class="col s12">
				<div class="right" style="margin-right: 2%;">
					<h4 align="center">Students Testimonial</h4>
					<hr class="divider">
				</div>
			</div>
			<div class="col s12" style="margin-top: 40px;">
				
				<img class="col s12 m3 l3 responsive-img" src="https://materializecss.com/images/sample-1.jpg" alt="">
				
				
				<img class="col s12 m3 l3 responsive-img " src="https://materializecss.com/images/sample-1.jpg" alt="">
				
				
				<img class="col s12 m3 l3 responsive-img " src="https://materializecss.com/images/sample-1.jpg" alt="">
				
				
				<img class="col s12 m3 l3 responsive-img" src="https://materializecss.com/images/sample-1.jpg" alt="">
				
			</div>
		</div>
		<div class="row">
			<div class="">
				<iframe class="col s12" width="100%" height="500" id="gmap_canvas" src="https://maps.google.com/maps?q=Unusa&t=&z=13&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no"></iframe>
			</div>
		</div>
		<footer class="page-footer">
			<div class="container">
				<div class="row">
					<div class="col l6 s12">
						<h5 class="white-text">Footer Content</h5>
						<p class="grey-text text-lighten-4">You can use rows and columns here to organize your footer content.</p>
					</div>
					<div class="col l4 offset-l2 s12">
						<h5 class="white-text">Links</h5>
						<ul>
							<li><a class="grey-text text-lighten-3" href="#!">Link 1</a></li>
							<li><a class="grey-text text-lighten-3" href="#!">Link 2</a></li>
							<li><a class="grey-text text-lighten-3" href="#!">Link 3</a></li>
							<li><a class="grey-text text-lighten-3" href="#!">Link 4</a></li>
						</ul>
					</div>
				</div>
			</div>
			<div class="footer-copyright">
				<div class="container">
					© 2014 Copyright Text
					<a class="grey-text text-lighten-4 right" href="#!">More Links</a>
				</div>
			</div>
		</footer>
	</body>
</html>