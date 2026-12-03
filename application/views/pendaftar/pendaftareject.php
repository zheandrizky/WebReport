<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Reject Pendaftar</h3>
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
                <form action="<?php echo base_url('pendaftar/actreject') ?>" method="post" enctype="multipart/form-data">
                    <!-- <? php // echo form_hidden('id', $sekolah->id); 
                            ?> -->
                    <?php foreach ($pendaftar as $p) : ?>
                        <!-- <div class="col-md-6 form-group">
                            <label for="sekolah">Nama Sekolah</label>

                            <input type="text" name="nama_sekolah" placeholder="Nama Sekolah" value="<? php // echo $p->nama_sekolah 
                                                                                                        ?>" class="form-control">
                        </div> -->
                        <div class="col-md-6 form-group">
                            <label for="sekolah">Email Sekolah</label>
                            <input type="text" name="email" placeholder="Email Sekolah" value="<?php echo $p->email ?>" class="form-control">
                        </div>
                    <?php endforeach ?>
                    <div class="col-md-6 form-group">
                        <label for="sekolah">Subject</label>
                        <input type="text" name="subject" placeholder="Subject" value="Pendaftaran OJT" class="form-control">
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="alamat">Message</label>
                        <textarea name="message" placeholder="Message" class="form-control"></textarea>
                    </div>
                    <div class="col-md-12 form-group">
                        <!-- <img id="uploadPreview" style="width: 150px; height: 150px;" src="<? php // echo base_url(); 
                                                                                                ?>uploads/sekolah/<? php // echo $sekolah->gambar_sekolah 
                                                                                                                    ?>"> -->
                        <!-- kenek -->
                        <!-- <img id="uploadPreview" style="width: 150px; height: 150px;" src="<? php // echo base_url(); 
                                                                                                ?>uploads/sekolah/<? php // echo $sekolah->gambar_sekolah 
                                                                                                                    ?>"> -->
                    </div>
                    <!-- <div class="col-md-12 form-group">
                        <label for="file">Gambar Sekolah</label>
                        <input id="uploadImage" type="file" name="file" placeholder="Gambar Sekolah" class="form-control" onchange="PreviewImage();">
                    </div> -->

                    <div align="center">
                        <input type="submit" style="margin-top: 20px; margin-bottom: 20px;" name="submit_email" class="btn btn-primary" value="Simpan">
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>