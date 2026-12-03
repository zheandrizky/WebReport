<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Daftar Absensi</h3>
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
            <div class="table-responsive">
                <table id="example1" class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="15px">No</th>
                            <th>Periode</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0;
                        foreach ($join as $row) : ?>
                            <?php if ($row->level == "siswa") : ?>
                                <tr>
                                    <td><?php echo ++$no; ?></td>
                                    <td><?php echo $row->tahun; ?></td>
                                    <td>
                                        <a href="<?php echo base_url('absensi/detail_sekolah/' . $row->id_periode); ?>" name="id"><button class="btn btn-primary"><i class="fa fa-fw fa-graduation-cap"></i> Lihat</button></a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>

</section>