<section class="content container-fluid">
	<div class="box">
		<div class="box-header with-border">
			<h3 class="box-title">Pengajuan Magang Selesai</h3>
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
						<?php echo form_hidden('username', $this->session->userdata('username')); ?>

						<div class="col-md-6 form-group">
							<label for="tanggal_pengajuan">Tanggal Pengajuan</label>
							<input type="date" name="tanggal_pengajuan" placeholder="Tanggal Pengajuan" class="form-control">
						</div>
						<div class="col-md-6 form-group">
							<label for="email">Email</label>
							<input type="email" name="email" placeholder="Email" class="form-control">
						</div>
						<div class="col-md-12 form-group">
							<label for="keterangan">Keterangan</label>
							<textarea name="keterangan" placeholder="Keterangan" class="form-control"></textarea>
						</div>

						<div class="col-md-12 form-group">
							<label for="file">Foto Surat Atau Pdf</label>
							<input type="file" name="file" placeholder="Surat" class="form-control">
						</div>
						<div class="col-md-12 form-group">
							<small class="text-muted">NB : Harus terisi semua dan email harus aktif!!</small>
						</div>

						<div align="center">
							<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="submit" class="btn btn-primary" value="Simpan">
						</div>

					</form>
				</div>
			</div>
		</div>
	</section>