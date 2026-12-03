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
                        <!-- <?php
                        foreach($year_list->result_array() as $row)
                        {
                            echo '<option value="'.$row["id_sekolah"].'">'.$row["nama_sekolah"].'</option>';
                        }
                        ?> -->
                        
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

                        <div class="jumlahsiswa bg-success col-md-9" style="margin-left: 20px;margin-top: 10px">
                        
                        </div>
                        
                        <div class="col-md-9" style="margin-top: 10px;">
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
        url:"<?php echo base_url(); ?>grafik/fetch_data",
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

    var data1 = new google.visualization.DataTable();
    data1.addColumn('string', 'Tanggal');
    data1.addColumn('number', 'Belum Absen');

    $.each(jsonData, function(i, jsonData){
        var tgl = jsonData.tgl;
        var siswa = parseFloat($.trim(jsonData.siswa - jsonData.status));
        data1.addRows([[tgl, siswa]]);
    });

    var options = {
        title:chart_main_title,
        hAxis: {
            title: "Tanggal"
        },
        vAxis: {
            title: 'Total Kehadiran'
        },
        chartArea:{width:'80%',height:'85%'}
    }

    var chart = new google.visualization.AreaChart(document.getElementById('chart_area'));

    var JoinedData = google.visualization.data.join(data,data1, 'full',
        [[0, 0]],
        [1], [1]
    );

    chart.draw(JoinedData, options);
    
}

</script>

<script>

    $(document).ready(function(){
        $('.kirim').click(function(){
            var data_form = $('.form-user').serialize();
            // var id_sekolah = $('#id_sekolah').val();
            // var tgl_awal = $('#tgl_awal').val();
            // var tgl_akhir = $('#tgl_akhir').val();
            if(id_sekolah != '')
            {
                load_monthwise_data(data_form, 'Data Grafik Absensi');
                
            }
        });
    });

    $(function(){

    $.ajaxSetup({
    type:"POST",
    url: "<?php echo base_url('grafik/ambil_data') ?>",
    cache: false,
    });

    $("#id_periode").change(function(){

    var value=$(this).val();
    if(value>0){
    $.ajax({
    data:{modul:'id_sekolah',id:value},
    success: function(respond){
    $("#id_sekolah").html(respond);
    }
    })
    }

    });


    $("#id_sekolah").change(function(){
    var value=$(this).val();
    var value1=$('#id_periode').val();
    $.ajax({
    data:{modul:'id_jumlah',id:value, id_periode:value1},
    success: function(respond){
    $(".jumlahsiswa").html(respond);
    }
    })
    })

    })

// $(document).ready(function(){
//         $('#id_periode').change(function(){
//             var id_periode=$(this).val();
//             $.ajax({
//                 url : "<?php echo base_url();?>grafik/sekolah_periode",
//                 method : "POST",
//                 data : {id_periode: id_periode},
//                 async : false,
//                 dataType : 'json',
//                 success: function(data){
//                     var html = '';
//                     var i;
//                     for(i=0; i<data.length; i++){
//                         html += '<option selected value="' + data[i].id_sekolah + '" name="id_sekolah" id="id_sekolah" >' + data[i].nama_sekolah + '</option>';
//                     }
//                     $('#id_sekolah').html(html);
                     
//                 }
//             });
//         });
        
//     });

// $(document).ready(function(){
//         $('#id_sekolah').change(function(){
//             var id_sekolah=$($this).val();
//             var id_periode=$('#id_periode').val();
//             $.ajax({
//                 url : "<?php echo base_url();?>grafik/jumlahsiswa",
//                 method : "POST",
//                 data : {id_sekolah: id_sekolah, id_periode: id_periode},
//                 async : false,
//                 dataType : 'json',
//                 success: function(data){
//                     var html = '';
//                     var i;
//                     for(i=0; i<data.length; i++){
//                         html += '<h4> Jumlah Siswa Ada '+data[i].jumlahsiswa+'</h4><input type="hidden" name="jumlahsiswa" id="jumlahsiswa" value="'+data[i].jumlahsiswa+'">';
//                     }
//                     $('.jumlahsiswa').html(html);
                     
//                 }
//             });
//         });
//     });

</script>
