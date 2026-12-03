<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Edit Jenjang</h3>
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
						<?php echo form_hidden('id', $jenjang->id);
						 ?>
						<div class="col-md-6 form-group">
		                	<label for="kode">Kode</label>
		                	<input type="text" name="kode" readonly placeholder="Kode" class="form-control" value="<?php echo $jenjang->kode; ?>">
		                </div>
		                <div class="col-md-6 form-group">
		                	<label for="namajenjang">Jenjang</label>
		                	<input type="text" name="jenjang" placeholder="Nama jenjang" value="<?php echo $jenjang->nama_jenjang; ?>" class="form-control">
		                </div>
		                <div class="col-md-12 form-group">
		                	<label for="keterangan">Keterangan</label>
		                	<textarea name="keterangan" id="keterangan" cols="30" rows="10" class="form-control"><?php echo $jenjang->keterangan; ?></textarea>
		                </div>
		                
		                						
						<div align="center">
							<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="update" class="btn btn-primary" value="Simpan">
						</div>

					</form>
				</div>
			</div>
		</div>
	</section>
