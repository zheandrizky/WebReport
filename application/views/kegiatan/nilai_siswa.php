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
            <h3 class="box-title">Kegiatan per - Siswa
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
                            <th>Jurusan</th>
                            <th width="10%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($siswa as $row) : ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->nama_lengkap; ?></td>
                                <td><?php echo $row->detail; ?></td>
                                <td>
                                    <!-- <a href="<?php echo base_url('kegiatan/detail_kegiatan/' . $row->id_siswa . '/' . $row->id_periode); ?>" id="id_siswa" name="id_siswa"><button class="btn btn-primary" data-toggle="tooltip" title="Lihat Nilai Siswa"><i class="fa fa-fw fa-star"></i></button></a> -->
                                    <a href="<?php echo base_url('category/pilih_category/' . $row->id_siswa . '/' . $row->id_periode); ?>" id="id_siswa" name="id_siswa"><button class="btn btn-primary" data-toggle="tooltip" title="Lihat Nilai Siswa"><i class="fa fa-fw fa-star"></i></button></a>
                                </td>
                            <?php endforeach; ?>
                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>