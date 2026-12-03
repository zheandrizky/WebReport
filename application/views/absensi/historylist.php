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
			<h3 class="box-title">Daftar Data Users</h3>
			<div class="box-tools pull-right">
				<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
					<i class="fa fa-minus"></i></button>
			</div>
		</div>
		<div class="box-body">
			<div style="margin-bottom: 20px;">
			</div>
			<div class="nav-tabs-custom" style="height: cover; margin-bottom: 30px;">
				<div class="table-responsive">

					<table id="example1" class="table table-bordered">
						<thead>
							<tr>
								<th>No</th>
								<th>Tanggal</th>
								<th>Jam Datang</th>
								<th width='15%'>Jam Pulang</th>
								<th>Tanggal Mulai</th>
								<th>Tanggal Selesai</th>
								<th>Keterangan</th>
								<th>Status</th>
								<?php if ($this->session->userdata('level') != 'siswa') : ?>
									<th>Action</th>
								<?php endif ?>
								<th>Dokumen</th>
							</tr>
						</thead>
						<tbody>
							<?php $no = 0;
							foreach ($absensiJoin as $row) : ?>
								<?php if ($row->id_siswa == $users['id']) : ?>
									<tr>
										<td><?php echo ++$no; ?></td>
										<td><?php echo $row->tgl; ?></td>
										<td>
											<!-- Jam Masuk -->
											<?php if ($row->status >= 3) {
												echo '-';
											} else {
												echo '<b>' . $row->jam_masuk . '</b>';
											} ?>
										</td>
										<td>
											<!-- Jam Pulang -->
											<?php echo '<b>' . $row->jam_pulang . '</b>'; ?>
										</td>
										<td>
											<!-- Tanggal Mulai -->
											<?php if ($row->status >= 3) {
												echo '<b>' . $row->tgl_mulai . '</b>';
											} else {
												echo '-';
											} ?>
										</td>
										<td>
											<!-- Jam Masuk -->
											<?php if ($row->status >= 3) {
												echo '<b>' . $row->tgl_akhir . '</b>';
											} else {
												echo '-';
											} ?>
										</td>
										<td>
											<!-- KETERANGAN -->
											<?php if ($row->status == 3) {
												echo 'SEMOGA LEKAS SEMBUH';
											} else if ($row->status == 4) {
												echo 'ASHIAP';
											} else {
												echo $row->keterangan;
											} ?>
										</td>

										<td><?php if ($row->status == 1) {
												echo '<button type="button" class="btn btn-success">MASUK</button>';
												if ($a >= 15) {
													echo ' | <a href=' . base_url("absensi/editabsensi/" . $row->id) . '><button type="button" class="btn btn-danger">PULANG</button></a>';
												}
											} //else if ($row->status == 1) {
											//echo '<button type="button" class="btn btn-success">MASUK</button> | <a href='.base_url("absensi/editabsensi/". $row->id).'><button type="button" class="btn btn-danger">PULANG</button></a>';
											//	}
											else if ($row->status == 3) {
												echo '<button style="float:center" type="button" class="btn bg-blue">SAKIT</button>';
											} else if ($row->status == 4) {
												echo '<button type="button" class="btn bg-blue">IZIN</button>';
											}
											?>
										</td>

										<?php if ($this->session->userdata('level') != 'siswa') : ?>
											<td>
												<a href="<?php echo base_url('siswa/edit/' . $row->id); ?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>

												<a href="<?php echo base_url('siswa/delete/' . $row->id); ?>"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>

											</td>
										<?php endif ?>

										<td><?php if ($row->upload_data != null) {
											?><img width="100px" height="100px" class="img-responsive" src="<?php echo base_url(); ?>uploads/galeri/<?php echo $row->upload_data; ?>" alt=""> <a href="<?php echo base_url(); ?>uploads/galeri/<?php echo $row->upload_data; ?>"><button class="btn btn-success"><i class="fa fa-download">&nbsp;Download</i></button></a><?php
																																																																																													} else {
																																																																																														echo '-';
																																																																																													} ?></td>

									</tr>
								<?php endif ?>
							<?php endforeach ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>

		<!--  <div role="tabpanel" class="tab-pane" id="messages">c</div>
					<div role="tabpanel" class="tab-pane" id="settings">d</div> -->
	</div>
</section>