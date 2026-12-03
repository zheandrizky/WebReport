<section class="content container-fluid">
	<div class="box">
		<div class="box-header with-border">
			<h3 class="box-title">Edit Nilai</h3>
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
				<form action="" method="post">
					<?php echo form_hidden('id', $program->id); ?>
					<div class="col-md-12 form-group">
						<label for="nilai">Nilai</label>
						<input type="number" min="6" max="10" name="nilai" value="<?php echo $program->nilai; ?>" placeholder="nilai" class="form-control">
					</div>
					<small class="col-md-12 form-group">*Hint: Isi nilai dengan angka 6-10</small>
					<!-- <br><br><br> -->
					<div align="center">
						<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="update" class="btn btn-primary" value="Simpan">
					</div>
				</form>
			</div>
		</div>
	</div>
</section>