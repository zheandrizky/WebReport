<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>
            <?php
                echo isset($page_title) ? "{$page_title} : " : '';
                e(class_exists('Settings_lib') ? settings_item('site.title') : 'e-Arsip');
            ?>
        </title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="<?php e(isset($meta_description) ? $meta_description : ''); ?>">
        <meta name="author" content="<?php e(isset($meta_author) ? $meta_author : ''); ?>">

        <link type='text/css' rel='stylesheet' media="not print" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,300,400,600,700,800'>
        <link type="text/css" rel="stylesheet" media="not print" href="<?php echo base_url(); ?>themes/default/css/bootstrap.css">
        <link type="text/css" rel="stylesheet" media="not print" href="<?php echo base_url(); ?>themes/default/css/materialadmin.css">
        <link type="text/css" rel="stylesheet" media="not print" href="<?php echo base_url(); ?>themes/default/css/font-awesome.min.css">
        <link type="text/css" rel="stylesheet" media="not print" href="<?php echo base_url(); ?>themes/default/css/material-design-iconic-font.min.css">
        <link type="text/css" rel="stylesheet" media="not print" href="<?php echo base_url(); ?>themes/default/css/sweet-alert.css">
        <link type="text/css" rel="stylesheet" media="not print" href="<?php echo base_url(); ?>themes/default/css/custom.css">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
        <link type="text/css" rel="stylesheet" href="<?php echo base_url(); ?>themes/default/css/materialadmin_print.css" media="print"/>
    </head>
    <body class="menubar-hoverable header-fixed menubar-first">
      <div id="base">
        <div id="content">
            <section>
<style type="text/css">
  .paraf-table td{
    text-align: center;
  }
  .ttd{
    width: 100%;
    padding: 1vmin;
  }
  table {
    border-collapse: collapse;
  }
</style>
<style type="text/css" media="screen">
    .urgency{
      display: none;
    }
  <?php if($disposition->urgency == 1): ?>
    #urgency1{
      display: block;
    }
  <?php elseif($disposition->urgency == 2): ?>
    #urgency2{
      display: block;
    }
  <?php elseif($disposition->urgency == 3): ?>
    #urgency3{
      display: block;
    }
  <?php elseif($disposition->urgency == 4): ?>
    #urgency4{
      display: block;
    }
  <?php endif; ?>
</style>
<style type="text/css" media="print">
  .urgency{
    display: inline;
  }
