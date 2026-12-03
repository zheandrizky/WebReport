<?php

$tanggal = mktime(date("m"), date("d"), date("Y"));
date_default_timezone_set('Asia/Jakarta');
$jam = date("H:i:s");
$a = date("H");
$b = date("i");

$awal  = date_create('08:15:00');
$akhir = date_create(); // waktu sekarang
$diff  = date_diff($awal, $akhir);

?>



<div class="">
	<?php if ($this->session->userdata('level') != "siswa") : ?>
		<?php if ($message = $this->session->flashdata('message')) : ?>
			<div class="container-fluid">
				<div class="alert alert-success" role="alert" style="margin-top: 10px;"><?php echo $message['message']; ?></div>
			</div>
		<?php endif; ?>
	<?php endif; ?>
</div>
<?php //print_r($this->session->userdata('tahun_ajaran')); 
?>

<?php if ($this->session->userdata('level') == "administrator") : ?>

	<section class="" style="margin-top: 30px;">
		<div class="row">
			<div style="margin-top: 30px;margin-left: 10px;" class="col-lg-3 col-xs-6">

				<div class="small-box bg-yellow">
					<div class="inner">
						<h3><?php echo $totalusers; ?></h3>
						<p>Total Siswa</p>
					</div>
					<div class="icon">
						<i class="ion ion-person-add"></i>
					</div>
					<a href="<?php echo base_url('users/siswa'); ?>" class="small-box-footer">Views <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			</div>
			<div style="margin-top: 30px;margin-left: 10px;" class="col-lg-3 col-xs-6">

				<div class="small-box bg-aqua">
					<div class="inner">
						<h3><?php echo $totalsekolah; ?></h3>
						<p>Total Sekolah</p>
					</div>
					<div class="icon">
						<i class="fas fa-school"></i>
					</div>
					<a href="<?php echo base_url('users/sekolah'); ?>" class="small-box-footer">Views <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			</div>
			<div style="margin-top: 30px;margin-left: 10px;" class="col-lg-3 col-xs-6">

				<div class="small-box bg-aqua">
					<div class="inner">
						<h3><?php echo $totalguru; ?></h3>
						<p>Guru</p>
					</div>
					<div class="icon">
						<i class="fas fa-chalkboard-teacher"></i>
					</div>
					<a href="<?php echo base_url('users/gurulist/' . $this->session->userdata('id_sekolah')) ?>" class="small-box-footer">Views <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			</div>

		</div>
	</section>
<?php endif ?>


<!-- GURU -->
<?php if ($this->session->userdata('level') == "guru") : ?>
	<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Selamat Datang <b><?php echo $this->session->userdata('nama_lengkap'); ?></b></h3>
				<?php
				echo "<h4>Sekarang ";
				echo "Tanggal : <b>" . date("d-M-Y", $tanggal) . "</b> ";
				echo "| Pukul : <b>" . $jam . " " . "</b>";
				if (($a >= 6) && ($a <= 11)) {
					echo "<b>, Selamat Pagi !!</b>";
				} else if (($a > 11) && ($a <= 15)) {
					echo ", Selamat Siang !!";
				} else if (($a > 15) && ($a <= 18)) {
					echo ", Selamat Sore !!";
				} else {
					echo ", <b> Selamat Malam </b></h4>";
				}
				?>
				<div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fa fa-minus"></i></button>
				</div>
			</div>

			<div class="row">
				<div style="margin-top: 30px;margin-left: 10px;" class="col-lg-3 col-xs-6">

					<div class="small-box bg-yellow">
						<div class="inner">
							<h3><?php echo $siswaPerguru; ?></h3>
							<p>Total Siswa</p>
						</div>
						<div class="icon">
							<i class="ion ion-person-add"></i>
						</div>
						<a href="<?php echo base_url('users/data_siswa/' . $this->session->userdata('id_sekolah')) ?>" class="small-box-footer">Views <i class="fa fa-arrow-circle-right"></i></a>
					</div>
				</div>

			</div>
	</section>

	<section class="" style="margin-top: 30px;">

	</section>

<?php endif ?>

<!-- sekolah -->

