<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Ijin Yuk</h3>
            <?php
            date_default_timezone_set("Asia/Jakarta");
            echo "<h4>Sekarang jam " . date("<b>h:i:sa</b></h4>");
            ?>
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
            <div style="margin-bottom: 20px;">
                <?php
                $rows = $this->db->query("SELECT * FROM users where username='" . $this->session->username . "'")->row_array();
                ?>
                <form action="" method="POST" enctype="multipart/form-data">
                    <!-- <?php echo form_hidden('idusers', $user->id); ?> -->

                    <div class="col-md-12 form-group">
                        <label for="status">Izin</label>
                        <select name="status" id="status" class="form-control">
                            <option disabled selected>Pilih Izin</option>
                            <option value="3">Sakit</option>
                            <option value="4">Izin</option>
                        </select>
                    </div>
                    <!--Tgl Masuk-->
                    <div class="col-md-6 form-group">
                        <label for="tgl_mulai">Tanggal Mulai</label>
                        <input id="tgl_mulai" type="date" name="tgl_mulai" class="form-control" placeholder="Tanggal Mulai">
                    </div>
                    <!--Tgl Keluar-->
                    <div class="col-md-6 form-group">
                        <label for="tgl_akhir">Tanggal Akhir</label>
                        <input id="tgl_akhir" type="date" name="tgl_akhir" class="form-control" placeholder="Tanggal Akhir">
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="image">Pilih file</label>
                        <input type="file" name="image" id="image" placeholder="Cari file" class="form-control">
                    </div>
                    <div class="col-md-12 form-group">
                        <small class="text-muted">NB : Harus meng-upload file dulu!!</small>
                    </div>

                    <div class="col-md-12 form-group">
                        <input id="id_siswa" type="hidden" readonly name="id_siswa" value="<?php echo $users['id']; ?>" class="form-control" placeholder="id_siswa">
                    </div>
                    <div class="col-md-12 form-group">
                        <input style="font-size:24px" id="tgl" type="hidden" name="tgl" value="<?php echo date('d F Y'); ?>" class="form-control" placeholder="jam masuk">
                        <input id="id_sekolah" type="hidden" readonly name="id_sekolah" value="<?php echo $this->session->userdata('id_sekolah'); ?>" class="form-control" placeholder="id_sekolah">
                    </div>

                    <div class="" style="margin-bottom: 5px; text-align: left;">
                        <a href="<?php echo base_url('dashboard'); ?>" style="margin-top: 20px; margin-bottom: 20px;" class="btn btn-primary">Back</a>
                        <input type="submit" style="margin-top: 20px; margin-bottom: 20px; float:right;" name="submitsk" id="save" class="btn btn-primary" value="Simpan">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>