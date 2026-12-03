<style>
	div#example1_filter {
		float: right;
	}
</style>
<section class="content container-fluid">
	<div class="box">
		<div class="box-header with-border">
			<h3 class="box-title">Daftar Sekolah</h3>
			<div class="box-tools pull-right">
				<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
					<i class="fa fa-minus"></i></button>
			</div>
		</div>
		<div class="box-body">
			<div style="margin-bottom: 20px;">
				<a href="<?php echo base_url('sekolah/add'); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah</button></a>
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
							<th>Nama Sekolah</th>
							<th>Alamat Sekolah</th>
							<th>
								<center>Logo</center>
							</th>
							<th>Website</th>
							<th>Aktif</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php $no = 0;
						foreach ($sekolah as $row) : ?>
							<tr>
								<td><?php echo ++$no; ?></td>
								<td><?php echo $row->nama_sekolah; ?></td>
								<td><?php echo $row->alamat_sekolah; ?></td>
								<td>
									<center><img height="100px" height="100px" src="<?php echo base_url(); ?>uploads/sekolah/<?php echo $row->gambar_sekolah ?>" alt=""></center>
								</td>
								<td><a href="<?php echo $row->website_sekolah; ?>"><?php echo $row->website_sekolah; ?></a></td>
								<td><?php if ($row->status == 0) {
										echo '<button type="button" class="btn btn-danger"></button>';
									} else {
										echo '<button type="button" class="btn btn-success"></button>';
									}
									?></td>
								<td>
									<a href="<?php echo base_url('sekolah/edit/' . $row->id); ?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>

									<a href="<?php echo base_url('sekolah/delete/' . $row->id); ?>"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
								</td>
							</tr>
						<?php endforeach ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>