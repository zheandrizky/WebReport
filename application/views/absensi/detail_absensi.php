<style>
    div#example1_filter {
        float: right;
    }
</style>
<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Detail Absensi
                <?php foreach ($nama as $x) : ?>
                    <b>
                        <?php echo $x->nama_lengkap ?>
                    </b>
                <?php endforeach; ?>
            </h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                    <i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            <div style="margin-bottom: 20px;">

                <?php
                foreach ($join as $x) :
                ?>
                    <a href="<?php echo base_url('absensi/export/') . $x->id_siswa;
                                ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-download"></i>&nbsp;&nbsp;Export Excel</button></a>
                <?php endforeach;
                ?>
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
                            <th>Tanggal</th>
                            <th>Status</th>
                            <!-- <th>Action</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($detail as $row) : ?>
                            <tr>
                                <td><?php echo $no++; ?></td>

                                <td>
                                    <?php echo $row->tgl; ?>

                                </td>
                                <td><?php if ($row->status == 1) {
                                        echo '<button style="float:center" type="button" class="btn btn-success">MASUK</button>';
                                    } else if ($row->status == 3) {
                                        echo '<button style="float:center" type="button" class="btn bg-blue">SAKIT</button>';
                                    } else if ($row->status == 4) {
                                        echo '<button type="button" class="btn bg-blue">IZIN</button>';
                                    } else {
                                        echo '<button type="button" class="btn btn-danger">BOLOS</button>';
                                    }
                                    ?></td>
                                <!-- <td>
                                    <a href="<?php echo base_url('absensi/edit/' . $row->id); ?>"><button class="btn btn-warning"><i class="fa fa-pencil"></i></button></a>

                                    <a href="<?php echo base_url('absensi/delete/' . $row->id); ?>"><button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
                                </td> -->
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js" integrity="sha256-gJWdmuCRBovJMD9D/TVdo4TIK8u5Sti11764sZT1DhI=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.2.4/jspdf.plugin.autotable.js" integrity="sha256-2R/rXqlBOnWwyQU2exkY0idF1T+UEyM6sEogxFUCKEk=" crossorigin="anonymous"></script>
<!-- <script src="<?php echo base_url(); ?>assets/jspdf.min.js"></script>
<script src="<?php echo base_url();
                ?>assets/jspdf.plugin.autotable.js"></script> -->
<script type="text/javascript">
    function demoFromHTML() {
        var doc = new jsPDF('p', 'pt', 'a4', true);
        // source can be HTML-formatted string, or a reference
        // to an actual DOM element from which the text will be scraped.
        source = $('#example1')[0];
        tes = $('#tes')[0];
        var y = $('#act').hide();
        var v = $('#nilai').show();

        // doc.autoTable({
        // 	html: '#my-table'
        // });
        <?php foreach ($nama as $x) : ?>
            doc.text(40, 33, 'Nilai Kegiatan Siswa | <?php echo $x->nama_lengkap; ?>');
        <?php endforeach; ?>
        doc.autoTable({
            html: source,
            head: [
                ['No', 'Tgl', 'Status']
            ],
            styles: {
                halign: 'center'
            },
            theme: 'grid',
            body: y
        });
        location.reload(true);
        doc.save('Test.pdf');
    }
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>