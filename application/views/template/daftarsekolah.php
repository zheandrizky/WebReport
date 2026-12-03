<!DOCTYPE html>
<html>

<head>
	<title><?php echo $pageTitle; ?></title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


	<link href="https://fonts.googleapis.com/css?family=Muli:300,400,700,900" rel="stylesheet">
	<link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/fonts/icomoon/style.css">

	<link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/jquery-ui.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/owl.carousel.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/owl.theme.default.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/owl.theme.default.min.css">

	<link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/jquery.fancybox.min.css">

	<link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/bootstrap-datepicker.css">

	<link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/fonts/flaticon/font/flaticon.css">

	<link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/aos.css">

	<link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/style.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>oneschool/css/style1.css">
	<script src="https://kit.fontawesome.com/470b64dd18.js" crossorigin="anonymous"></script>
</head>

<body>
	<div class="site-section pb-0">

		<div class="future-blobs">
			<div class="blob_2" data-aos="fade-right" data-aos-delay="50">
				<img src="<?php echo base_url(); ?>oneschool/images/hd.svg" alt="Image">
			</div>
			<div class="blob_1" data-aos="fade-left" data-aos-delay="10">
				<img src="<?php echo base_url(); ?>oneschool/images/hk.svg" alt="Image">
			</div>
		</div>
		<div class="container">
			<div class="row mb-5 justify-content-center" data-aos="fade-up" data-aos-delay="">
				<div class="col-lg-7 text-center">
					<h2 class="section-title">Buat Akun Sekolah</h2>
				</div>
			</div>
			<div class="row">
				<div class="container">
					<div class="align-self-start">

						<div class="p-4 rounded bg-white why-choose-us-box" data-aos="fade-up" data-aos-delay="100">

							<div class="align-items-center custom-icon-wrap custom-icon-light mb-3">
								<div class="mr-3"></div>
								<div>
									<section class="content container-fluid">
										<div class="box">
											<div class="box-body">
												<?php if (validation_errors()) : ?>
													<div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
												<?php endif; ?>
												<?php if ($message = $this->session->flashdata('message')) : ?>
													<div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
												<?php endif; ?>
												<!-- <div class="row"> -->
												<a href="<?= base_url() ?>" class="btn btn-warning"><i class="fas fa-undo"></i> Back</a>
												<form action="" method="post" enctype="multipart/form-data">
													<div class="form-row">
														<div class="col-md-6 form-group">
															<label for="username">Username</label>
															<input id="username" type="text" name="username" class="form-control" placeholder="Username">
														</div>
														<div class="col-md-6 form-group">
															<label for="password">Password</label>
															<input id="password" type="password" name="password" class="form-control" placeholder="Password">
														</div>
														<div class="col-md-6 form-group">
															<label for="nama_sekolah">Profil Name</label>
															<input id="nama_lengkap" type="text" name="nama_lengkap" class="form-control" placeholder="Nama Sekolah">
														</div>
														<!-- <div class="col-md-6 form-group">
															<label for="alamat_sekolah">Alamat Sekolah</label>
															<input id="alamat_sekolah" type="text" name="alamat_sekolah" class="form-control" placeholder="Alamat sekolah">
														</div> -->
														<!-- <div class="col-md-6 form-group">
															<label for="website_sekolah">Website Sekolah</label>
															<input id="website_sekolah" type="text" name="website_sekolah" class="form-control" placeholder="Website Sekolah">
														</div> -->
														<div class="col-md-6 form-group">
															<label for="email">Email</label>
															<input id="email" type="email" name="email" class="form-control" placeholder="Email Sekolah">
														</div>
														<div class="col-md-6 form-group">
															<label for="sekolah">Pilih Sekolah</label>
															<select name="id_sekolah" id="sekolah" class="form-control">
																<option disabled selected>Pilih Sekolah</option>
																<?php foreach ($sekolah as $key) : ?>
																	<option value="<?php echo $key->id; ?>"><?php echo $key->nama_sekolah; ?></option>
																<?php endforeach ?>
															</select>
														</div>
													</div>
													<div align="center" class="col-md-12">
														<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="submit" class="btn btn-primary" value="Simpan">
													</div>
												</form>
											</div>
										</div>
									</section>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
	<script src="<?php echo base_url(); ?>oneschool/js/jquery-3.3.1.min.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/jquery-migrate-3.0.1.min.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/jquery-ui.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/popper.min.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/bootstrap.min.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/owl.carousel.min.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/jquery.stellar.min.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/jquery.countdown.min.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/bootstrap-datepicker.min.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/jquery.easing.1.3.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/aos.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/jquery.fancybox.min.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/jquery.sticky.js"></script>
	<script src="<?php echo base_url(); ?>oneschool/js/main.js"></script>
</body>

</html>