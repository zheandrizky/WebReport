<head>
    <title>OJT &mdash; Web Report</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    <link href="https://fonts.googleapis.com/css?family=Muli:300,400,700,900" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/fonts/icomoon/style.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/jquery-ui.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/owl.theme.default.min.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/jquery.fancybox.min.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/bootstrap-datepicker.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/fonts/flaticon/font/flaticon.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/aos.css">

    <link rel="stylesheet" href="<?php echo base_url(); ?>oneschool/css/style.css">
    <script src="https://kit.fontawesome.com/470b64dd18.js" crossorigin="anonymous"></script>

    <script type="text/javascript">
        function removeLocationHash() {
            var noHashURL = window.location.href.replace(/#.*$/, '', 'refresh');
            window.history.replaceState('<?php echo base_url('auth/login'); ?>', document.title, noHashURL)
        }
        window.addEventListener("popstate", function(event) {
            removeLocationHash();
        });
        window.addEventListener("hashchange", function(event) {
            event.preventDefault();
            removeLocationHash();
        });
        window.addEventListener("load", function() {
            removeLocationHash();
        });
    </script>

    <script>
        function myFunction() {
            location.replace("<?php echo base_url('auth/login'); ?>")
        }
    </script>
</head>

<body>
    <div class="site-section pb-0">

        <div class="future-blobs">
            <div class="blob_2" data-aos="fade-right" data-aos-delay="50">
                <img src="<?php echo base_url(); ?>oneschool/images/blob_2.svg" alt="Image">
            </div>
            <div class="blob_1" data-aos="fade-left" data-aos-delay="10">
                <img src="<?php echo base_url(); ?>oneschool/images/blob.svg" alt="Image">
            </div>
        </div>
        <div class="container">
            <div class="row mb-5 justify-content-center" data-aos="fade-up" data-aos-delay="">
                <div class="col-lg-7 text-center">
                    <h2 class="section-title">Detail Kegiatan</h2>
                </div>
            </div>
            <div class="container">
                <div class="align-self-start">

                    <div class="p-4 rounded bg-white why-choose-us-box" data-aos="fade-up" data-aos-delay="100">

                        <div class="align-center custom-icon-wrap custom-icon-light mb-3">
                            <div class="mr-3"></div>
                            <a href="<?= base_url()?>" class="btn btn-warning"><i class="fas fa-undo"></i> Back</a><br>
                            <div>
                                <table class="table table-hover table-bordered table-striped">
                                    <?php foreach ($kegiatan as $row) : ?>
                                        <tr>
                                            <!-- <td><font color="white">Gambar Kegiatan</font></td> -->
                                            <td colspan="2">
                                                <center><img style="border-radius: 25px;
                                                border: 2px solid silver;
                                                padding: 20px;
                                                width: 200px;
                                                height: 150px;" src="<?php echo base_url()?>uploads/sekolah/prgm.jpg" width="200px"></center>
                                            </gtd>
                                        </tr>
                                        <tr>
                                            <td width="20%">Kegiatan</td>
                                            <td><?php echo $row->kegiatan ?></td>
                                        </tr>
                                        <tr>
                                            <td>Uraian</td>
                                            <td><?php echo $row->uraian ?></td>
                                        </tr>
                                        <tr>
                                            <td>Tanggal Kegiatan</td>
                                            <td><?php echo $row->tgl_kegiatan ?></td>
                                        </tr>
                                        <tr>
                                            <td>Nilai</td>
                                            <td><?php echo $row->nilai ?></td>
                                        </tr>
                                    <?php endforeach ?>
                                </table>
                            </div>
                        </div>

                    </div>


                </div>
                <!-- <div class="col-lg-7 align-self" data-aos-delay="200">
					<img src="<?php echo base_url(); ?>oneschool/images/humans.png" alt="Image" class="img-fluid">
				</div> -->
            </div>
        </div>
    </div>
    <script src="<?php echo base_url(); ?>oneschool/js/jquery-3.3.1.min.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/jquery-migrate-3.0.1.min.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/jquery-ui.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/owl.carousel.min.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/jquery.stellar.min.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/jquery.countdown.min.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/bootstrap-datepicker.min.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/jquery.easing.1.3.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/aos.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/jquery.fancybox.min.js"></script>
    <script src="<?php echo base_url(); ?>oneschool/js/jquery.sticky.js"></script>


    <script src="<?php echo base_url(); ?>oneschool/js/main.js"></script>
</body>