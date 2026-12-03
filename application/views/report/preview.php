<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Ship Repairment | Invoice</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="<?php echo base_url() . 'assets/report/printable.css'; ?>">
    <style>
      .invoice {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px;
      }
      #service th { border: 1px solid black !important; }
      #service td {
        border: 1px solid black !important;
        padding: 2px;
      }
      #tanda_tangan { font-size : 12px; }
      #tanda_tangan td:nth-child(1) { width: 30%; }
      #tanda_tangan td:nth-child(2) { text-align: center; }
      .blank-sign { height: 108px; }
    </style>
  </head>
  <body>
    <header class="align-center">
      <img src="<?php echo base_url() . 'assets/report/logo-sidoarjo.png'; ?>" width="120">
    </header>
    <footer class="align-center">
    </footer>
    <main class="wrapper">
      <section class="invoice">
        <div class="row">
          <div class="col-12">
            <h2>Ship Repairment Invoice</h2>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <table>
              <tbody>
                <tr>
                  <td>SHIP PARTICULAR</td>
                  <td>:</td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td>Ship Name</td>
                  <td>: <?php echo $record->name; ?></td>
                  <td>Docking Period</td>
                  <td>: <?php echo $record->docking_period; ?> Hari</td>
                </tr>
                <tr>
                  <td>Owner</td>
                  <td>: <?php echo $record->owner; ?></td>
                  <td>Kind of Dry Dock</td>
                  <td>: <?php echo $record->kind_of_dry_dock; ?></td>
                </tr>
                <tr>
                  <td>Type/GT</td>
                  <td>: <?php echo $record->type_gt; ?></td>
                  <td>Dry Docking</td>
                  <td>: <?php echo $record->dry_docking; ?> Hari</td>
                </tr>
                <tr>
                  <td>Survey Status</td>
                  <td>: <?php echo $record->survey_status; ?></td>
                  <td>Floating</td>
                  <td>: <?php echo $record->floating; ?> Hari</td>
                </tr>
                <tr>
                  <td>Classification</td>
                  <td>: <?php echo $record->classification; ?></td>
                  <td>Rev</td>
                  <td>: <?php echo $record->rev; ?></td>
                </tr>
                <tr>
                  <td>Dimension (LOAxBxHxT)</td>
                  <td>: <?php echo $record->dimension; ?> M<sup>3</sup></td>
                  <td>Keterangan</td>
                  <td>: <?php echo $record->keterangan; ?></td>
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
                  <th>NO</th>
                  <th>DESCRIPTION OF WORKS</th>
                  <th>KETERANGAN</th>
                  <th>UNIT</th>
                  <th>UNIT PRICE</th>
                  <th>TOTAL PRICE</th>
                </tr>
              </thead>
              <tbody>
              <?php
                $last = 0; $no = 0;
                foreach ($service as $val):
              ?>
                <tr>
                  <?php if ($val->level == 3): ?>
                    <td></td>
                    <td><?php echo '- '. $val->nama; ?></td>
                    <td><?php echo $val->note; ?></td>
                    <td><?php echo $val->unit; ?></td>
                    <td>Rp. <?php echo number_format($val->price, 2); ?></td>
                    <td>Rp. <?php echo number_format($val->total, 2); ?></td>
                  <?php else: ?>
                    <td>
                      <?php
                        if ($val->level == 1) {
                          $last = $val->kode_hirarki;
                          $no = 0;
                        } elseif ($val->level == 2) {
                          if ($last == substr($val->kode_hirarki, 0, 1)) {
                            $no++;
                          }
                          echo $no;
                        }
                      ?>
                    </td>
                  <?php if ($val->level == 1): ?>
                    <td class="font-bold"><?php echo $val->nama; ?></td>
                  <?php elseif ($val->level == 2): ?>
                    <td><?php echo $val->nama; ?></td>
                  <?php endif; ?>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
                <tr>
                  <td colspan="5" class="align-right"><b>TOTAL ESTIMASI PENAWARAN</b></td>
                  <td class="font-bold">Rp. <?php echo number_format($total, 2); ?></td>
                </tr>
                <tr>
                  <td colspan="5" class="align-right"><b>DIBULATKAN</b></td>
                  <td class="font-bold">Rp. <?php echo number_format(round($total, -1, PHP_ROUND_HALF_UP), 2); ?></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <table id="tanda_tangan">
              <tbody>
                <tr>
                  <td></td>
                  <td colspan="2">MENGETAHUI</td>
                </tr>
                <tr>
                  <td></td>
                  <td colspan="2">KEPALA</td>
                </tr>
                <tr>
                  <?php if (!empty($trxqr) && !empty($trxqr)): ?>
                    <td style="text-align: center;">
                      <img src="<?php echo $trxqr; ?>" width="100" height="100">
                    </td>
                    <td style="text-align: right;">
                      <img src="<?php echo $trxqr; ?>" width="100" height="100">
                    </td>
                    <td style="font-size: 10px; text-align: left;">
                      <p>Ditandatangani secara elektronik oleh:</p>
                      <p>Nama Kepala</p>
                      <p>NIP. </p>
                    </td>
                  <?php else: ?>
                    <td class="blank-sign"></td>
                    <td class="blank-sign"></td>
                    <td class="blank-sign"></td>
                  <?php endif; ?>
                </tr>
                <tr>
                  <td></td>
                  <td class="text-underline" colspan="2">Nama Kepala</td>
                </tr>
                <tr>
                  <td></td>
                  <td colspan="2">NIP. </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </main>
  </body>
</html>