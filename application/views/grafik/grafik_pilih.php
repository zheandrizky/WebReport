<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">#</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fa fa-minus"></i>
                </button>
            </div>
            <div class="box-body">
                <div class="panel-heading">
                    <div class="row">
                        <form method="post" class="form-user">
                            <div class="col-md-6 form-group">
                                <label for="id_periode">Pilih Periode</label>
                                <select name="id_periode" id="periode" class="form-control" onchange="cek_data()">
                                    <option disabled selected>Pilih Periode</option>
                                    <?php foreach ($periode as $row) : ?>
                                        <option value="<?php echo $row->id; ?>"><?php echo $row->tahun; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="guru">Nama Guru</label>
                                <select class="form-control" id="users" name="users" disabled>
                                    <option>No Selected</option>
                                </select>
                            </div>

                            <!-- <div class="col-md-4 form-group">
                                <label>Nama Siswa</label>
                                <select class="form-control" id="siswa" name="siswa"  required>
                                    <option>No Selected</option>
                                </select>
                            </div> -->

                            <!-- <div class="jumlahsiswa bg-success col-md-9" style="margin-left: 20px;margin-top: 10px">
                            </div> -->

                            <!-- <div class="col-md-3 form-group">
                                <label>Nama Siswa</label>
                                <select class="form-control" id="users" name="users" required>
                                    <option>No Selected</option>
                                </select>
                            </div> -->
                        </form>
                    </div>
                    <?php //foreach ($periode as $key) :
                    ?>
                    <!-- <a href="<?php //echo  base_url('sekolah/save_product') 
                                    ?>" class="siswa btn btn-primary">Lihat Siswa</a> -->
                    <?php //endforeach 
                    ?>
                </div>
            </div>
        </div>
</section>
<div class="loading"></div>
<div class="tampilkan_data"></div>
<script type="text/javascript" src="<?php echo base_url() . 'oneschool/js/jquery-3.3.1.js' ?>"></script>
<script type="text/javascript" src="<?php echo base_url() . 'oneschool/js/bootstrap.js' ?>"></script>
<!-- <script type="text/javascript" src="<?php //echo base_url().'oneschool/js/jquery.min.js'
                                            ?>"></script> -->
<script type="text/javascript">
    $(document).ready(function() {

        $('#periode').change(function() {
            var id = $(this).val();
            $.ajax({
                url: "<?php echo site_url('sekolah/get_sub'); ?>",
                method: "POST",
                data: {
                    id: id
                },
                async: true,
                dataType: 'json',
                success: function(data) {

                    var html = '';
                    var i;
                    for (i = 0; i < data.length; i++) {
                        html += '<option value=' + data[i].id_periode + '>' + data[i].nama_lengkap + '</option>';
                    }
                    $('#users').html(html);

                }
            });
            return false;
        });

    });
</script>
<!-- <script type="text/javascript">
        $(document).ready(function(){

            $('#periode').change(function(){ 
                var id=$(this).val();
                $.ajax({
                    url : "<?php //echo site_url('sekolah/get_sub2');
                            ?>",
                    method : "POST",
                    data : {id: id},
                    async : true,
                    dataType : 'json',
                    success: function(data){

                        var html = '';
                        var i;
                        for(i=0; i<data.length; i++){
                            html += '<option value='+data[i].users+'>'+data[i].nama_lengkap+'</option>';
                        }
                        $('#siswa').html(html);

                    }
                });
                return false;
            }); 

        });
    </script> -->
<script type="text/javascript">
    function cek_data() {
        sel_kota = $('[name="id_periode"]');
        $.ajax({
            type: 'POST',
            data: "cari=" + 1 + "&id_periode=" + sel_kota.val(),
            url: "<?php echo site_url('sekolah/view_data'); ?>",
            cache: false,
            beforeSend: function() {
                sel_kota.attr('disabled', true);
                $('.loading').html('Loading...');
            },
            success: function(data) {
                sel_kota.attr('disabled', false);
                $('.loading').html('');
                $('.tampilkan_data').html(data);
            }
        });
        return false;
    }
</script>