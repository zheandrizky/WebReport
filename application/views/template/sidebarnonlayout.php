<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <title><?php echo $pageTitle; ?></title>
  <link rel="stylesheet" href="<?php echo base_url('oneschool/css/sidebar.css'); ?>">
  <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</head>
<body>
  <input type="checkbox" id="check">
  <label for="check">
    <i class="fas fa-bars" id="btn"></i>
    <i class="fas fa-times" id="cancel"></i>
  </label>
  <div class="sidebar">
    <header>Menu</header>
    <ul>
      <li><a href="<?php echo base_url('homepage/sidebar'); ?>"><i class="fas fa-qrcode"></i>Dashboard</a></li>
      <li><a href="<?php echo base_url('homepage/tutorial_pendaftaran'); ?>"><i class="fas fa-book"></i></i>Pendaftaran</a></li>
      <li><a href="<?php echo base_url('homepage/form_sekolah'); ?>"><i class="fas fa-school"></i>Form Sekolah</a></li>
      <li><a href="<?php echo base_url('homepage/form_guru'); ?>"><i class="fas fa-chalkboard-teacher"></i>Form Guru</a></li>
      <li><a href="<?php echo base_url('homepage/form_siswa'); ?>"><i class="fas fa-user-graduate"></i>Form Siswa</a></li>
      <!-- <li><a href="#"><i class="far fa-envelope"></i>Contact</a></li> -->
      <li><a href="<?php echo base_url(); ?>"><i class="fas fa-sign-out-alt"></i>Keluar</a></li>
    </ul>
  </div>
  <section style="background-image: url('<?php echo base_url(); ?>oneschool/images/bg.jpeg'); ">
    <br>
    <h3 align="center"><font color="white">Petunjuk Penggunaan aplikasi</font></h3>
    <h3 align="center"><font color="white">OJT – Web Report</font></h3>
    <br><br>
    <div class="kertas">
      <?php echo $halaman; ?>
    </div>
  </section>

</body>
</html>
