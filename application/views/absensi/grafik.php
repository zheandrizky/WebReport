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
<?php
$x = mysqli_connect("localhost", "root", "", "absensi");

foreach ($total as $total) {
        $tgl[] = $total->tgl;
        $ttl_hadir[] = (float) $total->status;
}

?>
<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Daftar Absensi</h3>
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
            <div class="table-responsive">
                <table id="example1" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Sekolah</th>
                            <th>Jurusan</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0;
                        foreach ($join as $row) : ?>
                            <?php if ($row->level == "siswa") : ?>
                                <tr>
                                    <td><?php echo ++$no; ?></td>
                                    <td><?php echo $row->nis; ?></td>
                                    <td><?php echo $row->nama_lengkap; ?></td>
                                    <td><?php echo $row->nama_sekolah; ?></td>
                                    <td><?php echo $row->detail; ?></td>
                                    <td>
                                        <a href="<?php echo base_url('absensi/detail_absensi/' . $row->id); ?>" name="id"><button class="btn btn-sm btn-primary">Lihat</button></a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="container-fluid">
            <br>
            <div class="anj box-header">
                <h3 class="box-title">Grafik Nilai Kegiatan Siswa</h3>
            </div>
            <canvas id="myChart" width="1000" height="280"></canvas>
        </div>
    </div>
</section>
<!--Load chart js-->
<script type="text/javascript" src="<?php echo base_url('assets/Chart.min.js');
                                    ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/Chart.js');
                                    ?>"></script>
<script type="text/javascript" src="<?php echo base_url('assets/samples/utils.js');
                                    ?>"></script>
 <script>
    var lineChartData = {
        labels: <?php echo json_encode($tgl); ?>,
        datasets: [

            {
                type: 'bar',
                fillColor: "rgba(60,141,188,0.9)",
                strokeColor: "rgba(60,141,188,0.8)",
                pointColor: "#3b8bba",
                pointStrokeColor: "#fff",
                pointHighlightFill: "#fff",
                pointHighlightStroke: "rgba(152,235,239,1)",
                data: <?php echo json_encode($ttl_hadir); ?>
            }

        ]

    }

    var myLine = new Chart(document.getElementById("canvas").getContext("2d"));
</script> -->
<script>
    var ctx = document.getElementById("myChart").getContext('2d');
    var color = Chart.helpers.color;
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($tgl); ?>,
            datasets: [{
                label: 'Total Kehadiran ',
                data: <?php echo json_encode($ttl_hadir); ?>,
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
    var colorNames = Object.keys(window.chartColors);
    document.getElementById('addDataset').addEventListener('click', function() {
        var colorName = colorNames[barChartData.datasets.length % colorNames.length];
        var dsColor = window.chartColors[colorName];
        var newDataset = {
            label: 'Dataset ' + (barChartData.datasets.length + 1),
            backgroundColor: color(dsColor).alpha(0.5).rgbString(),
            borderColor: dsColor,
            borderWidth: 1,
            data: []
        };

        for (var index = 0; index < barChartData.labels.length; ++index) {
            newDataset.data.push(randomScalingFactor());
        }

        barChartData.datasets.push(newDataset);
        window.myBar.update();
    });
</script>