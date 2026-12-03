<!DOCTYPE html>
<HtmL>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title><?php echo $pageTitle; ?></title>
	<link rel="stylesheet" href="">
	<!-- Tell the browser to be responsive to screen width -->
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	<link rel="icon" href="<?php echo base_url() . "assets/logo.png"; ?>">
	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/font-awesome/css/font-awesome.min.css">
	<!-- Ionicons -->
	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/Ionicons/css/ionicons.min.css">
	<!-- Theme style -->
	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>dist/css/AdminLTE.min.css">

	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">
	<!-- bootstrap datepicker -->
	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
	<!-- <link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/morris.js/morris.css"> -->
	<!-- iCheck for checkboxes and radio inputs -->
	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>plugins/iCheck/all.css">
	<!--   <link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>plugins/iCheck/square/blue.css"> -->

	<link rel="stylesheet" href="<?php echo base_url() . "assets/"; ?>myapps.css">

	<!-- Bootstrap Color Picker -->
	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css">

	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/bootstrap-daterangepicker/daterangepicker.css">

	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">

	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
	<!-- Bootstrap time Picker -->
	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>plugins/timepicker/bootstrap-timepicker.min.css">

	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/fullcalendar/dist/fullcalendar.min.css">
	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/fullcalendar/dist/fullcalendar.print.min.css" media="print">

	<link rel="stylesheet" href="<?php echo base_url() . "assets/adminlte/"; ?>dist/css/skins/skin-blue.min.css">
	<link rel="stylesheet" href="<?php echo base_url() . "assets/"; ?>select2.css">
	<!-- Google Font -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
	<!-- jQuery 3 -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/jquery/dist/jquery.min.js"></script>
	<!-- Bootstrap 3.3.7 -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
	<!-- AdminLTE App -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>dist/js/adminlte.min.js"></script>
	<!-- DataTables -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>


	<!-- InputMask -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>plugins/input-mask/jquery.inputmask.js"></script>
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>plugins/input-mask/jquery.inputmask.extensions.js"></script>
	<!-- date-range-picker -->

	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
	<!-- bootstrap datepicker -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
	<!-- bootstrap color picker -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js"></script>
	<!-- bootstrap time picker -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>plugins/timepicker/bootstrap-timepicker.min.js"></script>

	<!-- iCheck 1.0.1 -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>plugins/iCheck/icheck.min.js"></script>
	<!-- <script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/raphael/raphael.min.js"></script> -->
	<!-- <script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/morris.js/morris.min.js"></script> -->
	<!-- SlimScroll -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
	<!-- FastClick -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/fastclick/lib/fastclick.js"></script>
	<!-- AdminLTE for demo purposes -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>dist/js/demo.js"></script>
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/moment/min/moment.min.js"></script>
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/fullcalendar/dist/fullcalendar.min.js"></script>

	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/chart.js/Chart.js"></script>

	<script src="<?php echo base_url() . "assets/adminlte/"; ?>bower_components/ckeditor/ckeditor.js"></script>
	<!-- Bootstrap WYSIHTML5 -->
	<script src="<?php echo base_url() . "assets/adminlte/"; ?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>

	<script src="https://cdn.ckeditor.com/4.11.4/standard/ckeditor.js"></script>

	<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>

	<script src="<?php echo base_url() . "assets/"; ?>myapps.js"></script>
	<!-- img previev -->
	<script type="text/javascript">
		function PreviewImage() {
			var oFReader = new FileReader();
			oFReader.readAsDataURL(document.getElementById("uploadImage").files[0]);
			oFReader.onload = function(oFREvent) {
				document.getElementById("uploadPreview").src = oFREvent.target.result;
			};
		};
	</script>

	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

</head>

<body class="hold-transition skin-blue sidebar-mini">
	<div class="wrapper">
		<header class="main-header">
			<!-- Logo -->
			<a href="#" class="logo">
				<!-- mini logo for sidebar mini 50x50 pixels -->
				<span class="logo-mini"><b><?php echo substr($this->session->userdata('level'), 0, 1)  ?></b>PG</span>
				<!-- logo for regular state and mobile devices -->
				<span class="logo-lg"><b><?php echo $this->session->userdata('level') ?></b> Page</span>
			</a>
			<!-- Header Navbar -->
			<nav class="navbar navbar-static-top" role="navigation">
				<!-- Sidebar toggle button-->
				<a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
					<span class="sr-only">Toggle navigation</span>
				</a>
				<!-- Navbar Right Menu -->
				<div class="navbar-custom-menu">
					<ul class="nav navbar-nav">

						<!-- User Account Menu -->
						<li class="dropdown user user-menu">
							<!-- Menu Toggle Button -->
							<a href="#" class="dropdown-toggle" data-toggle="dropdown">
								<!-- The user image in the navbar-->
								<img src="<?php echo base_url() . "assets/adminlte/"; ?>dist/img/user2-160x160.jpg" class="user-image" alt="User Image">
								<!-- hidden-xs hides the username on small devices so only the image appears. -->
								<span class="hidden-xs"><?php echo $this->session->userdata('nama_lengkap'); ?></span>
							</a>
							<ul class="dropdown-menu">
								<!-- The user image in the menu -->
								<li class="user-header">
									<img src="<?php echo base_url() . "assets/adminlte/"; ?>dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
									<p>
										<?php echo $this->session->userdata('nama_lengkap'); ?>
										<small>
											<?php

											if ($this->session->userdata('level') == "guru") {
												echo "Guru";
											} elseif ($this->session->userdata('level') == "siswa") {
												echo "Siswa";
											} elseif ($this->session->userdata('level') == "sekolah") {
												echo "Sekolah";
											} elseif ($this->session->userdata('level') == "administrator") {
												echo "Administrator";
											}

											?>

										</small>
									</p>
								</li>

						</li>
						<!-- Menu Footer-->
						<li class="user-footer">
							<div class="pull-left">
								<a href="<?php echo base_url('profile/changepassword'); ?>" class="btn btn-info btn-flat"><font color="white">Settings</font></a>
							</div>
							<div class="pull-right">
								<a href="<?php echo base_url('auth/logout'); ?>" class="btn btn-danger btn-flat"><font color="white">Sign out</font></a>
							</div>
						</li>
					</ul>
					</li>
					</ul>
				</div>
			</nav>
		</header>