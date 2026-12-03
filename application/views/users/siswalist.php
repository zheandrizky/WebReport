<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Daftar Data Administrator</h3>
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
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Periode</th>
                            <th>Sekolah</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Tgl Masuk</th>
                            <th>Tgl Keluar</th>
                            <th>Nomor PKL</th>
                            <th>Active</th>
                            <th>Sertifikat</th>
                            <th width="20%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0;
                        foreach ($tbJoin as $row) : ?>
                            <?php if ($row->level == "siswa") : ?>
                                <tr>
                                    <td><?php echo ++$no; ?></td>
                                    <td><?php echo $row->nis; ?></td>
                                    <td><?php echo $row->nama_lengkap; ?></td>
                                    <td><?php echo $row->email; ?></td>

                                    <!-- foreach -->
                                    <td><?php echo $row->tahun; ?></td>
                                    <td><?php echo $row->nama_sekolah; ?></td>
                                    <td><?php echo $row->nama_kelas; ?></td>
                                    <td><?php echo $row->detail; ?></td>
                                    <!-- endforeach -->

                                    <td><?php echo $row->tgl_masuk; ?></td>
                                    <td><?php echo $row->tgl_keluar; ?></td>
                                    <td><?php echo $row->nomor_pkl; ?></td>
                                    <td>
                                        <?php if ($row->active == 0) {
                                            echo '<button type="button" class="btn btn-danger"></button>';
                                        } else {
                                            echo '<button type="button" class="btn btn-success"></button>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($this->session->userdata('level') != "siswa") : ?>
                                            <a href="<?php echo base_url('repairment/print_doc/' . $row->id); ?>"><button class="btn btn-info" title="Cetak Sertifikat" data-toggle="tooltip"><i class="fa fa-print"></i></button></a>
                                        <?php endif ?>
                                    </td>
                                    <td>
                                        <?php if ($this->session->userdata('level') != "siswa") : ?>
                                            <a href="<?php echo base_url('users/edit/' . $row->id); ?>"><button class="btn btn-warning" title="Edit User" data-toggle="tooltip"><i class="fa fa-pencil"></i></button></a>
                                            <a href="<?php echo base_url('nilai/start/' . $row->id); ?>"><button class="btn btn-warning" title="Edit Nilai" data-toggle="tooltip"><i class="fa fa-edit"></i></button></a>
                                            <a href="<?php echo base_url('users/delete/' . $row->id); ?>"><button class="btn btn-danger" title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button></a>
                                        <?php endif ?>
                                        <?php if ($this->session->userdata('level') == "siswa") : ?>
                                            <a href="<?php echo base_url('siswa/edit/' . $row->id); ?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>

                                            <a href="<?php echo base_url('siswa/delete/' . $row->id); ?>"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                                        <?php endif ?>

                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>