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
        <a style="float:right" href="<?php echo base_url('absensi/history'); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-user"></i>&nbsp;&nbsp;History</button></a>
	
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
                <div style="margin-bottom: 20px;">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <!-- <?php echo form_hidden('idusers', $user->id); ?> -->
                                <div class="col-md-12 form-group">
                                    <label for="id_siswa">Id Siswa</label>
                                    <input id="id_siswa" type="text" readonly name="id_siswa" value="<?php echo $user['id']; ?>" class="form-control" placeholder="id_siswa">
                                </div>
                                <div class="col-md-12 form-group">
                                    <label for="id_sekolah">Id Sekolah</label>
                                    <input id="id_sekolah" type="text" readonly name="id_sekolah" value="<?php echo $user['id_sekolah']; ?>" class="form-control" placeholder="id_sekolah">
                                </div>
                                <div class="col-md-12 form-group">
                                    <label for="kegiatan">Kegiatan</label>
                                    <input id="kegiatan" type="text" name="kegiatan" class="form-control" placeholder="kegiatan">
                                </div>
                                <!--Tgl Masuk-->
                                <div class="col-md-12 form-group">
                                    <label for="tgl_kegiatan">Tanggal</label>
                                    <input id="tgl_kegiatan" type="date" name="tgl_kegiatan" class="form-control" placeholder="Tanggal Kegiatan">
                                </div>
                                <div class="col-md-12 form-group">
                                    <label for="uraian">Uraian</label>
                                    <textarea name="uraian" id="uraian" class="form-control" cols="3" rows="3"></textarea>
                                </div>
                                <div class="col-md-12 form-group">
                                    <small class="text-muted">NB : Harus terisi semua!!</small>
                                </div>
                                <div class="" style="margin-bottom: 5px; text-align: center;">
                                    <input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="simpan" id="simpan" class="btn btn-primary" value="simpan">
                                </div>
                            </form>
                        </div>
            </div>
        </div>
    </div>
</section>