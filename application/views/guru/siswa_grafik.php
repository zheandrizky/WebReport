<style>
    div#example1_filter {
        float: right;
    }
</style>
<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Grafik Kegiatan Per Siswa</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <div style="margin-bottom: 20px;">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <form action="" method="post" id="form_user">
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">Nama Sekolah</small>
                                    <select name="id_sekolah" id="id_sekolah" class="form-control">
                                        <option value="">Daftar Sekolah</option>
                                        <?php
                                        foreach ($id_sekolah->result_array() as $row) {
                                            echo '<option name="' . $row["nama_sekolah"] . '" value="' . $row["id_sekolah"] . '">' . $row["nama_sekolah"] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Nama Siswa</small>
                                    <select name="id_siswa" id="id_siswa" class="id_siswa form-control">
                                        <option value="" disabled selected>Pilih Siswa</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Tanggal Awal</small>
                                    <input type="date" name="tgl_awal" id="tgl_awal" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Tanggal Akhir</small>
                                    <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control">
                                </div>
                                <div class="col-md-auto" align="center">
                                    <small class="text-muted"><br></small>
                                    <a id="submit" class="btn btn-primary" style="margin-top: 20px">Submit</a>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="panel-body">
                        <div id="chart_area" style="width: 1000px; height: 620px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- </body>

</html> -->

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {
        'packages': ['corechart', 'area']
    });
    google.charts.setOnLoadCallback();

    function load_monthwise_data(id_siswa, tgl_awal, tgl_akhir, value, title) {
        var temp_title = title + ' ' + value.text();
        $.ajax({
            url: "<?php echo base_url('grafik/fetch_data_siswa'); ?>",
            method: "POST",
            data: {
                id_siswa: id_siswa,
                tgl_awal: tgl_awal,
                tgl_akhir: tgl_akhir
            },
            dataType: "JSON",
            success: function(data) {
                drawMonthwiseChart(data, temp_title);
            }
        })
    }

    function drawMonthwiseChart(chart_data, chart_main_title) {
        var jsonData = chart_data;
        var data = new google.visualization.DataTable();
        data.addColumn('string', 'Tgl Kegiatan');
        data.addColumn('number', 'Nilai');

        $.each(jsonData, function(i, jsonData) {
            var label = 1;
            // rowCount = jsonData.id_sekolah.length - 1;
            // for (var i = 1; i < jsonData.id_sekolah.length; i++) {
            //     sumVal = label + parseInt(jsonData.nilai[i]);
            // }(jsonData.nilai + jsonData.nilai) / (label += jsonData.id_sekolah - 1);
            // hasil = parseInt(sumVal / rowCount);
            var tgl_kegiatan = jsonData.tgl_kegiatan;
            var nilai = jsonData.nilai;
            data.addRows([
                [tgl_kegiatan, nilai]
            ]);
        });

        var options = {
            title: chart_main_title,
            hAxis: {
                title: "Tgl"
            },
            vAxis: {
                title: 'Nilai'
            },
            chartArea: {
                width: '80%',
                height: '85%'
            }
        }

        var chart = new google.visualization.AreaChart(document.getElementById('chart_area'));

        chart.draw(data, options);
    }
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#id_sekolah').change(function() {
            var id = $(this).val();
            $.ajax({
                url: "<?php echo base_url('grafik/ambil_siswa'); ?>",
                method: "POST",
                data: {
                    id: id
                },
                async: false,
                dataType: 'json',
                success: function(data) {
                    var html = '<option value="" disabled selected>Pilih Siswa</option>';
                    var i;
                    for (i = 0; i < data.length; i++) {
                        html += '<option value="' + data[i].id_siswa + '">' + data[i].nama_lengkap + '</option>';
                    }
                    $('.id_siswa').html(html);

                }
            });
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#submit').click(function() {
            var value = $("#id_siswa option:selected");
            var id_siswa = $('#id_siswa').val();
            var tgl_awal = $('#tgl_awal').val();
            var tgl_akhir = $('#tgl_akhir').val();
            if (id_siswa != '') {
                load_monthwise_data(id_siswa, tgl_awal, tgl_akhir, value, 'Nilai Kegiatan Per Siswa : ');
            }
        });
    });
</script>

<!-- <script>
    $(document).ready(function() {
        $('#id_sekolah').change(function() {
            var id_sekolah = $(this).val();
            if (id_sekolah != '') {
                // load_monthwise_data(id_sekolah, 'Nilai Kegiatan Per Id Sekolah : ');
                $.ajax({
                    url: "<?php echo base_url('grafik/get_siswa'); ?>",
                    method: "POST",
                    data: {
                        id_siswa: id_siswa
                    },
                    async: false,
                    dataType: 'json',
                    success: function(data) {
                        var html = '';
                        var i;
                        for (i = 0; i < data.length; i++) {
                            html += '<option value="' + data[i].id_siswa + '">' + data[i].nama_lengkap + '</option>';
                        }
                        $('#id_siswa').html(html);

                    }
                });
            }
        });
    });
</script> -->