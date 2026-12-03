<section class="content container-fluid">
	<div class="box">
		<div class="box-header with-border">
			<h3 class="box-title">Tambah Pimpinan</h3>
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
			<div class="row">
				<form action="" method="post" enctype="multipart/form-data">
					<!-- <?php echo form_hidden('/username', $this->session->userdata('username')); ?> -->

					<div class="col-md-6 form-group">
						<label for="sekolah">Nama Pimpinan</label>
						<input type="text" name="nama_pimpinan" placeholder="Nama Pimpinan" class="form-control">
					</div>
					<div class="col-md-6 form-group">
						<label for="sekolah">Nama Perusahaan</label>
						<input type="text" name="nama_cv" placeholder="Nama Perusahaan" class="form-control">
					</div>
					<div class="col-md-12 form-group">
						<label for="file">Logo Perusahaan</label>
						<input type="file" name="file" placeholder="logo" class="form-control">
					</div>

					<div align="center">
						<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="submit" class="btn btn-primary" value="Simpan">
					</div>

				</form>
			</div>
		</div>
	</div>
</section>