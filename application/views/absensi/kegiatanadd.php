<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Tambah Kegiatan Yuk!</h3>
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
                <form action="" method="POST" enctype="multipart/form-data">
                    <!-- <?php echo form_hidden('idusers', $user->id); ?> -->
                    <input id="id_siswa" type="hidden" readonly name="id_siswa" value="<?php echo $user['id']; ?>" class="form-control" placeholder="id_siswa">
                    <input id="id_periode" type="hidden" readonly name="id_periode" value="<?php echo $user['id_periode']; ?>" class="form-control" placeholder="id_periode">
                    <input id="id_sekolah" type="hidden" readonly name="id_sekolah" value="<?php echo $user['id_sekolah']; ?>" class="form-control" placeholder="id_sekolah">
                    <!-- <div class="col-md-12 form-group">
                        <label for="kegiatan">Kegiatan</label>
                        <input id="kegiatan" type="text" name="kegiatan" class="form-control" placeholder="kegiatan">
                    </div> -->
                    <div class="col-md-12 form-group">
                        <label for="">Pilih Kategori</label>
                        <select name="id_category" id="category" class="form-control">
                            <option disabled selected>Pilih Kategori</option>
                            <?php foreach ($category as $key) : ?>
                                <option value="<?php echo $key->id; ?>"><?php echo $key->nama_category; ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="tgl_kegiatan">Tanggal</label>
                        <input id="tgl_kegiatan" type="date" name="tgl_kegiatan" class="form-control" placeholder="Tanggal Kegiatan">
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="uraian">Uraian</label>
                        <textarea name="uraian" id="uraian" class="form-control" cols="3" rows="3"></textarea>
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="gambar_kegiatan">Gambar</label>
                        <input id="gambar_kegiatan" type="file" name="file" class="form-control" placeholder="Gambar">
                    </div>
                    <div class="col-md-12 form-group">
                        <small class="text-muted">NB : Harus terisi semua!!</small>
                    </div>
                    <div class="" style="margin-bottom: 5px; text-align: left;">
                        <a href="<?php echo base_url('dashboard'); ?>" style="margin-top: 20px; margin-bottom: 20px;" class="btn btn-primary">Back</a>
                        <input type="submit" style="margin-top: 20px; margin-bottom: 20px; float:right;" name="simpan" id="simpan" class="btn btn-primary" value="Simpan">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>