<style>
    div#example1_filter {
        float: right;
    }
</style>
<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Daftar Category</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table id="example1" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kegiatan</th>
                            <th>Nilai</th>
                            <th width="20%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0; ?>
                        <?php foreach ($join_category_kegiatan as $now) : ?>
                            <tr>
                                <td><?php echo ++$no; ?></td>
                                <td><?php echo $now->uraian; ?></td>
                                <td><?php echo $now->nilai; ?></td>
                                <td>
                                    <a href="<?php echo base_url('kegiatan/edit/' . $now->id); ?>"><button class="btn btn-warning" title="Edit" data-toggle="tooltip"><i class="fa fa-pencil"></i></button></a>

                                    <a href="<?php echo base_url('kegiatan/delete/' . $now->id); ?>"><button class="btn btn-danger" title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button></a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                        <!-- <tr>
                                <td colspan="2" style="text-align:center;">
                                    <b>Jumlah</b>
                                </td>

                                <td colspan="2" align="left" id="nilai"><b><?php echo $jumlah_kegiatan ?></b></td>
                            </tr> -->
                        <tr>
                            <td colspan="2" style="text-align:center;">
                                <b>Nilai Rata-rata</b>
                            </td>

                            <td align="left" id="nilai"><b><?php echo $detail; ?></b></td>
                            <!-- <?php foreach ($snow as $key) : ?>
                                <td><a href="<?php echo base_url('category/update/' . $key->id . '/' . $key->id_siswa); ?>"><button class="btn btn-warning" title="Update To DB" data-toggle="tooltip"><i class="fa fa-sync"></i></button></a></td>
                            <?php endforeach ?> -->
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>