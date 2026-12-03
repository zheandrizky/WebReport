<div class="container-fluid">
	<div class="row" style="margin-top: 20px;">
		<div class="col-xs-12">
			<div class="box box-info">
				<div class="box-header with-border">
					<h3 class="box-title">Profile</h3>
				</div>
				<form class="" method="post" enctype="multipart/form-data">
					<div class="container-fluid">
						<?php if(validation_errors()): ?>
						<div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
						<?php endif; ?>
						<?php if($message = $this->session->flashdata('message')): ?>
						<div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
						<?php endif; ?>
					</div>
					<div class="box-body">
						
							<div class="form-group">
								<label for="oldpassword" class="control-label">Old Password</label>
								<input type="password" class="form-control" id="oldpassword" name="oldpassword" placeholder="">
							</div>
							<div class="form-group">
								<label for="newpassword">New Password</label>
								<input type="password" class="form-control" id="newpassword" name="newpassword" placeholder="">
							</div>
							<div class="form-group">
								<label for="renewpassword" class="control-label">Re-Password</label>
								<input type="password" class="form-control" id="renewpassword" name="renewpassword" placeholder="">
							</div>
							<div class="form-group" align="center" style="padding: 20px;">
								<input type="submit" class=" btn btn-info" id="save" name="simpan" value="Simpan">
							</div>
						
					</div>
				</form>
			</div>
		</div>
	</div>
</div>