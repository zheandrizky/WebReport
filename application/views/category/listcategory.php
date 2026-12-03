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
                            <th>Nama Category</th>
                            <th>Rata Rata</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0; ?>
                        <!-- <?php //foreach ($category as $now) : 
                                ?> -->
                        <!-- <tr> -->



                        <!-- <td>
                                        <a href="<?php //echo base_url('category/detail/'. $now->id.'/'.$now->id_category); 
                                                    ?>"><button class="btn btn-info"><i class="fa fa-eye"></i></button></a>
                                    </td> -->
                        <!-- </tr> -->
                        <!-- <?php //endforeach 
                                ?> -->
                        <?php foreach ($snow as $row) : ?>
                            <tr>

                                <td><?php echo ++$no; ?></td>
                                <td><?php echo $row->nama_category; ?></td>
                                <td>
                                    <p><b><?php echo $row->rata_rata; ?></b></p>
                                </td>
                                <td>
                                    <a href="<?php echo base_url('category/detail/' . $row->id . '/' . $row->id_siswa); ?>"><button class="btn btn-info" title="More" data-toggle="tooltip"><i class="fa fa-eye"></i></button></a>
                                    <a href="<?php echo base_url('category/update/' . $row->id . '/' . $row->id_siswa); ?>"><button class="btn btn-warning" title="Update To DB" data-toggle="tooltip"><i class="fa fa-sync"></i></button></a>
                                </td>
                            <?php endforeach; ?>
                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>