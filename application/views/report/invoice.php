<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Sertifikat Magang</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- <link rel="stylesheet" href="<?php echo base_url() . 'assets/report/printable.css'; ?>"> -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
  <style>
    body {
      /* font-family: Arial, Helvetica, sans-serif; */
      font-size: 14px;
      border-style: solid;
      border-color: #094f71;
      border-width: 5px;
    }

    .konten,
    .container {
      margin-top: 50px;
      margin-bottom: 100px;
      margin-right: 100px;
      margin-left: 80px;
    }

    #service th {
      border: 1px solid black !important;
    }

    #service td {
      border: 1px solid black !important;
      padding: 2px;
    }
  </style>
</head>

<body>
  <div class="konten">
    <header class="align-center">
      <div class="row">
        <div class="col-12">
          <?php
          foreach ($getId_pimpinan->result_array() as $gas) :
            if (empty($gas['logo'])) {
              echo "";
            } else { ?>
              <center><img style="width: 550px;" src="<?php echo base_url('oneschool/images/' . $gas['logo']) ?>"></center>
            <?php } ?>
          <?php endforeach ?>
          <h4 align="center"><b>
              <font face="Times New Roman">DAFTAR NILAI</font>
            </b></h4>
          <h4 align="center"><b>
              <font face="Times New Roman">PRAKTIK KERJA LAPANAGAN (PKL)</font>
            </b></h4>
        </div>
      </div>
    </header><br>
    <footer class="align-center">
    </footer>
    <main class="wrapper">
      <section class="invoice">
        <div class="row">
          <div class="col-12">
            <table>
              <tbody>
                <tr>
                  <td>Nama</td>
                  <td></td>
                  <?php foreach ($users as $key) : ?>
                    <td>: <?php echo $key->nama_lengkap; ?></td>
                  <?php endforeach; ?>
                  <td></td>
                </tr>
                <tr>
                  <td>Nomor Induk Siswa</td>
                  <td></td>
                  <?php foreach ($users as $key) : ?>
                    <td>: <?php echo $key->nis; ?></td>
                  <?php endforeach; ?>
                  <td></td>
                </tr>
                <tr>
                  <td>Tempat / Tanggal Lahir</td>
                  <td></td>
                  <?php foreach ($users as $key) : ?>
                    <td>: <?php echo $key->tempat_lahir; ?>, <?php echo date_indo("$key->tgl_lahir"); ?></td>
                  <?php endforeach; ?>
                  <td></td>
                </tr>
                <tr>
                  <td>Paket Keahlian</td>
                  <td></td>
                  <?php foreach ($users as $key) : ?>
                    <td>: <?php echo $key->nama_jurusan ?> (<?php echo $key->detail ?>)</td>
                  <?php endforeach; ?>
                  <td></td>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <table id="service">
              <thead>
                <tr>
                  <th style="width: 25px;text-align: center;">No</th>
                  <th style="width: 420px;">Program Pelatihan Yang Dinilai</th>
                  <th style="width: 80px; text-align:center">Nilai</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td colspan="2">Sikap</td>
                  <td></td>
                </tr>
              <tfoot>
                <?php
                $no = 1;
                foreach ($nilai as $n) : ?>
                  <tr>
                    <td style="text-align: center;"><?php echo $no++; ?></td>
                    <td><?php echo $n->sikap; ?></td>
                    <td align="center"><?php echo $n->nilai; ?></td>
                  </tr>
                <?php endforeach ?>
                <tr>
                  <td colspan="2" style="background-color: skyblue;"><b>Nilai Rata Rata Akhir Sikap</b> </td>
                  <td align="center" style="background-color: skyblue;"><b><u><?php echo sprintf('%g', $rata_sikap->rata); ?></u></b></td>
                  <!-- <td align="center" style="background-color: skyblue;"><b><u><?php echo str_replace(",00", "", number_format($rata_sikap->rata, 2, ',', '')); ?></u></b></td> -->
                  <!-- <td align="center" style="background-color: skyblue;"><b><u><?php echo number_format($rata_sikap->rata, 2, ',', ''); ?></u></b></td> -->
                </tr>
                <tr>
                  <td colspan="2"><b>Pengetahuan Dan Keterampilan</b> </td>
                  <td></td>
                </tr>
                <?php $no = 1 ?>
                <?php foreach ($category as $c) : ?>
                  <tr>
                    <td align="center"><?php echo $no++; ?></td>
                    <td><?php echo $c->nama_category; ?></td>
                    <td align="center"><?php echo $c->rata_rata; ?></td>
                  </tr>
                <?php endforeach; ?>
              </tfoot>
              <tr>
                <td></td>
                <td class="align-right"><b>Nilai Rata Rata Akhir Pengetahuan Dan Keterampilan</b></td>
                <!-- <td align="center"><?php echo sprintf('%g', $rata_kegiatan->rata); ?></td> -->
                <!-- <td align="center"><?php echo str_replace(",00", "", number_format($rata_kegiatan->rata, 2, ',', '')); ?></td> -->
                <!-- <td align="center"><?php echo number_format($rata_kegiatan->rata, 2, ',', ''); ?></td> -->
                <td align="center"><b><?php echo number_format($rata_kegiatan2->rata, 2, ',', ''); ?></b></td>
              </tr>
              <tr>
                <td></td>
                <td class="align-right"><b>Jumlah Total Seluruh Nilai</b></td>
                <td align="center" class="font-bold"><b>
                    <?php
                    $jumlah = $jumlah_sikap + $jumlah_kegiatan;
                    // echo $jumlah
                    echo sprintf('%g', $jumlah);
                    // echo number_format($jumlah, 2, ',', '');
                    ?></b>
                </td>
              </tr>
              <tr>
                <td style="background-color: skyblue;"></td>
                <td class="align-right" style="background-color: skyblue;"><b>Rata Rata Nilai</b></td>
                <td class="font-bold" align="center" style="background-color: skyblue;"><b><u>
                      <?php
                      // $akhir = ($rata_sikap->rata + $rata_kegiatan->rata) / 2;
                      $akhir = ($rata_sikap->rata + $rata_kegiatan2->rata) / 2;
                      // echo sprintf('%g', $akhir);
                      // echo str_replace(",00", "", number_format($akhir, 2, ',', ''));
                      echo number_format($akhir, 2, ',', '');
                      ?>
                    </u></b>
                </td>
              </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </main>
  </div>
