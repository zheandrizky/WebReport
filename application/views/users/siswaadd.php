<section class="content container-fluid">
	<div class="box">
		<div class="box-header with-border">
			<h3 class="box-title">Tambah Siswa</h3>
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
						<div class="col-md-6 form-group">
							<label for="nis">NIS</label>
							<input id="nis" type="number" name="nis" class="form-control" placeholder="NIS">
						</div>

						<div class="col-md-6 form-group">
							<label for="username">Username</label>
							<input id="username" type="text" name="username" class="form-control" placeholder="Username">
						</div>

						<div class="col-md-6 form-group">
							<label for="password">Password</label>
							<input id="password" type="password" name="password" class="form-control" placeholder="Password">
						</div>

						<div class="col-md-6 form-group">
							<label for="nama_lengkap">Nama Lengkap</label>
							<input id="namal_engkap" type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap">
						</div>
						<div class="col-md-6 form-group">
							<label for="email">Email Address</label>
							<input id="email" type="email" name="email" class="form-control" placeholder="Email Address">
						</div>
						<div class="col-md-6 form-group">
							<label for="notelp">No Telp</label>
							<input id="notelp" type="number" name="notelp" class="form-control" placeholder="Phone Number">
						</div>
						<?php if ($this->session->userdata('level') == 'sekolah') : ?>
							<div class="col-md-6 form-group">
								<label for="guru">Pilih Guru</label>
								<select name="id_guru" id="guru" class="form-control">
									<option disabled selected>Pilih guru</option>
									<?php foreach ($guruPersekolah as $key) : ?>
										<option value="<?php echo $key->id; ?>"><?php echo $key->nama_lengkap; ?></option>
									<?php endforeach ?>
								</select>
							</div>
						<?php endif ?>
						<div class="col-md-6 form-group">
							<label for="tempatlahir">Tempat Lahir</label>
							<input id="tempatlahir" type="text" name="tempat_lahir" class="form-control" placeholder="Tempat Lahir">
						</div>
						<div class="col-md-6 form-group">
							<label for="tgl_lahir">Tanggal Lahir</label>
							<input id="tgl_lahir" type="date" name="tgl_lahir" class="form-control" placeholder="Tanggal Lahir">
						</div>
						<div class="col-md-6 form-group">
							<label for="kelamin">Pilih Jenis Kelamin</label>
							<select name="kelamin" id="kelamin" class="form-control">
								<option disabled selected>Pilih Jenis Kelamin</option>
								<option value="L">Laki-Laki</option>
								<option value="P">Perempuan</option>
							</select>
						</div>
						<div class="col-md-6 form-group">
							<label for="agama">Pilih Agama</label>
							<select name="agama" id="agama" class="form-control">
								<option disabled selected>Pilih Agama</option>
								<option value="islam">Islam</option>
								<option value="kristen">Kristen</option>
								<option value="budha">Budha</option>
								<option value="hindu">Hindu</option>
							</select>
						</div>
						<?php if ($this->session->userdata('level') == "administrator") : ?>
							<div class="col-md-6 form-group">
								<label for="sekolah">Pilih Sekolah</label>
								<select name="id_sekolah" id="sekolah" class="form-control">
									<option disabled selected>Pilih Sekolah</option>
									<?php foreach ($sekolah as $key) : ?>
										<option value="<?php echo $key->id; ?>"><?php echo $key->nama_sekolah; ?></option>
									<?php endforeach ?>
								</select>
							</div>
						<?php endif ?>

						<div class="col-md-6 form-group">
							<label for="periode">Pilih Periode</label>
							<select name="id_periode" id="periode" class="form-control">
								<option disabled selected>Pilih Periode</option>
								<?php foreach ($periode as $key2) : ?>
									<option value="<?php echo $key2->id; ?>" <?php if ($key2->active == "0") echo "hidden"; ?>><?php echo $key2->tahun; ?></option>
								<?php endforeach ?>
							</select>
						</div>

						<div class="col-md-6 form-group">
							<label for="kelas">Pilih Kelas</label>
							<select name="id_kelas" id="kelas" class="form-control">
								<option disabled selected>Pilih Kelas</option>
								<?php foreach ($kelas as $key3) : ?>
									<option value="<?php echo $key3->id; ?>"><?php echo $key3->nama_kelas; ?></option>
								<?php endforeach ?>
							</select>
						</div>

						<div class="col-md-6 form-group">
							<label for="jurusan">Pilih Jurusan</label>
							<select name="id_jurusan" id="jurusan" class="form-control">
								<option disabled selected>Pilih Jurusan</option>
								<?php foreach ($jurusan as $key3) : ?>
									<option value="<?php echo $key3->id; ?>"><?php echo $key3->nama_jurusan; ?></option>
								<?php endforeach ?>
							</select>
						</div>

						<div class="col-md-6 form-group">
							<label for="active">Pilih Status</label>
							<select name="active" id="active" class="form-control">
								<option disabled selected>Pilih Status</option>
								<option value="1">Aktif</option>
								<option value="0">Non Aktif</option>
							</select>
						</div>

					<div class="col-md-6 form-group">
						<label for="pimpinan">Pilih Pimpinan</label>
						<select name="id_pimpinan" id="pimpinan" class="form-control">
							<option disabled selected>Pilih Pimpinan</option>
							<?php foreach ($pimpinan as $key3) : ?>
								<option value="<?php echo $key3->id; ?>"><?php echo $key3->nama_pimpinan; ?></option>
							<?php endforeach ?>
						</select>
					</div>

					<?php if($this->session->userdata('level')=='administrator'): ?>
						<div class="col-md-6 form-group">
							<label for="nomor_pkl">Nomor PKL</label>
							<input id="nomor_pkl" type="text" name="nomor_pkl" class="form-control" placeholder="Nomor PKL">
						</div>
					<?php endif ?>
					<div class="col-md-6 form-group">
						<label for="tgl_masuk">Tanggal Masuk</label>
						<input id="tgl_masuk" type="date" name="tgl_masuk" class="form-control" placeholder="Tanggal Masuk">
					</div>

					<!-- <div class="col-md-6 form-group">
						<label for="tgl_keluar">Tanggal Keluar</label>
						<input id="tgl_keluar" type="date" name="tgl_keluar" class="form-control" placeholder="Tanggal Keluar">
					</div> -->

					<div class="col-md-12 form-group">
						<label for="alamat">Alamat</label>
						<textarea name="alamat" id="alamat" cols="30" rows="10" class="form-control"></textarea>
					</div>
					<div align="center" class="col-md-12">
						<input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="submit" class="btn btn-primary" value="Simpan">
					</div>
				</form>
			</div>
		</div>
	</div>
</section>