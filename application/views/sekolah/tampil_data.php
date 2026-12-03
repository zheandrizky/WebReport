<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">List Siswa</h3>
            <!-- <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fa fa-minus"></i></button>
            </div> -->
        </div>
        <div class="box-body">
            <div style="margin-bottom: 20px;">
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 0;
                        foreach ($v_data->result() as $row) : ?>
                            <tr>
                                <td><?php echo ++$no; ?></td>
                                <td><?php echo $row->nis; ?></td>
                                <td><?php echo $row->nama_lengkap; ?></td>
                                <td><?php echo $row->email; ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>