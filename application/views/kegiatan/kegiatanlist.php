<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Daftar Kegiatan</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <div style="margin-bottom: 20px;">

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
                            <th>No</th>
                            <th>Kegiatan</th>
                            <th>Tgl Kegiatan</th>
                            <th>Uraian</th>
                            <th>Gambar</th>
                            <th>Nilai</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0;
                        foreach ($kegiatan as $row) : ?>
                            <?php if ($row->id_siswa == $this->session->userdata('id')) : ?>
                                <tr>
                                    <td><?php echo ++$no; ?></td>
                                    <td><?php echo $row->kegiatan; ?></td>
                                    <td><?php echo $row->tgl_kegiatan; ?></td>
                                    <td><?php echo $row->uraian; ?></td>
                                    <td><img width="200px" src="<?php echo base_url() . '/uploads/sekolah/' . $row->gambar_kegiatan ?>" alt=""></td>
                                    <td><?php echo $row->nilai; ?></td>

                                </tr>
                            <?php endif; ?>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>