<head>
	<title><?php echo $pageTitle; ?></title>
</head>
<style>
	div#example1_filter {
		float: right;
	}
</style>
<section class="content container-fluid">
	<div class="box">
		<div class="box-header with-border">
			<h3 class="box-title">Pendaftar OJT</h3>
			<div class="box-tools pull-right">
				<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
					<i class="fa fa-minus"></i></button>
			</div>
		</div>
		<div class="box-body">
			<!-- <div style="margin-bottom: 20px;">
				<a href="<?php echo base_url('kelas/add'); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah</button></a>
			</div> -->
			<?php if (validation_errors()) : ?>
				<div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
			<?php endif; ?>
			<?php if ($message = $this->session->flashdata('message')) : ?>
				<div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
			<?php endif; ?>
			<div class="table-responsive">
				<table id="example1" class="table table-bordered">
					<thead>
						<tr>
							<th>No</th>
							<th>Nama Sekolah</th>
							<th width="25%">Alamat Sekolah</th>
							<th>Email</th>
							<!-- <th>Tanggal Masuk</th>
							<th>Tanggal Keluar</th> -->
							<th>Dokumen</th>
							<th>Keperluan</th>
							<th width="18%" colspan="4">Action</th>
						</tr>
					</thead>
					<tbody>
						<?php $no = 0;
						foreach ($pendaftaran as $row) : ?>
							<tr>
								<td><?php echo ++$no; ?></td>
								<td><?php echo $row->nama_sekolah; ?></td>
								<td>
									<?php // echo $row->alamat_sekolah; 
									?>
									<?php echo character_limiter($row->alamat_sekolah, 50); ?>
								</td>
								<td><?php echo $row->email; ?></td>
								<!-- <td><?php echo $row->tgl_masuk; ?></td>
								<td><?php echo $row->tgl_keluar; ?></td> -->
								<td>
									<center>
										<!-- <?php echo $row->foto_surat ?> -->
										<!-- <img height="100px" height="100px" src="<?php echo base_url(); ?>uploads/fotosurat/<?php echo $row->foto_surat ?>" alt=""> -->
										<a href="<?php echo base_url('pendaftar/download/' . $row->id); ?>" class="btn btn-box btn-primary"><i class="fa fa-download"></i></a>
									</center>
								</td>
								<td><?php echo character_limiter($row->keperluan, 10); ?>
									<!-- a trigger modal -->
									<a href="<?php echo base_url('pendaftar/detailpendaftar') ?>" data-toggle="modal" data-target="#exampleModal<?php echo $row->id; ?>">
										<!-- <font size="2px">Detail</font> -->
									</a>
								</td>

								<td>
									<a href="<?php echo base_url('pendaftar/detailpendaftar') ?>" class="btn btn-primary" data-toggle="modal" data-target="#detail<?php echo $row->id; ?>">
										<i class="fas fa-eye"></i>
									</a>
									<a href="<?php echo base_url('pendaftar/acc/' . $row->id); ?>"><button class="btn btn-success"><i class="fa fa-check"></i> </button></a>

									<a href="<?php echo base_url('pendaftar/reject/' . $row->id); ?>" class="btn btn-danger"><i class="fas fa-times"></i> </a>

									<a href="<?php echo base_url('pendaftar/delete/' . $row->id); ?>"><button class="btn btn-danger"><i class="fa fa-trash"></i> </button></a>

								</td>
							</tr>
						<?php endforeach ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>
<!-- Modal -->
<?php foreach ($pendaftaran as $p) : ?>
	<div class="modal fade" id="exampleModal<?php echo $p->id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Detail Keperluan</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<?php echo $p->keperluan;  ?>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
					<!-- <button type="button" class="btn btn-primary">Save changes</button> -->
				</div>
			</div>
		</div>
	</div>
<?php endforeach; ?>

<!-- Modal -->
<?php foreach ($pendaftaran as $p) : ?>
	<div class="modal fade" id="detail<?php echo $p->id; ?>" tabindex="-1" aria-labelledby="detail" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Detail Seluruh</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<table class="table table hover table-bordered table-striped">
						<tr>
							<td>Nama Sekolah</td>
							<td><?php echo $p->nama_sekolah; ?></td>
						</tr>
						<tr>
							<td>Alamat Sekolah</td>
							<td><?php echo $p->alamat_sekolah; ?></td>
						</tr>
						<tr>
							<td>Email</td>
							<td><?php echo $p->email; ?></td>
						</tr>
						<tr>
							<td>Tanggal Masuk</td>
							<td><?php echo $p->tgl_masuk; ?></td>
						</tr>
						<tr>
							<td>Tanggal Keluar</td>
							<td><?php echo $p->tgl_keluar; ?></td>
						</tr>
						<tr>
							<td>Foto Surat</td>
							<td><img src="<?php echo base_url(); ?>uploads/fotosurat/<?php echo $p->foto_surat ?>"></td>
						</tr>
						<tr>
							<td>Keperluan</td>
							<td><?php echo $p->keperluan; ?></td>
						</tr>
					</table>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
					<!-- <button type="button" class="btn btn-primary">Save changes</button> -->
				</div>
			</div>
		</div>
	</div>
<?php endforeach; ?>