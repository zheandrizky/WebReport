<style>
    div#example1_filter {
        float: right;
    }

    div.anj {
        text-align: center;
    }

    canvas {
        -moz-user-select: none;
        -webkit-user-select: none;
        -ms-user-select: none;
    }
</style>
<!-- <?php
        // $x = mysqli_connect("localhost", "root", "", "lbb_ojt");
        //foreach ($grafik as $grafik) {
        //  $tgl_kegiatan[] = $grafik->tgl_kegiatan;
        //$nilai[] = (float) $grafik->nilai;
        //}
        //foreach ($total as $total) {
        //  $ttl_nilai[] = (float) $total->nilai;
        //}
        ?> -->
<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Daftar Kegiatan per - SMA / SMK</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <div style="margin-bottom: 20px;">
                <!-- <button class="btn btn-primary" onclick="javascript:demoFromHTML();">Export PDF</button> -->
                <!--  <a href="<?php echo base_url('users/useraddmulti'); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-users"></i>&nbsp;&nbsp;Tambah Multiple</button></a> -->
            </div>
            <?php if (validation_errors()) : ?>
                <div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
            <?php endif; ?>
            <?php if ($message = $this->session->flashdata('message')) : ?>
                <div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
            <?php endif; ?>
            <div class="table-responsive">
                <table id="example1" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Periode</th>
                            <th>Kode</th>
                            <th>Active</th>
                            <th width="11.5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0;
                        foreach ($join as $row) : ?>
                            <?php // if ($row->level == "siswa") : 
                                ?>
                            <tr>
                                <td><?php echo ++$no; ?></td>
                                <td><?php echo $row->tahun; ?></td>
                                <td><?php echo $row->kode; ?></td>
                                <td><?php if ($row->active == 0) {
                                            echo '<button type="button" class="btn btn-danger"></button>';
                                        } else {
                                            echo '<button type="button" class="btn btn-success"></button>';
                                        }
                                        ?></td>
                                <td>
                                    <a href="<?php echo base_url('kegiatan/view_sekolah/' . $row->id_periode); ?>" id="id_periode" name="id_periode"><button class="btn btn-primary" data-toggle="tooltip" title="Lihat Sekolah"><i class="fa fa-fw fa-graduation-cap"></i> Lihat</button></a>
                                </td>
                            </tr>
                            <?php // endif; 
                                ?>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- <div class="container-fluid">
            <br>
            <div class="anj box-header">
                <h3 class="box-title">Grafik Nilai Kegiatan All Siswa</h3>
            </div>
            <canvas id="myChart" width="1000" height="280"></canvas>
        </div> -->
    </div>
</section>
<!--Load chart js-->
<script type="text/javascript" src="<?php echo base_url('assets/Chart.min.js');
                                    ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/Chart.js');
                                    ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/samples/utils.js');
                                    ?>"></script>
<!-- <script>
    var lineChartData = {
        labels: <?php //echo json_encode($tgl_kegiatan); 
                ?>,
        datasets: [
            
            {
                type: 'bar',
                fillColor: "rgba(60,141,188,0.9)",
                strokeColor: "rgba(60,141,188,0.8)",
                pointColor: "#3b8bba",
                pointStrokeColor: "#fff",
                pointHighlightFill: "#fff",
                pointHighlightStroke: "rgba(152,235,239,1)",
                data: <?php //echo json_encode($nilai); 
                        ?>
            }

        ]

    }

    var myLine = new Chart(document.getElementById("canvas").getContext("2d"));
</script> -->
<!-- <script>
    var ctx = document.getElementById("myChart").getContext('2d');
    var color = Chart.helpers.color;
    var myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php //echo json_encode($tgl_kegiatan); 
                    ?>,
            datasets: [{
                label: 'Total Nilai ',
                data: <?php //echo json_encode($ttl_nilai); 
                        ?>,
                backgroundColor: color(window.chartColors.blue).alpha(0.5).rgbString(),
                borderColor: window.chartColors.blue,
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }
    });
</script> -->
<script type="text/javascript">
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>