<section class="content-header">
	<h1>
		Siswa Profile
	</h1>
	<ol class="breadcrumb">
		<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
		<li class="active">Siswa profile</li>
	</ol>
</section>
<section class="content">

	<div class="row" style="margin-top: 40px;">

		<div class="col-md-9">
			<div class="nav-tabs-custom" style="height: cover; margin-bottom: 30px;">
				<!-- <ul class="nav nav-tabs">
							<li class="active"><a href="#activity" data-toggle="tab">Activity</a></li>
							<li><a href="#timeline" data-toggle="tab">Timeline</a></li>
							<li class="active"><a href="#settings" data-toggle="tab">Profile</a></li>
							<li><a href="#timeline" data-toggle="tab">Timeline</a></li>
						</ul> -->
				<ul class="nav nav-tabs" role="tablist">
					<li role="presentation" class="active"><a href="#home" aria-controls="home" role="tab" data-toggle="tab">Profile</a></li>
					<li role="presentation"><a href="#profile" aria-controls="profile" role="tab" data-toggle="tab">Change Password</a></li>
					<!--    <li role="presentation"><a href="#messages" aria-controls="messages" role="tab" data-toggle="tab">Messages</a></li>
						<li role="presentation"><a href="#settings" aria-controls="settings" role="tab" data-toggle="tab">Settings</a></li> -->
				</ul>
				<div class="tab-content">
					<div role="tabpanel" class="tab-pane active" id="home">
						<form action="" method="POST" enctype="multipart/form-data">
							<?php if (validation_errors()) : ?>
								<div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>

							<?php endif; ?>
							<?php if ($message = $this->session->flashdata('message')) : ?>
								<div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
							<?php endif; ?>
							<div class="" style="margin-bottom: 5px;">
								<label for="nis">NIS</label>
								<input id="nis" type="text" readonly name="nis" value="<?php echo $user->nis; ?>" class="form-control" placeholder="Username">
							</div>

							<div class="" style="margin-bottom: 5px;">
								<label for="username">Username</label>
								<input id="username" type="text" name="username" value="<?php echo $user->username; ?>" class="form-control" placeholder="Username">
							</div>


							<div class="" style="margin-bottom: 5px;">
								<label for="nama_lengkap">Nama Lengkap</label>
								<input id="nama_lengkap" type="text" name="nama_lengkap" value="<?php echo $user->nama_lengkap; ?>" class="form-control" placeholder="Nama Lengkap">
							</div>
							<div class="" style="margin-bottom: 5px;">
								<label for="email">Email Address</label>
								<input id="email" type="email" name="email" value="<?php echo $user->email; ?>" class="form-control" placeholder="Email Address">
							</div>

							<div class="" style="margin-bottom: 5px;">
								<label for="notelp">No Telepon</label>
								<input id="notelp" type="number" name="notelp" value="<?php echo $user->notelp; ?>" class="form-control" placeholder="No Telp">
							</div>

							<div class="" style="margin-bottom: 5px;">
								<label for="tempat_lahir">Tempat Lahir</label>
								<input id="tempat_lahir" type="text" name="tempat_lahir" value="<?php echo $user->tempat_lahir; ?>" class="form-control" placeholder="Tempat Lahir">
							</div>

							<div class="" style="margin-bottom: 5px;">
								<label for="tgl_lahir">Tanggal Lahir</label>
								<input id="tgl_lahir" type="date" name="tgl_lahir" value="<?php echo $user->tgl_lahir; ?>" class="form-control" placeholder="Tanggal Lahir">
							</div>

							<div class="" style="margin-bottom: 5px;">
								<label for="kelamin">Pilih Jenis Kelamin</label>
								<select name="kelamin" id="kelamin" class="form-control">
									<option value="L" <?php if ($user->jenis_kelamin == "L") echo "selected"; ?>>Laki-Laki</option>
									<option value="P" <?php if ($user->jenis_kelamin == "P") echo "selected"; ?>>Perempuan</option>
								</select>
							</div>

							<div class="" style="margin-bottom: 5px;">
								<label for="agama">Pilih Agama</label>
								<select name="agama" id="agama" class="form-control">
									<option value="islam" <?php if ($user->agama == "islam") echo "selected"; ?>>Islam</option>
									<option value="kristen" <?php if ($user->agama == "kristen") echo "selected"; ?>>Kristen</option>
									<option value="budha" <?php if ($user->agama == "budha") echo "selected"; ?>>Budha</option>
									<option value="hindu" <?php if ($user->agama == "hindu") echo "selected"; ?>>Hindu</option>
								</select>
							</div>

							<div class="" style="margin-bottom: 5px;">
								<label for="periode">Periode</label>
								<select name="id_periode" id="id_periode" class="form-control">
									<?php foreach ($periode as $key2) : ?>
										<option value="<?php echo $key2->id; ?>" <?php if ($user->id_periode == $key2->id) echo "selected"; ?>><?php echo $key2->tahun; ?></option>
									<?php endforeach ?>
								</select>
							</div>
							<?php if ($this->session->userdata('level') == 'administrator') : ?>
								<div class="" style="margin-bottom: 5px;">
									<label for="sekolah">Sekolah</label>
									<select name="id_sekolah" id="id_sekolah" class="form-control">
										<?php foreach ($sekolah as $key4) : ?>
											<option value="<?php echo $key4->id; ?>" <?php if ($user->id_sekolah == $key4->id) echo "selected"; ?>><?php echo $key4->nama_sekolah; ?></option>
										<?php endforeach ?>
									</select>
								</div>
								<div class="">
									<label for="pimpinan">Pilih Pimpinan</label>
									<select name="id_pimpinan" id="pimpinan" class="form-control">
										<option disabled selected>Pilih Pimpinan</option>
										<?php foreach ($pimpinan as $key3) : ?>
											<option value="<?php echo $key3->id; ?>"><?php echo $key3->nama_pimpinan; ?></option>
										<?php endforeach ?>
									</select>
								</div>
							<?php endif ?>
							<div class="" style="margin-bottom: 5px;">
								<label for="kelas">Kelas</label>
								<select name="id_kelas" id="id_kelas" class="form-control">
									<?php foreach ($kelas as $key3) : ?>
										<option value="<?php echo $key3->id; ?>" <?php if ($user->id_kelas == $key3->id) echo "selected"; ?>><?php echo $key3->nama_kelas; ?></option>
									<?php endforeach ?>
								</select>
							</div>

							<div class="" style="margin-bottom: 5px;">
								<label for="jurusan">Jurusan</label>
								<select name="id_jurusan" id="id_jurusan" class="form-control">
									<?php foreach ($jurusan as $key5) : ?>
										<option value="<?php echo $key5->id; ?>" <?php if ($user->id_jurusan == $key5->id) echo "selected"; ?>><?php echo $key5->detail; ?></option>
									<?php endforeach ?>
								</select>
							</div>

							<?php if ($this->session->userdata('level') == 'administrator') : ?>
								<div class="">
									<label for="nomor_pkl">Nomor PKL</label>
									<input id="nomor_pkl" type="text" name="nomor_pkl" value="<?php echo $user->nomor_pkl; ?>" class="form-control" placeholder="Nomor PKL">
								</div>
							<?php endif ?>

							<div class="" style="margin-bottom: 5px;">
								<label for="tgl_masuk">Tanggal Masuk</label>
								<input id="tgl_masuk" type="date" name="tgl_masuk" value="<?php echo $user->tgl_masuk; ?>" class="form-control" placeholder="Tanggal Masuk">
							</div>
							<?php if ($this->session->userdata('level') == 'administrator') : ?>
								<div class="" style="margin-bottom: 5px;">
									<label for="tgl_keluar">Tanggal Keluar</label>
									<input id="tgl_masuk" type="date" name="tgl_keluar" value="<?php echo $user->tgl_keluar; ?>" class="form-control" placeholder="Tanggal Keluar">
								</div>
							<?php endif ?>

							<div class="" style="margin-bottom: 5px;">
								<label for="alamat">Alamat</label>
								<textarea class="form-control" id="alamat" name="alamat" rows="3"><?php echo $user->alamat; ?></textarea>
							</div>
							<div class="" style="margin-bottom: 5px;">
								<label for="active">Pilih Status</label>
								<select name="active" id="active" class="form-control">
									<option value="1" <?php if ($user->active == '1') echo "selected"; ?>>Aktif</option>
									<option value="0" <?php if ($user->active == '0') echo "selected"; ?>>Non Aktif</option>
								</select>
							</div>

							<!-- <div class="" style="margin-bottom: 5px;">
									<label for="file" class="control-label">Logo</label>
								<input type="file" class="form-control" id="file" name="file" placeholder="">
							</div> -->
							<div class="" style="margin-bottom: 5px; text-align: center;">
								<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="update-profile" class="btn btn-primary" value="Simpan">
							</div>
						</form>
					</div>
					<div role="tabpanel" class="tab-pane" id="profile">
						<form action="" method="POST">
							<?php echo form_hidden('idusers', $user->id); ?>
							<div class="" style="margin-bottom: 5px;">
								<label for="password">New Password</label>
								<input id="newpassword" type="text" name="newpassword" class="form-control" placeholder="Password">
							</div>
							<div class="" style="margin-bottom: 5px; text-align: center;">
								<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="update-password" class="btn btn-primary" value="Simpan">
							</div>
						</form>
					</div>

				</div>

			</div>
		</div>
	</div>
</section>
<script>
	$('#myTabs a').click(function(e) {
		e.preventDefault()
		$(this).tab('show')
	})
</script>