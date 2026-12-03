<style>
    div#example1_filter {
        float: right;
    }
</style>
<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Daftar Nilai</h3>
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
                                <th>NO</th>
                                <th>Sikap</th>
                                <th>Nilai</th>
                                <th width="20%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 0; ?>
                            <?php foreach ($nilai as $row) : ?>
                                <tr>
                                    <td><?php echo ++$no; ?></td>
                                    <td><?php echo $row->sikap; ?></td>
                                    <td><?php echo $row->nilai; ?></td>
                                    <td>
                                        <a href="<?php echo base_url('nilai/edit/' . $row->id); ?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                        <tbody>
                            <tr>
                                <td colspan="2">rata-rata</td>
                                <td><?php echo number_format($rata_sikap->rata, 2); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>