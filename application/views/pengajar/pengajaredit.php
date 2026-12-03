<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Edit Pengajar</h3>
				<div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip"
					title="Collapse">
					<i class="fa fa-minus"></i></button>
				</div>
			</div>
			<div class="box-body">
				<?php if(validation_errors()): ?>
					<div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
					<?php endif; ?>
					<?php if($message = $this->session->flashdata('message')): ?>
						<div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
			        <?php endif; ?>
				<div class="row">
					<form action="" method="post">
						<?php echo form_hidden('id', $pengajar->id);?>

		                <div class="col-md-6 form-group">
		                	<label for="kode">Kode</label>
		                	<input type="text" name="kode" readonly placeholder="Kode" value="<?php echo $pengajar->kode; ?>" class="form-control">
		                </div>
		                <div class="col-md-6 form-group">
		                	<label for="namapengajar">Pengajar</label>
		                	<input type="text" name="namapengajar" placeholder="Nama pengajar" value="<?php echo $pengajar->nama_pengajar; ?>" class="form-control">
		                </div>
		                <div class="col-md-12 form-group">
		                	<label for="tingkat">Tingkat Pengajar</label>
		                	<select name="tingkat" id="tingkat" class="form-control">
		                		<option value="">Pilih Tingkat</option>
		                		<option value="SD" <?php if($pengajar->tingkat_pengajaran == "SD") echo "selected"; ?>>SD</option>
		                		<option value="SMP" <?php if($pengajar->tingkat_pengajaran == "SMP") echo "selected"; ?>>SMP</option>
		                		<option value="SMA" <?php if($pengajar->tingkat_pengajaran == "SMA") echo "selected"; ?>>SMA</option>
		                	</select>
		                </div>
		                						
						<div align="center">
							<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="update" class="btn btn-primary" value="Simpan">
						</div>

					</form>
				</div>
			</div>
		</div>
	</section>
