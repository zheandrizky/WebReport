<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Detail Kegiatan</h3>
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
            <div class="row">
                <form action="" method="post">
                    <?php echo form_hidden('id', $program->id);
                    //echo form_hidden('username', $kelas->username); 
                    ?>
                    <!-- <div class="col-md-6 form-group">
                        <label for="kegiatan">Kegiatan</label>
                        <input type="text" name="kegiatan" readonly placeholder="kegiatan" value="<?php echo $program->kegiatan; ?>" class="form-control">
                    </div> -->
                    <div class="col-md-6 form-group">
                        <label for="tgl_kegiatan">Tgl</label>
                        <input type="text" name="tgl_kegiatan" readonly placeholder="Tgl" value="<?php echo $program->tgl_kegiatan; ?>" class="form-control">
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="uraian">Uraian</label>
                        <input type="text" name="uraian" readonly placeholder="Uraian" value="<?php echo $program->uraian; ?>" class="form-control">
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="nilai">Nilai</label>
                        <input type="number" min="5" max="10" name="nilai" placeholder="Nilai" value="<?php echo $program->nilai; ?>" class="form-control">
                    </div>

                    <div class="col-md-12 form-group">
                        <small class="text-muted">NB : Isi nilai kegiatan dengan nilai 5, 6, 7, 8, 9, 10!!!</small>
                    </div>

                    <div align="center">
                        <input type="submit" name="update" id="update" style="margin-top: 20px; margin-bottom: 20px;" class="btn btn-primary" value="Update">
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>