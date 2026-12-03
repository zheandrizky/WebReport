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
<section class="content container-fluid">
	<div class="box">
		<div class="box-header with-border">
			<h3 class="box-title">Halo, <b><?php echo $this->session->userdata('nama_lengkap'); ?></b> Absen Yuk</h3>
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


			<div class="nav-tabs-custom" style="height: cover; margin-bottom: 30px;">
				<div role="tabpanel" class="tab-pane active" id="absen">
					<form action="" method="POST">
						<div style="margin-right: 65%;">
							<?php echo $this->session->flashdata('message'); ?>
							<?php echo form_error('status', '<div class="alert alert-danger" role="alert">', '</div>'); ?>
						</div>


						<div>
							<?php
							if (date('H:i:s') <= date('08:15:00')) {
								echo "<p style='text-align:center;width:225px;color:white;background:green;'>SELAMAT KAMU TIDAK TERLAMBAT</p>";
							} else if ($diff->h == 0) {
								echo "<p style='text-align:center;width:315px;color:white;background:red;'>";
								echo 'Kamu Terlambat Selama : ';
								echo $diff->i . ' menit, ';
								echo $diff->s . ' detik. ';
								echo "</p>";
							} else if ($diff->i == 0) {
								echo "<p style='text-align:center;width:315px;color:white;background:red;'>";
								echo 'Kamu Terlambat Selama : ';
								echo $diff->s . ' detik. ';
								echo "</p>";
							} else {
								echo "<p style='text-align:center;width:315px;color:white;background:red;'>";
								echo "Kamu Terlambat Selama : ";
								echo $diff->h . ' jam, ';
								echo $diff->i . ' menit, ';
								echo $diff->s . ' detik. ';
								echo "</p>";
							}
							?>
						</div>

						<div class="" style="margin-bottom: 5px;">
							<label for="active">Status</label><br>
							<input type="radio" name="status" value="1" class="status"> Masuk
						</div>

						<div id="form1" style="display:none" class="" style="margin-bottom: 5px;">
							<label for="jam_masuk">Jam Masuk </label>
							<input style="font-size:24px" id="jam_masuk" type="text" readonly name="jam_masuk" value="<?php date_default_timezone_set("Asia/Jakarta");
																														echo date('H:i:s'); ?>" class="form-control" placeholder="jam masuk">
						</div>



						<div class="" style="margin-bottom: 5px;">
							<input style="font-size:24px" id="id_siswa" type="hidden" readonly name="id_siswa" value="<?php echo $users['id']; ?>" class="form-control" placeholder="jam masuk">
							<input style="font-size:24px" id="id_periode" type="hidden" readonly name="id_periode" value="<?php echo $users['id_periode']; ?>" class="form-control" placeholder="jam masuk">
							<input style="font-size:24px" id="id_sekolah" type="hidden" readonly name="id_sekolah" value="<?php echo $users['id_sekolah']; ?>" class="form-control" placeholder="jam masuk">

						</div>

						<div id="form2" style="display:none" class="" style="margin-bottom: 5px;">
							<label for="jam_keluar">Jam Pulang</label>
							<input style="font-size:24px" id="jam_keluar" type="text" name="jam_keluar" value="
									<?php
									if ($a >= 15) {
										echo date('H:i:s');
									} else {
										echo 'Belum Boleh Pulang, Kecuali Izin Ke Pimpinan';
									}
									?>" class="form-control" placeholder="jam masuk">
						</div>



						<div class="" style="margin-bottom: 5px;">
							<input style="font-size:24px" id="keterangan" type="hidden" name="keterangan" value="
									<?php if (date('H:i:s') >= date('08:15:00')) {
										echo "TERLAMBAT";
									} else {
										echo "TEPAT WAKTU";
									}; ?>" class="form-control" placeholder="jam masuk">

						</div>

						<div class="" style="margin-bottom: 5px;">
							<input style="font-size:24px" id="keterangan" type="hidden" name="keterangan1" value="HATI-HATI DIJALAN" class="form-control" placeholder="jam masuk">
							<input style="font-size:24px" id="tgl" type="hidden" value="<?php echo date('Y-m-d'); ?> " name="tgl" class="form-control" placeholder="jam masuk">

						</div>
						<!-- <div class="" style="margin-bottom: 5px;">
								<label for="file" class="control-label">Logo</label>
				                <input type="file" class="form-control" id="file" name="file" placeholder="">
							</div> -->
						<div class="" style="margin-bottom: 5px;">
							<small class="text-muted">NB : Boleh mengisi kolom jam pulang setelah jam 08.00 / ingin izin!!!</small>
						</div>
						<div class="" style="margin-bottom: 5px; text-align: left;">
							<a href="<?php echo base_url('dashboard'); ?>" style="margin-top: 20px; margin-bottom: 20px;" class="btn btn-primary">Back</a>
							<input type="submit" style="margin-top: 20px; margin-bottom: 20px; float:right;" name="submits" class="btn btn-primary" value="Simpan">
							<!-- <input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="submits" class="btn btn-primary" value="Simpan"> -->
						</div>
					</form>


					<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.1/jquery.min.js"></script>
					<script type="text/javascript">
						$(function() {
							$(":radio.status").click(function() {
								$("#form1, #form2").hide()
								if ($(this).val() == "1") {
									$("#form1").show();
								} else {
									$("#form2").show();
								}
							});
						});
					</script>
				</div>

			</div>
		</div>
	</div>
</section>
<script>
	$('#myTabs a').click(function(e) {
		e.preventDefault()
		$(this).tab('show')
	})
</script>