<style>
    div#example1_filter {
        float: right;
    }
</style>
<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Data Peserta</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <div style="margin-bottom: 20px;">
                <!-- <a href="<? // echo base_url('sekolah/add'); 
                                ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Tambah</button></a> -->
            </div>
            <?php if (validation_errors()) : ?>
                <div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
            <?php endif; ?>
            <?php if ($message = $this->session->flashdata('message')) : ?>
                <div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
            <?php endif; ?>
            <div class="table-responsive">

                <!-- <h1 align="center">
                    Cara Menampilkan Data di Tabel <br> berdasarkan Select Option <br> menggunakan jQuery Ajax <br>~ Co-Paz ~
                </h1>
                <hr> -->
                <label>Periode: </label>
                <select name="id_periode" onchange="cek_data()">
                    <option value="">- Pilih Kota -</option>
                    <?php foreach ($periode->result() as $baris) : ?>
                        <option value="<?php echo $baris->id; ?>"><?php echo $baris->tahun; ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Guru: </label>
                <select name="id_guru" onchange="cek_data()">
                    <option value="">- Pilih Guru -</option>
                    <?php foreach ($periode->result() as $baris) : ?>
                        <option value="<?php echo $baris->id; ?>"><?php echo $baris->tahun; ?></option>
                    <?php endforeach; ?>
                </select>

                <br><br>

                <div class="loading"></div>
                <div class="tampilkan_data"></div>

                <script type="text/javascript">
                    function cek_data() {
                        sel_kota = $('[name="id_periode"]');
                        $.ajax({
                            type: 'POST',
                            data: "cari=" + 1 + "&id_periode=" + sel_kota.val(),
                            url: 'spirit/view_data',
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
            </div>
        </div>
    </div>
</section>