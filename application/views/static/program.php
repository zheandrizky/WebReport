<!DOCTYPE html>
<html>
<head>
  
  <!--Import Google Icon Font-->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
  <!--Import materialize.css-->
  <link type="text/css" rel="stylesheet" href="<?php echo base_url('asset/css/materialize/materialize.min.css') ?>"  media="screen,projection"/>
  <link href="<?php echo base_url('asset/css/footer.css') ?>" rel="stylesheet">
  
  <!--Let browser know website is optimized for mobile-->
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="shortcut icon" type="image/png" href="<?php echo base_url('asset/img/logo-kreatifa.png') ?>"/>
  <title>Kreatifa Recruitment</title>
  <style>

    section{
      min-height: 650px;
    }

    .slider h3,.slider h5,.clients h3{
      text-shadow: 1px 1px 1px rgba(0,0,0,0.5)
    }

    .container .card .card-image {
      overflow: hidden;
    }

    .container .card .card-image img{
      
      transition: transform 2s;
    }

    .container .card:hover .card-image img {
      transform: scale(1.2);
    }

    .container .card .details {
      position: absolute;
      top: 10px;
      right: 10px;
      left: 10px;
      bottom: 10px;
      background: rgba(0,0,0,0.8);
      transform: scaleY(0);
      transition: transform 1s;
    }

    .container .card:hover .details {
      transform: scaleY(1);
    }
    .container .card .details .content {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      text-align: center;
      padding: 20px;
      color: #fff;
    }
    .container .card .details .content h2 {
      margin: 0;
      padding: 0;
      font-size:22px;
      color: #ff0;
    }
    .container .card .details .content p {
      margin: 10px 0 0;
      font-size:12px;
      padding: 0;
    }

    .parallax-container{
      height: 240px;
      margin-bottom: 300px;
    }

    .parallax img{
      filter:grayscale(1);
      opacity: 0.5 !important;
    }
  </style>
</head>
<body>
<div class="cointainer">
		<main>
	<h3 align="center">Program Kami</h3>
	<div class="row">

<!-- slider -->
<div class="slider">
  <ul class="slides">
   <li>
      <img src="<?php echo base_url('assets/img/slide12.jpg') ?>"> 
      <div class="caption center-align">
        <h3>Membantu Siswa Meningkatkan Kemampuan Memprogram</h3>
        <h5 class="light grey-text text-lighten-3">Join Us!</h5>
      </div>
    </li>

    <li>
      <img src="<?php echo base_url('assets/img/slide52.jpg') ?>"> <!-- random image -->
      <div class="caption left-align">
        <h3>Membantu Kedisiplinan Siswa Saat Mengerjakan Sebuah Projek</h3>
        <h5 class="light grey-text text-lighten-3">Join Us!</h5>
      </div>
    </li>
    
    <li>
      <img src="<?php echo base_url('assets/img/slide32.jpg') ?>" > <!-- random image -->
      <div class="caption right-align">
        <h3>Membantu Siswa Untuk Menganalisa Suatu Permasalahan</h3>
        <h5 class="light grey-text text-lighten-3">Join Us!</h5>
      </div>
    </li>
  </ul>
</div>
<!-- end slider -->

<!--JavaScript at end of body for optimized loading-->
  <script type="text/javascript" src="<?php echo base_url('asset/js/materialize/materialize.min.js') ?>"></script>
  <script>
    //sidebar
  const sideNav = document.querySelectorAll('.sidenav');
  M.Sidenav.init(sideNav);
  //slider
  const slider = document.querySelectorAll('.slider');
  M.Slider.init(slider, {
    indicators: false,
    height:600,
    transition:600,
    interval:3000
  });
  //parallax
  const parallax = document.querySelectorAll('.parallax');
  M.Parallax.init(parallax);
  </script>




  </div>
</main>
</div> 
</body>
</html>