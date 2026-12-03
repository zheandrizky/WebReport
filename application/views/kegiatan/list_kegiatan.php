<style>
    div#example1_filter {
        float: right;
    }

    #nilai {
        text-align: center;
    }
</style>

<section class="content container-fluid">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Detail Kegiatan
                <?php foreach ($nama as $x) : ?>
                    <b>
                        <?php if (($x->nama_lengkap) == "Administrator") {
                            echo " ";
                        } else {
                            echo "$x->nama_lengkap";
                        } ?>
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
                <?php if ($this->session->userdata('level') == 'administrator') : ?>
                    <?php
                    foreach ($join as $row) : ?>
                        <a href="<?php echo base_url('kegiatan/export_siswa/') . $row->id_siswa . '/' . $row->id_periode; ?>"><button type="button" class="btn btn-box btn-primary"><i class="fa fa-upload"></i>&nbsp;&nbsp;Export Excel</button></a>
                    <?php endforeach; ?>

                    <button id="pdf" class="btn btn-primary" onclick="javascript:demoFromHTML();"><i class="fa fa-upload"></i>Export PDF</button>
                <?php endif; ?>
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
                            <!-- <th>Kegiatan</th> -->
                            <th>Tgl Kegiatan</th>
                            <th>Uraian</th>
                            <th id="nilai">Nilai</th>
                            <th>Gambar Kegiatan</th>
                            <?php if ($this->session->userdata('level') == 'administrator') : ?>
                                <th id="act">Action</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($detail as $row) : ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <!-- <td><?php echo $row->nama_category; ?></td> -->
                                <td><?php echo $row->tgl_kegiatan; ?></td>
                                <td><?php echo $row->uraian; ?></td>
                                <td id="nilai"><?php echo $row->nilai; ?></td>
                                <td><img src="<?= base_url('uploads/sekolah/' . $row->gambar_kegiatan) ?>" alt=""></td>
                                <?php if ($this->session->userdata('level') == 'administrator') : ?>
                                    <td>
                                        <a href="<?php echo base_url('kegiatan/edit/' . $row->id); ?>"><button class="btn btn-warning" title="Edit" data-toggle="tooltip"><i class="fa fa-pencil"></i></button></a>

                                        <a href="<?php echo base_url('kegiatan/delete/' . $row->id); ?>"><button class="btn btn-danger" title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button></a>
                                    </td>
                                <?php endif; ?>

                                <?php if ($this->session->userdata('level') == 'guru') : ?>
                                    <td>
                                        <!-- <a href="<?php echo base_url('kegiatan/edit/' . $row->id); ?>"><button class="btn btn-warning" title="Edit" data-toggle="tooltip"><i class="fa fa-pencil"></i></button></a>

                                        <a href="<?php echo base_url('kegiatan/delete/' . $row->id); ?>"><button class="btn btn-danger" title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button></a> -->
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>

                        <td colspan="4" style="text-align:center;">
                            <!-- <b>Nilai Rata-rata</b> -->
                        </td>
                        <td style="display:none;"></td>
                        <td style="display:none;"></td>
                        <td style="display:none;"></td>
                        <td style="display:none;"></td>
                        <!-- <?php foreach ($rata_rata as $value) : ?>
                            <td id="nilai"><b><?php echo number_format($value->rata, 2); ?></b></td>
                        <?php endforeach; ?> -->

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<!-- <script src="<?php //echo base_url() . "assets/"; 
                    ?>jspdf.min.js"></script> -->
<!-- <script src="http://webreport.kreatifa.com/assets/jspdf.min.js"></script> -->
<!-- <script src="<?php //echo base_url();
                    ?>assets/jspdf.debug.js"></script> -->
<!-- <script src="<?php //echo base_url() . "assets/adminlte/"; 
                    ?>bower_components/jquery/dist/jquery.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"></script>
<script src="<?php echo base_url();
                ?>assets/jspdf.plugin.autotable.js"></script>
<script type="text/javascript">
    $('#pdf').click(function demoFromHTML() {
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
        <?php foreach ($join as $x) : ?>
            doc.text(40, 33, 'Nilai Kegiatan per - Siswa | <?php echo $x->nama_lengkap; ?> | Periode <?php echo $x->tahun; ?>');
        <?php endforeach; ?>
        doc.autoTable({
            html: source,
            head: [
                ['No', 'Kegiatan', 'Tgl Kegiatan', 'Uraian', 'Nilai']
            ],
            styles: {
                halign: 'center'
            },
            theme: 'grid',
            body: y
        });
        location.reload(true);
        doc.save('Test.pdf');
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>