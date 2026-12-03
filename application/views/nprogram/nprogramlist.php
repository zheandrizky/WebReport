<style>
    div#example1_filter {
        float: right;
    }
</style>
<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Daftar Program</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <div style="margin-bottom: 20px;">
                <!-- <a href="<?php echo base_url('program/add'); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-user"></i>&nbsp;&nbsp;Tambah</button></a> -->
                <!-- <a href="<?php echo base_url() . "uploads/program.csv"; ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-upload"></i>&nbsp;&nbsp;Download Format</button></a> -->
                <!-- <button type="button" data-toggle="modal" data-target="#import" class="btn btn-box btn-primary"><i class="fa fa-download"></i>&nbsp;&nbsp;Import</button> -->
                <div class="modal fade" id="import">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title">Import Program</h4>
                            </div>
                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <div class="" style="margin-bottom: 5px;">
                                        <label for="file">Upload CSV</label>
                                        <input id="file" type="file" name="file" placeholder="FILE" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="submit" class="btn btn-primary btn-box" name="upload" value="upload">
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
                <!--  <a href="<?php echo base_url('users/useraddmulti'); ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-users"></i>&nbsp;&nbsp;Tambah Multiple</button></a> -->
            </div>
            <?php if (validation_errors()) : ?>
                <div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
            <?php endif; ?>
            <?php if ($message = $this->session->flashdata('message')) : ?>
                <div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
            <?php endif; ?>
            <div class="table-responsive">
                <table id="example1" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Posisi</th>
                            <th>Judul</th>
                            <th>Isi Program</th>
                            <th>Tanggal</th>
                            <th>Gambar</th>
                            <th width="20%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0;
                        foreach ($program as $row) : ?>
                            <tr>
                                <td><?php echo ++$no; ?></td>
                                <td><?php echo $row->judul; ?></td>
                                <td><?php echo $row->isi; ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row->date_create)); ?></td>
                                <td><img width="100px" src="<?php echo base_url(); ?>uploads/program/<?php echo $row->gambar_program ?>" alt=""></td>
                                <td>
                                    <a href="<?php echo base_url('nprogram/edit/' . $row->id); ?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>

                                    <!-- <a href="<?php echo base_url('program/delete/' . $row->id); ?>"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a> -->
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>