<?php if ($this->session->userdata('level') == "sekolah") : ?>
	<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Selamat Datang <b><?php echo $this->session->userdata('nama_lengkap'); ?></b></h3>
				<?php
				echo "<h4>Sekarang ";
				echo "Tanggal : <b>" . date("d-M-Y", $tanggal) . "</b> ";
				echo ", pukul : "; ?>
				<b id="tanggalku"></b>
				<?php
				// echo "| Pukul : <b>" . $jam . " " . "</b>";
				echo "<div id='tanggalku'></div>";
				// if (($a >= 6) && ($a <= 11)) {
				// 	echo "<b> Selamat Pagi !!</b>";
				// } else if (($a > 11) && ($a <= 15)) {
				// 	echo " Selamat Siang !!";
				// } else if (($a > 15) && ($a <= 18)) {
				// 	echo " Selamat Sore !!";
				// } else {
				// 	echo " <b> Selamat Malam </b></h4>";
				// }
				?>
				<div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fa fa-minus"></i></button>
				</div>
			</div>

			<div class="row">
				<div style="margin-top: 30px;margin-left: 10px;" class="col-lg-3 col-xs-6">

					<div class="small-box bg-aqua">
						<div class="inner">
							<h3><?php echo $guruPersekolah; ?></h3>
							<p>Guru</p>
						</div>
						<div class="icon">
							<i class="fas fa-chalkboard-teacher"></i>
						</div>
						<a href="<?php echo base_url('users/gurulist/' . $this->session->userdata('id_sekolah')) ?>" class="small-box-footer">Views <i class="fa fa-arrow-circle-right"></i></a>
					</div>
				</div>
				<div style="margin-top: 30px;margin-left: 10px;" class="col-lg-3 col-xs-6">

					<div class="small-box bg-purple">
						<div class="inner">
							<h3><?php echo $siswaPersekolah; ?></h3>
							<p>Siswa</p>
						</div>
						<div class="icon">
							<i class="ion ion-person-add"></i>
						</div>
						<a href="<?php echo base_url('users/data_siswa/' . $this->session->userdata('id_sekolah')) ?>" class="small-box-footer">Views <i class="fa fa-arrow-circle-right"></i></a>
					</div>
				</div>


			</div>
	</section>

	<section class="" style="margin-top: 30px;">

	</section>

<?php endif ?>


<!--ABSEN-->
<?php if ($this->session->userdata('level') == "siswa") : ?>
	<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Absen Yuk</h3>
				<?php
				echo "<h4>Sekarang ";
				echo "Tanggal : <b>" . date("d-M-Y", $tanggal) . "</b> ";
				echo "| Pukul : <b>" . $jam . " " . "</b>";
				if (($a >= 6) && ($a <= 11)) {
					echo "<b>, Selamat Pagi !!</b>";
				} else if (($a > 11) && ($a <= 15)) {
					echo ", Selamat Siang !!";
				} else if (($a > 15) && ($a <= 18)) {
					echo ", Selamat Sore !!";
				} else {
					echo ", <b> Selamat Malam </b></h4>";
				}
				?>
				<div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fa fa-minus"></i></button>
				</div>
			</div>
			<div class="box-body">

				<?php if (validation_errors()) : ?>
					<div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
				<?php endif; ?>
				<?php if ($message = $this->session->flashdata('message')) : ?>
					<div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
				<?php endif; ?>

				<div class="nav-tabs-custom" style="height: cover; margin-bottom: 30px;">
					<a href="<?php echo base_url('absensi/add'); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-fw fa-calendar-check-o"></i>&nbsp;&nbsp;ABSENSI</button></a>

					<a href="<?php echo base_url('absensi/khususadd'); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-fw fa-calendar-plus-o"></i>&nbsp;&nbsp;ABSENSI KHUSUS</button></a>
					<a href="<?php echo base_url('absensi/kegiatanadd/'. $this->session->userdata('id')); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-fw fa-tasks"></i>&nbsp;&nbsp;KEGIATAN</button></a>
					<!-- <a style="float:right" href="<?php //echo base_url('absensi/history'); 
														?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-tasks"></i>&nbsp;&nbsp;History</button></a> -->
					<a style="float: right;" href="<?php echo base_url('siswa/logoutselamanya/' . $this->session->userdata('id') ); ?>"><button type="button" class="btn btn-box btn-danger"><i class="fas fa-window-close"></i>&nbsp;&nbsp;Log out selamanya</button></a>

				</div>
			</div>
		</div>
	</section>
<?php endif; ?>
<script src="https://kit.fontawesome.com/470b64dd18.js" crossorigin="anonymous"></script>
<script type="text/javascript">
	// 1 detik = 1000
	window.setTimeout("waktu()", 1000);

	function waktu() {
		var tanggal = new Date();
		setTimeout("waktu()", 1000);
		document.getElementById("tanggalku").innerHTML = tanggal.getHours() + ":" + tanggal.getMinutes() + ":" + tanggal.getSeconds();
	}
</script>