<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Tambah Kategori Kegiatan</h3>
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
                    <form action="" method="post" enctype="multipart/form-data">
                        <?php echo form_hidden('username', $this->session->userdata('username')); ?>
                        <?php if ($this->session->userdata('level') == "administrator") : ?>
                            <div class="col-md-6 form-group">
                                <label for="sikap">Pilih Sikap</label>
                                <select name="id_sikap" id="sikap" class="form-control">
                                    <option disabled selected>Pilih Sikap</option>
                                    <?php foreach ($sikap as $key) : ?>
                                        <option value="<?php echo $key->id; ?>"><?php echo $key->sikap; ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        <?php endif ?>
                        <div align="center">
                            <div class="col-md-12 form-group">
                                <input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="submit" class="btn btn-primary" value="Simpan">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>