<section class="content container-fluid">
<div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Grafik Absensi</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <div class="panel-heading">
                <div class="row">

                <form method="post" class="form-user">
                    
                <div class="col-md-3">
                        <label>Periode</label>
                        <select name="id_periode" id="id_periode" class="form-control">
                            <option value="">Select Periode</option>
                        <?php
                        foreach($year_list->result_array() as $row)
                        {
                            echo '<option value="'.$row["id_periode"].'">'.$row["tahun"].'</option>';
                        }
                        ?>

                        </select>
                        </div>

                        <div class="col-md-3">
                        <label>Sekolah</label>
                        <select name="id_sekolah" id="id_sekolah" class="form-control">
                            <option value="">Select Sekolah</option>

                        </select>
                        </div>

                        <div class="col-md-3">
                                    <label>Nama Siswa</label>
                                    <select name="id_siswa" id="id_siswa" class="id_siswa form-control">
                                        <option value="" disabled selected>-PILIH-</option>
                                </select>
                        </div>

                        <div class="col-md-3">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tgl_awal" id="tgl_awal" class="form-control">
                        </div>

                        <div class="col-md-3">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control">
                        </div>

                        
                        
                        <div class="col-md-9" style="margin-top: 25px;">
                        <a class="kirim" style="text-decoration: none;text-align: center;width: 50px;display: block;background-color: blue;padding: 5px;border-radius: 3px;color: white;cursor: pointer">Lihat</a>
                        </div>

                </form>

                    
                </div>
            </div>
            <div class="panel-body">
                <div id="chart_area" style="width: 720px; height: 480px;"></div>
            </div>
        </div>
  


 
</section>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
 <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">

google.charts.load('current', {packages:['corechart', 'area']});
google.charts.setOnLoadCallback();

function load_monthwise_data(data_form, title)
{
    var temp_title = title  ;
    $.ajax({
        url:"<?php echo base_url(); ?>grafik/fetch_data_siswa_absensi",
        type:"POST",
        data: data_form,
        // {
        //     id_sekolah:id_sekolah,
        //     tgl_awal: tgl_awal,
        //     tgl_akhir: tgl_akhir
        // },
        dataType:"JSON",
        success:function(data)
        {
            drawMonthwiseChart(data, temp_title);
        }
    })
}

function drawMonthwiseChart(chart_data, chart_main_title)
{
    var jsonData = chart_data;
    var data = new google.visualization.DataTable();
    data.addColumn('string', 'Tanggal');
    data.addColumn('number', 'Total Kehadiran');

    $.each(jsonData, function(i, jsonData){
        var tgl = jsonData.tgl;
        var status = parseFloat($.trim(jsonData.status));
        data.addRows([[tgl, status]]);
    });

    var options = {
        title:chart_main_title,
        hAxis: {
            title: "Tanggal"
        },
        vAxis: {
            title: 'Total Kehadiran'
        },
        chartArea:{width:'50%',height:'55%'}
    }

    var chart = new google.visualization.AreaChart(document.getElementById('chart_area'));

    chart.draw(data, options);
    
}

</script>

<script>

$(document).ready(function(){
    $('.kirim').click(function(){
        var data_form = $('.form-user').serialize();
        // var id_sekolah = $('#id_sekolah').val();
        // var tgl_awal = $('#tgl_awal').val();
        // var tgl_akhir = $('#tgl_akhir').val();
        if(id_siswa != '')
        {
            load_monthwise_data(data_form, 'Data Grafik Absensi');
            
        }
    });
});

$(document).ready(function(){
        $('#id_periode').change(function(){
            var id_periode=$(this).val();
            $.ajax({
                url : "<?php echo base_url();?>grafik/sekolah_periode",
                method : "POST",
                data : {id_periode: id_periode},
                async : false,
                dataType : 'json',
                success: function(data){
                    var html = '<option value="" disabled selected>-PILIH-</option>';
                    var i;
                    for(i=0; i<data.length; i++){
                        html += '<option value="' + data[i].id_sekolah + '">' + data[i].nama_sekolah + '</option>';
                    }
                    $('#id_sekolah').html(html);
                     
                }
            });
        });
    });

$(document).ready(function(){
        $('#id_sekolah').change(function(){
            var id_sekolah=$(this).val();
            var id_periode=$('#id_periode').val();
            $.ajax({
                url : "<?php echo base_url();?>grafik/get_siswa_absensi",
                method : "POST",
                data : {id_sekolah: id_sekolah, 
                        id_periode: id_periode},
                async : false,
                dataType : 'json',
                success: function(data){
                    var html = '<option value="" disabled selected>-PILIH-</option>';
                    var i;
                    for(i=0; i<data.length; i++){
                        html += '<option value="' + data[i].id_siswa + '">' + data[i].nama_lengkap + '</option>';
                    }
                    $('#id_siswa').html(html);
                     
                }
            });
        });
    });

</script>

