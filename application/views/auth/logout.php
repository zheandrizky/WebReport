<section class="content container-fluid">
	<div class="box">
		<div class="box-header with-border">
			<h3 class="box-title">Logout</h3>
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
						<div  class="col-md-6 form-group">
							<label for="Active"></label>
							<select name="active" id="active" class="form-control" readonly>
								<!-- <?php //foreach($users as $cat) : ?> -->
								<option value="0">Jika Anda Sudah Selesai Dengan Tugas Anda Silahkan Keluar Dari Form Siswa</option>
								<!-- <?php //endforeach; ?> -->
							</select>
						</div>
						<div align="center">
							<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="update" class="btn btn-danger" value="Keluar">
						</div>
				</form>
			</div>
		</div>
	</div>
</section>