</style>
<script src="<?php echo base_url(); ?>themes/default/js/qrcode.min.js"></script>
<div class="card card-printable" style="width:100%">
  <div class="card-head">
    <div class="tools">
      <a href="javascript:void(0);" onclick="javascript:window.print();" title="Print Preview" class="btn btn-icon-toggle btn-default"><i class="md md-print"></i></a>
    </div>
  </div>
  <div class="card-body">
    <table style="width: 100%;">
      <tr>
        <td style="width: 20%; border:1px solid black;" >
          <img src="<?php echo base_url(); ?>themes/default/images/logo_mjkhp.png" style="width: 100%;">
        </td>
        <td style="text-align: center; width: 65%;border-top: 1px solid black;  border-bottom:1px solid black;">
          <p style="line-height: 1.2; margin: 0; font-size: calc(1.4vmin + 0.7vmax);"><b>SURAT SETORAN PAJAK DAERAH</b></p>
          <p style="line-height: 1.2; margin: 0; font-size: calc(1.4vmin + 0.7vmax);"><b>BEA PEROLEHAN HAK ATAS TANAH DAN BANGUNAN</b></p>
          <p style="border-bottom: 1px solid black; line-height: 1.2; margin: 0; font-size: calc(1.7vmin + 0.7vmax);"><b>(SSPD - BPHTB)</b></p>
          <p style="line-height: 1.2; margin: 0; font-size: calc(0.8vmin + 0.7vmax);"><b>BERFUNGSI SEBAGAI SURAT PEMBERITAHUAN OBYEK PAJAK</b></p>
          <p style="line-height: 1.2; margin: 0; font-size: calc(0.8vmin + 0.7vmax);"><b>PAJAK BUMI DAN BANGUNAN (SPOP PBB)</b></p>
        </td>
        <td style="width: 15%; border: 1px solid black;">
          <p style="text-align: center; line-height: 1.2; margin: 0; font-size: calc(0.9vmin + 0.7vmax);"><b>LEMBAR 1</b></p>
          <br>
          <p style="text-align: center; line-height: 1.2; margin: 0; font-size: calc(0.2vmin + 0.6vmax);"><b>UNTUK WAJIB PAJAK</b></p>
        </td>
      </tr>
    </table>
    <table width="100%">
      <tr>
        <td colspan="3" style="border-left: 1px solid; border-bottom: 1px solid; border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&nbsp;BADAN PENDAPATAN, PENGELOLAAN KEUANGAN DAN ASET KOTA MOJOKERTO</b>
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border-left: 1px solid; border-bottom: 1px solid; border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&nbsp;PERHATIAN: Bacalah petunjuk pengisian pada halaman belakang lembar ini terlebih dahulu </b>
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border-left: 1px solid; border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&nbsp;A. 1. Nama Wajib Pajak : </b> <?php echo $data_op->nama_wp; ?>
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border-left: 1px solid; border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp;  2. Nomor KTP : </b> <?php echo $data_op->no_ktp; ?>
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border-left: 1px solid; border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp;  3. Alamat Wajib Pajak : </b> <?php echo $data_op->alamat_wp; ?>
        </td>
      </tr>
      <tr>
        <td style="width: 35%; border-top: 1px solid; border-left: 1px solid; border-bottom: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp;  4. Kelurahan : </b>  <?php echo $data_op->kelurahan_wp; ?>
        </td>
        <td style="width: 20%; border-top: 1px solid; border-bottom: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp;  5. RT/RW : </b> <?php echo $data_op->rt_rw_wp; ?>
        </td>
        <td style="width: 45%; border-top: 1px solid; border-right: 1px solid; border-bottom: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp;  6. Kecamatan : </b> <?php echo $data_op->kecamatan_wp; ?>
        </td>
      </tr>
      <tr>
        <td style="width: 35%; border-top: 1px solid; border-left: 1px solid; border-bottom: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp;  7. Kota : </b> <?php echo $data_op->kota_wp; ?>
        </td>
        <td style="width: 20%; border-bottom: 1px solid; ">
          
        </td>
        <td style="width: 45%; border-top: 1px solid; border-bottom: 1px solid; border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp;  8. Kode Pos : </b> <?php echo $data_op->kodepos_wp; ?>
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border-left: 1px solid; border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&nbsp;B. 1. Nomor Objek Pajak (NOP) PBB :</b> <?php echo $data_op->nomor_op; ?>
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border-left: 1px solid; border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp;  2. Letak tanah atau bangunan :</b> <?php echo $data_op->letak_op; ?>
        </td>
      </tr>
      <tr style="border-left: 1px solid; border-right: 1px solid;">
        <td style="font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp; 3. Kelurahan :</b> <?php echo $data_op->kelurahan_op; ?>
        </td>
        <td></td>
        <td style="border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp; 4. RT/RW :</b> <?php echo $data_op->rt_rw_op; ?>
        </td>
      </tr>
      <tr style="border-left: 1px solid;">
        <td style="border-left: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp; 5. Kecamatan :</b> <?php echo $data_op->kecamatan_op; ?>
        </td>
        <td></td>
        <td style="border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp; 6. Kota :</b> <?php echo $data_op->kota_op; ?>
        </td>
      </tr>
      <tr style="border-left: 1px solid; border-right: 1px solid;">
        <td colspan="2" style="width: 100%;  font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp; Perhitungan NJOP PBB :</b>
        </td>
        <td></td>
      </tr>
    </table>
    <table align="center" style="width: 100%; border: 1px solid;">
      <tr>
        <td style="border-left: 1px solid; border-right: 1px solid; ">
          <b>&emsp; Uraian</b>
        </td>
        <td style="border-right: 1px solid;">
          <b>&emsp; Luas</b>
        </td>
        <td style="border-right: 1px solid;">
          <b>&emsp; NJOP PBB</b>
        </td>
        <td style="border-right: 1px solid;">
          <b>&emsp; Luas XNJOP PBB</b>
        </td>
      </tr>
      <tr style="border-top: 1px solid;">
        <td style="border-left: 1px solid; border-right: 1px solid; ">
          <b>&emsp; Tanah (Bumi)</b>
        </td>
        <td style="border-right: 1px solid;">
          <b>&emsp;  </b> <?php echo $data_op->luas_tanah; ?> <span>M<sup>2</sup></span>
        </td>
        <td style="border-right: 1px solid;">
          <b>&emsp; </b> Rp. <?php echo number_format($data_op->njop_tanah,2) ; ?>
        </td>
        <td style="border-right: 1px solid;">
          <b>&emsp; </b> Rp. <?php echo number_format($data_op->luas_tanah_total,2) ; ?>
        </td>
      </tr>
      <tr style="border-top: 1px solid; border-bottom: 1px solid;">
        <td style="border-left: 1px solid; border-right: 1px solid; ">
          <b>&emsp; Bangunan</b>
        </td>
        <td style="border-right: 1px solid;">
          <b>&emsp; </b> <?php echo $data_op->luas_bangunan; ?> <span>M<sup>2</sup></span>
        </td>
        <td style="border-right: 1px solid;">
          <b>&emsp; </b> Rp. <?php echo number_format($data_op->njop_bangunan,2) ; ?>
        </td>
        <td style="border-right: 1px solid;">
          <b>&emsp; </b> Rp. <?php echo number_format($data_op->luas_bangunan_total,2) ; ?>
        </td>
      </tr>
      <tr style="border:0;">
        <td>

        </td>
        <td>
        </td>
        <td>
        </td>
        <td style="border-left: 1px solid;">
          <b>&emsp; </b> Rp. <?php echo number_format($data_op->total_luas,2) ; ?>
        </td>
      </tr>
    </table>
    <table style="width:100%;">
      <tr style="width:100%; border-left: 1px solid; border-right: 1px solid;">
        <td style="font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp; 15. Jenis perolehan hak atas tanah atau bangunan: </b>  <?php echo $data_op->jenis_hak; ?>
        </td>
        <td style="width: 50%; border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp; 14. Harga transaksi/nilai pasar: </b> Rp. <?php echo number_format($data_op->harga_transaksi,2) ;?>
        </td>
      </tr>
      <tr style="width:100%; border-left: 1px solid; border-right: 1px solid;">
        <td style="font-size: calc(0.7vmin + 0.7vmax);">
          <b>&emsp; 16. No Sertifikat: </b> <?php echo $data_op->nomor_sertifikat; ?>
        </td>
        <td style="width: 50%; border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>
        </td>
      </tr>
      <tr style="width:100%; border-top: 1px solid;">
        <td colspan="3" style="border-left: 1px solid; border-right: 1px solid; font-size: calc(0.7vmin + 0.7vmax);">
          <b>&nbsp;C. PERHITUNGAN PBHTB (hanya diisi berdasarkan perhitungan Wajib Pajak)</b>
        </td>
      </tr>
    </table>
    <table align="center" style="width: 100%; border: 1px solid;">
      <tr>
        <td colspan="2" style="border-left: 1px solid; border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">
          <b>&emsp; 1. Nilai Perolehan Obyek Pajak (NPOP) memperhatikan nilai pada B. 13 dan B. 14</b>
        </td>
        <td style="border-right: 1px solid; font-size: calc(0.6vmin + 0.7vmax); text-align: center;">
          <b>&nbsp; 1 </b>
        </td>
        <td style="border-right: 1px solid;">
          <b>&nbsp; </b> Rp <?php echo number_format($data_op->npop,2) ; ?>
        </td>
      </tr>
      <tr style="border-top: 1px solid;">
        <td colspan="2" style="border-left: 1px solid; border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax); ">
          <b>&emsp; 2. Nilai Perolehan Obyek Pajak Tidak Kena Pajak (NPOPTKP)</b>
        </td>
        <td style="border-right: 1px solid; font-size: calc(0.6vmin + 0.7vmax); text-align: center;">
          <b>&nbsp; 2</b>
        </td>
        <td style="border-right: 1px solid;">
          <b>&nbsp; </b> Rp <?php echo number_format($data_op->npoptkp,2) ; ?>
        </td>
      </tr>
      <tr style="border-top: 1px solid; border-bottom: 1px solid;">
        <td style="border-left: 1px solid; border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">
          <b>&nbsp; 3. Nilai Perolehan Obyek Pajak Kena Pajak (NPOPKP)</b>
        </td>
        <td style="border-right: 1px solid; font-size: calc(0.6vmin + 0.7vmax);">
          <b>&emsp; angka 1 - angka 2</b>
        </td>
        <td style="border-right: 1px solid; font-size: calc(0.6vmin + 0.7vmax); text-align: center;">
          <b>&nbsp; 3</b>
        </td>
        <td style="border-right: 1px solid;">
          <b>&nbsp; </b> Rp <?php echo number_format($data_op->npopkp,2) ; ?>
        </td>
      </tr>
      <tr style="border:0;">
        <td style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">
          <b>&emsp; 4. Bea Perolehan Hak atas Tanah dan Bangunan yang terutang (NPOPKP)</b>
        </td>
        <td style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">
          <b>&nbsp; 5% x angka 3</b>   
        </td>
        <td style="border-right: 1px solid; font-size: calc(0.6vmin + 0.7vmax); text-align: center;">
          <b>&nbsp; 4</b>
        </td>
        <td style="border-left: 1px solid;">
          <b>&nbsp; </b> Rp <?php echo number_format($data_op->bea_perolehan,2) ; ?>
        </td>
      </tr>
    </table>
    <div style="border: 1px solid;">
      <div class="form-check">
        <label style="font-size: calc(0.7vmin + 0.7vmax);">
          &nbsp;<b>D. Jumlah Setoran Berdasarkan:</b>
        </label> 
      </div><br> 
      <div class="form-check">
        &emsp;<input class="form-check-input" type="checkbox" value="" id="defaultCheck1" disabled>
        <label class="form-check-label" for="defaultCheck1">
          a. Perhitungan Wajib Pajak
        </label> 
      </div><br> 
      <div class="form-check">
        &emsp;<input class="form-check-input" type="checkbox" value="" id="defaultCheck1" disabled>
        <label class="form-check-label" for="defaultCheck1">
          b. STPD BPHTB/SKPDB KURANG BAYAR/SKPDB <br> &emsp;&emsp;&emsp;KURANG BAYAR TAMBAHAN *)
        </label> 
        <label class="form-check-label" for="defaultCheck1">
          &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp; <u>Nomor &emsp;&emsp;&emsp;&emsp; Tanggal &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</u> 
        </label>     
      </div><br>
      <div class="form-check">
        &emsp;<input class="form-check-input" type="checkbox" value="" id="defaultCheck1" disabled>
        <label class="form-check-label" for="defaultCheck1">
          c. Pengurangan Dihitung sendiri menjadi :  
        </label> <?php echo $data_op->pengurangan_sendiri ; ?>
        <label class="form-check-label" for="defaultCheck1">
         % &emsp;&emsp;&emsp;&emsp; Berdasarkan Peraturan KDH No. ..................
        </label>
      </div> <br>
      <div class="form-check">
        &emsp;<input class="form-check-input" type="checkbox" value="" id="defaultCheck1" disabled>
          <label class="form-check-label" for="defaultCheck1">
            d. ..........................................
          </label>
      </div><br>
    </div>
    
    <table width="100%" style="border: 1px solid;">
      <tr>
        <td width="40%" style="font-size: calc(0.6vmin + 0.6vmax);">
          &emsp; JUMLAH YANG DISETOR (dengan angka)
        </td>
        <td width="60%" style="font-size: calc(0.6vmin + 0.6vmax);">
          (dengan huruf)
        </td>
      </tr>
      <tr>
        <td width="40%">
        &emsp; Rp <?php echo number_format($data_op->jumlah_setor,2) ; ?>
        </td>
        <td width="60%">
         <?php echo $data_op->terbilang ; ?>
        </td>
      </tr>
      <tr>
        <td colspan="2" width="100%" style="font-size: calc(0.6vmin + 0.6vmax);">
          &emsp;(Berdasarkan perhitungan C 4 dan pilihan di D)
        </td>
      </tr>
    </table>
    <table width="100%" style="border: 1px solid;">
      <tr style="text-align: center;">
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">tgl</td>
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">MENGETAHUI</td>
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">DITERIMA OLEH:</td>
        <td width="25%" style="font-size: calc(0.6vmin + 0.6vmax);">TELAH DIVERIFIKASI</td>
      </tr>
      <tr style="text-align: center;">
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">WAJIB PAJAK/PENYETOR </td>
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">PEJABAT NOTARIS</td>
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">TEMPAT PEMBAYARAN BPHTB</td>
        <td width="25%" style="font-size: calc(0.6vmin + 0.6vmax);">BADAN PENDAPATAN, PENGELOLAAN</td>
      </tr>
      <tr style="text-align: center;">
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);"></td>
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);"></td>
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">Tanggal</td>
        <td width="25%" style="font-size: calc(0.6vmin + 0.6vmax);">KEUANGAN DAN ASET</td>
      </tr>
      <tr>
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">&emsp;</td>
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">&emsp;</td>
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.6vmin + 0.6vmax);">&emsp;</td>
        <td width="25%" style="font-size: calc(0.6vmin + 0.6vmax);">&emsp;</td>
      </tr>
      <tr>
        <td width="25%" style="border-right: 1px solid;">&emsp;</td>
        <td width="25%" style="border-right: 1px solid;">&emsp;</td>
        <td width="25%" style="border-right: 1px solid;">&emsp;</td>
        <td width="25%">&emsp;</td>
      </tr>
      <tr>
        <td width="25%" style="border-right: 1px solid;">&emsp;</td>
        <td width="25%" style="border-right: 1px solid;">&emsp;</td>
        <td width="25%" style="border-right: 1px solid;">&emsp;</td>
        <td width="25%">&emsp;</td>
      </tr>
      <tr style="text-align: center;">
        <td width="25%" style="border-right: 1px solid;"><?php echo $data_op->nama_wp; ?> </td>
        <td width="25%" style="border-right: 1px solid;">&emsp;</td>
        <td width="25%" style="border-right: 1px solid;">&emsp;</td>
        <td width="25%">&emsp;</td>
      </tr>
      <tr style="text-align: center;">
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.5vmin + 0.5vmax);">Nama Lengkap, stempel dan tanda tangan</td>
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.5vmin + 0.5vmax);">Nama Lengkap, stempel dan tanda tangan</td>
        <td width="25%" style="border-right: 1px solid; font-size: calc(0.5vmin + 0.5vmax);">Nama Lengkap, stempel dan tanda tangan</td>
        <td width="25%" style="font-size: calc(0.5vmin + 0.5vmax);">Nama Lengkap, stempel dan tanda tangan</td>
      </tr>
    </table>
  </div>
</div>
                </section>
            </div>
        </div>

        <script src="<?php echo base_url(); ?>themes/default/js/jquery-1.11.2.min.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/jquery-ui.min.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/jquery-migrate-1.2.1.min.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/jquery.nanoscroller.min.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/sweet-alert.min.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/initial.min.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/App.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/AppCard.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/AppForm.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/AppNavigation.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/AppNavSearch.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/AppOffcanvas.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/AppVendor.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/Superior.js"></script>
        <script src="<?php echo base_url(); ?>themes/default/js/Custom.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
    </body>
</html>
