<section class="content container-fluid">
		<div class="box">
			<div class="box-header with-border">
				<h3 class="box-title">Edit Periode</h3>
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
						<?php echo form_hidden('id', $periode->id);?>

						<div class="col-md-6 form-group">
		                	<label for="kode">ID Periode</label>
		                	<input type="text" name="kode" readonly value="<?php echo $periode->kode; ?>" placeholder="Kode" class="form-control">
						</div>
						
		                <div class="col-md-6 form-group">
		                	<label for="tahun">Tahun</label>
		                	<input type="text" name="tahun" placeholder="Tahun" value="<?php echo $periode->tahun; ?>" class="form-control">
		                </div>

						<div  class="col-md-6 form-group">
		                	<label for="Active">Active</label>
		                	<select name="active" id="active" class="form-control">
		                		<option value="0">Not Active</option>
		                		<option value="1">Active</option>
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
