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
// $nilai[] = (float) $sekolah->nilai;
//} 
?>
<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">
                <h3 class="box-title">Nilai Rata-rata Kegiatan
                    <?php foreach ($nama as $x) :
                        ?>
                        <b>
                            <?php echo $x->nama_sekolah
                                ?>
                        </b>
                    <?php endforeach;
                    ?>
                </h3>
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
                    <a href="<?php echo base_url('kegiatan/export/') . $x->id_sekolah . '/' . $x->id_periode;
                                    ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-download"></i>&nbsp;&nbsp;Export Excel</button></a>
                <?php endforeach;
                ?>
                <button class="btn btn-primary" onclick="javascript:demoFromHTML();"><i class="fa fa-download"></i>&nbsp;&nbsp;Export PDF</button>
            </div>
            <?php if (validation_errors()) : ?>
                <div class="alert alert-danger" role="alert"><?php echo validation_errors('<p>', '</p>'); ?></div>
            <?php endif; ?>
            <?php if ($message = $this->session->flashdata('message')) : ?>
                <div class="alert alert-success" role="alert"><?php echo $message['message']; ?></div>
            <?php endif; ?>
            <div id="kelas" class="table-responsive">
                <table id="example1" class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="10%">No</th>
                            <th>Tgl Kegiatan</th>
                            <th>Nilai Rata-rata</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($kegiatan as $row) : ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->tgl_kegiatan; ?></td>
                                <td><?php echo $row->nilai; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<!-- <script src="<?php //echo base_url(); 
                    ?>assets/jspdf.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"></script>
<script src="<?php echo base_url();
                ?>assets/jspdf.plugin.autotable.js"></script>
<script type="text/javascript">
    function demoFromHTML() {
        var doc = new jsPDF('p', 'pt', 'a4', true);
        // source can be HTML-formatted string, or a reference
        // to an actual DOM element from which the text will be scraped.
        source = $('#example1')[0];
        tes = $('#tes')[0];
        // var x = document.getElementById("act");

        // doc.autoTable({
        // 	html: '#my-table'
        // });
        <?php foreach ($join as $x) : ?>
            doc.text(40, 33, 'Nilai Rata-rata Kegiatan | <?php echo $x->nama_sekolah; ?> | Periode <?php echo $x->tahun; ?>');
        <?php endforeach; ?>
        doc.autoTable({
            html: source,
            styles: {
                halign: 'center'
            },
            theme: 'grid'
        });
        location.reload(true);
        doc.save('Test.pdf');
    }
</script>