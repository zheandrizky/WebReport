<aside class="main-sidebar">
	<!-- sidebar: style can be found in sidebar.less -->
	<section class="sidebar">
		<!-- Sidebar user panel (optional) -->
		<div class="user-panel">
			<div class="pull-left image">
				<img src="<?php echo base_url() . "assets/adminlte/"; ?>dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
			</div>
			<div class="pull-left info">
				<p><?php echo $this->session->userdata('nama_lengkap'); ?></p>
				<!-- Status -->
				<a href="#"><i class="fa fa-circle text-success"></i> Online</a>
			</div>
		</div>
		<!-- search form (Optional) -->
		<form action="#" method="get" class="sidebar-form">
			<div class="input-group">
				<input type="text" name="q" class="form-control" placeholder="Search...">
				<span class="input-group-btn">
					<button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
					</button>
				</span>
			</div>
		</form>
		<!-- /.search form -->
		<!-- Sidebar Menu -->
		<ul class="sidebar-menu" data-widget="tree">
			<li class="header">MAIN NAVIGATION</li>
			<!-- Optionally, you can add icons to the links -->
			<li class=""><a href="<?php echo base_url('dashboard'); ?>"><i class="fa fa-fw fa-home"></i> <span>Dashboard</span></a></li>
			<!-- <li class=""><a href="<?php echo base_url('profile'); ?>"><i class="fa fa-user"></i> <span>Profile</span></a></li> -->

			<?php if ($this->session->userdata('level') == "siswa") : ?>
				<li class="header">MENU SISWA</li>
				<li><a href="<?php echo base_url('kegiatan/list/' . $this->session->userdata('id')); ?>"><i class="fa fa-fw fa-tasks"></i> <span>Kegiatan</span></a></li>
				<li><a href="<?php echo base_url('absensi/history'); ?>"><i class="fa fa-fw fa-history"></i> <span>History</span></a></li>
			<?php endif ?>

			<?php if ($this->session->userdata('level') == "guru") : ?>
				<li class="header">MENU OPERATOR</li>
				<li><a href="<?php echo base_url('dashboard/list_siswa/' . $this->session->userdata('id_sekolah')); ?>"><i class="fa fa-fw fa-tasks"></i> <span>Kegiatan Siswa</span></a></li>
				<li><a href="<?php echo base_url('grafik/data_siswa/' . $this->session->userdata('id_sekolah')); ?>"><i class="fa fa-fw fa-line-chart"></i> <span>Grafik Kegiatan Siswa</span></a></li>
				<li><a href="<?php echo base_url('dashboard/list_siswa_absensi/' . $this->session->userdata('id_sekolah')); ?>"><i class="fa fa-fw fa-tasks"></i> <span>Absensi Siswa</span></a></li>
				<li><a href="<?php echo base_url('grafik/data_siswa_absensi/' . $this->session->userdata('id_sekolah')); ?>"><i class="fa fa-fw fa-line-chart"></i> <span>Grafik Absensi Siswa</span></a></li>
				<li><a href="<?php echo base_url('magang/surat_pengajuan/' . $this->session->userdata('id_sekolah')); ?>"><i class="fas fa-fw fa-mail-bulk"></i> <span>Pengajuan Selesai Magang</span></a></li>
				<li class="treeview">
					<a href="#">
						<i class="fa fa-fw fa-database"></i> <span>Master</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li><a href="<?php echo base_url('users/data_siswa/' . $this->session->userdata('id_sekolah')); ?>"><i class="fa fa-fw fa-circle-o"></i>Data Siswa</a></li>
					</ul>
				</li>
			<?php endif ?>

			<?php if ($this->session->userdata('level') == "administrator") : ?>
				<li class="header">MENU ADMINISTRASI</li>
				<li><a href="<?php echo base_url('kegiatan'); ?>"><i class="fa fa-fw fa-tasks"></i> <span>Kegiatan</span></a></li>
				<li><a href="<?php echo base_url('absensi'); ?>"><i class="fa fa-fw fa-calendar-check-o"></i> <span>Absensi</span></a></li>

				<li class="treeview">
					<a href="#">
						<i class="fa fa-fw fa-line-chart"></i> <span>Grafik Absensi</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li><a href="<?php echo base_url('grafik'); ?>"><i class="fa fa-circle-o"></i>Sekolah</a></li>
						<li><a href="<?php echo base_url('grafik/siswa_absensi'); ?>"><i class="fa fa-circle-o"></i>Siswa</a></li>
					</ul>
				</li>

				<li class="treeview">
					<a href="#">
						<i class="fa fa-fw fa-line-chart"></i> <span>Grafik Kegiatan</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li><a href="<?php echo base_url('grafik/sekolah'); ?>"><i class="fa fa-circle-o"></i>Sekolah</a></li>
						<li><a href="<?php echo base_url('grafik/siswa'); ?>"><i class="fa fa-circle-o"></i>Siswa</a></li>
					</ul>
				</li>

				<li class="treeview">
					<a href="#">
						<i class="fa fa-fw fa-database"></i> <span>Master</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li><a href="<?php echo base_url('periode'); ?>"><i class="fa fa-circle-o"></i>Periode</a></li>
						<li><a href="<?php echo base_url('sekolah'); ?>"><i class="fa fa-circle-o"></i>Sekolah</a></li>
						<li><a href="<?php echo base_url('jurusan'); ?>"><i class="fa fa-circle-o"></i>Jurusan</a></li>
						<li><a href="<?php echo base_url('kelas'); ?>"><i class="fa fa-circle-o"></i>Kelas</a></li>
						<li><a href="<?php echo base_url('slider'); ?>"><i class="fa fa-circle-o"></i>Slider</a></li>
						<li><a href="<?php echo base_url('program'); ?>"><i class="fa fa-circle-o"></i>Program</a></li>
						<li><a href="<?php echo base_url('category'); ?>"><i class="fa fa-circle-o"></i>Kategori</a></li>
						<li><a href="<?php echo base_url('magang'); ?>"><i class="fa fa-circle-o"></i>Pengajuan Selesai Magang</a></li>
						<li><a href="<?php echo base_url('pendaftar'); ?>"><i class="fa fa-circle-o"></i>Pendaftar OJT</a></li>
						<li><a href="<?php echo base_url('pemimpin'); ?>"><i class="fa fa-circle-o"></i>Pimpinan</a></li>
						<!-- <li><a href="<?php echo base_url('nprogram'); ?>"><i class="fa fa-circle-o"></i>Pilih Program</a></li> -->
					</ul>
				</li>
				<li class="treeview">
					<a href="#">
						<i class="fa fa-fw fa-folder-open"></i> <span>Galeri</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li><a href="<?php echo base_url('galeri'); ?>"><i class="fa fa-circle-o"></i>Galeri Foto</a></li>
						<li><a href="<?php echo base_url('video'); ?>"><i class="fa fa-circle-o"></i>Galeri Video</a></li>
					</ul>
				</li>
				<li class="treeview">
					<a href="#">
						<i class="fa fa-fw fa-users"></i> <span>Users</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li><a href="<?php echo base_url('users'); ?>"><i class="fa fa-circle-o"></i>Admin</a></li>
						<li><a href="<?php echo base_url('users/guru'); ?>"><i class="fa fa-circle-o"></i>Guru</a></li>
						<li><a href="<?php echo base_url('users/siswa'); ?>"><i class="fa fa-circle-o"></i>Siswa</a></li>
					</ul>
				</li>
				<!-- <li class="treeview">
					<a href="#">
						<i class="fa fa-fw fa-user-plus"></i> <span>Kegiatan dan Sikap</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li><a href="<?php echo base_url('sikap'); ?>"><i class="fa fa-circle-o"></i>Tambah Sikap Ke Sertifikat</a></li>
						<li><a href="<?php echo base_url(''); ?>"><i class="fa fa-circle-o"></i>Tambah Kegiatan Siswa</a></li>
					</ul>
				</li> -->
				<li><a href="<?php echo base_url('users/add'); ?>"><i class="fa fa-fw fa-user-plus"></i> <span>Tambah User</span></a></li>
				<li><a href="<?php echo base_url('siswa/add'); ?>"><i class="fa fa-fw fa-user-plus"></i> <span>Tambah Siswa</span></a></li>

			<?php endif ?>

			<?php if ($this->session->userdata('level') == "sekolah") : ?>
				<li class="header">MENU OPERATOR</li>
				<li><a href="<?php echo base_url('sekolah/profilsekolah/' . $this->session->userdata('id_sekolah'));  ?>"><i class="fas fa-school"></i><span> Profil Sekolah</span></a></li>
				<li><a href="<?php echo base_url('dashboard/list_siswa/' . $this->session->userdata('id_sekolah')); ?>"><i class="fa fa-fw fa-tasks"></i> <span>Kegiatan Siswa</span></a></li>
				<li><a href="<?php echo base_url('grafik/data_siswa/' . $this->session->userdata('id_sekolah')); ?>"><i class="fa fa-fw fa-line-chart"></i> <span>Grafik Kegiatan Siswa</span></a></li>
				<li><a href="<?php echo base_url('dashboard/list_siswa_absensi/' . $this->session->userdata('id_sekolah')); ?>"><i class="fa fa-fw fa-tasks"></i> <span>Absensi Siswa</span></a></li>
				<li><a href="<?php echo base_url('grafik/data_siswa_absensi/' . $this->session->userdata('id_sekolah')); ?>"><i class="fa fa-fw fa-line-chart"></i> <span>Grafik Absensi Siswa</span></a></li>
				<li><a href="<?php echo base_url('sekolah/pilih/' . $this->session->userdata('id_sekolah')); ?>"><i class="fa fa-table"></i> <span>Daftar Data</span></a></li>
				<li class="treeview">
					<a href="#">
						<i class="fa fa-fw fa-database"></i> <span>Master</span>
						<span class="pull-right-container">
							<i class="fa fa-angle-left pull-right"></i>
						</span>
					</a>
					<ul class="treeview-menu">
						<li><a href="<?php echo base_url('users/data_siswa/' . $this->session->userdata('id_sekolah')); ?>"><i class="fa fa-fw fa-circle-o"></i>Data Siswa</a></li>
						<li><a href="<?php echo base_url('users/gurulist'); ?>"><i class="fa fa-fw fa-circle-o"></i>Data Guru</a></li>
					</ul>
				</li>
				<li><a href="<?php echo base_url('siswa/addsiswa'); ?>"><i class="fa fa-fw fa-user-plus"></i> <span>Tambah Siswa</span></a></li>
				<li><a href="<?php echo base_url('users/addguru'); ?>"><i class="fa fa-fw fa-user-plus"></i> <span>Tambah Guru</span></a></li>
			<?php endif ?>

		</ul>
		<!-- /.sidebar-menu -->
	</section>
	<!-- /.sidebar -->
</aside>
<script src="https://kit.fontawesome.com/470b64dd18.js" crossorigin="anonymous"></script>