<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Edit Kategori</h3>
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
                    <?php echo form_hidden('id', $category->id); ?>
                    <div class="col-md-6 form-group">
                        <label for="sekolah">Nama Kategori</label>
                        <input type="text" name="nama_category" placeholder="Nama Kategori" value="<?php echo $category->nama_category; ?>" class="form-control">
                    </div>
                    <div class="col-md-12 form-group">
                        <!-- <img id="uploadPreview" style="width: 150px; height: 150px;" src="<?php echo base_url(); ?>uploads/sekolah/<?php echo $sekolah->gambar_sekolah ?>"> -->
                        <!-- <img id="uploadPreview" style="width: 150px; height: 150px;" src="<?php echo base_url(); ?>uploads/sekolah/<?php echo $sekolah->gambar_sekolah ?>"> -->
                    </div>
                    <!-- <?php if ($this->session->userdata('level') == "administrator") : ?>
                        <div class="col-md-6 form-group" style="margin-bottom: 5px;">
                            <label for="active">Pilih Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1" <?php if ($sekolah->status == '1') echo "selected"; ?>>Aktif</option>
                                <option value="0" <?php if ($sekolah->status == '0') echo "selected"; ?>>Non Aktif</option>
                            </select>
                        </div>
                    <?php endif; ?> -->
                    <!-- <div class="col-md-12 form-group">
                        <label for="file">Gambar Sekolah</label>
                        <input id="uploadImage" type="file" name="file" placeholder="Gambar Sekolah" class="form-control" onchange="PreviewImage();">
                    </div> -->

                    <div class="col-md-12 form-group">
                        <div align="center">
                            <input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="update" class="btn btn-primary" value="Simpan">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>