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
				<div role="tabpanel" class="tab-pane active" id="absen">
					<form action="" method="POST">
						<?php if (validation_errors()) : ?>
							<div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>

						<?php endif; ?>
						<?php if ($message = $this->session->flashdata('message')) : ?>
							<div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
						<?php endif; ?>
						<div class="" style="margin-bottom: 5px;">
							<label for="jam_masuk">Jam Masuk (Readonly)</label>
							<input style="font-size:24px" id="jam_masuk" type="text" readonly name="jam_masuk" value="<?php date_default_timezone_set("Asia/Jakarta");
																														echo "08:00:00"; ?>" class="form-control" placeholder="jam masuk">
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
						<div class="" style="margin-bottom: 5px;margin-top:10px">
							<label for="jam_keluar">Jam Pulang</label>
							<input id="jam_keluar" type="time" name="jam_keluar" value="<?php date_default_timezone_set("Asia/Jakarta");
																						if (date('08:15:00')) {
																							echo "";
																						} else {
																							echo date('h:i:sa');
																						} ?>" class="form-control" placeholder="jam keluar">
						</div>
						<div class="" style="margin-bottom: 5px;">
							<!-- <select name="active" id="active" class="form-control">
										<option value="1" <?php if ($user->active == '1') echo "selected"; ?>>Aktif</option>
										<option value="0" <?php if ($user->active == '0') echo "selected"; ?>>Non Aktif</option>
									</select> -->
							<label for="active">Status</label><br>
							<input type="radio" name="status" value="masuk"> Masuk
							<input type="radio" name="status" value="pulang"> Pulang
						</div>
						<!-- <div class="" style="margin-bottom: 5px;">
								<label for="file" class="control-label">Logo</label>
				                <input type="file" class="form-control" id="file" name="file" placeholder="">
							</div> -->
						<div class="" style="margin-bottom: 5px;">
							<small class="text-muted">NB : Boleh mengisi kolom jam pulang setelah jam 08.00 / ingin izin!!!</small>
						</div>
						<div class="" style="margin-bottom: 5px; text-align: center;">
							<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="update-profile" class="btn btn-primary" value="Simpan">
						</div>
					</form>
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