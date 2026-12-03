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
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Sekolah</th>
                            <th>Jurusan</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0;
                        foreach ($nama as $row) : ?>
                            <?php if ($row->level == "siswa") : ?>
                                <tr>
                                    <td><?php echo ++$no; ?></td>
                                    <td><?php echo $row->nis; ?></td>
                                    <td><?php echo $row->nama_lengkap; ?></td>
                                    <td><?php echo $row->nama_sekolah; ?></td>
                                    <td><?php echo '(' . $row->nama_jurusan . ') ' . $row->detail; ?></td>
                                    <td>
                                        <a href="<?php echo base_url('absensi/detail_absensi/' . $row->id); ?>" name="id"><button class="btn btn-sm btn-primary"><i class="fa fa-fw fa-calendar-check-o" aria-hidden="true"></i> Lihat</button></a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>

</section>