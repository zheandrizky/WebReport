<!DOCTYPE html>
<html lang="en">

<head>
    <title>OJT &mdash; Web Report</title>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no, Maximum-scale=1, Minimum-scale=1">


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
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>oneschool/css/style1.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">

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

    function aiFunction() {
        location.replace("<?php echo base_url('pendaftar/daftarpeserta'); ?>")
    }
    </script>
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

    <div class="site-wrap">

        <div class="site-mobile-menu site-navbar-target">
            <div class="site-mobile-menu-header">
                <div class="site-mobile-menu-close mt-3">
                    <span class="icon-close2 js-menu-toggle"></span>
                </div>
            </div>
            <div class="site-mobile-menu-body"></div>
        </div>


        <header class="site-navbar py-4 js-sticky-header site-navbar-target" role="banner">

            <div class="container-fluid">
                <div class="d-flex align-items-center">
                    <div class="site-logo ml-auto w-20"><a href="<?php echo base_url(); ?>">OJT | Web - Report</a></div>

                    <div class="mx-auto text-center">
                        <nav class="site-navigation position-relative text-right" role="navigation">
                            <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">
                                <li><a href="#home-section" class="nav-link">Home</a></li>
                                <li><a href="#courses-section" class="nav-link">Kegiatan</a></li>
                                <li><a href="#programs-section" class="nav-link">Program</a></li>
                                <li><a href="#teachers-section" class="nav-link">Sekolah</a></li>
                                <li><a href="<?php echo base_url('homepage/sidebar') ?>" class="nav-link">Tutorial</a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    <div class="ml">
                        <nav class="site-navigation position-relative text-right" role="navigation">
                            <ul class="site-menu main-menu site-menu-dark js-clone-nav mr-auto d-none d-lg-block m-0 p-0"
                                style="margin-left:15px;">
                                <li><button onclick="aiFunction()"
                                        class="nav-link btn btn-sm btn-warning btn-pill">Daftar Peserta</button></li>
                                <?php if (!$this->session->userdata('logged_in')) { ?>
                                <li class="cta"><button onclick="myFunction()"
                                        class="nav-link btn btn-sm btn-primary btn-pill"><span>Login</span></button>
                                </li>
                                <?php } else { ?>
                                <li class="cta"><button onclick="myFunction()"
                                        class="nav-link btn btn-sm btn-primary btn-pill"><span>Dashboard</span></button>
                                </li>
                                <?php } ?>
                            </ul>
                        </nav>
                        <a href="#"
                            class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black float-right"><span
                                class="icon-menu h3"></span></a>
                    </div>
                </div>
            </div>

        </header>

        <div class="intro-section" id="home-section">

            <div class="slide-1" style="background-image: url('<?php echo base_url(); ?>oneschool/images/hero_1.jpg');"
                data-stellar-background-ratio="0.5">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-12">
                            <div class="row align-items-center">
                                <div class="col-lg-6 mb-4">
                                    <h1 data-aos="fade-up" data-aos-delay="100">Website Laporan Kegiatan Siswa OJT</h1>
                                    <p class="mb-4" data-aos="fade-up" data-aos-delay="200">Mempermudah Semua Laporan
                                        Baik Pembimbing, Guru ,Maupun Siswa</p>
                                    <!-- <p data-aos="fade-up" data-aos-delay="300"><a href="#" class="btn btn-primary py-3 px-5 btn-pill">Admission Now</a></p> -->

                                </div>

                                <!-- <div class="col-lg-5 ml-auto" data-aos="fade-up" data-aos-delay="500">
                  <form action="" method="post" class="form-box">
                    <h3 class="h4 text-black mb-4">Silahkan Daftar Sekolah Terlebih Dahulu</h3>
                    <div class="form-group">
                      <a href="<?= base_url('pendaftar/daftarsekolah'); ?>" class="nav-link btn btn-primary btn-pill">Daftar Sekolah</a>
                    </div>
                  </form>

                </div> -->
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>


        <div class="site-section courses-title" id="courses-section">
            <div class="container">
                <div class="row mb-5 justify-content-center">
                    <div class="col-lg-7 text-center" data-aos="fade-up" data-aos-delay="">
                        <h2 class="section-title">Kegiatan</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="site-section courses-entry-wrap" data-aos="fade-up" data-aos-delay="100">
            <div class="slider owl-carousel">
                <?php $no = 1; ?>
                <?php foreach ($tb_kegiatan as $row) : ?>
                <div class="card">
                    <div class="img"><img src="<?php echo base_url(); ?>uploads/sekolah/prgm.jpg" alt="Images"></div>
                    <div class="content">
                        <div class="title">No. <?php echo $no++ ?></div>
                        <div class="sub-title">KEGIATAN</div>
                        <p><?php
                  echo character_limiter($row->kegiatan, 20);
                  ?></p>
                        <!-- <a href="<?php //echo base_url('homepage/detailkegiatan/' . $row->id) 
                            ?>" class="nav-link btn btn-sm btn-info btn-pill"><center>Road More</center></a> -->
                        <div class="btn">
                            <a href="<?php echo base_url('homepage/detailkegiatan/' . $row->id) ?>">
                                <font size="2px">More Kegiatan</font>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach ?>

                <script>
                $(".slider").owlCarousel({
                    loop: false,
                    autoplay: true,
                    autoplayTimeout: 3000, //1000 = 1s;
                    autoplayHoverPause: true,
                });
                </script>

                <div class="site-section" id="programs-section">
                    <div class="container">
                        <div class="row mb-5 justify-content-center">
                            <div class="col-lg-7 text-center" data-aos="fade-up" data-aos-delay="">
                                <? php // foreach ($headprogram as $h) { 
                ?>
                                <!-- <h2 class="section-title"><?php //echo $h->judul 
                                                ?></h2> -->
                                <!-- <p><? php // echo $h->isi 
                        ?></p> -->
                                <? php // } 
                ?>

                                <h2 class="section-title">Program</h2>
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                                    tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                            </div>
                        </div>

                        <?php
            foreach ($pilih1 as $p) {
            ?>
                        <div class="row mb-5 align-items-center">
                            <div class="col-lg-7 mb-5" data-aos="fade-up" data-aos-delay="100">
                                <a href="<?php echo base_url('homepage/detailprogram/' . $p->id) ?>"><img width="500px"
                                        src="<?php echo base_url(); ?>uploads/program/<?php echo $p->gambar_program ?>"
                                        alt="Image" class="img-fluid"></a>
                            </div>
                            <div class="col-lg-4 ml-auto" data-aos="fade-up" data-aos-delay="200">
                                <a href="<?php echo base_url('homepage/detailprogram/' . $p->id) ?>">
                                    <h2 class="text-black mb-4"><b><?php echo $p->judul ?></b> </h2>
                                </a>
                                <p class="mb-4"><?php echo $p->isi ?></p>

                                <!-- <div class="d-flex align-items-center custom-icon-wrap mb-3">
                <span class="custom-icon-inner mr-3"><span class="icon icon-graduation-cap"></span></span>
                <div>
                  <h3 class="m-0">22,931 Yearly Graduates</h3>
                </div>
              </div> -->

                                <!-- <div class="d-flex align-items-center custom-icon-wrap">
                <span class="custom-icon-inner mr-3"><span class="icon icon-university"></span></span>
                <div>
                  <h3 class="m-0">150 Universities Worldwide</h3>
                </div>
              </div> -->

                            </div>
                        </div>
                        <?php } ?>


                        <!-- <div class="row mb-5 align-items-center">
          <div class="col-lg-7 mb-5 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
            <img src="<?php echo base_url(); ?>oneschool/images/undraw_teaching.svg" alt="Image" class="img-fluid">
          </div>
          <div class="col-lg-4 mr-auto order-2 order-lg-1" data-aos="fade-up" data-aos-delay="200">
            <h2 class="text-black mb-4">Strive for Excellent</h2>
            <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Rem maxime nam porro possimus fugiat quo molestiae illo.</p>

            <div class="d-flex align-items-center custom-icon-wrap mb-3">
              <span class="custom-icon-inner mr-3"><span class="icon icon-graduation-cap"></span></span>
              <div>
                <h3 class="m-0">22,931 Yearly Graduates</h3>
              </div>
            </div>

            <div class="d-flex align-items-center custom-icon-wrap">
              <span class="custom-icon-inner mr-3"><span class="icon icon-university"></span></span>
              <div>
                <h3 class="m-0">150 Universities Worldwide</h3>
              </div>
            </div>

          </div>
        </div> -->

                        <!-- <div class="row mb-5 align-items-center">
          <div class="col-lg-7 mb-5" data-aos="fade-up" data-aos-delay="100">
            <img src="<?php echo base_url(); ?>oneschool/images/undraw_teacher.svg" alt="Image" class="img-fluid">
          </div>
          <div class="col-lg-4 ml-auto" data-aos="fade-up" data-aos-delay="200">
            <h2 class="text-black mb-4">Education is life</h2>
            <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Rem maxime nam porro possimus fugiat quo molestiae illo.</p>

            <div class="d-flex align-items-center custom-icon-wrap mb-3">
              <span class="custom-icon-inner mr-3"><span class="icon icon-graduation-cap"></span></span>
              <div>
                <h3 class="m-0">22,931 Yearly Graduates</h3>
              </div>
            </div>

            <div class="d-flex align-items-center custom-icon-wrap">
              <span class="custom-icon-inner mr-3"><span class="icon icon-university"></span></span>
              <div>
                <h3 class="m-0">150 Universities Worldwide</h3>
              </div>
            </div>

          </div>
        </div> -->

                    </div>
                </div>

                <div class="site-section" id="teachers-section">
                    <div class="container">

                        <div class="row mb-5 justify-content-center">
                            <div class="col-lg-7 mb-5 text-center" data-aos="fade-up" data-aos-delay="">
                                <h2 class="section-title">Sekolah</h2>
                                <p class="mb-5">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Magnam
                                    repellat aut neque! Doloribus sunt non aut reiciendis, vel recusandae obcaecati hic
                                    dicta repudiandae in quas quibusdam ullam, illum sed veniam!</p>
                            </div>
                        </div>


                        <div class="row">
                            <?php
              foreach ($sekolah3 as $s) {
              ?>
                            <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                                <div class="teacher text-center">
                                    <a href="<?php echo $s->website_sekolah ?>"><img
                                            src="<?php echo base_url(); ?>uploads/sekolah/<?php echo $s->gambar_sekolah ?>"
                                            alt="Image" class="img-fluid w-50 rounded-circle mx-auto mb-4"></a>
                                    <div class="py-2">
                                        <h3 class="text-black"><?php echo $s->nama_sekolah ?></h3>
                                        <p class="position"><?php echo $s->alamat_sekolah ?></p>
                                        <!-- <p>#</p> -->
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>

                        <!-- modal -->
                        <div class="row mb-5 justify-content-center">
                            <div class="col-lg-7 mb-5 text-center" data-aos="fade-up" data-aos-delay="">
                                <!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".bd-example-modal-lg">More School</button> -->
                                <a href="<?php echo base_url('homepage/moreschool') ?>"><button type="button"
                                        class="btn btn-primary">More School</button></a>
                            </div>
                        </div>
                        <!-- Modal tampilan -->
                        <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog"
                            aria-labelledby="myLargeModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Daftar Sekolah</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div><br><br><br>
                                    <div class="modal-body">
                                        <div class="row">
                                            <?php
                      foreach ($moresekolah as $s) {
                      ?>
                                            <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                                                <div class="teacher text-center">
                                                    <a href="<?php echo $s->website_sekolah ?>"><img
                                                            src="<?php echo base_url(); ?>uploads/sekolah/<?php echo $s->gambar_sekolah ?>"
                                                            alt="Image"
                                                            class="img-fluid w-50 rounded-circle mx-auto mb-4"></a>
                                                    <div class="py-2">
                                                        <h3 class="text-black"><?php echo $s->nama_sekolah ?></h3>
                                                        <p class="position"><?php echo $s->alamat_sekolah ?></p>
                                                        <!-- <p>#</p> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="site-section bg-image overlay"
                    style="background-image: url('<?php echo base_url(); ?>oneschool/images/hero_1.jpg');">
                    <div class="container">
                        <div class="row justify-content-center align-items-start">
                            <div class="col-md-6 text-center testimony mb-5 mb-md-0">
                                <img src="<?php echo base_url(); ?>oneschool/images/zheand.jpg" alt="Image"
                                    class="img-fluid w-25 mb-4 rounded-circle"
                                    style="aspect-ratio: 3 / 4; object-fit: cover;">
                                <h3 class="mb-4">Zheand Rizky Pranasyach</h3>
                                <blockquote>
                                    <p>&ldquo;Fullstack | Logic, Backend and Database Focused&rdquo;</p>
                                </blockquote>
                            </div>
                            <div class="col-md-6 text-center testimony">
                                <img src="<?php echo base_url(); ?>oneschool/images/riskhi.jpg" alt="Image"
                                    class="img-fluid w-25 mb-4 rounded-circle" style="aspect-ratio: 3 / 4; object-fit: cover;">
                                <h3 class="mb-4">Riskhi Ardhika Akbar</h3>
                                <blockquote>
                                    <p>&ldquo; Fullstack | Design, Backend and Code focused &rdquo;</p>
                                </blockquote>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="site-section pb-0">

                    <div class="future-blobs">
                        <div class="blob_2">
                            <img src="<?php echo base_url(); ?>oneschool/images/blob_2.svg" alt="Image">
                        </div>
                        <div class="blob_1">
                            <img src="<?php echo base_url(); ?>oneschool/images/blob_1.svg" alt="Image">
                        </div>
                    </div>
                    <div class="container">
                        <div class="row mb-5 justify-content-center" data-aos="fade-up" data-aos-delay="">
                            <div class="col-lg-7 text-center">
                                <h2 class="section-title">Why Choose Us</h2>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 ml-auto align-self-start" data-aos="fade-up" data-aos-delay="100">

                                <div class="p-4 rounded bg-white why-choose-us-box">

                                    <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-3">
                                        <div class="mr-3"><span class="custom-icon-inner"><span
                                                    class="icon icon-graduation-cap"></span></span></div>
                                        <div>
                                            <h3 class="m-0">22,931 Yearly Graduates</h3>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-3">
                                        <div class="mr-3"><span class="custom-icon-inner"><span
                                                    class="icon icon-university"></span></span></div>
                                        <div>
                                            <h3 class="m-0">150 Universities Worldwide</h3>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-3">
                                        <div class="mr-3"><span class="custom-icon-inner"><span
                                                    class="icon icon-graduation-cap"></span></span></div>
                                        <div>
                                            <h3 class="m-0">Top Professionals in The World</h3>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-3">
                                        <div class="mr-3"><span class="custom-icon-inner"><span
                                                    class="icon icon-university"></span></span></div>
                                        <div>
                                            <h3 class="m-0">Expand Your Knowledge</h3>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-3">
                                        <div class="mr-3"><span class="custom-icon-inner"><span
                                                    class="icon icon-graduation-cap"></span></span></div>
                                        <div>
                                            <h3 class="m-0">Best Online Teaching Assistant Courses</h3>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center custom-icon-wrap custom-icon-light">
                                        <div class="mr-3"><span class="custom-icon-inner"><span
                                                    class="icon icon-university"></span></span></div>
                                        <div>
                                            <h3 class="m-0">Best Teachers</h3>
                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="col-lg-7 align-self-end" data-aos="fade-left" data-aos-delay="200">
                                <img src="<?php echo base_url(); ?>oneschool/images/person_transparent.png" alt="Image"
                                    class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>





                <!-- <div class="site-section bg-light" id="contact-section">
      <div class="container">

        <div class="row justify-content-center">
          <div class="col-md-7">



            <h2 class="section-title mb-3">Message Us</h2>
            <p class="mb-5">Natus totam voluptatibus animi aspernatur ducimus quas obcaecati mollitia quibusdam temporibus culpa dolore molestias blanditiis consequuntur sunt nisi.</p>

            <form method="post" data-aos="fade">
              <div class="form-group row">
                <div class="col-md-6 mb-3 mb-lg-0">
                  <input type="text" class="form-control" placeholder="First name">
                </div>
                <div class="col-md-6">
                  <input type="text" class="form-control" placeholder="Last name">
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-12">
                  <input type="text" class="form-control" placeholder="Subject">
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-12">
                  <input type="email" class="form-control" placeholder="Email">
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-12">
                  <textarea class="form-control" id="" cols="30" rows="10" placeholder="Write your message here."></textarea>
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-6">

                  <input type="submit" class="btn btn-primary py-3 px-5 btn-block btn-pill" value="Send Message">
                </div>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div> -->


                <footer class="footer-section bg-white">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-4">
                                <h3>About OJT</h3>
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Porro consectetur ut hic
                                    ipsum et veritatis corrupti. Itaque eius soluta optio dolorum temporibus in, atque,
                                    quos fugit sunt sit quaerat dicta.</p>
                            </div>

                            <div class="col-md-3 ml-auto">
                                <h3>Links</h3>
                                <ul class="list-unstyled footer-links">
                                    <li><a href="#home-section">Home</a></li>
                                    <li><a href="#courses-section">Kegiatan</a></li>
                                    <li><a href="#programs-section">Program</a></li>
                                    <li><a href="#teachers-section">Sekolah</a></li>
                                </ul>
                            </div>

                            <div class="col-md-4">
                                <h3>Subscribe</h3>
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nesciunt incidunt iure
                                    iusto architecto? Numquam, natus?</p>
                                <form action="#" class="footer-subscribe">
                                    <div class="d-flex mb-5">
                                        <!-- <input type="text" class="form-control rounded-0" placeholder="Email">
                      <input type="submit" class="btn btn-primary rounded-0" value="Subscribe"> -->
                                    </div>
                                </form>
                            </div>

                        </div>

                        <div class="row pt-5 mt-5 text-center">
                            <div class="col-md-12">
                                <div class="border-top pt-5">
                                    <p>
                                        Copyright &copy;<script>
                                        document.write(new Date().getFullYear());
                                        </script> All rights reserved | Purnama Kreatifa <i class="icon-heart"
                                            aria-hidden="true"></i> by <a href="https://www.kreatifa.com/"
                                            target="_blank">Kreatifa</a>
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </footer>



            </div> <!-- .site-wrap -->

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

</html>