<style>
	div#example1_filter {
		float: right;
	}
</style>
<section class="content container-fluid">
	<div class="box">
		<div class="box-header with-border">
			<h3 class="box-title">Daftar Kelas</h3>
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
							<th>Kode</th>
							<th>Nama Kelas</th>
							<!-- <th>Username</th> -->
							<th width="20%">Action</th>
						</tr>
					</thead>
					<tbody>
						<?php $no = 0;
						foreach ($kelas as $row) : ?>
							<tr>
								<td><?php echo ++$no; ?></td>
								<td><?php echo $row->kode; ?></td>
								<td><?php echo $row->nama_kelas; ?></td>

								<td>
									<a href="<?php echo base_url('kelas/edit/' . $row->id); ?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>

									<a href="<?php echo base_url('kelas/delete/' . $row->id); ?>"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
								</td>
							</tr>
						<?php endforeach ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>