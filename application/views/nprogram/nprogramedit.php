<section class="content container-fluid">
	<div class="box">
		<div class="box-header with-border">
			<h3 class="box-title">Pilih Program</h3>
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
					<?php echo form_hidden('id', $nprogram->id);
					?>
					<div class="col-md-12 form-group">
						<label for="judul">Judul</label>
						<input type="text" name="id_program" placeholder="Judul" class="form-control" value="">
					</div>
					<!-- <div class="col-md-12 form-group">
						<label for="judul">Judul</label>
						<input type="text" name="judul" placeholder="Judul" class="form-control" value="<?php echo $program->judul; ?>">
					</div>
					<div class="col-md-12 form-group">
						<label for="isi">isi</label>
						<textarea name="isi" id="isi" cols="30" rows="10" class="form-control"><?php echo $program->isi; ?></textarea>
					</div>
					<script>
						CKEDITOR.replace('isi');
					</script>

					<div class="col-md-12 form-group">
						<label for="file">Gambar Program</label>
						<input type="file" name="file" placeholder="Gambar Sekolah" class="form-control">
					</div> -->


					<div align="center">
						<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="update" class="btn btn-primary" value="Simpan">
					</div>

				</form>
			</div>
		</div>
	</div>
</section>