</body>
<!-- slide2 -->

<body>
  <div class="container">

    <div class="row">
      <div class="col-12">
        <?php foreach ($users as $key) : ?>
          <h4 align="left" style="font-size: 15px;"><b>Nomer :<?php echo $key->nomor_pkl; ?></b></h4>
        <?php endforeach; ?>
        <h4 align="left" style="font-size: 15px;"><b>Pimpinan / Direktur / Kepala</b></h4>
      </div>
    </div>
    <br><br><br>

    <div class="row">
      <div class="col-12">
        <h4>
          <p align="center"><i>Menerangkan bahwa :</i></p>
        </h4>
        <?php foreach ($users as $key) : ?>
          <h4 align="center"><b><?php echo strtoupper("$key->nama_lengkap");  ?></b></h4>
        <?php endforeach; ?>
      </div>
    </div>
    <br><br>
    <main class="wrapper">
      <section class="invoice">
        <div class="row">
          <div class="col-12">
            <table align="center">
              <tbody>
                <tr>
                  <td></td>
                  <td></td>
                  <td>Tempat, Tanggal Lahir</td>
                  <?php foreach ($users as $key) : ?>
                    <td>: <?php echo $key->tempat_lahir; ?>, <?php echo date_indo("$key->tgl_lahir"); ?></td>
                  <?php endforeach; ?>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td>Asal Sekolah</td>
                  <!-- <td>: SMK ANTARTIKA 2 SDA</td> -->
                  <?php foreach ($users as $key) : ?>
                    <td>: <?php echo $key->nama_sekolah ?></td>
                  <?php endforeach; ?>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td>Nomor Induk Siswa</td>
                  <?php foreach ($users as $key) : ?>
                    <td>: <?php echo $key->nis; ?></td>
                  <?php endforeach; ?>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td>Paket Keahlian</td>
                  <?php foreach ($users as $key) : ?>
                    <td>: <?php echo $key->nama_jurusan ?> (<?php echo $key->detail ?>)</td>
                  <?php endforeach; ?>
                  <!-- <td>: RPL (Rekayasa Perangkat Lunak)</td> -->
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td>Tahun Pelajaran</td>
                  <!-- <td>: 2020-2021</td> -->
                  <?php foreach ($users as $key) : ?>
                    <td>: <?php echo $key->tahun ?></td>
                  <?php endforeach; ?>
                </tr>
              </tbody>
            </table>
            <br>
            <p align="center">Telah melakukan Praktik Kerja Industri selama 2 (dua) bulan,
              <?php

              foreach ($getId_pimpinan->result_array() as $gas) :
                if (empty($gas['nama_cv'])) {
                  echo "";
                } else { ?>
                  Di <?php echo $gas['nama_cv']; ?>
                <?php } ?>
              <?php endforeach ?>

            </p>
            <!-- <p align="center">Di CV. Purnama Kreatifa</p> -->
            <p align="center">Yang dilaksanakan pada</p>
            <?php foreach ($users as $key) : ?>
              <p align="center">Tanggal <?php echo date_indo("$key->tgl_masuk");  ?> s/d
                <?php
                if (empty($key->tgl_keluar)) {
                  echo "";
                } else {
                  echo date_indo("$key->tgl_keluar");
                }

                ?></p>
            <?php endforeach; ?>
            <p align="center">Dengan predikat :</p>
            <br>
            <h3 style="font-family: 'Times New Roman', Times, serif;" align="center"><u>
                <?php

                if ($akhir >= "8.5") {
                  echo "A";
                } elseif ($akhir >= "8") {
                  echo "B";
                } elseif ($akhir >= "7.5") {
                  echo "C";
                } elseif ($akhir >= "6.5") {
                  echo "D";
                } else {
                  echo "E";
                }
                // echo sprintf('%g', $akhir);

                ?> </u></h3>
            <br>
            <?php foreach ($users as $key) : ?>
              <p align="right">Sidoarjo,
                <?php if (empty($key->tgl_keluar)) {
                  echo "";
                } else {
                  echo date_indo("$key->tgl_keluar");
                } ?></p>
            <?php endforeach; ?>
            <p align="right">Pimpinan / Direktur / Kepala</p>
            <br> <br> <br> <br> <br>
            <?php
            foreach ($getId_pimpinan->result_array() as $gas) :
              if (empty($gas['nama_pimpinan'])) {
                echo "";
              } else { ?>
                <p align="right"><?php echo $gas['nama_pimpinan']; ?></p>
              <?php } ?>
            <?php endforeach ?>
          </div>
        </div>
      </section>
    </main>
  </div>
</body>

</html>