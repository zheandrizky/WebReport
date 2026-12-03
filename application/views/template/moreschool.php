<head>
    <title>Sekolah &mdash; Daftar Sekolah</title>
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

    <!-- <script>
        function myFunction() {
            location.replace("<?php echo base_url('auth/login'); ?>")
        }
    </script> -->
</head>

<body>
    <div class="site-section pb-0">

        <div class="future-blobs">
            <div class="blob_2" data-aos="fade-right" data-aos-delay="50">
                <img src="<?php echo base_url(); ?>oneschool/images/blob_2.svg" alt="Image">
            </div>
            <div class="blob_1" data-aos="fade-left" data-aos-delay="10">
                <img src="<?php echo base_url(); ?>oneschool/images/blob_1.svg" alt="Image">
            </div>
        </div>

        <div class="container">
            <div class="container">

                <div class="row mb-5 justify-content-center">
                    <div class="col-lg-7 mb-5 text-center" data-aos="fade-up" data-aos-delay="">
                        <h2 class="section-title">Sekolah</h2>
                        <p class="mb-5">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Magnam repellat aut neque! Doloribus sunt non aut reiciendis, vel recusandae obcaecati hic dicta repudiandae in quas quibusdam ullam, illum sed veniam!</p>
                    </div>
                </div>


                <div class="row">
                    <?php
                    foreach ($sekolah3 as $s) {
                    ?>
                        <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                            <div style="background-color: aqua; height: 400px;" class="teacher text-center">
                                <a href="<?php echo $s->website_sekolah ?>"><img src="<?php echo base_url(); ?>uploads/sekolah/<?php echo $s->gambar_sekolah ?>" alt="Image" class="img-fluid w-50 rounded-circle mx-auto mb-4"></a>
                                <div class="py-2">
                                    <h3 class="text-black"><?php echo $s->nama_sekolah ?></h3><br>
                                    <h5 class="position"><?php echo $s->alamat_sekolah ?></h5>
                                    <p>#</p>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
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