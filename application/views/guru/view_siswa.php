<style>
    div#example1_filter {
        float: right;
    }

    th {
        text-align: center;
    }

    td {
        text-align: center;
    }
</style>
<?php //foreach ($sekolah as $sekolah) {
//$tgl_kegiatan[] = $sekolah->tgl_kegiatan;
//$nilai[] = (float) $sekolah->nilai;
//} 
?>
<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Data Siswa
                <?php //foreach ($nama as $x) : 
                ?>
                <b>
                    <?php // echo $x->nama_lengkap 
                    ?>
                </b>
                <?php //endforeach; 
                ?>
            </h3>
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
                            <th width="5%">No</th>
                            <th>Nama Lengkap</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Periode</th>
                            <?php
                            if ($this->session->userdata('level') == 'sekolah') : ?>
                                <th>Action</th>
                            <?php endif ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($tbJoin as $row) : ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->nama_lengkap; ?></td>
                                <td><?php echo $row->nama_kelas; ?></td>
                                <td><?php echo $row->detail; ?></td>
                                <td><?php echo $row->tahun; ?></td>
                                <td>
                                    <?php if ($this->session->userdata('level') == 'sekolah') : ?>
                                        <a href="<?php echo base_url('siswa/edit/' . $row->id);
                                                    ?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>

                                        <a href="<?php echo base_url('siswa/delete/' . $row->id);
                                                    ?>"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>