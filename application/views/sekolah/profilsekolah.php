<?php foreach ($sekolah as $sk) : ?>



  <!-- Left side column. contains the logo and sidebar -->


  <!-- Content Wrapper. Contains page content -->
  <!-- /.row -->
  <!-- Main row -->

  <div class="row">
    <!-- Left col -->
    <section class="col-lg-12">
      <!-- Custom tabs (Charts with tabs)-->
      <!-- Chat box -->
      <div class="box box-success">
        <div class="box-body text-center">
          <br><br><br>
          <img src="<?php echo site_url('uploads/sekolah/' . $sk->gambar_sekolah); ?>" alt="smk">
          <h2><?php if (isset($sk->nama_sekolah)) echo $sk->nama_sekolah; ?></h2>
          <h3><?php if (isset($sk->alamat_sekolah)) echo $sk->alamat_sekolah; ?></h3>
          <h4><?php if (isset($sk->email)) echo $sk->email; ?></h4>
          <a href="<?php if (isset($sk->website_sekolah)) echo $sk->website_sekolah; ?>"> Website Sekolah</a>
          <br>
          <center><a href="<?php echo base_url('sekolah/edit/' . $sk->id); ?>" class="btn btn-info">Change Profile</a></center>
        </div>
      </div>
      <!-- /.box (chat box) -->

    </section>
    <!-- right col -->
  </div>
  <!-- /.row (main row) -->

<?php endforeach ?>