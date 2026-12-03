<?php if ($this->session->userdata('level') == "administrator") : ?>
	<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Daftar Data Guru</h3>
				<div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fa fa-minus"></i></button>
				</div>
			</div>
			<div class="box-body">
				<div style="margin-bottom: 20px;">

					<!-- <a href="<?php //echo base_url() . "uploads/siswa.csv"; 
									?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-download"></i>&nbsp;&nbsp;Download Format</button></a>
					<button type="button" data-toggle="modal" data-target="#import" class="btn btn-box btn-primary"><i class="fa fa-upload"></i>&nbsp;&nbsp;Import</button>
					<div class="modal fade" id="import">
						<div class="modal-dialog">
							<div class="modal-content">
								<div class="modal-header">
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span></button>
									<h4 class="modal-title">Import Siswa</h4>
								</div>
								<form action="" method="POST" enctype="multipart/form-data">
									<div class="modal-body">
										<div class="" style="margin-bottom: 5px;">
											<label for="file">Upload CSV</label>
											<input id="file" type="file" name="file" placeholder="FILE" class="form-control">
										</div>
									</div>
									<div class="modal-footer">
										<input type="submit" class="btn btn-primary btn-box" name="upload" value="upload">
									</div>
								</form>
							</div>

						</div>

					</div> -->
					<!--  <a href="<?php echo base_url('users/useraddmulti'); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-users"></i>&nbsp;&nbsp;Tambah Multiple</button></a> -->
				</div>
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
								<th>NIK</th>
								<th>Nama Lengkap</th>
								<!-- <th>Periode</th> -->
								<th>Sekolah</th>
								<th>Email</th>
								<th>Alamat</th>
								<th>Active</th>
								<th width="10%">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php $no = 0;
							foreach ($tbJoin as $row) :
							?>
								<?php if ($row->level == "guru") :
								?>
									<tr>
										<td><?php echo ++$no;
											?></td>
										<td><?php echo $row->nik;
											?></td>
										<td><?php echo $row->nama_lengkap;
											?></td>
										<!-- <td><?php echo $row->tahun;
													?></td> -->
										<td><?php echo $row->nama_sekolah;
											?></td>
										<td><?php echo $row->email;
											?></td>
										<td><?php echo $row->alamat;
											?></td>
										<td><?php if ($row->active == 0) {
												echo '<button type="button" class="btn btn-danger"></button>';
											} else {
												echo '<button type="button" class="btn btn-success"></button>';
											}
											?></td>
										<td>
											<?php if ($row->level == "guru") :
											?>
												<a href="<?php echo base_url('users/edit/' . $row->id);
															?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>

												<a href="<?php echo base_url('users/delete/' . $row->id);
															?>"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
											<?php endif;
											?>
										</td>
									</tr>
								<?php endif; ?>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</section>

<?php endif; ?>

<?php if ($this->session->userdata('level') == "sekolah") : ?>
	<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Daftar Data Guru</h3>
				<div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fa fa-minus"></i></button>
				</div>
			</div>
			<div class="box-body">
				<div style="margin-bottom: 20px;">

					<!-- <a href="<?php //echo base_url() . "uploads/siswa.csv"; 
									?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-download"></i>&nbsp;&nbsp;Download Format</button></a>
					<button type="button" data-toggle="modal" data-target="#import" class="btn btn-box btn-primary"><i class="fa fa-upload"></i>&nbsp;&nbsp;Import</button>
					<div class="modal fade" id="import">
						<div class="modal-dialog">
							<div class="modal-content">
								<div class="modal-header">
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span></button>
									<h4 class="modal-title">Import Siswa</h4>
								</div>
								<form action="" method="POST" enctype="multipart/form-data">
									<div class="modal-body">
										<div class="" style="margin-bottom: 5px;">
											<label for="file">Upload CSV</label>
											<input id="file" type="file" name="file" placeholder="FILE" class="form-control">
										</div>
									</div>
									<div class="modal-footer">
										<input type="submit" class="btn btn-primary btn-box" name="upload" value="upload">
									</div>
								</form>
							</div>

						</div>

					</div> -->
					<!--  <a href="<?php echo base_url('users/useraddmulti'); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-users"></i>&nbsp;&nbsp;Tambah Multiple</button></a> -->
				</div>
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
								<th>NIK</th>
								<th>Nama Lengkap</th>
								<!-- <th>Periode</th> -->
								<th>Sekolah</th>
								<th>Email</th>
								<th>Alamat</th>
								<th>Active</th>
								<th width="10%">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php $no = 0;
							foreach ($tbJoin as $row) :
							?>
								<?php if ($row->level == "guru") :
								?>
									<tr>
										<td><?php echo ++$no;
											?></td>
										<td><?php echo $row->nik;
											?></td>
										<td><?php echo $row->nama_lengkap;
											?></td>
										<!-- <td><?php echo $row->tahun;
													?></td> -->
										<td><?php echo $row->nama_sekolah;
											?></td>
										<td><?php echo $row->email;
											?></td>
										<td><?php echo $row->alamat;
											?></td>
										<td><?php if ($row->active == 0) {
												echo '<button type="button" class="btn btn-danger"></button>';
											} else {
												echo '<button type="button" class="btn btn-success"></button>';
											}
											?></td>
										<td>
											<?php if ($row->level == "guru") :
											?>
												<a href="<?php echo base_url('users/edit1/' . $row->id);
															?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>

												<a href="<?php echo base_url('users/delete1/' . $row->id);
															?>"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
											<?php endif;
											?>
										</td>
									</tr>
								<?php endif; ?>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</section>

<?php endif; ?>