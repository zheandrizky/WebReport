<div class="container">

  <!-- </div> -->
  <table class="table table-bordered" border="1">

    <h4>Guru</h4>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Tempat Lahir</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 0;
      foreach ($v_data->result() as $baris) : ?>
        <tr>
          <td><?php echo ++$no; ?></td>
          <td><?php echo $baris->nama_lengkap; ?></td>
          <td><?php echo $baris->alamat; ?></td>
          <td><?php echo $baris->tempat_lahir; ?></td>
        </tr>
      <?php endforeach ?>
    </tbody>


  </table>
  <table class="table table-bordered" border="1">

    <h4>Murid</h4>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Tempat Lahir</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 0;
      foreach ($v_data2->result() as $baris) : ?>
        <tr>
          <td><?php echo ++$no; ?></td>
          <td><?php echo $baris->nama_lengkap; ?></td>
          <td><?php echo $baris->alamat; ?></td>
          <td><?php echo $baris->tempat_lahir; ?></td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>