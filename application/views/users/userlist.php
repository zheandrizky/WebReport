<?php if ($this->session->userdata('level') == "administrator") : ?>
	<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Daftar Data Administrator</h3>
				<div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fa fa-minus"></i></button>
				</div>
			</div>
			<div class="box-body">
				<div style="margin-bottom: 20px;">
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
								<th>Username</th>
								<th>Nama Lengkap</th>
								<th>Email</th>
								<th>Alamat</th>
								<th>No Telp</th>
								<th>Active</th>
								<th width="20%">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php $no = 0;
								foreach ($users as $row) : ?>
								<?php if ($row->level == "administrator") : ?>
									<tr>
										<td><?php echo ++$no; ?></td>
										<td><?php echo $row->username; ?></td>
										<td><?php echo $row->nama_lengkap; ?></td>
										<td><?php echo $row->email; ?></td>
										<td><?php echo $row->alamat; ?></td>
										<td><?php echo $row->notelp; ?></td>
										<td><?php if ($row->active == 0) {
															echo '<button type="button" class="btn btn-danger"></button>';
														} else {
															echo '<button type="button" class="btn btn-success"></button>';
														}
														?></td>
										<td>
											<?php if ($row->level == "administrator") : ?>
												<a href="<?php echo base_url('users/edit/' . $row->id); ?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>

												<a href="<?php echo base_url('users/delete/' . $row->id); ?>"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
											<?php endif ?>
										</td>
									</tr>
								<?php endif; ?>
							<?php endforeach ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</section>
<?php else : ?>
	<h1> LO GA BOLEH KESINI BRO </h1>
<?php endif; ?>