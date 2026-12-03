<?php 

$tanggal= mktime(date("m"),date("d"),date("Y"));
date_default_timezone_set('Asia/Jakarta');
$jam=date("H:i:s");
$a = date ("H");
$b = date ("i");

$awal  = date_create('08:15:00');
$akhir = date_create(); // waktu sekarang
$diff  = date_diff( $awal, $akhir );

?>
<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Halo, <b><?php echo $this->session->userdata('nama_lengkap');?></b> Absen Yuk</h3>
				<?php
					echo "<h4>Sekarang ";
					echo "Tanggal : <b>".date("d-M-Y", $tanggal)."</b> ";
					echo "| Pukul : <b>". $jam." "."</b>";
					if (($a>=6) && ($a<=11)){
						echo "<b>, Selamat Pagi !!</b>";
						}
						else if(($a>11) && ($a<=15))
						{
						echo ", Selamat Siang !!";}
						else if (($a>15) && ($a<=18)){
						echo ", Selamat Sore !!";}
						else { echo ", <b> Selamat Malam </b></h4>";}
					?>
				<div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fa fa-minus"></i></button>
				</div>
			</div>
			<div class="box-body">	

			<a  style="float:right;" href="<?php echo base_url('absensi/history'); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-user"></i>&nbsp;&nbsp;History</button></a>
				

				<!-- <?php if (validation_errors()) : ?>
			<div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
			<?php endif; ?>
			<?php if ($message = $this->session->flashdata('message')) : ?>
			<div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
			<?php endif; ?> -->
				
				<div class="anjay nav-tabs-custom" style="height: cover; margin-bottom: 30px;">
				<div role="tabpanel" class="tab-pane active" id="absen">
							<form action="" method="POST">
								<?php if (validation_errors()) : ?>
									<div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>

								<?php endif; ?>
								<?php if ($message = $this->session->flashdata('message')) : ?>
									<div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
								<?php endif; ?>

								<div>
									<?php
									if(date('H:i:s') >= date('16:00:00')) {
										echo "<p style='text-align:center;width:225px;color:white;background:green;'>SILAHKAN ABSEN PULANG </p>";
									} else {
											echo "<p style='text-align:center;width:500px;color:white;background:red;'>";
											echo "BELUM BOLEH MENGISI ABSEN PULANG, ATAU KENA PELANGGARAN !! KECUALI IZIN DAN HARI SABTU";
									}
									?>
								</div>

								<div class="" style="margin-bottom: 5px;">
									<label for="active">Status</label><br>
									<input type="radio" name="status" value="2" class="status"> Pulang
								</div>
								
								<div id="form1" style="display:none" class="" style="margin-bottom: 5px;">
									<label for="jam_masuk">Jam Masuk </label>
									<input style="font-size:24px" id="jam_masuk" type="text" readonly name="jam_masuk" value="<?php date_default_timezone_set("Asia/Jakarta");
																											echo "08:00:00";?>" class="form-control" placeholder="jam masuk">
								</div>
                            
								

                                <div class="" style="margin-bottom: 5px;">
									<input style="font-size:24px" id="id_siswa" type="hidden" readonly name="id_siswa" value="<?php echo $users['id']; ?>" class="form-control" placeholder="jam masuk">
							
                                </div>
								
								<div id="form2" style="display:none" class="" style="margin-bottom: 5px;">
									<label for="jam_keluar">Jam Pulang</label>
									<input style="font-size:24px" id="jam_keluar" type="text"  name="jam_keluar" value="<?php echo date('H:i:s'); ?>" class="form-control" placeholder="jam masuk">
								</div>
								
								<div class="" style="margin-bottom: 5px;">
									<input style="font-size:24px" id="keterangan" type="hidden"  name="keterangan" 
									value="
									<?php if(date('H:i:s') >= date('08:15:00')){
										echo "TERLAMBAT";
									}else{
										echo "TEPAT WAKTU";
									}; ?>" class="form-control" placeholder="jam masuk">
								</div>
								
								<div class="" style="margin-bottom: 5px;">
									<input style="font-size:24px" id="keterangan" type="hidden"  name="keterangan1" value="HATI-HATI DIJALAN" class="form-control" placeholder="jam masuk">
								</div>
								<!-- <div class="" style="margin-bottom: 5px;">
								<label for="file" class="control-label">Logo</label>
				                <input type="file" class="form-control" id="file" name="file" placeholder="">
							</div> -->
								<div class="" style="margin-bottom: 5px;">
									<small class="text-muted">NB : Boleh mengisi kolom jam pulang setelah jam 08.00 / ingin izin!!!</small>
								</div>
								<div class="" style="margin-bottom: 5px; text-align: center;">
									<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="submits" class="btn btn-primary" value="Simpan">
								</div>
							</form>
							

							<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.1/jquery.min.js"></script>
								<script type="text/javascript">
								$(function(){
								$(":radio.status").click(function(){
								$("#form1, #form2").hide()
									if($(this).val() == "1"){
										$("#form1").show();
									}else{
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
	$('#myTabs a').click(function (e) {
e.preventDefault()
$(this).tab('show')
})
</script>